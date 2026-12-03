# Quickstart: check the feature by hand

Prerequisites: an administrator account, support enabled, a few requests from the seeders, `composer run dev`.

1. Open `/admin/support`. Compare with artboard `Main.dc.html`: title, tabs with counts, filters with
   **GitHub** in place of **User**, the Request, From and Opened columns, paging.
2. Open a request. Compare with `Detail.dc.html`: breadcrumb, header and **Move**, thread, composer,
   then the links panel, the person and the history on the side.
3. Link `monicahq/erica#1287`, then `https://github.com/monicahq/monica/pull/8070`. Both are listed
   and open GitHub in a new tab; the history has two “Linked” lines with your name.
4. Link `MonicaHQ/Erica#1287` and `#12`: each is refused under the field, which keeps what you typed.
5. Remove one link, cancel, then confirm. It leaves the panel; the history reads “Unlinked”.
6. Back on the list, filter **Linked to an issue** and **Not linked yet**: the counts and rows follow.
7. Repeat 3 and 5 with an administrator key through `link-support-issue` and `unlink-support-issue`.
8. Open the same request as its user: no link and no link history anywhere.
9. Both screens with the keyboard alone, VoiceOver, dark mode, 375 px wide and 200 % zoom.
