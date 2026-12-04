---
id: hosting.monitoring
title: Monitor your instance with Sentry
description: Connect your own Monica to Sentry to see its errors, count what it does and find where a slow page spends its time.
slug: monitoring
section: reference
last_updated: 2026-12-04
---

# Monitor your instance with Sentry

This page is for whoever runs their own Monica. If you use Monica on monicahq.com, there is nothing for you to set up here.

[Sentry](https://sentry.io) is a monitoring service. Once your Monica knows the address of a Sentry project, it sends three kinds of information there:

- **Errors**, each with what led to it, so you hear about a problem before the people using your instance tell you.
- **Measurements**, counts of what the instance does: how many people signed in this week, how many emails left, how often an assistant called a tool.
- **Profiles**, which show where a slow page or a slow background job spends its time, function by function.

You need none of this to run Monica. Use it when you want to know your instance is healthy without reading its logs, or when something is slow and you want to know why.

## Connect your instance

Create a project in Sentry, of the Laravel kind, and copy the address Sentry gives it (it starts with `https://` and ends with a number). Then set it in the configuration of your instance:

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

From then on, errors and measurements reach Sentry. Leave the address empty and nothing leaves your instance at all.

## The settings

| Setting | What it does | Default |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | The address of your Sentry project. Nothing is sent while it is empty. | Empty |
| `SENTRY_ENABLE_METRICS` | Sends the measurements below. Set it to `false` to keep errors and stop the counts. | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | The share of requests and jobs Sentry follows from start to end, from `0` to `1`. | Off |
| `SENTRY_PROFILES_SAMPLE_RATE` | The share of those followed requests and jobs that are also profiled, from `0` to `1`. | Off |

`0.1` means one in ten. `1` means all of them, which is right while you try it out and costly on a busy instance.

## What is measured

Each measurement is a count. Sentry shows how many times it happened over the period you choose, and lets you split the count by its attributes.

| Measurement | Counted when | Attributes |
| --- | --- | --- |
| `account.created` | Somebody creates an account | `method`: `password`, `passkey` or `provider` |
| `account.deleted` | An account is deleted | `requested_by`: `owner` or `administrator` |
| `sign_in` | A person signs in, or is refused | `method`: `password`, `email_link`, `passkey` or `provider`. `outcome`: `accepted` or `refused` |
| `email.sent` | An email leaves | `type`: the kind of email, such as `login_failed` or `new_login`, or `other` for an email Monica does not keep in the account’s journal |
| `mcp.tool_called` | An assistant connected over MCP calls a tool | `tool`: the name of the tool, or `unknown`. `outcome`: `succeeded`, `refused`, `invalid_parameters` or `error` |
| `data.transferred` | An account export, an account import or a vCard export finishes | `kind`: `account_export`, `account_import` or `vcard_export`. `outcome`: `succeeded`, `failed` or `refused` |

A few details make the counts easier to read:

- A sign-in with two factor authentication counts once, when the second step ends.
- An app or an assistant using its key or its connection is not a sign-in, so it is not counted.
- Exporting a group as vCards counts one for each card in the file.
- Something that was undone before it finished, because of an error, is not counted as done.

Requests, database queries and jobs are not measured here: their durations already reach Sentry once you set a tracing share.

## Find where a slow page spends its time

Profiling needs two things.

First, tracing has to be on, because Monica only profiles a request or a job that Sentry is already following. Set both shares:

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

With these values, Sentry follows one request in ten, and profiles every one it follows. A profiling share without a tracing share profiles nothing.

Second, PHP needs the Excimer extension, which records what the code is doing while it runs. The Docker image of Monica already includes it. If you install Monica on your own server, install it with `pecl install excimer` and enable it, then restart PHP. Without it, every page still works, and Sentry simply receives no profile.

In Sentry, open a slow request under **Traces**. Its profile is attached, and shows which functions took the time.

:::note
The health check at `/up` is never followed or profiled, so a monitoring service checking it every minute does not fill your Sentry project.
:::

## What leaves your instance

Monica never sends the content of an address book to Sentry. A measurement carries only the values listed above, all chosen from a fixed list: never an account, a person, a vault, an email address, or anything somebody wrote. Monica also keeps Sentry’s collection of personal information, such as addresses of the people making requests, switched off.

An error report does include the place in the code where it happened, and a profile includes the names of the functions that ran.

## Next steps

- Check the numbers Monica works with in @doc(reference.limits).
- See which emails your instance sends in @doc(reference.emails).
