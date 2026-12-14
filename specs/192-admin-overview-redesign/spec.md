# Feature Specification: Admin overview redesign

**Feature Branch**: `192-admin-overview-redesign`

**Created**: 2026-12-14

**Status**: Draft

**Input**: User description: “mets à jour le dashboard de l’espace d’admin avec cet ecran plutot. fais juste le contenu central, pas le frame autour.” The design attached is *Admin space, Nouvel écran d’accueil*: the Overview screen of the admin space, with its sidebar and top bar around it.

**Context**: the Overview is the first screen an administrator sees. Today it stacks, under its title and a **Count again** button:

- **What the instance holds**: six figures (accounts, people, vaults, contacts, storage held, emails sent), with “All time, since the instance was installed.”
- **Waiting for you**: how many marketplace submissions wait for a decision, and a link to the moderation queue.
- **Coming and going**: how many people signed in during the last 7 days, and how many accounts signed up during the last 30.
- **Where the emails got to**: a bar and four counts (delivered, bounced, marked as spam, on its way).
- When nobody has signed up, a notice saying every figure is zero because there is nothing to count.

The new design keeps the same facts, reorders them and adds one: **Acquisition**, a chart of new accounts day by day over a period the administrator picks, with the total and the best day beside it. The design also shows **Accounts deleted** and **Net growth**; the instance keeps no record of deleted accounts, so those two figures are left out. The **frame** around the screen is not part of this request and does not change: the top bar with **Back to your account**, the sidebar and its entries, and the yellow notice **You are looking at the instance, not at your own account.** that sits above the title.

The design, top to bottom:

1. The title **Overview**, the line “Who is joining, what the instance holds and whether its emails arrive.”, **Counted at 10:39** and **Count again** on the right.
2. A one-line panel: a green tick, **Nothing is waiting for you**, “The moderation queue is empty. Submissions people send in will appear here when they need a decision.” and an **Open moderation** button.
3. An **Acquisition** panel, “New accounts, by day.”, with a choice of **7 days**, **30 days** (chosen), **90 days** and **12 months**. Two figures are kept: **New accounts** 244 “in the last 30 days” and **Best day** 31 “Dec 14”. Under them a readout “**31 new accounts** Mon 14 Dec”, then a bar chart with a scale of 0 to 40 on the left, one bar per day, the best day’s bar in black, and dates under it. A foot carries an **Open accounts →** link.
4. Two panels side by side. **Activity**, “Who used the instance lately”: **29** “accounts signed in during the last 7 days”, a bar filled to that share, and “That is 12% of the 246 accounts on this instance.” **Email delivery**, “What the mail provider reported back”: **99.7%** “of the 702 emails sent were delivered”, a bar split by outcome, and four counts: **Delivered** 700, **Bounced** 1, **Marked as spam** 0, **On its way** 1.
5. A **What the instance holds** panel, “All time, since the instance was installed.”, with six figures in one row: **Accounts** 246, **People** 246, **Vaults** 264, **Contacts** 11,769, **Storage held** 32.1 MB, **Emails sent** 702.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - See how the instance is growing (Priority: P1)

Michael opens the Overview to know whether people are still joining. The Acquisition panel shows the last 30 days: 244 new accounts and a best day of 31 on Dec 14. Below, a bar chart draws one bar per day, the best day in black. Under the panel’s title the readout reads “31 new accounts, Mon 14 Dec”. He moves over the bar of Nov 24 and the readout reads that day’s count and date instead.

**Why this priority**: this is the new part of the screen, and the reason for the redesign. The administrator learns in one look how many people joined and when.

**Independent Test**: on an instance where accounts were created on different days in the last 30 days, open the Overview and check the two figures, the bars and the readout against the known data.

**Acceptance Scenarios**:

