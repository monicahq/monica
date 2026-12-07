# Quickstart: check the feature by hand

Prerequisites: two administrator accounts, support enabled, a few requests from the seeders, `composer run dev`.

1. Open a request in `/admin/support`, write a reply and press **Save draft**. The composer keeps the
   text and says who saved it and when; the status and the thread are unchanged.
2. Open the queue: the request's row reads “Draft”; its last message line is unchanged.
3. Open the same request as its user, and read it through the user API: no trace of the draft. The
   mailbox (Mailpit) holds nothing new.
4. As the second administrator, change one sentence and save: the draft now names them.
5. Press **Send reply** with “Solved”. The user receives the email signed by the second administrator,
   the request is solved, and the composer is empty.
6. Save another draft, press **Discard**, cancel, then confirm. The draft is gone.
7. With an administrator key, repeat 1, 5 and 6 through `save-support-reply-draft`,
   `send-support-reply-draft` and `discard-support-reply-draft`; the screen follows each step.
8. With a key of somebody who is not an administrator, the three tools are not listed.
9. The composer with the keyboard alone, VoiceOver, dark mode, 375 px wide and 200 % zoom.
