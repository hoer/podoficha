<?php
declare(strict_types=1);

namespace App\Controller\Anamnese;

use App\Model\Table\AppointmentsTable;
use App\Storage\PrivateStorage;
use App\Tenant\TenantContext;
use Cake\Http\Response;
use Cake\I18n\Date;
use RuntimeException;

/**
 * Atendimentos (evolução do tratamento), com fotos opcionais.
 */
class AppointmentsController extends AppController
{
    public function add(int $clientId): ?Response
    {
        $client = $this->getClient($clientId);
        $table = $this->fetchTable('Appointments');
        $appointment = $table->newEntity(['date' => Date::today()->format('Y-m-d')], ['validate' => false]);
        if ($this->request->is('post')) {
            $data = $this->normalize((array)$this->request->getData());
            $appointment = $table->newEntity($data + ['client_id' => $client->id]);
            $appointment->client_id = $client->id;
            $appointment->user_id = $this->currentUser()?->id;
            if ($table->save($appointment)) {
                $this->savePhotos($client->id, $appointment->id);
                $this->Flash->success('Atendimento registrado!');

                return $this->redirect(['controller' => 'Clients', 'action' => 'view', $client->id, '#' => 'atendimentos']);
            }
            $this->Flash->error('Falta alguma informação. Veja os campos em vermelho.');
        }
        $procedures = AppointmentsTable::PROCEDURES;
        $this->set(compact('client', 'appointment', 'procedures'));

        return null;
    }

    public function edit(int $id): ?Response
    {
        $table = $this->fetchTable('Appointments');
        $appointment = $table->get($id, contain: ['Clients', 'Photos']);
        $client = $appointment->client;
        if ($this->request->is(['post', 'put', 'patch'])) {
            $data = $this->normalize((array)$this->request->getData());
            unset($data['client_id']);
            $appointment = $table->patchEntity($appointment, $data);
            if ($table->save($appointment)) {
                $this->savePhotos($client->id, $appointment->id);
                $this->Flash->success('Atendimento salvo.');

                return $this->redirect(['controller' => 'Clients', 'action' => 'view', $client->id, '#' => 'atendimentos']);
            }
            $this->Flash->error('Falta alguma informação. Veja os campos em vermelho.');
        }
        $procedures = AppointmentsTable::PROCEDURES;
        $this->set(compact('client', 'appointment', 'procedures'));

        return null;
    }

    public function delete(int $id): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $table = $this->fetchTable('Appointments');
        $appointment = $table->get($id);
        $table->delete($appointment);
        $this->Flash->success('Atendimento apagado.');

        return $this->redirect(['controller' => 'Clients', 'action' => 'view', $appointment->client_id, '#' => 'atendimentos']);
    }

    /**
     * Junta os procedimentos marcados + "outro" num texto só.
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function normalize(array $data): array
    {
        $list = array_values(array_intersect(AppointmentsTable::PROCEDURES, (array)($data['procedures'] ?? [])));
        $other = trim((string)($data['procedure_other'] ?? ''));
        if ($other !== '') {
            $list[] = $other;
        }
        if ($list) {
            $data['procedure_name'] = mb_substr(implode('; ', $list), 0, 255);
        }
        unset($data['procedures'], $data['procedure_other'], $data['photos']);

        return $data;
    }

    private function savePhotos(int $clientId, int $appointmentId): void
    {
        $files = $this->request->getUploadedFiles()['photos'] ?? [];
        $files = is_array($files) ? $files : [$files];
        $photos = $this->fetchTable('Photos');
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
            $photo = $photos->newEntity(['client_id' => $clientId, 'appointment_id' => $appointmentId]);
            $photo->filename = $stored['filename'];
            $photo->mime = $stored['mime'];
            $photo->size = $stored['size'];
            $photos->saveOrFail($photo);
        }
    }
}
