<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ContactMessagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_can_submit_a_contact_message(): void
    {
        $response = $this->from(route('vitrine.contact'))->post(route('vitrine.contact.store'), [
            'full_name' => 'Awa Koné',
            'email' => 'AWA@ENTREPRISE.CI',
            'company' => 'Nexora CI',
            'phone' => '+225 07 00 00 00 00',
            'project_types' => ['Site web / Plateforme', 'Application mobile'],
            'budget_range' => '2 M – 5 M FCFA',
            'message' => 'Nous souhaitons créer une plateforme web et mobile pour nos clients.',
        ]);

        $response->assertRedirect(route('vitrine.contact'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('contact_messages', [
            'full_name' => 'Awa Koné',
            'email' => 'awa@entreprise.ci',
            'company' => 'Nexora CI',
            'phone' => '+225 07 00 00 00 00',
            'budget_range' => '2 M – 5 M FCFA',
        ]);

        $saved = ContactMessage::query()->first();
        $this->assertNotNull($saved);
        $this->assertSame(['Site web / Plateforme', 'Application mobile'], $saved->project_types);
        $this->assertNull($saved->read_at);
    }

    public function test_contact_message_requires_valid_fields(): void
    {
        $response = $this->post(route('vitrine.contact.store'), [
            'full_name' => '',
            'email' => 'invalid-email',
            'project_types' => [],
            'message' => 'Hi',
        ]);

        $response->assertSessionHasErrors(['full_name', 'email', 'project_types', 'message']);
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_guests_cannot_access_dashboard_messages(): void
    {
        $message = ContactMessage::query()->create([
            'full_name' => 'Jean Kouassi',
            'email' => 'jean@example.com',
            'project_types' => ['Consulting IT & Audit'],
            'message' => 'Besoin d’un audit technique complet.',
        ]);

        $this->get(route('messages.index'))->assertRedirect(route('login'));
        $this->patch(route('messages.read', $message))->assertRedirect(route('login'));
        $this->delete(route('messages.destroy', $message))->assertRedirect(route('login'));
    }

    public function test_authenticated_admin_can_view_mark_as_read_and_delete_messages(): void
    {
        $user = User::factory()->create();

        $message = ContactMessage::query()->create([
            'full_name' => 'Jean Kouassi',
            'email' => 'jean@example.com',
            'company' => 'Kouassi Group',
            'phone' => '+225 01 02 03 04 05',
            'project_types' => ['Application métier / SaaS'],
            'budget_range' => 'Plus de 5 M FCFA',
            'message' => 'Nous voulons un ERP sur mesure.',
        ]);

        $this->actingAs($user)
            ->get(route('messages.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Messages/Index')
                ->where('unreadMessagesCount', 1)
                ->where('messages.per_page', 10)
                ->has('messages.data', 1)
                ->where('messages.data.0.full_name', 'Jean Kouassi')
                ->where('messages.data.0.is_read', false));

        $this->actingAs($user)
            ->patch(route('messages.read', $message))
            ->assertRedirect();

        $this->assertNotNull($message->fresh()->read_at);

        $this->actingAs($user)
            ->delete(route('messages.destroy', $message))
            ->assertRedirect();

        $this->assertDatabaseMissing('contact_messages', [
            'id' => $message->id,
        ]);
    }
}

