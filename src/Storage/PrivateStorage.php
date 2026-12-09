<?php
declare(strict_types=1);

namespace App\Storage;

use Cake\Core\Configure;
use Psr\Http\Message\UploadedFileInterface;
use RuntimeException;

/**
 * Armazenamento privado (fora do webroot) de fotos e assinaturas.
 *
 * Estrutura: <STORAGE_PATH>/tenant_<id>/<tipo>/<arquivo>
 * Os arquivos nunca ficam acessíveis por URL direta: são entregues
 * pelos controllers somente depois da checagem do tenant.
 */
class PrivateStorage
{
    public const MAX_UPLOAD_BYTES = 15 * 1024 * 1024;
    public const MAX_DIMENSION = 1600;

    public static function basePath(): string
    {
        $path = (string)Configure::read('Storage.path');
        if ($path === '') {
            $path = ROOT . DS . 'storage';
        }

        return rtrim($path, DS);
    }

    public static function path(int $tenantId, string $type, string $filename): string
    {
        if (!preg_match('/^[a-z]+$/', $type) || !preg_match('/^[A-Za-z0-9._-]+$/', $filename) || str_contains($filename, '..')) {
            throw new RuntimeException('Nome de arquivo inválido.');
        }

        return self::basePath() . DS . 'tenant_' . $tenantId . DS . $type . DS . $filename;
    }

    private static function ensureDir(string $file): void
    {
        $dir = dirname($file);
        if (!is_dir($dir) && !mkdir($dir, 0750, true) && !is_dir($dir)) {
            throw new RuntimeException('Não foi possível criar a pasta de arquivos.');
        }
    }

    /**
     * Salva uma foto enviada pelo celular: valida, corrige a rotação,
     * reduz para no máximo 1600px e grava como JPEG (sem metadados EXIF/GPS).
     *
     * @return array{filename: string, mime: string, size: int}
     */
    public static function storePhoto(int $tenantId, UploadedFileInterface $file): array
    {
        if ($file->getError() !== UPLOAD_ERR_OK) {
            throw new RuntimeException($file->getError() === UPLOAD_ERR_INI_SIZE || $file->getError() === UPLOAD_ERR_FORM_SIZE
                ? 'A foto é grande demais.'
                : 'Não foi possível receber a foto. Tente novamente.');
        }
        if ((int)$file->getSize() > self::MAX_UPLOAD_BYTES) {
            throw new RuntimeException('A foto é grande demais (máximo 15 MB).');
        }
        $tmp = tempnam(sys_get_temp_dir(), 'pfu');
        $file->moveTo($tmp);
        try {
            $info = @getimagesize($tmp);
            if ($info === false || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP, IMAGETYPE_GIF], true)) {
                throw new RuntimeException('O arquivo enviado não é uma foto (use JPG, PNG ou WEBP).');
            }
            $data = (string)file_get_contents($tmp);
            $img = @imagecreatefromstring($data);
            if ($img === false) {
                throw new RuntimeException('Não foi possível ler a foto.');
            }
            if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
                $exif = @exif_read_data($tmp);
                $orientation = is_array($exif) ? (int)($exif['Orientation'] ?? 1) : 1;
                $img = match ($orientation) {
                    3 => imagerotate($img, 180, 0),
                    6 => imagerotate($img, -90, 0),
                    8 => imagerotate($img, 90, 0),
                    default => $img,
                };
            }
            $w = imagesx($img);
            $h = imagesy($img);
            $scale = min(1, self::MAX_DIMENSION / max($w, $h));
            if ($scale < 1) {
                $nw = (int)round($w * $scale);
                $nh = (int)round($h * $scale);
                $resized = imagecreatetruecolor($nw, $nh);
                imagecopyresampled($resized, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
                $img = $resized;
            } else {
                // Garante fundo branco para PNG com transparência.
                $canvas = imagecreatetruecolor($w, $h);
                imagefill($canvas, 0, 0, (int)imagecolorallocate($canvas, 255, 255, 255));
                imagecopy($canvas, $img, 0, 0, 0, 0, $w, $h);
                $img = $canvas;
            }
            $filename = bin2hex(random_bytes(16)) . '.jpg';
            $dest = self::path($tenantId, 'photos', $filename);
            self::ensureDir($dest);
            if (!imagejpeg($img, $dest, 82)) {
                throw new RuntimeException('Não foi possível salvar a foto.');
            }

            return ['filename' => $filename, 'mime' => 'image/jpeg', 'size' => (int)filesize($dest)];
        } finally {
            @unlink($tmp);
        }
    }

    /**
     * Salva a assinatura desenhada (data URL PNG).
     *
     * @return array{filename: string, binary: string}
     */
    public static function storeSignature(int $tenantId, string $dataUrl): array
    {
        if (!preg_match('#^data:image/png;base64,([A-Za-z0-9+/=]+)$#', $dataUrl, $m)) {
            throw new RuntimeException('Assinatura inválida.');
        }
        $binary = base64_decode($m[1], true);
        if ($binary === false || strlen($binary) > 2 * 1024 * 1024) {
            throw new RuntimeException('Assinatura inválida.');
        }
        $info = @getimagesizefromstring($binary);
        if ($info === false || $info[2] !== IMAGETYPE_PNG) {
            throw new RuntimeException('Assinatura inválida.');
        }
        $filename = bin2hex(random_bytes(16)) . '.png';
        $dest = self::path($tenantId, 'signatures', $filename);
        self::ensureDir($dest);
        file_put_contents($dest, $binary);

        return ['filename' => $filename, 'binary' => $binary];
    }

    public static function delete(int $tenantId, string $type, string $filename): void
    {
        if ($filename === '') {
            return;
        }
        $file = self::path($tenantId, $type, $filename);
        if (is_file($file)) {
            @unlink($file);
        }
    }
}
