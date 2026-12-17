# Flags

A flag hides a capability still being built, account by account, until its release. Laravel Pennant stores the answers (`specs/068-laravel-pennant-feature-flags`).

## Declaring

One class per flag in `app/Features`, named with `#[Name('kebab-case')]` so the stored name survives a rename. `AppServiceProvider::configureFlags()` discovers the folder. The resolver takes the account and reads the answer stored for everybody:

```php
#[Name('shared-albums')]
class SharedAlbums
{
    public function resolve(Account $account): bool
    {
        return Feature::for(null)->active(self::class);
    }
}
```

A resolver never reads the plan, a subscription or `config('monica.self_hosted')`: a flag says when a capability is ready, never who deserves it.

## Asking

- Through the account, never the default scope (`Feature::active()` asks nobody in a job, a command or CardDAV): `$account->features()->active('shared-albums')`.
- A route group: the `flag:shared-albums` middleware, which answers not found. A public page shows what every account sees.
- A view model or component: `FlagState::isOn('shared-albums', $account)`.

## When it is off

The control is absent, not disabled. An account holding data under the withdrawn capability (a phone number for text messages, a connected assistant, an uploaded file) is told once, where the capability lived, that its data is kept. Nobody else is told anything.

## Release

The pull request releasing a capability to everybody deletes the class and every check of it, and its deployment notes run `php artisan pennant:purge --except-registered`.

The one exception is a permanent switch, `mcp-server`: it ships on and never dies. Its resolver takes `?Account` and returns `true` for `null`. A new permanent switch is the requester's decision, never a default.

## Tests

`tests/TestCase.php` turns on the flags that ship off; a new one is added there in the same change. A test of a gate switches its flag off for its account and calls `Feature::flushCache()`. A test of what ships calls `Feature::discover()` first.

## Switching

`monica:switch-flag {flag} {on|off} --email=...|--every-account`, or the admin Flags screen, both through the same four actions and both written in the administrator log. The latest switch wins: switching for every account replaces what was chosen for one.
