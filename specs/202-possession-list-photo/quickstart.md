# Quickstart: Main photo in the list of possessions

## Automated

```bash
php artisan test --filter=PossessionsViewModelTest
php artisan test
```

Expect the three tests of [plan.md](./plan.md#design) to pass, and the suite green.

## By hand, at https://monica.test/vaults/personal/possessions

Prepare four possessions: one featured with three photos, one featured without photo, one not
featured with two photos whose second was made main, one not featured without photo.

| Check | Expected |
| --- | --- |
| Featured card with photos | The main photo, square, where the type icon was; card height unchanged |
| Row with photos | The photo made main, not the first added |
| Without photo, card and row | The tinted type icon, as before |
| Choose a location in the tree | Same photos for the possessions kept there |
| Click the photo | Opens the possession's page |
| Tab through the list | One stop per possession, on its name; none on the photo |
| Screen reader (VoiceOver) | Each row reads as before, nothing announced for the photo |
| Network panel, list of 20 with photos | Only `/files/{uuid}/256` requests, below the fold loaded on scroll |
| Dark theme, Arabic locale, zoom 200% | Photo at the start of the row, ring visible, nothing overlaps |
| Remove the only photo of a possession | Its icon is back in the list |