1. **Given** the Overview, **When** it opens, **Then** the Acquisition panel shows the 30 days period chosen, with **New accounts** and **Best day**, each under its caption, and a chart of new accounts with one bar per day ending today.
2. **Given** 244 accounts were created during the period, **When** the panel shows it, **Then** **New accounts** reads 244.
3. **Given** an account was deleted, **When** the panel counts, **Then** it is not counted, since the instance keeps no trace of a deleted account, and the panel shows no figure about deletions.
4. **Given** the busiest day of the period had 31 new accounts on Dec 14, **When** the panel shows it, **Then** **Best day** reads 31 with the date Dec 14 under it, that day’s bar is black and every other bar is grey; **Given** two days tie, **Then** the most recent one is the best day.
5. **Given** the chart, **When** Michael points at a bar, focuses it with the keyboard, or touches it, **Then** the readout above the chart reads that day’s count and its full date; **When** he moves away, **Then** it returns to the best day.
6. **Given** the chart, **When** it is drawn, **Then** a scale on the left rounds up to a tidy ceiling above the busiest day, with dashed guide lines, and dates under the bars name the first day, the last day and a few in between without overlapping.
7. **Given** a day with no new account, **When** the chart is drawn, **Then** that day has no visible bar but can still be pointed at and reads 0.

---

### User Story 2 - Change the period of the Acquisition panel (Priority: P1)

Pam wants the longer view. She chooses **12 months**. The figures, the captions under them, the readout and the chart all follow, and **12 months** is shown as chosen. The choice is in the address of the page, so **Count again**, a reload and a shared link keep it.

**Why this priority**: a growth chart of a single fixed window cannot tell a good week from a good year.

**Independent Test**: choose each of the four periods and check that figures, captions, bars and the chosen state follow; reload and press **Count again** and check the period is kept.

**Acceptance Scenarios**:

1. **Given** no period in the address, **When** the Overview opens, **Then** **30 days** is chosen.
2. **Given** the choice **7 days**, **30 days**, **90 days** and **12 months**, **When** Pam picks one, **Then** the panel shows that period, the chosen one is marked as chosen, and the rest of the screen is not reloaded in a way that loses her place.
3. **Given** the period is 7, 30 or 90 days, **When** the chart is drawn, **Then** it has one bar per day, 7, 30 or 90 bars ending today, and the captions under the figures read “in the last 7 days”, “in the last 30 days” or “in the last 90 days”.
4. **Given** the period is 12 months, **When** the chart is drawn, **Then** it has one bar per calendar month for the last 12 months, the current month included, **Best day** is named **Best month** and shows the month, and the captions read “in the last 12 months”.
5. **Given** a period that is not one of the four, **When** the page opens, **Then** it falls back to 30 days.
6. **Given** a period is chosen, **When** Pam presses **Count again**, **Then** the figures are counted again and the same period stays chosen.
7. **Given** the 90 days period, **When** the chart is drawn, **Then** its bars stay readable and none overflows the panel, on a wide screen and on a phone.

---

### User Story 3 - Know at once whether anything needs me (Priority: P1)

When the moderation queue is empty, a one-line panel says so in reassuring terms, with a green tick: **Nothing is waiting for you**. When submissions wait, the same line turns into a call to act: it names how many wait for a decision and **Open moderation** is the way to the queue.

**Why this priority**: it is the only part of the Overview that asks the administrator to do something, so it comes right under the title, before any figure.

**Independent Test**: open the Overview with an empty queue, then with two submissions waiting, and check the wording and the link each time.

**Acceptance Scenarios**:

1. **Given** no marketplace submission waits, **When** the Overview opens, **Then** the panel under the title shows a green tick, **Nothing is waiting for you**, “The moderation queue is empty. Submissions people send in will appear here when they need a decision.” and the **Open moderation** button.
2. **Given** one or more submissions wait, **When** the Overview opens, **Then** the panel says how many marketplace submissions are waiting for a decision, in the singular for one and the plural otherwise, shows no green tick, and **Open moderation** leads to the moderation queue.
3. **Given** the panel, **When** the administrator presses **Open moderation**, **Then** the moderation queue opens.

---

### User Story 4 - See who used the instance lately (Priority: P2)

The Activity panel answers “is anybody using this?”: 29 accounts signed in during the last 7 days, a bar filled to 12% of the width, and “That is 12% of the 246 accounts on this instance.”

**Why this priority**: it completes the picture next to Acquisition, but the figure exists today as “signed in, last 7 days”.

