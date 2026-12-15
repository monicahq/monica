---
id: admin.flags
title: Switch flags on and off
description: Learn what a flag is, and switch one on or off for every account or for a single account, from the admin space or from the command line.
slug: flags
section: run-your-own-instance
last_updated: 2026-12-05
---

# Switch flags on and off

A flag keeps a capability that is still being built out of sight until you switch it on. This page explains what flags are, and how to switch one for everybody or for one account.

*For administrators of an instance.*

## What a flag is

Some parts of Monica ship before they are finished. Each of them sits behind a flag, and a flag is off until an administrator switches it on. You can try a capability on your own account first, then give it to everybody once you trust it.

:::note
On a new instance every flag except `mcp-server` is off for every account. The capabilities behind the others are absent for everybody on your instance until you switch them on.
:::

A flag is about readiness and nothing else. It never depends on a plan, and it works the same on a self hosted instance as anywhere else.

Flags are temporary. When a capability is finished, a new version of Monica gives it to everybody and its flag disappears. The list therefore changes from one version to the next, and it can be empty. At the time of writing it holds names such as `groups`, `carddav` and `vcard-export`. Take them as examples only.

## What people see when a flag is off

Somebody whose flag is off sees nothing of the capability: no menu entry, no button, no page. Monica does not show it greyed out.

Switching a flag off deletes nothing. Whatever people made with the capability is kept, and it comes back when the flag is switched on again.

## Open the Feature flags screen

Choose **Admin space** in the top bar, then **Feature flags**, under **Instance** in the sidebar.

The screen lists every flag by its name. Under the name, a line such as “On for 3 of 12 accounts” says how many accounts have it. A badge says **On for every account** or **Off for every account**. If the screen says **No flag is declared**, every capability of your instance is already available to everybody.

## Switch a flag for every account

::::steps
:::step title="Choose the flag"
Next to the flag, choose **Activate for every account**.
:::

:::step title="Read what it does"
A card says what is about to happen. Choose **Activate it**.
:::

:::step title="Confirm it is you"
Give your password, use a passkey if you have one, or choose **Send me a link to confirm**. You are not asked again for a little while.
:::
::::

The capability appears for every account from the next page each person opens. Accounts created later have it too.

To take it back, choose **Deactivate for every account**, then **Deactivate it**.

:::warning
Deactivating a flag for every account removes the capability for everybody at once, from the next page they open. Their data is kept, but they cannot reach it until the flag is on again.
:::

## Switch a flag for one account

Say Rachel Green asked to try a capability before everybody else.

Open **Accounts** in the sidebar and choose her account (see @doc(admin.accounts)). In the **Feature flags** section, each flag shows **On** or **Off** for this account. Choose **Switch on** or **Switch off**. The change is immediate, and this one asks for no password.

The link **Flags for every account** in that section takes you back to the main screen.

## The latest switch wins

A flag switched for one account applies to that account alone, until somebody switches the flag for every account. Switching for every account replaces every choice made for a single account, in either direction.

For example, you switch `groups` on for Rachel, then off for every account. Rachel loses it too. Switch it on for her again and she alone has it.

## From the command line

Two commands do the same from a terminal on the server. They ask for no password.

`monica:list-flags` shows every flag, whether it is on for every account, and how many accounts have it:

```
$ php artisan monica:list-flags
groups: off for every account, on for 1 of 12 accounts
mcp-server: on for every account, on for 12 of 12 accounts
Flags declared: 2.
```

A real instance lists more flags than this shortened example. With no flag at all, the command answers `No flag is declared.`

`monica:switch-flag` takes the name of the flag, then `on` or `off`, then exactly one of two options: `--email=` with the address of the person whose account you mean, or `--every-account`.

```
$ php artisan monica:switch-flag groups on --email=rachel.green@fortunata.example
groups is now on for Rachel Green.

$ php artisan monica:switch-flag groups off --every-account
groups is now off for every account.
```

The command refuses a flag that does not exist, an address nobody uses on the instance, a state other than `on` or `off`, and a call with both options or with neither. The address is matched whatever its capital letters.

## The MCP server switch

One flag is different: `mcp-server`. It is not waiting to be finished. It is on from the start and it stays in the list for good. It is your way to withdraw the MCP server, which lets AI assistants reach an account (see @doc(security.assistants)), from one account or from everybody.

When it is off for an account, assistants can no longer reach that account, no new assistant can be connected, and the pages about the MCP server are gone. The assistants already connected are kept, and the person reads on their security settings that the MCP server is unavailable for now.

## What is recorded

Every switch is written in the **Administrator log**, with the name of the flag and, for a single account, the name of the person. A switch made from the command line is written there too.

## Next steps

- @doc(admin.accounts) to open an account and see its flags.
- @doc(admin.configuration) for the settings that are not flags.
- @doc(admin.overview) for the rest of the admin space.
