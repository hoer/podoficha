<?php
declare(strict_types=1);

namespace App\Controller\Anamnese;

use App\Anamnesis\Template;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use Cake\I18n\DateTime;

/**
 * Ficha de anamnese em etapas curtas.
 */
class AnamnesesController extends AppController
{
    /**
     * Começa uma ficha nova (rascunho) e abre a etapa 1.
     */
    public function add(int $clientId): Response
    {
        $this->request->allowMethod(['post']);
        $client = $this->getClient($clientId);
        $table = $this->fetchTable('Anamneses');
        $anamnesis = $table->newEntity([
            'client_id' => $client->id,
            'answers' => [],
            'status' => 'rascunho',
            'template' => Template::NAME,
        ]);
        $anamnesis->user_id = $this->currentUser()?->id;
        $table->saveOrFail($anamnesis);

        return $this->redirect(['action' => 'step', $anamnesis->id, 1]);
    }

    /**
     * Mostra/salva uma etapa da ficha.
     */
    public function step(int $id, int $number = 1): ?Response
    {
        $table = $this->fetchTable('Anamneses');
        $anamnesis = $table->get($id, contain: ['Clients']);
        $step = Template::step($number);
        if ($step === null) {
            throw new NotFoundException('Etapa não encontrada.');
        }
        $total = Template::count();

        if ($this->request->is(['post', 'put'])) {
            $answers = array_merge($anamnesis->answers ?? [], Template::sanitize($step, (array)$this->request->getData()));
            $anamnesis->answers = $answers;
            $go = (string)$this->request->getData('go');
            if ($go === 'finish' || ($go === 'next' && $number >= $total)) {
                $anamnesis->status = 'concluida';
                $anamnesis->completed = $anamnesis->completed ?? DateTime::now();
            }
            $table->saveOrFail($anamnesis);
            // Mantém o cliente no topo da lista de "recentes".
            $clients = $this->fetchTable('Clients');
            $client = $clients->get($anamnesis->client_id);
            $client->setDirty('modified', true);
            $clients->touch($client);
            $clients->save($client);

            if ($go === 'back' && $number > 1) {
                return $this->redirect(['action' => 'step', $id, $number - 1]);
            }
            if ($go === 'next' && $number < $total) {
                return $this->redirect(['action' => 'step', $id, $number + 1]);
            }
            $this->Flash->success('Ficha de anamnese salva!');

            return $this->redirect(['action' => 'view', $id]);
        }

        $steps = Template::steps();
        $this->set(compact('anamnesis', 'step', 'number', 'total', 'steps'));

        return null;
    }

    public function view(int $id): void
    {
        $anamnesis = $this->fetchTable('Anamneses')->get($id, contain: ['Clients', 'Users', 'Photos']);
        $summary = Template::summary($anamnesis->answers ?? []);
        $alerts = Template::alerts($anamnesis->answers ?? []);
        $this->set(compact('anamnesis', 'summary', 'alerts'));
    }

    /**
     * Versão para imprimir / salvar em PDF pelo navegador.
     */
    public function print(int $id): void
    {
        $anamnesis = $this->fetchTable('Anamneses')->get($id, contain: ['Clients', 'Users', 'Photos']);
        $summary = Template::summary($anamnesis->answers ?? []);
        $alerts = Template::alerts($anamnesis->answers ?? []);
        $consent = $this->fetchTable('Consents')->find()
            ->where(['Consents.client_id' => $anamnesis->client_id])
            ->orderBy(['Consents.signed_at' => 'DESC'])
            ->first();
        $this->viewBuilder()->setLayout('print');
        $this->set(compact('anamnesis', 'summary', 'alerts', 'consent'));
    }

    public function delete(int $id): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $table = $this->fetchTable('Anamneses');
        $anamnesis = $table->get($id);
        $table->delete($anamnesis);
        $this->Flash->success('Ficha apagada.');

        return $this->redirect(['controller' => 'Clients', 'action' => 'view', $anamnesis->client_id]);
    }
}
