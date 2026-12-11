---
id: contacts.smart-lists
title: Smart lists
description: Describe who belongs in a list, such as friends you have not seen in three months, and let Monica keep it up to date as your contacts change.
slug: smart-lists
section: people
last_updated: 2026-12-10
---

# Smart lists

A smart list gathers people for you. Instead of adding people one by one, you describe who belongs, and Monica keeps the list up to date on its own.

Say you want to call your favourite friends more often. You create a list called **Friends to call** with two conditions: the person is a favourite, and you have not been in touch for more than three months. Today it shows Rachel Green and Joey Tribbiani. Next week you have lunch with Joey and record it, and Joey leaves the list without you touching it.

Use a smart list when membership follows from what you already record: birthdays, how long since you last saw somebody, the groups people belong to, their relationships. Use a @doc(contacts.list, "filter of the people list") for a one-off search, and a group when you decide by hand who belongs.

Smart lists live in each vault. They appear in the vault’s sidebar under **Smart lists**, each with the number of people it gathers right now.

## Create a smart list

::::steps
:::step title="Open a new list"
In the vault’s sidebar, choose **New smart list**. A vault with no list yet also offers suggestions to start from, such as **Upcoming birthdays** or **People to reconnect with**.
:::

:::step title="Name it"
Under **Details**, give the list a name, and optionally a description, an icon and a colour.
:::

:::step title="Choose which contacts to look at"
Under **Which contacts to look at**, keep **All templates** to read everybody in the vault, or choose **Only some templates**. Only the fields of the templates you choose are offered in the conditions.
:::

:::step title="Add conditions"
Choose **Add a condition**, pick what it asks about, how to compare, and a value. The **Preview** under the conditions shows who matches as you go.
:::

:::step title="Save"
Choose **Save the smart list**. You cannot save a list until it holds at least one finished condition.
:::
::::

## How conditions work

A condition asks one question about a person: their name, their template, whether they are a favourite, when you were last in touch, a field of their template, the groups they belong to, their relationships or their life events.

Conditions sit in a group that matches either **all of these conditions** or **any of these conditions**. Choose **Add a group** to nest another group inside, up to five levels deep. This is how you ask for “friends or family, who live in Montreal or Laval”:

- Match all of these conditions
  - Match any of these conditions: template is Friend, template is Family
  - Match any of these conditions: city is Montreal, city is Laval

A person appears once in a list, however many conditions they meet.

### Fields of your templates

Every field your templates hold can be used, including fields only older versions of a template still hold. A field renamed later keeps working in your conditions.

One condition can read several fields of the same kind. If your Friend template calls it **Birthday** and your Colleague template **Date of birth**, choose **Or another field…** and one condition reads both.

### When a value is unknown

A comparison only matches a value Monica knows. `City is Montreal` does not match somebody with no city, and neither does `City is not Montreal`. To find people whose city is missing, use **has no known value**.

When a person holds several values, such as two addresses, `City is not Montreal` matches only when none of them is Montreal. Conditions on a repeated field, such as two jobs, may be met by different entries: “company is Google” and “position is Director” match somebody who was a developer at Google and a director elsewhere.

A date with an unknown year still matches a month or an upcoming occurrence, such as “occurs within the next 30 days”, but never a comparison that needs the year.

## Work with the people of a list

Open a list from the sidebar to see the people it gathers, in the same table as the people list. You can search it, sort it, choose its columns with **Columns**, and select people to act on several at once. The order and the columns you save apply to that list only.

From the **More actions for this smart list** menu, you can **Duplicate** a list to start a similar one, or delete it. To change its conditions, choose **Edit conditions**.

:::note
Deleting a smart list removes only the list and its conditions. Nobody it gathers is touched.
:::

## When a list is on hold

When something a condition names disappears, such as a deleted template, group or choice, or a field no template holds any more, the list cannot tell who belongs. It shows **This list is on hold** instead of an incomplete answer. Choose **Review conditions**, correct or remove the condition the list points at, and save.

## Next steps

- @doc(contacts.list)
- @doc(contacts.edit)
