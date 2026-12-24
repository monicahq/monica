---
name: speckit-companion-project
description: 'Draft .specify/memory/project.md from the code and README: mission,
  audience, non-goals, stack and current focus, without overwriting an existing file'
compatibility: Requires spec-kit project structure with .specify/ directory
metadata:
  author: alfredoperez
  source: extension:companion
  version: 0.31.0
user-invocable: true
disable-model-invocation: false
---

# Companion Project Skill

# Draft the project file

Write a first draft of `.specify/memory/project.md` for an existing repo. The file says what the project is, so the specify step can read it before it drafts a spec.

## Execution

1. Check `.specify/memory/project.md`. If it exists, even empty, say `.specify/memory/project.md already exists; left unchanged.` and stop. Never overwrite it, and change nothing else.

2. Read the README if there is one, then the manifest files and the top-level source folders. With no README, draft from the code alone.

3. Write `.specify/memory/project.md` with these five sections, in this order, and no others:
   - `## Mission`: what the project is for, in one or two sentences.
   - `## Who it is for`: the people who use it.
   - `## Non-goals`: what it deliberately does not do.
   - `## Stack`: the languages, frameworks and tools, as a short list.
   - `## Current focus`: what the work is about right now.

4. Keep the whole file to at most 60 lines. Write only what the code or README supports. Where you cannot tell, leave one short line that says so, so the person can fill it in.

## Output

```text
Drafted .specify/memory/project.md (<n> lines).
Edit it to match your project. The optional specify node "project-context" (pick it in the Workflow Builder) reads it before drafting.
```
