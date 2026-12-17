# Quickstart: Show a contact's Gravatar when they have no photo

## Automated

```bash
php artisan test --filter='Gravatar|Preference|ContactAvatar|ContactController|Mcp'
php artisan monica:localize --check
```

## By hand

Use an address known to have a Gravatar (yours, or one registered on gravatar.com) and one that has none.

1. Open `/settings/account/preferences`. Below Links, the Gravatar switch is off. Open its help bubble
   and follow the link: the Gravatar section of the Preferences guide opens.
2. Give Jim the address with a Gravatar, Dwight the one without, and upload a photo for Michael.
3. With the switch off, the contact list shows initials for Jim and Dwight. The server log shows no
   request to gravatar.com.
4. Turn the switch on. Jim shows his Gravatar in the list, on his page, in search and in the dashboard;
   Dwight keeps his initials with no broken image; Michael keeps his photo.
5. In the browser's network panel, the picture comes from the Monica host, never from gravatar.com.
6. Reload: no second request reaches gravatar.com (the cache answers).
7. Through the API, `PUT /api/v1/me/preferences` with `{"uses_gravatar": false}` turns it off and
   leaves the language unchanged; the switch on the screen follows.
8. Through MCP, `UpdateMyPreferences` with `uses_gravatar: true` returns the same body as the API, and
   `GetMe` shows the value.
9. Share Jim through a share link and open it signed out: initials only.
10. Through the API, `GET /api/v1/vaults/{vault}/contacts/{contact}/avatar` answers an image for Michael (photo),
    Jim (Gravatar) and Dwight (an SVG of his initials), each with its `X-Avatar-Source`. `GET` on each contact gives
    an `avatar_url` that opens that image; `avatar` stays null for Jim and Dwight.
