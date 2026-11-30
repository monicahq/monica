---
id: 01M8MG7T33HHTCE0FWEK33QWD1
title: Account deletion now works for every account and never stops halfway
type: fix
area: Account settings
published_at: 2026-11-29T20:34:11Z
---
Until now, deleting an account could fail when it held certain data, such as contacts linked to one another or a template chosen as the default of a vault. By then, your subscription was already stopped and your files, API keys and sessions were already removed, so you kept an account that was missing all of them.

Now the deletion works whatever the account holds. If it still cannot be completed, nothing is deleted: your files, API keys and sessions stay as they were, and Monica tells you that you can try again. Your files are removed from the disk only once the account itself is gone.
