# Quickstart: checking the author's request screen

1. `composer run dev`, sign in as an administrator and as a regular user in two browsers.
2. As the user, open a request. Compare with `UserRequestNoIssue.dc.html`: panel, team line with the
   user's email, steps (With our team current), "Forgot something?" notice.
3. As the administrator, link two issues, send a reply, link a third. As the user, reload: "Tracked on
   GitHub", three references opening GitHub in a new tab, "In progress" badge, third step current,
   two thread lines (2, then 1), "Nothing needed from you." Compare with `UserRequest.dc.html`.
4. Unlink all three: the screen returns to step 2's layout; the thread lines stay.
5. Solve it: every step done, today's solved notice.
6. Repeat 2 to 5 in dark mode, at phone width, with the keyboard alone and VoiceOver.
7. `GET /api/v1/support-requests/{id}` with the user's key matches [contracts/api.md](contracts/api.md).

```bash
php artisan test --compact --filter=SupportRequest
```
