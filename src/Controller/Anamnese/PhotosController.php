<?php
declare(strict_types=1);

namespace App\Controller\Anamnese;

use App\Storage\PrivateStorage;
use App\Tenant\TenantContext;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use RuntimeException;

/**
 * Fotos dos pés. Arquivos ficam fora do webroot e só saem por aqui,
 * depois de confirmar que a foto é do consultório logado.
 */
class PhotosController extends AppController
{
    public function add(int $clientId): ?Response
    {
        $client = $this->getClient($clientId);
        $anamnesisId = $this->request->getQuery('ficha') ? (int)$this->request->getQuery('ficha') : null;
        if ($anamnesisId) {
            // Garante que a ficha é do mesmo cliente/tenant.
            $this->fetchTable('Anamneses')->find()->where(['Anamneses.id' => $anamnesisId, 'Anamneses.client_id' => $client->id])->firstOrFail();
        }
        $back = $anamnesisId
            ? ['controller' => 'Anamneses', 'action' => 'view', $anamnesisId]
            : ['controller' => 'Clients', 'action' => 'view', $client->id, '#' => 'fotos'];

        if ($this->request->is('post')) {
            $files = $this->request->getUploadedFiles()['photos'] ?? [];
            $files = is_array($files) ? $files : [$files];
            $table = $this->fetchTable('Photos');
            $saved = 0;
            foreach ($files as $file) {
                if ($file->getError() === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                try {
                    $stored = PrivateStorage::storePhoto((int)TenantContext::get(), $file);
                } catch (RuntimeException $e) {
                    $this->Flash->error($e->getMessage());
                    continue;
                }
                $photo = $table->newEntity([
                    'client_id' => $client->id,
                    'anamnesis_id' => $anamnesisId,
                    'foot' => $this->request->getData('foot') ?: null,
                    'caption' => $this->request->getData('caption') ?: null,
                ]);
                $photo->filename = $stored['filename'];
                $photo->mime = $stored['mime'];
                $photo->size = $stored['size'];
                if ($table->save($photo)) {
                    $saved++;
                } else {
                    PrivateStorage::delete((int)TenantContext::get(), 'photos', $stored['filename']);
                }
            }
            if ($saved > 0) {
                $this->Flash->success($saved === 1 ? 'Foto salva!' : "$saved fotos salvas!");

                return $this->redirect($back);
            }
            if ($files === [] || ($files[0]->getError() ?? null) === UPLOAD_ERR_NO_FILE) {
                $this->Flash->error('Escolha ou tire uma foto primeiro.');
            }
        }
        $this->set(compact('client', 'anamnesisId', 'back'));

        return null;
    }

    /**
     * Entrega o arquivo da foto (somente do próprio consultório).
     */
    public function file(int $id): Response
    {
        $photo = $this->fetchTable('Photos')->get($id);
        $path = PrivateStorage::path((int)$photo->tenant_id, 'photos', $photo->filename);
        if (!is_file($path)) {
            throw new NotFoundException('Foto não encontrada.');
        }

        return $this->response
            ->withFile($path)
            ->withType('image/jpeg')
            ->withHeader('Cache-Control', 'private, max-age=86400')
            ->withHeader('Content-Disposition', 'inline');
    }

    public function view(int $id): void
    {
        $photo = $this->fetchTable('Photos')->get($id, contain: ['Clients']);
        $this->set(compact('photo'));
    }

    public function delete(int $id): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $table = $this->fetchTable('Photos');
        $photo = $table->get($id);
        $table->delete($photo);
        $this->Flash->success('Foto apagada.');

        return $this->redirect(['controller' => 'Clients', 'action' => 'view', $photo->client_id, '#' => 'fotos']);
    }
}
