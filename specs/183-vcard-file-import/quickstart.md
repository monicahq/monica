# Quickstart: Import a vCard file

Run with `composer run dev` and the queue worker it starts. Fixture files are in `tests/Fixtures/Imports`.

1. Open Settings, Export and import. The upload card names a vCard file among what it accepts.
2. Upload `vcard-many.vcf`. After the reading, the preview shows the number of contacts and of each kind of value. No "which contact is you" picker.
3. Choose a new vault named Dunder Mifflin and start. When it ends, the vault holds one contact per card, Jim Halpert with two phone numbers and his photo, and the report accounts for every card.
4. Export Jim Halpert as a vCard from his page, then upload that file. The preview says one person of this file is already in Dunder Mifflin and offers to leave out or add again, leave out selected.
5. Do the same with a phone export imported once, changed, and uploaded again: the people of the first import are recognised.
6. Start with leave out: no contact is added and the report lists the card as already in the vault. Repeat with add again: a second Jim Halpert exists, the first is unchanged, and the pair is on the Duplicates screen.
7. Upload `vcard-partly-damaged.vcf`. The preview counts the unreadable cards apart; the report lists each as "Card N" with its name when it has one.
8. Upload `not-a-card.txt`. The import is refused and nothing is written.
9. Cancel an import while it writes: the vault is as it was.
10. Repeat steps 2 to 6 through the API with a key holding the import scope: `POST imports`, `GET imports/{id}`, `PUT imports/{id}` with `add_contacts_already_held`, then the report, which names each left out card and its number.
11. Import a file of 1,000 cards (repeat `vcard-one.vcf` with a new `UID` each time) and time it from choosing the file to the finished import: under 5 minutes (SC-001).
12. Keyboard and screen reader pass on the choice: the two radios are reached with Tab and arrows, and the legend is announced.

Automated: `php artisan test --compact --filter='VCardFile|AccountImport|StartAccountImport'`
