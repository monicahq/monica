# Feature Specification: Thank you email after paying for full access

**Feature Branch**: `2026-12-07-paid-access-thank-you` | **Created**: 2026-12-07 | **Status**: Draft

**Input**: “like pr 8152, i want you to send a thank you email right after an account becomes premium (monthly, annual or lifetime). Je suppose qu’on doit attendre de recevoir le webhook de Stripe pour ça. Merci de vérifier et de me dire. Le courriel doit matcher la langue de l’utilisateur dans son profil.” The French copy supplied with the request is reproduced under Copy below.

**Context**: an account becomes paid in two ways, and both are confirmed by Stripe rather than by the browser.

- **Monthly or annual subscription**: full access opens when Stripe reports that the subscription was created. Nothing else opens it.
- **Lifetime purchase**: full access opens when the order is settled, which happens on whichever arrives first: Stripe reporting that the checkout was paid, or the buyer coming back from Stripe’s payment page. Both paths check with Stripe that the payment went through, and only one of them settles the order.

So the assumption in the request holds: the moment to thank somebody is the moment Stripe confirms the payment, and that moment already exists in the application. At that same moment the account’s user already receives an email saying full access is open (“Your :app account now has full access”), which names what was bought and points at the billing screen. The request is therefore met by rewriting that email rather than adding a second one: its tone is cold, and the thanks replace it as the voice of the message, while the facts it carries (what was bought, where the billing is, where the receipt comes from) stay.

Access granted by an administrator, without payment, is not a purchase and is not thanked; it sends no email today and still sends none. The copy says “thank you for choosing to pay”.

## Clarifications

### Session 2026-12-07

- Q: How does the thank you sit beside the existing “full access is open” email? → A: the thanks are folded into that email, which is a bit cold in its tone. One email, not two.
- Q: Is an account that pays again thanked again? → A: yes, on every new paid access.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Be thanked after paying (Priority: P1)

Pam subscribes to the annual plan. Once Stripe has confirmed the payment, she receives one email, in French because that is the language of her profile. It thanks her for supporting Monica, says what she now holds, points at her billing screen and tells her where to write if she needs help.

**Why this priority**: it is the whole feature.

**Independent Test**: pay for a monthly subscription, an annual subscription and a lifetime purchase on three accounts, and read each mailbox.

**Acceptance Scenarios**:

1. **Given** an account on the free offer, **When** Stripe confirms a monthly or annual subscription, **Then** its user receives one email that carries the thanks and says the subscription has started.
2. **Given** an account on the free offer, **When** the lifetime purchase is settled, whether through Stripe’s confirmation or through the buyer’s return, **Then** its user receives one email that carries the thanks and says access is theirs for good.
3. **Given** a payment that Stripe has not confirmed (abandoned checkout, refused card, payment still pending), **Then** no email is sent.
4. **Given** the email sent, **Then** it appears in the account’s list of emails sent under the kind it has today, the full access email.
5. **Given** an account whose earlier access ended, **When** it pays again (a new subscription, or a lifetime purchase after a subscription), **Then** it receives the email with the thanks again.

---

### User Story 2 - Read it in my own language (Priority: P1)

Dwight’s profile is in German. His thank you email is in German, subject included.

**Why this priority**: the request names it as a requirement.

**Independent Test**: pay on accounts whose profile languages are English, French and one other shipped locale, and compare the emails.

**Acceptance Scenarios**:

1. **Given** a user whose language is any shipped locale, **Then** the subject and the body are in that language.

---

### Edge Cases

