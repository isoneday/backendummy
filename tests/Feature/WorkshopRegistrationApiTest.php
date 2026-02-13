<?php

namespace Tests\Feature;

use App\Models\WorkshopRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkshopRegistrationApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_update_and_delete_registration(): void
    {
        $createPayload = [
            'full_name' => 'Budi Santoso',
            'email' => 'budi.santoso@example.com',
            'phone' => '08123456789',
            'institution' => 'UMMY',
            'experience_level' => 'beginner',
            'selected_topics' => ['Flutter Layout & Widget', 'Secure API Integration'],
            'notes' => 'Siap belajar Flutter.',
            'agreed_to_terms' => true,
        ];

        $createResponse = $this->postJson('/api/workshop/registrations', $createPayload);

        $createResponse
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.email', 'budi.santoso@example.com');

        $registrationId = (int) $createResponse->json('data.id');

        $updatePayload = [
            'full_name' => 'Budi Santoso Updated',
            'email' => 'budi.santoso@example.com',
            'phone' => '08999888777',
            'institution' => 'UMMY Lab',
            'experience_level' => 'intermediate',
            'selected_topics' => ['State Management', 'Authentication & Authorization'],
            'notes' => 'Update data peserta.',
            'agreed_to_terms' => true,
        ];

        $this->putJson('/api/workshop/registrations/'.$registrationId, $updatePayload)
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.full_name', 'Budi Santoso Updated')
            ->assertJsonPath('data.experience_level', 'intermediate');

        $this->assertDatabaseHas('workshop_registrations', [
            'id' => $registrationId,
            'full_name' => 'Budi Santoso Updated',
            'institution' => 'UMMY Lab',
        ]);

        $this->deleteJson('/api/workshop/registrations/'.$registrationId)
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('workshop_registrations', [
            'id' => $registrationId,
        ]);
    }

    public function test_update_validation_prevents_duplicate_email(): void
    {
        $first = WorkshopRegistration::query()->create([
            'full_name' => 'Peserta Pertama',
            'email' => 'first@example.com',
            'phone' => '080000001',
            'institution' => 'Instansi A',
            'experience_level' => 'beginner',
            'selected_topics' => ['Flutter Layout & Widget'],
            'notes' => null,
            'agreed_to_terms' => true,
        ]);

        $second = WorkshopRegistration::query()->create([
            'full_name' => 'Peserta Kedua',
            'email' => 'second@example.com',
            'phone' => '080000002',
            'institution' => 'Instansi B',
            'experience_level' => 'intermediate',
            'selected_topics' => ['Secure API Integration'],
            'notes' => null,
            'agreed_to_terms' => true,
        ]);

        $this->putJson('/api/workshop/registrations/'.$second->id, [
            'full_name' => $second->full_name,
            'email' => $first->email,
            'phone' => $second->phone,
            'institution' => $second->institution,
            'experience_level' => $second->experience_level,
            'selected_topics' => $second->selected_topics,
            'notes' => $second->notes,
            'agreed_to_terms' => true,
        ])->assertUnprocessable()
            ->assertJsonPath('message', 'The email has already been taken.');
    }
}
