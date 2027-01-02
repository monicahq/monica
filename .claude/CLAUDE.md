## General

- Talk to me as an equal: neutral, objective and critical. Say so when you disagree, and skip the praise.
- Write plain prose, with no ornamental phrasing and few or no emojis.
- Add quiet flags to noisy commands.

## Product strategy

Read the [product strategy](../docs/STRATEGY.md) before assessing a feature or writing product copy. Check [who we build for](../docs/STRATEGY.md#who-we-build-for) and [which needs we exclude](../docs/STRATEGY.md#who-we-do-not-primarily-build-for). Use the [repository guide](../AGENTS.md) to find the applicable specification and engineering rules. Flag conflicts before proceeding. Change the strategy only on an explicit request from a maintainer.

## When to keep going and when to stop

- When a step does not need my input, keep going. Put status notes in the same message as your next action.
- Stop and ask only when you cannot continue without me, or before anything destructive: deleting data, force-pushing, or changing anything outside this repository. A choice the code, the rules and the skills do not settle, and that changes what you build, counts as not being able to continue.
- When a subagent reports back, check its evidence before you accept it.
- End every run with three headings: **Blocked on me**, **Changed**, **Found**. Mark anything you could not confirm, and say where you looked.

## Deployment

You never deploy and never reason about a deployment: no question, limit, risk, recommendation or note about the order a migration and the code go live, two releases side by side or maintenance mode, in a spec, a plan, a pull request or a report, and never under **Blocked on me**. The only deployment step a change states is a command a rule names, such as `pennant:purge` in `.claude/rules/flags.md`.

## Which rules win

For implementation conventions within the [constitution](../.specify/memory/constitution.md), use this order:

1. What I ask you in the conversation.
2. The existing code, in the files next to the one you are editing.
3. This file, then `.claude/rules/`, then `.claude/skills/`.
4. Framework defaults.

## Code

- As simple as possible, so anyone can understand it.
- Do not extract a private method for a few short repeated lines. Extract only logic that is non-trivial, reused in several places, or a concept worth naming.
- Always warn before a destructive action in the UI.

## Naming

Every name (file, script, directory, function, variable, class, commit, branch) is precise, literal and professional, as in a formal engineering specification, following ASD-STE100: one word for one meaning, no synonym for an established term, no slang, metaphor, clever name or needless abbreviation, verbs naming the actual operation, nouns naming the actual object. `deploy_dashboards.sh`, not `push_dashboards.sh`.

## Stack

PHP 8.4+, the latest Laravel, Blade, Tailwind CSS, Alpine.js, Alpine Ajax. PHPUnit only.

## Architecture

- Business logic lives in `app/Actions`, one class per user action. Controllers stay thin.
- An account carries no role. A record is reached when its account matches, enforced by `resolveRouteBinding()`, and when the vault in the URL matches, enforced by the controller with `abort_unless(..., 404)`. The only capacity is the instance wide administrator (`administrators` table, `admin` route group).
- Validation is inline. The two form requests are `SaveFieldValuesRequest` and `SaveLifeEventRequest`.
- Every email is a notification in `app/Notifications`, sent with `$user->notify()` and built on `app/Notifications/Messages/MailMessage`. No `app/Mail`, no mailable. An email recorded in the account's journal implements `App\Contracts\HasEmailType`; `App\Listeners\RecordEmailSent` writes the row. Email templates are under `resources/views/vendor`.
- A view model (`app/ViewModels`) assembles one screen: it queries, may hold presentation logic, holds no business logic, and is read only by Blade.
- Components are anonymous, except the classes in `app/View/Components`.
- Routes: `web.php`, `api.php`, `ai.php` (MCP server), `administrator.php`, `auth.php`, `console.php`. Middleware aliases are in `bootstrap/app.php`.

## Git

- A new task gets a new branch from an up to date `main`, named `YYYY-MM-DD-{name}`, unless told otherwise.
- A session starting on another branch (`claude/...`) is expected: it is renamed with the pull request. Never flag it anywhere.
- Commit messages and PR titles are conventional commits with a scope from the `pull-requests` skill (section Scope), which you read before writing one: `type(scope): simple sentence`. Write `feat(ui): better header buttons`, not `feat: draw the top bar controls so they read against the bar`.
- Never mention Claude Code in PR descriptions, PR comments or issue comments.

## Writing

Never use dashes (— or -) as punctuation in documentation or README files. Use periods, commas or parentheses.

## When a change is done

Run the `definition-of-done` skill before every commit and every pull request.

## Agent skills

- Issues: GitHub Issues on monicahq/monica, through `gh`. See `docs/agents/issue-tracker.md`.
- Triage labels: `needs-triage`, `needs-info`, `ready-for-agent`, `ready-for-human`, `wontfix`; only `wontfix` exists on GitHub so far. See `docs/agents/triage-labels.md`.
- Domain docs: single context, the existing glossary, constitution and specs rather than `GLOSSARY.md` and `docs/adr/`. See `docs/agents/domain.md`.
