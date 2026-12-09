<?php
declare(strict_types=1);

namespace App\Middleware;

use Cake\Core\Configure;
use Cake\Http\Exception\BadRequestException;
use Cake\Http\Exception\InternalErrorException;
use Cake\Routing\Router;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * Middleware to validate Host header and prevent Host Header Injection attacks.
 *
 * In production, this middleware ensures that App.fullBaseUrl is configured
 * and validates incoming Host headers against it. This prevents attackers
 * from manipulating password reset links and other security-critical URLs.
 *
 * Hosts extras podem ser liberados em `App.allowedHosts` (env APP_ALLOWED_HOSTS,
 * separados por vírgula), por exemplo o domínio temporário da Hostinger.
 * A comparação é sempre exata (sem curingas). Quando a requisição chega por um
 * desses hosts extras, os links/redirecionamentos absolutos passam a usar o host
 * da requisição, para o usuário continuar nesse domínio.
 *
 * @see https://owasp.org/www-project-web-security-testing-guide/latest/4-Web_Application_Security_Testing/07-Input_Validation_Testing/17-Testing_for_Host_Header_Injection
 */
class HostHeaderMiddleware implements MiddlewareInterface
{
    /**
     * Process the request and validate the Host header.
     *
     * @param \Psr\Http\Message\ServerRequestInterface $request The request.
     * @param \Psr\Http\Server\RequestHandlerInterface $handler The request handler.
     * @return \Psr\Http\Message\ResponseInterface A response.
     */
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        if (Configure::read('debug')) {
            return $handler->handle($request);
        }

        $fullBaseUrl = Configure::read('App.fullBaseUrl');
        if (!$fullBaseUrl) {
            throw new InternalErrorException(
                'SECURITY: App.fullBaseUrl is not configured. ' .
                'This is required in production to prevent Host Header Injection attacks. ' .
                'Set APP_FULL_BASE_URL environment variable or configure App.fullBaseUrl in config/app.php',
            );
        }

        $configuredHost = strtolower((string)parse_url($fullBaseUrl, PHP_URL_HOST));
        $requestHost = strtolower($request->getUri()->getHost());

        if (!$configuredHost || !$requestHost || $configuredHost === $requestHost) {
            return $handler->handle($request);
        }

        if (in_array($requestHost, self::allowedHosts(), true)) {
            $uri = $request->getUri();
            $base = $uri->getScheme() . '://' . $requestHost;
            if ($uri->getPort() !== null) {
                $base .= ':' . $uri->getPort();
            }
            Router::fullBaseUrl($base);

            return $handler->handle($request);
        }

        throw new BadRequestException(
            'Invalid Host header. Request host does not match configured application host.',
        );
    }

    /**
     * Hosts extras permitidos (comparação exata, sem distinção de maiúsculas).
     *
     * Aceita array ou string separada por vírgulas em `App.allowedHosts`.
     * Entradas com curinga (*) são ignoradas.
     *
     * @return list<string>
     */
    public static function allowedHosts(): array
    {
        $configured = Configure::read('App.allowedHosts', []);
        if (is_string($configured)) {
            $configured = explode(',', $configured);
        }
        if (!is_array($configured)) {
            return [];
        }

        $hosts = [];
        foreach ($configured as $host) {
            $host = strtolower(trim((string)$host));
            if (str_contains($host, '://')) {
                $host = (string)parse_url($host, PHP_URL_HOST);
            }
            $host = rtrim($host, '.');
            if ($host === '' || str_contains($host, '*')) {
                continue;
            }
            $hosts[] = $host;
        }

        return array_values(array_unique($hosts));
    }
}