- Stripe sends the same confirmation twice, or the lifetime buyer’s return and Stripe’s confirmation arrive together: one email.
- Sending fails and is retried: the user never receives two.
- A subscription paid on an account that already holds lifetime access is cancelled and refunded at once: no email, as today.
- Access comes back after a refund fails or a dispute is won: the email announcing it carries no thanks, since nothing new was paid. It shares the full access email today, so the thanks must not reach it.
- Changing between monthly and annual on a running subscription: no email, since the account was already paying.
- An administrator grants lifetime access: no email, as today.
- The account is deleted before the email goes out: nothing is sent.
- An instance whose name is not “Monica” names itself in the subject and the body.
- An instance that does not offer support: the email has no support sentence and no dead link.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The email sent when a monthly or annual subscription starts, as Stripe confirms it, MUST carry the thanks.
- **FR-002**: The email sent when a lifetime purchase is settled MUST carry the thanks.
- **FR-003**: The thanks MUST NOT reach access that was not paid for: an administrator’s grant, access restored after a failed refund or a won dispute, or a subscription refunded at once because the account already holds lifetime access.
- **FR-004**: One payment confirmed MUST produce at most one email, however many times Stripe or the buyer reports it and however many times sending is retried. No second email is added for the thanks.
- **FR-005**: The email MUST be written in the language of the user’s profile at sending time, and sent to their address at sending time.
- **FR-006**: The email MUST carry the copy below, translated in every shipped locale, with the instance’s name wherever the copy says Monica.
- **FR-007**: The support sentence MUST link to the support request screen of the sending instance, and MUST be left out when the instance does not offer support.
- **FR-008**: The email MUST keep being recorded in the account’s list of emails sent under its current kind. No new kind is added.
- **FR-009**: The email MUST keep the facts it carries today: what was bought (a subscription for as long as it runs, or access for good), the link to the billing screen, what comes next, and the note that Stripe sends the receipt.
- **FR-010**: Every new paid access MUST carry the thanks, including an account paying again after its earlier access ended.

### Copy

The French is the request’s wording. The English is the source string the code carries. The subject and the greeting replace the current ones (“Your :app account now has full access”, “Full access is yours”). The thanks open the message; the existing sentences saying what was bought, the billing button, what comes next and the receipt note follow paragraph 2; paragraph 3 and the sign off close it.

| Part | English (source) | French |
| --- | --- | --- |
| Subject | Thank you for supporting :app! | Merci de soutenir :app ! |
| Greeting | Hello, | Bonjour, |
| 1 | Thank you for choosing to pay for :app. Your support helps us keep the project alive and keep improving the application for everyone who uses it. | Merci d’avoir choisi de payer pour :app. Votre soutien nous aide à faire vivre le projet et à continuer d’améliorer l’application pour toutes les personnes qui l’utilisent. |
| 2 | :app was born from a simple idea: a place to keep the little details that matter and to remember to check in on the people we love. We are happy you chose :app for that. | :app est née d’une idée simple : avoir un endroit où garder les petits détails qui comptent et se rappeler de prendre des nouvelles des gens qu’on aime. On est heureux que vous ayez choisi :app pour ça. |
| 3 | If you have a question about your account or need a hand with the application, we are here. [Write to our support team]. | Si vous avez une question sur votre compte ou besoin d’un coup de main avec l’application, on est là. [Écrivez à notre équipe de support]. |
| Sign off | Thank you for being part of the journey, / The :app team | Merci de faire partie de l’aventure, / L’équipe :app |

### Key Entities

- **Full access email**: the existing email, rewritten. No new data is stored and no new kind is added.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: 100% of payments confirmed for a monthly, annual or lifetime access produce exactly one email, and it carries the thanks.
- **SC-002**: 0 emails carry the thanks for access that was not paid for, and 0 emails are sent for payments Stripe did not confirm.
- **SC-003**: Every shipped locale renders the email with no untranslated string.
- **SC-004**: The support link opens a working page on the instance that sent it.

## Assumptions

- The support link in the supplied copy (`monicahq.com/fr/support`) is replaced by the instance’s own support request screen, as was decided for the welcome email (`specs/178-welcome-email`), and the sentence is left out when the instance offers no support.
- The email is not sent before Stripe confirms the payment. The browser coming back from Stripe proves nothing on its own for a subscription, and for a lifetime purchase it only counts once Stripe confirms the payment was taken, which the application already checks.
- The email has no setting to turn it off, as today.
- The sentence “Nothing is capped any more: as many vaults and as many contacts as you need.” stays: it is a fact about what was bought, not part of the cold tone.
- No new API endpoint or MCP tool: the email is not something a person does, and it already reaches both through the list of emails sent.
- An instance without billing configured never opens paid access, so never sends this email. Nothing specific is needed for self hosted instances.
