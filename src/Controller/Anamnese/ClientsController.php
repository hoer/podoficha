<?php
declare(strict_types=1);

namespace App\Controller\Anamnese;

use App\Anamnesis\Template;
use Cake\Http\Response;

/**
 * Clientes da podóloga.
 */
class ClientsController extends AppController
{
    public function index(): ?Response
    {
        $q = trim((string)$this->request->getQuery('q'));
        $query = $this->fetchTable('Clients')->find('search', q: $q)->orderBy(['Clients.name' => 'ASC']);
        $clients = $this->paginate($query, ['limit' => 30]);
        $this->set(compact('clients', 'q'));

        return null;
    }

    public function view(int $id): void
    {
        $client = $this->fetchTable('Clients')->get($id, contain: [
            'Anamneses' => ['sort' => ['Anamneses.created' => 'DESC']],
            'Appointments' => ['sort' => ['Appointments.date' => 'DESC', 'Appointments.id' => 'DESC'], 'Photos'],
            'Photos' => ['sort' => ['Photos.created' => 'DESC']],
            'Consents' => ['sort' => ['Consents.signed_at' => 'DESC']],
        ]);
        $latest = null;
        foreach ($client->anamneses as $a) {
            $latest = $a;
            break;
        }
        $alerts = $latest ? Template::alerts($latest->answers ?? []) : [];
        $this->set(compact('client', 'latest', 'alerts'));
    }

    public function add(): ?Response
    {
        $table = $this->fetchTable('Clients');
        $client = $table->newEmptyEntity();
        if ($this->request->is('post')) {
            $client = $table->patchEntity($client, $this->request->getData());
            if ($table->save($client)) {
                $this->Flash->success('Cliente cadastrado!');

                return $this->redirect(['action' => 'view', $client->id]);
            }
            $this->Flash->error('Falta alguma informação. Veja os campos em vermelho.');
        }
        $this->set(compact('client'));

        return null;
    }

    public function edit(int $id): ?Response
    {
        $table = $this->fetchTable('Clients');
        $client = $table->get($id);
        if ($this->request->is(['post', 'put', 'patch'])) {
            $client = $table->patchEntity($client, $this->request->getData());
            if ($table->save($client)) {
                $this->Flash->success('Dados do cliente salvos.');

                return $this->redirect(['action' => 'view', $client->id]);
            }
            $this->Flash->error('Falta alguma informação. Veja os campos em vermelho.');
        }
        $this->set(compact('client'));

        return null;
    }

    public function delete(int $id): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $table = $this->fetchTable('Clients');
        $client = $table->get($id);
        if ($table->delete($client)) {
            $this->Flash->success('Cliente apagado.');
        } else {
            $this->Flash->error('Não foi possível apagar o cliente.');
        }

        return $this->redirect('/anamnese');
    }
}
