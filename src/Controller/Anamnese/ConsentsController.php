<?php
declare(strict_types=1);

namespace App\Controller\Anamnese;

use App\Storage\PrivateStorage;
use App\Tenant\TenantContext;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use Cake\I18n\DateTime;
use RuntimeException;

/**
 * Termo de consentimento (LGPD) com assinatura desenhada na tela.
 */
class ConsentsController extends AppController
{
    public function add(int $clientId): ?Response
    {
        $client = $this->getClient($clientId);
        $tenant = $this->currentUser()?->tenant;
        $table = $this->fetchTable('Consents');
        $consent = $table->newEntity(['signer_name' => $client->name], ['validate' => false]);
        $termText = self::termText((string)$tenant?->name, $client->name, $client->cpf);

        if ($this->request->is('post')) {
            $signature = (string)$this->request->getData('signature');
            $agree = (string)$this->request->getData('agree') === '1';
            $consent = $table->newEntity(['signer_name' => $this->request->getData('signer_name')]);
            if (!$agree) {
                $this->Flash->error('É preciso marcar “Li e concordo” para assinar.');
            } elseif ($signature === '') {
                $this->Flash->error('Peça para o cliente assinar no quadro.');
            } else {
                try {
                    $stored = PrivateStorage::storeSignature((int)TenantContext::get(), $signature);
                    $signedAt = DateTime::now();
                    $consent->client_id = $client->id;
                    $consent->user_id = $this->currentUser()?->id;
                    $consent->term_text = $termText;
                    $consent->signature_file = $stored['filename'];
                    $consent->signed_at = $signedAt;
                    $consent->signature_hash = hash('sha256', $termText . '|' . $signedAt->format(DATE_ATOM) . '|' . $stored['binary']);
                    $consent->ip = (string)$this->request->clientIp();
                    $consent->user_agent = mb_substr((string)$this->request->getHeaderLine('User-Agent'), 0, 255);
                    if ($table->save($consent)) {
                        $this->Flash->success('Termo assinado e guardado!');

                        return $this->redirect(['controller' => 'Clients', 'action' => 'view', $client->id]);
                    }
                    PrivateStorage::delete((int)TenantContext::get(), 'signatures', $stored['filename']);
                    $this->Flash->error('Confira o nome de quem assina.');
                } catch (RuntimeException $e) {
                    $this->Flash->error($e->getMessage());
                }
            }
        }
        $this->set(compact('client', 'consent', 'termText'));

        return null;
    }

    public function view(int $id): void
    {
        $consent = $this->fetchTable('Consents')->get($id, contain: ['Clients', 'Users']);
        $this->set(compact('consent'));
    }

    public function signature(int $id): Response
    {
        $consent = $this->fetchTable('Consents')->get($id);
        $path = PrivateStorage::path((int)$consent->tenant_id, 'signatures', $consent->signature_file);
        if (!is_file($path)) {
            throw new NotFoundException('Assinatura não encontrada.');
        }

        return $this->response->withFile($path)->withType('image/png')->withHeader('Cache-Control', 'private, max-age=86400');
    }

    public static function termText(string $tenantName, string $clientName, ?string $cpf): string
    {
        $tenantName = $tenantName !== '' ? $tenantName : 'o consultório';
        $cpfText = $cpf ? ", CPF $cpf," : '';

        return <<<TXT
TERMO DE CONSENTIMENTO PARA TRATAMENTO PODOLÓGICO E USO DE DADOS PESSOAIS (LGPD)

Eu, {$clientName}{$cpfText} declaro que:

1. As informações que dei sobre a minha saúde são verdadeiras. Sei que esconder ou informar errado pode prejudicar o meu tratamento.

2. Autorizo {$tenantName} a realizar a avaliação e os procedimentos podológicos combinados comigo, depois de receber explicações sobre eles, seus cuidados e possíveis riscos.

3. Autorizo que sejam tiradas fotos dos meus pés somente para acompanhar a evolução do tratamento. As fotos não serão divulgadas sem a minha autorização por escrito.

4. Estou ciente de que, conforme a Lei Geral de Proteção de Dados (Lei nº 13.709/2018), meus dados pessoais e de saúde serão usados apenas para o meu atendimento, guardados com segurança e não serão compartilhados com terceiros sem o meu consentimento, salvo obrigação legal.

5. Posso, a qualquer momento, pedir acesso, correção ou exclusão dos meus dados, e também retirar este consentimento, falando diretamente com {$tenantName}.
TXT;
    }
}
