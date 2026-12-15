---
name: address-pull-request-comments
description: Read the comments and reviews on a pull request, analyse each one, fix what needs fixing, then reply to every comment. Use whenever the user asks to read, check, verify or address the comments of a pull request, with a number or a link.
---

# Address pull request comments

Every comment gets analysed, and every comment gets an answer once the analysis and the fix are done. This holds whether the author is a person or a bot, and whether the comment turns out to be a confirmed bug, a misunderstanding or a matter of taste.

## 1. Read everything

```bash
gh pr view <number> --json state,reviewDecision,reviews,comments,statusCheckRollup
gh api repos/monicahq/monica/pulls/<number>/comments
```

The first command gives the conversation, the review summaries and the checks. The second gives the inline comments, each with its `id`, its file and its line. Read both, and note which inline comments already have a reply (`in_reply_to_id`).

## 2. Analyse each comment on its own

Check the claim against the code and, when it can be run, against the behaviour. Do not accept a comment because of who wrote it, and do not dismiss one because it is automated. Put each one in one of three groups:

- **Confirmed.** The problem exists. Fix it.
- **Not confirmed.** The code already does the right thing, or the claim does not hold. Change nothing, and keep the evidence for the reply.
- **A choice.** The comment is a preference or a trade off. Decide it with the rules of this project (`CLAUDE.md`, `.claude/rules`, the skills). Ask the user only when the project does not settle it and the answer changes what you build.

## 3. Fix what is confirmed

Work on the branch of the pull request. Fix the cause, add or update the test the testing rules call for, and run the `definition-of-done` skill before the commit. One commit can carry several fixes. Push it, then read the new commit hash.

## 4. Reply to every comment

Reply in the thread of each inline comment, once the fix is pushed or the analysis is done. Never leave a comment without an answer, even when nothing changed.

```bash
gh api repos/monicahq/monica/pulls/<number>/comments/<id>/replies -f body="<reply>"
```

A comment that is not inline (a review summary, a conversation comment) is answered with `gh pr comment <number> --body "<reply>"`, once for all of them, naming each point.

A reply is short, plain and factual:

- Confirmed and fixed: `Addressed in <short hash>.` then one sentence saying what changed.
- Not confirmed: say what you checked and what you found, so the author can see why nothing changed.
- A choice: say what was decided and the reason in one sentence.

Never mention Claude Code or any AI tool in a reply. Do not resolve a conversation that somebody else opened. Leave that to its author.

## 5. Report

Finish with the three headings of `CLAUDE.md`. Under **Found**, list each comment with its group (confirmed, not confirmed, a choice), what was done and whether the reply was posted. Say what you could not run or confirm.
