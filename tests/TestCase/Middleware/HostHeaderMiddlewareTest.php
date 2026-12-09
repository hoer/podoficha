<?php
declare(strict_types=1);

namespace App\Test\TestCase\Middleware;

use App\Middleware\HostHeaderMiddleware;
use Cake\Core\Configure;
use Cake\Http\Response;
use Cake\Http\ServerRequest;
use Cake\Routing\Router;
use Cake\TestSuite\TestCase;
use Laminas\Diactoros\Uri;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * HostHeaderMiddleware: host principal + lista explícita de hosts extras.
 */
class HostHeaderMiddlewareTest extends TestCase
{
    private const TEMP = 'sterling-seashell-camel-37.hostingersite.com';

    protected function setUp(): void
    {
        parent::setUp();
        Configure::write('debug', false);
        Configure::write('App.fullBaseUrl', 'https://podoficha.com.br');
        Configure::write('App.allowedHosts', self::TEMP);
        Router::fullBaseUrl('https://podoficha.com.br');
    }

    private function handler(): RequestHandlerInterface
    {
        return new class implements RequestHandlerInterface {
            public function handle(ServerRequestInterface $request): ResponseInterface
            {
                return new Response();
            }
        };
    }

    private function request(string $url): ServerRequest
    {
        return (new ServerRequest())->withUri(new Uri($url));
    }

    public function testMainHostIsAccepted(): void
    {
        $response = (new HostHeaderMiddleware())->process($this->request('https://podoficha.com.br/'), $this->handler());
        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('https://podoficha.com.br', Router::fullBaseUrl());
    }

    public function testAllowedExtraHostIsAcceptedAndUsedForAbsoluteUrls(): void
    {
        $response = (new HostHeaderMiddleware())->process($this->request('https://' . self::TEMP . '/'), $this->handler());
        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('https://' . self::TEMP, Router::fullBaseUrl());
        $this->assertSame('https://' . self::TEMP . '/dashboard', Router::url('/dashboard', true));
    }

    public function testExtraHostIsCaseInsensitive(): void
    {
        $response = (new HostHeaderMiddleware())->process(
            $this->request('https://Sterling-Seashell-Camel-37.HostingerSite.com/'),
            $this->handler(),
        );
        $this->assertSame(200, $response->getStatusCode());
    }

    public function testUnknownHostIsRejected(): void
    {
        $this->expectException(\Cake\Http\Exception\BadRequestException::class);
        (new HostHeaderMiddleware())->process($this->request('https://evil.example.com/'), $this->handler());
    }

    public function testSubdomainOfAllowedHostIsRejected(): void
    {
        $this->expectException(\Cake\Http\Exception\BadRequestException::class);
        (new HostHeaderMiddleware())->process($this->request('https://x.' . self::TEMP . '/'), $this->handler());
    }

    public function testWildcardEntryDoesNotAllowAnything(): void
    {
        Configure::write('App.allowedHosts', '*.hostingersite.com');
        $this->assertSame([], HostHeaderMiddleware::allowedHosts());
        $this->expectException(\Cake\Http\Exception\BadRequestException::class);
        (new HostHeaderMiddleware())->process($this->request('https://' . self::TEMP . '/'), $this->handler());
    }

    public function testAllowedHostsParsing(): void
    {
        Configure::write('App.allowedHosts', ' A.example.com , https://b.example.com/, ,*.c.com');
        $this->assertSame(['a.example.com', 'b.example.com'], HostHeaderMiddleware::allowedHosts());
        Configure::write('App.allowedHosts', ['x.com', 'y.com']);
        $this->assertSame(['x.com', 'y.com'], HostHeaderMiddleware::allowedHosts());
    }

    public function testNoExtraHostsByDefault(): void
    {
        Configure::write('App.allowedHosts', '');
        $this->expectException(\Cake\Http\Exception\BadRequestException::class);
        (new HostHeaderMiddleware())->process($this->request('https://' . self::TEMP . '/'), $this->handler());
    }
}