**Independent Test**: sign in with some accounts and check the figure, the bar and the sentence against the instance’s data.

**Acceptance Scenarios**:

1. **Given** 29 people signed in during the last 7 days on an instance of 246 accounts, **When** the panel is shown, **Then** it reads **29** “accounts signed in during the last 7 days”, a bar filled to 12%, and “That is 12% of the 246 accounts on this instance.”
2. **Given** exactly one person signed in, **When** the panel is shown, **Then** the sentence reads in the singular.
3. **Given** the share is not a whole number, **When** it is shown, **Then** it is rounded to the nearest whole percent, and a share above zero never reads below 1%.
4. **Given** nobody signed in, **When** the panel is shown, **Then** it reads 0 with an empty bar and a sentence that does not claim a share.

---

### User Story 5 - Check that the emails arrive (Priority: P2)

The Email delivery panel leads with the one number that matters: **99.7%** of the 702 emails sent were delivered. A bar underneath shows the delivered share in green, the bounced in red, the marked as spam in orange and those still on their way in grey. Four counts name each, each with its coloured dot.

**Why this priority**: the information exists today as “Where the emails got to”; the redesign gives it a headline.

**Independent Test**: seed emails in each of the four outcomes and check the percentage, the bar and the four counts.

**Acceptance Scenarios**:

1. **Given** 700 of 702 emails delivered, 1 bounced, 0 marked as spam, 1 on its way, **When** the panel is shown, **Then** it reads **99.7%** “of the 702 emails sent were delivered”, with the counts **Delivered** 700, **Bounced** 1, **Marked as spam** 0 and **On its way** 1.
2. **Given** the bar, **When** it is drawn, **Then** each outcome fills a width proportional to its count, an outcome with none takes no width, and each count’s dot matches its colour.
3. **Given** the bar, **When** read by a screen reader, **Then** it is announced as one image whose description gives the total and the four counts, as it is today.
4. **Given** no email was ever sent, **When** the panel is shown, **Then** it says no email has been sent yet instead of a percentage, and the four counts read 0.
5. **Given** the delivered share rounds to 100% while some email did not arrive, **When** it is shown, **Then** it never reads 100%: it reads the highest value below 100 at one decimal.

---

### User Story 6 - See what the instance holds (Priority: P2)

The last panel keeps the six all-time figures of today, now in one row under “What the instance holds”: accounts, people, vaults, contacts, storage held and emails sent.

**Why this priority**: it is unchanged in content and moves to the bottom, below the questions the administrator asks most.

**Independent Test**: compare the six figures with the instance’s data.

**Acceptance Scenarios**:

1. **Given** the Overview, **When** it opens, **Then** the panel shows **Accounts**, **People**, **Vaults**, **Contacts**, **Storage held** and **Emails sent**, in that order, with the same values as today.
2. **Given** a large number, **When** it is shown, **Then** it is grouped as the administrator’s number format groups it, 11,769 in the design.

---

### User Story 7 - The screen holds together on a phone and on a new instance (Priority: P1)

An administrator checks the instance from a phone. Every panel fits a screen 320 pixels wide without scrolling sideways. A freshly installed instance with a single account shows zeros, not a broken chart.

**Why this priority**: the admin space is used away from a desk, and a chart is the part of a screen most likely to break.

**Independent Test**: open the Overview at 320, 768 and 1280 pixels wide, on an instance with many accounts and on one with none.

**Acceptance Scenarios**:

1. **Given** a screen 320 pixels wide, **When** the Overview opens, **Then** nothing scrolls sideways, the title’s actions wrap under the subtitle, the period choice stays one tap each and fits, the two Acquisition figures sit side by side, the Activity and Email delivery panels stack, and the six all-time figures sit in two or three columns.
2. **Given** a wide screen, **When** the Overview opens, **Then** the two Acquisition figures share one row, Activity and Email delivery share one row, and the six all-time figures share one row.
3. **Given** nobody has signed up on the instance, **When** the Overview opens, **Then** the notice saying every figure is zero because there is nothing to count is shown, every figure reads 0, and the chart is drawn without bars and without a failure.
4. **Given** the chart on a phone, **When** a bar is touched, **Then** the readout follows it; pointing is not required.

