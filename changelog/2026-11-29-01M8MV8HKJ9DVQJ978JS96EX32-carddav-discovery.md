---
id: 01M8MV8HKJ9DVQJ978JS96EX32
title: Your phone and computer now find Monica from its address alone
type: fix
area: CardDAV
published_at: 2026-11-29T23:46:50Z
---
Until now, adding Monica as a contacts or calendar account on an iPhone, a Mac or with DAVx5 failed when you typed only the address of your instance. You had to type the full address ending in /dav instead. On a self hosted instance behind a proxy that handles HTTPS, an iPhone also showed an SSL error and refused to add the account.

Now the address alone is enough, and the account is added over HTTPS.
