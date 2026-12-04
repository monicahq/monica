<!--
SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
SPDX-License-Identifier: AGPL-3.0-or-later
-->

# 037. LifeEventParticipant

**Status:** to create
**Spec:** 9.2, 9.5, 10.2

## What it is

Who was there. A participant is a contact or an entity of the same vault (9.2).

It is polymorphic because the specification says participants are "contacts ou entités du vault", and because a life event involving the dog is exactly as legitimate as one involving a person.

## Fields

```
id                          int                             primary key
account_id                  int                             account the participation belongs to
life_event_id                 int                             life event taken part in
participant_type            string (255)                    class of the participant, a contact or an entity
participant_id              int                             id of that record
role                        string (255)                    what they were there as, such as host, guest or practitioner
notes                       string (255)                    anything specific to this participant's presence
position                    int                             order participants are listed in
created_at                  datetime
updated_at                  datetime
```

## Relationships

- `belongsTo` [Account](001-account-in-progress.md)
- `belongsTo` [LifeEvent](036-life-event-not-yet.md)
- `morphTo` participant, a [Contact](019-contact-done.md) or an [Entity](020-entity-done.md)

## Rules

- A participant appears once per life event.
- The participant lives in the same vault as the life event. This is the compartment boundary and it holds here too.
- Adding a contact participant refreshes `life_event_count` and `last_life_event_at` for that contact. `last_life_event_at` is the latest date among life events in which the contact participates, so adding an old life event never replaces a newer value.
- Removing a contact participant, changing the life event date and deleting or restoring the life event recompute these derived contact values. Entity participants have no contact interaction value to update.
- Deleting a participation never deletes the life event. A life event with nobody left is still a valid life event (9.2).
- `Moi` may be a participant like anybody else (4.3). "We lived in Montreal" is exactly the sentence section 4.3 wants to be expressible.

## Open questions

- Whether roles come from a value list. Free text is fine to start and cannot be filtered on, which will be wanted the moment somebody tries to count how often they hosted.