---

### Edge Cases

- A day, or a month, with no new account is drawn as an empty slot that can still be reached and reads 0.
- When no account was created in the period, **Best day** reads 0 and shows no date, and no bar is black.
- The scale never shows a ceiling of 0: an empty chart still shows a scale from 0 to a small ceiling.
- An account that was deleted is gone from the data, so no bar and no figure counts it.
- Days are cut at the administrator’s own midnight, in the time zone of their settings, so “today” is the day they are living, and the dates shown follow their date format.
- A period of 12 months starts on the first day of the month 11 months before the current one, so the first month may be a full month, never a partial one.
- A very long number, such as a storage held of several terabytes, never widens its cell: the figures wrap or shorten rather than overflow.
- The period choice in the address is refused if it is not one of the four, and falls back to 30 days, without an error.
- An administrator reading the screen in a right-to-left language sees the panels mirrored, with the chart’s time still running as the language reads.
- An administrator who asks for reduced motion sees no animation when the period changes.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The Overview MUST show, in this order under the title: the waiting-for-you panel, the Acquisition panel, the Activity and Email delivery panels side by side, and the What the instance holds panel.
- **FR-002**: The title MUST read **Overview** with the line “Who is joining, what the instance holds and whether its emails arrive.” under it, and **Counted at** with the time and **Count again** MUST stay on the right of it, as they are today.
- **FR-003**: The frame around the Overview, meaning the top bar, the sidebar and the notice **You are looking at the instance, not at your own account.**, MUST NOT change.
- **FR-004**: The waiting-for-you panel MUST read **Nothing is waiting for you** with a green tick and the explanation of the design when no marketplace submission waits, and MUST name how many wait, without the tick, when some do. **Open moderation** MUST lead to the moderation queue in both states.
- **FR-005**: The Acquisition panel MUST offer the periods **7 days**, **30 days**, **90 days** and **12 months**, default to **30 days**, mark the chosen one as chosen, and keep the choice in the address of the page.
- **FR-006**: The Acquisition panel MUST show **New accounts** and **Best day** for the chosen period, each with the caption of the design under its figure.
- **FR-007**: The Acquisition panel MUST NOT show accounts deleted or net growth, since the instance keeps no record of deleted accounts.
- **FR-008**: **Best day** MUST be the day of the period with the most new accounts, showing its count and its date, the most recent day winning a tie; for a period of 12 months it MUST be named **Best month** and show the month.
- **FR-009**: The Acquisition chart MUST draw one bar per day for the periods of 7, 30 and 90 days, and one bar per calendar month for the period of 12 months, ending with today or the current month, with a scale from 0 to a tidy ceiling above the busiest bar, dashed guide lines, and date labels that never overlap.
- **FR-010**: The best bar MUST be drawn in black and the others in grey. A readout above the chart MUST show the count and the full date of the best day by default, and of the bar pointed at, focused or touched while one is.
- **FR-011**: Every bar MUST be reachable and usable by keyboard and by touch, not by a pointer alone, and the chart MUST be understandable to a screen reader, which MUST be able to read each day’s count and date.
- **FR-012**: A new account MUST be counted on the day it was created, in the administrator’s time zone.
- **FR-013**: Every figure of the screen MUST come from data the instance already holds; the redesign MUST NOT add a new record of anything.
- **FR-014**: The Acquisition panel’s foot MUST carry an **Open accounts** link to the list of accounts.
- **FR-015**: The Activity panel MUST show how many people signed in during the last 7 days, a bar filled to their share of the accounts on the instance, and the sentence stating that share rounded to a whole percent, in the singular for one.
- **FR-016**: The Email delivery panel MUST show the share of emails delivered to one decimal, the total sent, a bar split by outcome and the four counts **Delivered**, **Bounced**, **Marked as spam** and **On its way**, each with a dot matching its colour in the bar, and MUST never read 100% while an email did not arrive.
- **FR-017**: The bar of the Email delivery panel MUST be announced to a screen reader as one image described by the total and the four counts.
- **FR-018**: The What the instance holds panel MUST show **Accounts**, **People**, **Vaults**, **Contacts**, **Storage held** and **Emails sent** in one row on a wide screen, with the values the screen shows today.
- **FR-019**: When nobody has signed up on the instance, the notice saying every figure is zero because there is nothing to count MUST be shown, and every figure and the chart MUST read as empty without failing.
- **FR-020**: The screen MUST fit a width of 320 pixels with nothing scrolling sideways, and the grids of figures MUST reflow from one row to two columns.
- **FR-021**: Every colour and tone MUST pair with a word or a number, so nothing is told by colour alone, and the screen MUST meet WCAG 2.2 AA: contrast, focus visible, names and states announced, keyboard operation, reduced motion respected.
- **FR-022**: Every new wording MUST be translated in every shipped language, and every phrase that shows a number MUST read correctly at every number in every language.
- **FR-023**: Figures, dates and the time MUST follow the administrator’s number format, date format and time zone.
- **FR-024**: The screen MUST stay available only to administrators, and MUST show nothing of what a vault holds: counts and shares only, never a name, a note or an address.
- **FR-025**: The panels that today show “Coming and going” and the figure “signed up, last 30 days” MUST be replaced by the Activity and Acquisition panels; nothing the old screen told MUST be lost.

