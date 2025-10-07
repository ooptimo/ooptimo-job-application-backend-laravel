<?php

namespace Tests\Feature;

use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Comprueba que se pueda crear un contacto correctamente.
     */
    public function test_create_contact()
    {
        $payload = [
            'name' => 'David Rodriguez',
            'email' => 'david@rodriguez.com',
            'phone' => '610180280',
        ];

        $response = $this->postJson('/api/contacts', $payload);

        $response->assertStatus(201)
            ->assertJsonFragment([
                'name'  => 'David Rodriguez',
                'email' => 'david@rodriguez.com',
            ]);

        $this->assertDatabaseHas('contacts', [
            'email' => 'david@rodriguez.com',
        ]);
    }

    /**
     * No debería permitir un email inválido.
     */
    public function test_rejects_invalid_email()
    {
        $response = $this->postJson('/api/contacts', [
            'name' => 'Fake User',
            'email' => 'invalid-email',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    /**
     * No debería permitir emails duplicados.
     */
    public function test_rejects_duplicate_email()
    {
        Contact::factory()->create(['email' => 'david@rodriguez.com']);

        $response = $this->postJson('/api/contacts', [
            'name' => 'David Clone',
            'email' => 'david@rodriguez.com',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }
}
