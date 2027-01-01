# Quickstart: checking the polish pass

Run `bun run build`, then serve the example account (`php artisan migrate:fresh --seed` on a disposable database). Use the
six screens of FR-002 in both themes, at 1280 and 390 px, then once in Arabic.

| Check | How | Expected |
| --- | --- | --- |
| SC-003, guard | Delay every POST by 1.5 s, fill in a new contact, press "Create the contact" five times | One request, one contact |
| Refused save | Same, without a name | One request, the error shows, the button works |
| Back button | Save, then go back | The form can be sent again |
| Alpine Ajax form | Same delay, star a contact and save a preference | One request, the same working state, cleared after |
| Several buttons | Use a form with two submit buttons | The pressed one decides, and only it shows the working state |
| No flash | Save without the delay | No spinner |
| Width | Measure the button before and during the save | Same width |
| SC-001, SC-002 | Hold each component of the plan's table with a mouse, then tap it | The state shows at once, nothing around it moves |
| SC-004 | Turn reduced motion on, count elements whose computed transition is not zero | None |
| Confirmation | Rest the pointer on it for 10 s, then leave; repeat with the keyboard | It stays, then leaves |
| Menus | Open and close each menu of the table | Same fade, focus returns to the trigger |
| Theme | Change the theme | Everything changes at once |
| SC-005 | Compare the screens at rest with captures taken on `main` | Only the three listed corrections differ |
| SC-006 | Record five interactions on `main` and on the branch | A maintainer prefers each new version |

Then run the [definition of done](../../.claude/skills/definition-of-done/SKILL.md).
