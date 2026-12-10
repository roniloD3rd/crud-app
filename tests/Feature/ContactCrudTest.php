<?php

namespace Tests\Feature;

use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_contacts_can_be_created_viewed_updated_and_deleted(): void
    {
        $this->get('/')
            ->assertRedirect(route('contacts.index'));

        $this->post(route('contacts.store'), [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
            'phone' => '555-0100',
        ])->assertRedirect(route('contacts.index'));

        $contact = Contact::where('email', 'ada@example.com')->firstOrFail();

        $this->get(route('contacts.index'))
            ->assertOk()
            ->assertSee('Ada Lovelace');

        $this->get(route('contacts.show', $contact))
            ->assertOk()
            ->assertSee('555-0100');

        $this->put(route('contacts.update', $contact), [
            'name' => 'Ada Byron',
            'email' => 'ada@example.com',
            'phone' => '',
        ])->assertRedirect(route('contacts.show', $contact));

        $this->assertDatabaseHas('contacts', [
            'id' => $contact->id,
            'name' => 'Ada Byron',
            'phone' => null,
        ]);

        $this->delete(route('contacts.destroy', $contact))
            ->assertRedirect(route('contacts.index'));

        $this->assertDatabaseMissing('contacts', ['id' => $contact->id]);
    }

    public function test_contact_email_must_be_valid_and_unique(): void
    {
        Contact::create([
            'name' => 'Existing Contact',
            'email' => 'existing@example.com',
        ]);

        $this->from(route('contacts.create'))
            ->post(route('contacts.store'), [
                'name' => 'Another Contact',
                'email' => 'existing@example.com',
            ])
            ->assertRedirect(route('contacts.create'))
            ->assertSessionHasErrors('email');

        $this->from(route('contacts.create'))
            ->post(route('contacts.store'), [
                'name' => 'Another Contact',
                'email' => 'not-an-email',
            ])
            ->assertRedirect(route('contacts.create'))
            ->assertSessionHasErrors('email');
    }

    public function test_contacts_can_be_searched_by_name_or_email(): void
    {
        Contact::create(['name' => 'Ada Lovelace', 'email' => 'ada@example.com']);
        Contact::create(['name' => 'Grace Hopper', 'email' => 'grace@example.com']);

        $this->get(route('contacts.index', ['search' => 'ada@example.com']))
            ->assertOk()
            ->assertSee('Ada Lovelace')
            ->assertDontSee('Grace Hopper');
    }
}
