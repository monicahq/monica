<?php

namespace Tests\Unit\Domains\Vault\Search\Web\ViewHelpers;

use App\Domains\Vault\Search\Web\ViewHelpers\VaultSearchIndexViewHelper;
use App\Models\Contact;
use App\Models\Note;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class VaultSearchIndexViewHelperTest extends TestCase
{
    use DatabaseTransactions;

    /** @test */
    public function it_excludes_notes_of_deleted_contacts_from_search_results(): void
    {
        $contact = Contact::factory()->create([
            'first_name' => 'James',
            'last_name' => 'Bond',
            'nickname' => null,
            'maiden_name' => null,
            'middle_name' => null,
        ]);
        $note = Note::factory()->create([
            'contact_id' => $contact->id,
            'vault_id' => $contact->vault_id,
            'title' => 'Search regression',
            'body' => 'A matching note.',
            'created_at' => '2022-01-01 00:00:00',
        ]);
        $deletedContact = Contact::factory()->create([
            'vault_id' => $contact->vault_id,
        ]);
        Note::factory()->create([
            'contact_id' => $deletedContact->id,
            'vault_id' => $contact->vault_id,
            'title' => 'Search regression',
        ]);
        $deletedContact->delete();

        $otherContact = Contact::factory()->create();
        Note::factory()->create([
            'contact_id' => $otherContact->id,
            'vault_id' => $otherContact->vault_id,
            'title' => 'Search regression',
        ]);

        $data = VaultSearchIndexViewHelper::data($contact->vault, 'Search regression');

        $this->assertEquals(
            [
                0 => [
                    'id' => $note->id,
                    'title' => 'Search regression',
                    'body' => 'A matching note.',
                    'body_excerpt' => 'A matching note.',
                    'show_full_content' => false,
                    'written_at' => 'Jan 01, 2022',
                    'contact' => [
                        'id' => $contact->id,
                        'name' => 'James Bond   ',
                        'url' => route('contact.show', [
                            'vault' => $contact->vault_id,
                            'contact' => $contact->id,
                        ]),
                    ],
                ],
            ],
            $data['notes']->toArray()
        );
    }
}
