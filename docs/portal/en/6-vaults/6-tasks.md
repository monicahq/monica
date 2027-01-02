---
id: tasks.overview
title: Keep track of what you have to do
description: Keep tasks next to the people and things they are about, through an assistant or the API, and let a reminder create them for you.
slug: tasks
section: vaults
last_updated: 2027-01-01
---

# Keep track of what you have to do

A task is one thing you intend to do: book a table for Monica’s birthday, send Ross his book back, call the vet about Marcel. It lives in a vault, next to the people and things it is about.

:::note
Tasks have no screen yet. You create and complete them through an assistant connected to Monica, or through the [API](/docs/api). The **Vaults** page counts the tasks still to do in each vault, and the reminders about a task appear with your other reminders.
:::

## What a task holds

- **A title**, and a longer description if you want one.
- **A day** it should be done by, or none. It has no time of day.
- **What it is about**: people, profiles, groups, life events, possessions, notes or lists of the same vault. One task can be about several of them.
- **Who does it.** That is you, unless you ask for a task assigned to nobody.
- **Other tasks.** A task can come before another one, or simply be related to it. Monica tells you when a task waits for another, and still lets you complete it.

## Ask an assistant

Once an assistant is connected, as @doc(integrations.overview) shows, tell it what you want in plain words:

- “Add a task to book a table for Monica’s birthday by Friday, about Monica.”
- “What do I have to do this week in my Friends vault?”
- “I booked the table. Mark it as done.”

## Complete, cancel or delete

**Complete** a task once it is done. **Cancel** it when you gave it up and want to keep a trace of it. Either one can be reopened.

:::warning
A deleted task does not go to the trash. It is gone for good, with its reminders. What it was about stays.
:::

## Be reminded of a task

A task can have as many reminders as you want, each on a day of its own. They reach you on your usual channels, as @doc(reminders.how-they-work) explains. Completing or cancelling the task silences them. Reopening it brings back the dates still to come.

## Let a reminder create the task

Some reminders ask you to do something each time they come. Say Chandler’s rent is due on the first of every month: ask an assistant to make the reminder create a task, and each month you find a new one, named after the reminder, due that day and about Chandler.

Only the dates to come create a task, and never two for the same day. Changing or deleting the reminder leaves the tasks already created as they are.

The reminder’s date and its task are closed separately. Completing the task does not answer the date, and @doc(reminders.answer, "answering the date") does not complete the task.

A reminder that reads a field marked sensitive creates tasks that say as much as the field does. An assistant never sees them, and a script sees them only with an API key allowed to read sensitive fields.

## Tasks in an export

When you export your account, its tasks go with it: their state, their history, what they are about, their order and their reminders. Importing the file brings them back, with a few exceptions that the import lists for you:

- The links to possessions, notes and lists are left out, because an export does not carry those yet.
- Somebody else a task was assigned to is left out. What was assigned to you stays yours.
- A reminder set for one day that has already passed is left out.

## Next steps

- @doc(integrations.overview, "Connect an assistant or a script").
- @doc(reminders.create) about a person.
