# Quickstart: Validate Monica Web Clipper V1

## Prepare

- Bun, Chrome 148 or later, Firefox 142 or later.
- A Monica with M-1, local or hosted, and an account with two vaults. One contact, Pam Beesly, holds an email, a phone and a job title.
- Use your own Facebook profile or a test account. Never put a real person's data in a fixture or a screenshot.

```sh
bun install
bun run format:check && bun run lint && bun run typecheck && bun run test:coverage
bun run build:chrome && scripts/check-manifest.sh dist/chrome/manifest.json
bun run build:firefox && scripts/check-manifest.sh dist/firefox/manifest.json && bun run lint:firefox
```

Load `dist/chrome` from `chrome://extensions` and `dist/firefox` from `about:debugging`.

## Check, in both browsers

| # | Do | Expect |
| --- | --- | --- |
| 1 | Connect, refusing the browser permission, then the consent, then allowing both | Two distinct messages, then the list of vaults. "Connected apps" in Monica shows the extension |
| 2 | Select an email and a sentence on a profile, "Save to Monica", create | One contact, with the email, the confirmed link and the sentence as a note |
| 3 | Select the same lines in both browsers | The same proposals |
| 4 | Propose a second email and another job title for Pam, accept the email only | Two emails, the job title unchanged, the phone and its label unchanged |
| 5 | Open the comparison for Pam, change her email in Monica, confirm | Nothing is overwritten and the comparison comes back |
| 6 | Cut the network after the creation, retry | One contact, one note |
| 7 | Use the menu on another site, a group and a form field | Nothing captured, and a message |
| 8 | End the connection from Monica, then save | Asked to sign in again. The draft is still there after |
| 9 | Disconnect | No entry left in "Connected apps", no data in the extension's storage, no access to the site |
| 10 | Repeat 1, 2 and 4 with the keyboard only, then a screen reader, then at 200% zoom | Everything is reachable, announced and readable |
| 11 | Watch the network panel of the extension during 2 | The instance is the only destination |
