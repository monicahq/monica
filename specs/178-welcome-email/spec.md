# Feature Specification: Welcome email after sign up

**Feature Branch**: `2026-12-07-welcome-email` | **Created**: 2026-12-07 | **Status**: Draft

**Input**: “faire un welcome email envoyé 5 min après la création d’un compte. […] Le courriel doit suivre la langue de l’utilisateur. Le courriel doit être sympa.” The French copy supplied with the request is reproduced under Copy below.

**Context**: today a new account receives only what its sign in method requires (a verification link, a magic link). Nothing tells a new person where to start, that Monica can be shaped to them, or where to ask for help.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Receive a warm welcome a few minutes after signing up (Priority: P1)

Pam signs up on a Tuesday morning and starts looking around. Five minutes later an email arrives, in French because that is the language she chose, thanking her for trying Monica and suggesting a first thing to do: add somebody who matters to her and note a gift idea or a date.

**Independent Test**: create an account, let five minutes pass, and read the mailbox and the account’s list of emails sent.

1. **Given** a new account, **When** five minutes have passed since it was created, **Then** its user receives the welcome email, once.
2. **Given** a new account, **When** less than five minutes have passed, **Then** no welcome email has been sent.
3. **Given** a welcome email sent, **Then** it appears in the account’s list of emails sent, as the welcome email.
4. **Given** an account created with a password, a passkey, a sign in provider or from the preview list, **Then** each receives the welcome email the same way.

### User Story 2 - Read it in my own language (Priority: P1)

Dwight signs up with German as his language. His welcome email is in German, subject included, and so are its links where a localised version exists.

**Independent Test**: create accounts in English, French and one other shipped locale and compare the three emails.

1. **Given** a user whose language is any shipped locale, **Then** the subject and the body are in that language.
2. **Given** a user who changes their language within the five minutes, **Then** the email is in the language they hold when it is sent.

### User Story 3 - Know where to go next (Priority: P2)

Jim reads the email and follows the link to the user guide, then the link to write to support with a question.

**Independent Test**: follow each link in the email on a hosted and on a self hosted instance.

1. **Given** the email, **Then** its guide link opens the documentation of the instance that sent it.
2. **Given** an instance that offers support, **Then** the support link opens the screen to write a support request.
3. **Given** an instance that does not offer support, **Then** the email has no support paragraph and no dead link.

### Edge Cases

- The account is deleted within the five minutes: nothing is sent.
- The user changes their email address within the five minutes: the email goes to the address held when it is sent.
- The address is not verified yet: the welcome email is still sent; it does not replace or repeat the verification email.
- Sending fails and is retried: the user never receives two welcome emails.
- An instance whose name is not “Monica” names itself in the subject and the body.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: Every account created MUST cause exactly one welcome email to its user, five minutes after the account was created.
- **FR-002**: The email MUST NOT be sent if the account no longer exists at sending time.
- **FR-003**: The email MUST be written in the user’s language at sending time, and sent to their address at sending time.
- **FR-004**: The email MUST carry the copy below, translated in every shipped locale, with the instance’s name wherever the copy says Monica.
- **FR-005**: The guide link MUST point at the documentation portal of the sending instance.
- **FR-006**: The support paragraph MUST link to the support request screen of the sending instance, and MUST be left out when the instance does not offer support.
- **FR-007**: A sent welcome email MUST be recorded in the account’s list of emails sent, under its own kind.
- **FR-008**: The welcome email MUST be sent on hosted and self hosted instances alike.

### Copy

The French is the request’s wording. The English is the source string the code carries.

| Part | English (source) | French |
| --- | --- | --- |
| Subject | Welcome to :app! | Bienvenue dans :app ! |
| Greeting | Hello, | Bonjour, |
| 1 | Thank you for taking the time to try :app. We are delighted to have you here! We built :app to help you remember the little details that matter and get back in touch at the right moment. | Merci de prendre le temps d’essayer :app. On est ravis de vous accueillir ! On a créé :app pour vous aider à vous souvenir des petits détails qui comptent et à reprendre contact au bon moment. |
| 2 | To begin, add somebody who matters to you. Write down a gift idea, a detail from your last conversation or a date to remember. You can also create a reminder to check in on them. | Pour commencer, ajoutez une personne qui compte pour vous. Notez une idée de cadeau, un détail de votre dernière conversation ou une date à retenir. Vous pouvez aussi créer un rappel pour prendre de ses nouvelles. |
| 3 | **Make :app your own.** You can personalise your records, choose the sections and fields that are useful to you, and create your own templates. Start with what helps you today, then shape :app as your needs change. | **Faites de :app votre outil.** Vous pouvez personnaliser vos fiches, choisir les sections et les champs qui vous sont utiles, et créer vos propres modèles. Commencez avec ce qui vous sert aujourd’hui, puis adaptez :app à mesure que vos besoins évoluent. |
| 4 | To go further, read the [:app user guide (in English)]. | Pour aller plus loin, consultez le [guide d’utilisation de :app (en anglais)]. |
| 5 | A question, a problem or an idea to make :app better? We are here to help. [Write to our support team]. | Une question, un problème ou une idée pour améliorer :app ? On est là pour vous aider. [Écrivez à notre équipe de support]. |
| Sign off | See you soon, / The :app team | À bientôt, / L’équipe :app |

### Key Entities

- **Welcome email**: a new kind in the account’s list of emails sent. No other data is stored.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: 100% of accounts created receive exactly one welcome email, none earlier than five minutes after creation.
- **SC-002**: Every shipped locale renders the email with no untranslated string.
- **SC-003**: Every link in the email opens a working page on the instance that sent it, hosted or self hosted.
- **SC-004**: An account deleted within five minutes of creation receives nothing.

## Assumptions

- The two links in the supplied copy (`my.monicahq.com/docs/en` and `monicahq.com/fr/support`) are replaced, as the requester confirmed, by the instance’s own documentation portal and support screen, so that a self hosted instance never sends its users to the hosted service.
- The documentation portal exists in English only today, so the guide link and its “(in English)” note stay as written until a localised portal exists.
- The email has no setting to turn it off: it is sent once, at the start, and is not a recurring notification.
- No new API endpoint or MCP tool: the email is not something a person does, and it already reaches both through the list of emails sent.
- No webhook: the application sends no outbound webhook for anything yet.