### Key Entities

- **Acquisition period**: one of 7 days, 30 days, 90 days or 12 months, with a start, an end and a grain (day or month) it is drawn in.
- **Acquisition bar**: one day or one month of the period, with its date and how many accounts were created in it.
- **Delivery outcome**: delivered, bounced, marked as spam or on its way, each with its count and its share of the emails sent.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: An administrator can tell how many accounts joined over the last 30 days, and on which day most joined, within 5 seconds of the Overview opening.
- **SC-002**: Changing the period updates every figure and the chart in under 1 second on an instance of 100,000 accounts.
- **SC-003**: The Overview opens in under 2 seconds on an instance of 100,000 accounts and 1,000,000 emails sent.
- **SC-004**: Every figure of the screen agrees with the instance’s data in 100% of the cases of a test with accounts created on different days.
- **SC-005**: At widths of 320, 768 and 1280 pixels, nothing is clipped or scrolls sideways, and every control is at least 44 pixels tall on a touch screen.
- **SC-006**: An administrator using only a keyboard can change the period and read every day’s count of the chart.
- **SC-007**: An administrator using a screen reader hears every figure with its caption and the delivery bar as one description.
- **SC-008**: The screen reads correctly in every shipped language, with no untranslated wording and no phrase that reads wrongly at one, zero or many.

## Assumptions

- “Le contenu central” is everything the design shows between the sidebar and the right edge, from the title down. The top bar, the sidebar, the entries of the sidebar and their groups, and the yellow notice above the title are the frame and do not change, even where the design draws them differently.
- The design shows one state. The states it does not show follow the closest one it does: a waiting queue says how many submissions wait, an empty instance shows zeros.
- Accounts are erased for good when deleted, and nothing local remembers them. **Accounts deleted** and **Net growth** of the design are therefore left out, and no record of deletions is added, which keeps the promise of the product that everything about an account is erased.
- “New accounts” counts the accounts that exist today by their creation day. An account created and deleted since is not in it.
- The 12 months period is drawn by calendar month, since 365 bars cannot be read, and its **Best day** caption becomes **Best month**. The 90 days period stays drawn by day, with fewer date labels.
- The subtitle of the chart, “New accounts, by day.”, becomes “New accounts, by month.” for the 12 months period.
- The chart is drawn from the data of the page, with the same figures the administrator can read; it does not need a charting library, and no third party is called.
- Changing the period asks the server for the figures again, as **Count again** does, and does not reload the frame around the screen. Everything on the screen is counted at the same moment, which **Counted at** states.
- The share of accounts signed in is computed over people who signed in, since an account holds exactly one person, which is why the design reads 246 accounts and 246 people.
- The Overview is a screen. It has no public API endpoint, no MCP tool and no documentation page, as the admin space has none for its other statistics.
- The sidebar entries the design draws that do not exist today are out of scope, as is every other admin screen.
