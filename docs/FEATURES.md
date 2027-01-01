<!--
SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
SPDX-License-Identifier: AGPL-3.0-or-later
-->

# Features

A chronological list of every feature and improvement shipped during development. Newest entries go at the end.

* Foundation: Added the account and user models.
* Emails: Sent transactional emails and recorded what was sent to whom.
* Logs: Recorded the actions users perform.
* Auth: Added the registration screen, which creates the account and its first user.
* Auth: Added the login screen.
* Auth: Made the guest screens accessible to screen readers and keyboard users.
* App-wide: Added Turbo, Alpine Ajax and instant.page so screens update without a full reload.
* Settings/account/profile: Added the profile screen, where somebody edits their own details.
* Auth: Added a local sign in shortcut on the login screen for development.
* Settings/account/profile: Saved the profile without reloading the page.
* App-wide: Confirmed a save with a toast instead of a banner.
* Settings/account/profile: Paired the first and last name fields on one row.
* Settings/account/profile: Let somebody upload a photo of themselves.
* Settings/account/logs: Let somebody read the log of their own actions.
* Settings/account/logs: Let somebody read the emails we sent them.
* Settings: Gave the logs and the emails sent their own screen in the settings sidebar.
* Settings/account/security: Let somebody change their own password from a security screen.
* Settings/account/security: Recorded and showed when the password was last changed.
* App-wide: Laid the application out for a phone.
* App-wide: Gave the empty lists a proper blank state.
* App-wide: Added a row component for the lists inside a box.
* Settings/account/preferences: Added a preferences screen for language and time format.
* Settings/account/security: Let somebody turn two factor authentication on from their settings.
* App-wide: Laid the rows inside a box out properly on a narrow screen.
* App-wide: Gave cancel and back actions a secondary button.
* Settings/account/security: Let somebody create and revoke their own API keys.
* Settings/account/security: Created and revoked an API key without reloading the page.
* Foundation: Dropped companies and employees. An account holds users, and every user of an account can do the same things.
* Settings/account/profile: Let somebody change the email address they sign in with.
* Welcome: Greeted a new account once with a letter from the people behind Monica, before anything else.
* API/profile: Let an application dismiss the welcome screen and read when it was dismissed.
* Docs: Added a portal at /docs leading to every documentation area.
* Docs: Published /llms.txt, which lists the documentation as Markdown for assistants.
* Top bar: Docs leads to the documentation portal.
* Docs: Added the MCP page at /docs/mcp, with the setup for each assistant, the tools it gets, and a Markdown version.
* MCP: Let an assistant manage templates, open and publish drafts, and add, change, move and remove their sections and fields.
* API/templates: Created a new section while placing it in a draft, and refused changes to a published version as invalid instead of failing.
* Docs: Explained on /docs/mcp how an assistant edits a template through a draft.
* MCP: Let an assistant create, change, reorder, switch off and delete entity types.
* MCP: Let an assistant create, change, reorder, switch off and delete relationship types and their categories.
* Docs: Listed the entity type tools on /docs/mcp and explained what an entity type is.
* Docs: Listed the relationship type tools on /docs/mcp and explained what a relationship type is.
* MCP: Let an assistant create, change, reorder, switch off and delete life event types and their categories, and choose the fields a type asks for.
* Docs: Listed the life event type tools on /docs/mcp and explained what a life event type is.
* Admin: Register the Telegram bot, check it and generate its secret from the configuration screen.
* Fix: The Telegram address answers a token saved on the screen, and refuses a call when no secret is set.
* MCP: Let an assistant read the account's activity, a page at a time.
* MCP: Let an assistant read the emails sent to the account and what each said.
* Settings/account/logs: Stopped keeping any link or web address in the copy of an email sent.
* Docs: Listed the log tools on /docs/mcp and explained what an assistant can read in the logs.
* Example account: Added Jack and Erica Bing, Frank Buffay Jr., Ursula Buffay, Barry Farber, Nora Bing and Helena Bing to the seeded cast.
* Example account: Linked every seeded person to the others as the show does, with ended relationships marked as ended.
* Example account: Gave every seeded person at least twenty life events from the show, across every life event category.
* MCP: Let an assistant connect to the MCP server through OAuth, after the person allows it on a consent screen.
* Settings/account/security: Listed the assistants connected through OAuth and let somebody disconnect each one.
* Fix: Kept a deactivated person out of the API, CardDAV and MCP, and not only out of the sign in screen.
* Fix: Remembered somebody who ticked Remember me when two factor authentication asked them for a code.
* Contacts: Removed the Archived list, since nothing archives a contact yet.
* Docs: Counted the API rate limit per person rather than per key, and described the paginated lists that exist.
* Docs: Explained on /docs/mcp how an assistant connects through OAuth, and how to disconnect it.
* Docs: Built the OpenAPI document on every request instead of keeping the first one forever.
* Auth: Closed registration on an instance with `MONICA_REGISTRATION_ENABLED`, refusing every way of creating an account.
* Admin: Opened or closed registration from the configuration screen, with a warning before opening it.
* Fix: Warned before switching off sign in links on the configuration screen, which never asked before.
* Hosting: Let whoever runs the instance name the queues behind the high, default and low priorities.
* Auth: Kept the browser signed in for the instance's remembered duration after signing in with a passkey, a link by email or a provider.
* Auth: Kept the browser signed in for the instance's remembered duration after creating an account.
* Auth: Ticked Remember me by default on the sign in form.
* Settings/security: Signed out every other device when the password is changed or reset.
* Fix: Remembered somebody who passed two factor authentication for the instance's duration rather than always 400 days.
* Admin/flags: Put CardDAV and CalDAV synchronisation behind the carddav flag, off for every account until switched on.
* Admin/flags: Put the vCard download behind the vcard-export flag, off for every account until switched on.
* Admin/flags: Put text message notifications behind the sms-notifications flag, off for every account until switched on.
* Admin/flags: Put every file upload behind the file-upload flag, off for every account until switched on.
* Admin/flags: Added the mcp-server flag, on for every account, so the administrator can withdraw the MCP server.
* Settings: Told an account holding a phone number, a connected assistant or an uploaded file when its capability is withdrawn, and that its data is kept.
* Docs: Left the CardDAV, MCP and vCard documentation out while the capability is switched off for every account.
* Fix: Saved a contact from a device whose card holds an email address or a phone number, instead of failing.
* CardDAV: Saved every email address, phone number and address a device sends, in the order of the card.
* CardDAV: Accepted vCard 2.1 cards and cards written slightly outside the standard, repaired rather than refused.
* CardDAV: Kept a line of a card that cannot be read and handed it back to the device unchanged.
* CardDAV: Named a contact sent with no name after its organisation, nickname, email address or phone number.
* Templates: Let the default contact template of a new account hold several addresses.
* CardDAV: Stopped writing the name of the field as the label of an email address, phone number, address or website that has none.
* Forms: Said why a form was refused when the page had expired, the same request came too often, or the action was not allowed, instead of reloading the page silently.
* Docs: Opened the Markdown version of a page with one request instead of two.
* MCP: Recorded every tool call an assistant makes, with its real result, including reads, refusals, invalid parameters, errors and calls that never finished.
* MCP: Masked passwords, tokens and the values of sensitive fields before a call is recorded, and capped the size of what is kept.
* Settings/security/MCP history: Added a page listing every call assistants made, grouped by day, each one unfolding into its parameters and response.
* Settings/security/MCP history: Added filters by period, connection, result and tool.
* Settings/security/MCP history: Kept calls for 90 days, a period the instance can change, then removed them automatically.
* API: Added endpoints to list and read the MCP history.
* UI: Loaded the next page in advance while the pointer rests on its link, and left page changes to the browser again rather than to Turbo.
* UI: Changed pages without a full reload for most links inside the app, loading the next page while the pointer rests on its link.
* Settings/account/notifications: Let somebody remove the phone number of the text message channel, after a warning, so it is erased and nothing more is sent to it.
* Settings/account/notifications: Let somebody disconnect Telegram, after a warning, so the conversation is forgotten and a connection still in progress stops working.
* Settings/account/notifications: Let somebody ask for another text message code, once a minute and up to the limit, with the reason shown when it cannot be sent yet.
* Settings/account/notifications: Let somebody remove a phone number kept while text messages are unavailable on their account.
* API: Added an endpoint to remove the setup of a notification channel, and said on every channel whether another code may be sent.
* Settings and vaults: Drew every section that deletes what a screen is about (a vault, a contact, a template, a type) as a red box with a solid red button, the same on every screen.
* Settings and vaults: Kept a deletion that is refused in its red box, its button dimmed with the reason beside it.
* Settings and vaults: Showed every delete button in a list or inside a section in red text, where most of them had been drawn in black.
* UI: Made the label of solid red buttons readable in the dark theme.
* Settings/account/locations: Added the places of the account (a house, a room, a shelf, a box), each optionally inside another, with an emoji and an address.
* Settings/account/locations: Refused to delete a location that still holds other locations, saying how many must be moved first.
* API: Added endpoints to list, read, add, change and delete the locations of the account, each answered with its full path and the address it falls back on.
* MCP: Added tools that let an assistant list, read, add, change and delete the locations of the account.
* Settings: Renamed the Personalisation group of the sidebar to Contacts and types, and moved Locations into a Possessions group of its own below it.
* Settings/account/possession types: Added the kinds of things an account owns, each with its fields standalone or in named groups, edited in place, reordered, and exported or imported as a JSON file.
* API: Added endpoints to list, read, add, change, delete, export and import possession types, and to manage their groups and fields.
* MCP: Added tools that let an assistant manage possession types, their groups and their fields, and export or import them.
* Settings/account/possession types: New accounts start with 25 possession types, from comics and wine to cars and homes, each with its own fields.
* Settings/account/possession types: Existing accounts receive the same possession types when the release is deployed.
* Vaults: Split the vault sidebar into sections, listed a kind of profile only in a vault set up for it, and offered All possessions.
* API: Added endpoints to list, read, record, change and delete possessions in a vault, to order the featured ones, and to write the values of their fields.
* MCP: Added tools that let an assistant manage possessions, their order and the values of their fields.
* Settings/account/possession types: Deleting a possession type now deletes its possessions, and says how many.
* Settings/account/possession tags: Added possession tags, words with a colour that the account will put on its possessions, managed from the settings, the API and MCP.
* Settings/account/possession conditions: Added possession conditions, the states a possession can be in from best to worst, with a colour and an optional icon. Every account starts with six (New to Broken), and they are managed, reordered and deleted from the settings, the API and MCP.
* Vaults/possessions: Added the Add a possession screen: a name, a searchable type with its fields, where it is kept, how it was acquired, its tags and whether it is featured, with a place kept for photos.
* Possessions: A possession records how it was acquired, from whom, when and for what declared value, and carries any of the account's tags, through the screen, the API and MCP.
* Settings/account/possession tags: Deleting a tag says how many possessions carry it, and takes it off them.
* Vaults/possessions: All possessions explains possessions while the vault holds none, offers the account's types as a way into the form, and names the account's locations.
* Possessions: A possession type carries an icon, set on the 25 defaults and chosen in the settings, through the API, MCP, export and import.
* Vaults/possessions: All possessions lists the vault's possessions, featured ones first, and browses them by location through a tree of the account's locations, with counts, declared values per currency and a split by place.
* Vaults: The sidebar counts the possessions of the vault beside All possessions.
* Possessions: The API and MCP list the possessions kept at a location or anywhere inside it.
* Settings/locations: A new account starts with a house and five rooms inside it, named in the language chosen at sign up, and accounts that had no location receive them too.
* Vaults/possessions: Each possession has a page with its type, location, tags and an Overview of its description, field values, declared value and facts, lists the sections still to come, and lets somebody feature, unfeature or delete it.
* Vaults/possessions: The Transactions section of a possession records purchases, sales, exchanges, gifts, inheritances, refunds, fees, taxes and shipping, with their figures, currency, counterparty, reference, link and note.
* Vaults/possessions: The Transactions section reads the acquisition date, acquisition price and costs since from the transactions, and filters ownership changes from money only ones.
* Vaults/possessions: A transaction can be edited and deleted, with a warning naming the transaction that becomes the acquisition.
* Vaults/possessions: Each section of a possession page takes a colour of its own, and the page uses the full width.
* App-wide: A currency picker lists every currency by flag and code, in the transaction form and the Add a possession form.
* Possessions: How a possession was acquired is read from its transactions, and every acquisition recorded before became a transaction.
* Possessions: The API and MCP list, show, record, change and delete the transactions of a possession.
* Vaults/possessions: Tags are added, created and removed from the page of a possession, and removing one asks first.
* Vaults/possessions: An Insurance section, under Transactions, records how a possession is insured, one record per policy period, compares the insured value with the declared value and warns when it is lower.
* Possessions: The API and MCP list, show, record, change and delete the insurance records of a possession.
* Vaults: The vault column groups its destinations under People, Things and Knowledge, the last one empty for now.
* Vaults/possessions: A Maintenance section, under Provenance, records the work done on a possession, one record per job, with the condition before and after, and marks the latest job overdue when its next due date has passed.
* Possessions: The API and MCP list, show, record, change and delete the maintenance records of a possession.
* Vaults/knowledge: Knowledge keeps what is worth remembering that is not a person or a possession, in folders of notes and lists, and the vault column counts its notes and lists.
* Vaults/knowledge: Folders group notes and lists, and can be added, renamed, reordered and deleted, their contents moved to another folder or deleted with them, the last folder always staying.
* Vaults/knowledge: Notes hold Markdown text with headings, bullets, quotes, bold and web links, and their tasks can be ticked while reading.
* Vaults/knowledge: Lists hold items with columns their owner names, adds, renames, reorders and removes, each cell holding text.
* Vaults/knowledge: Search finds a note or a list holding every word typed in its title, text, description or cells, and Contents lists every folder, note and list with the headings of each note.
* Knowledge: The API and MCP list, search, read, write, change and delete folders, notes, lists, columns and items.
* Docs: The guide explains Knowledge, its folders, notes and lists, and how to find what was written.
* Settings/account/security: Listed every device signed in to the account, with the one in hand marked.
* Settings/account/security: Let somebody sign out any other device, which also ends remembered sign in on every device.
* Settings/account/security: Let somebody with a password sign out every device but the one in hand at once, remembered ones included.
* Vaults/contacts: Let somebody add a new category to a contact while editing it, created only when the contact is saved.
* Vaults/contacts: Picked the existing category when a typed one matches it whatever its case, and refused one that is no longer offered.
* Vaults/people: Let somebody narrow the people of a vault to one or more categories, with how many people hold each.
* CardDAV: Synchronised a contact's categories with devices both ways through the vCard CATEGORIES property.
* Settings/account/imports: Imported Monica 4 tags as categories rather than as a note, and removed the ones an import added when it is rolled back.
* API: Added an endpoint to save a section of a contact, which can add new categories as it saves.
* API: Added an endpoint listing the categories held in a vault, and a categories filter on the list of contacts.
* API: Returned the categories a contact holds with every contact.
* MCP: Let the contact list tool narrow the people of a vault to some categories.
* Vaults/groups: Let somebody gather contacts into groups such as households and teams, behind a flag until groups are released.
* Vaults/groups: Recorded when each member joined and left a group, with their role.
* Vaults/contacts: Listed the groups somebody belongs to on their page.
* Vaults/contacts: Put joining and leaving a group on the contact's timeline.
* Vaults/contacts/share-links: Let a share link show the names of the contact's groups.
* Vaults/contacts/merge: Moved and folded group memberships when two contacts are merged.
* CardDAV: Synced groups with phones as group cards, both ways.
* API: Added the group endpoints and the matching MCP tools.
* Settings/account/transfer: Carried groups and their members through an account export and import.
* Settings/account/life-event-types: Called a set of fields a block, so a group always means a group of people.
* Vaults/contacts: Let somebody tick the groups a contact is in from their page, joining and leaving today.
* Vaults/contacts: Let somebody create a group from a contact's page with that contact already in it.
* Vaults/groups: Exported a group and its current members as one vCard file.
* Vaults/groups: Moved deleting a group to the screen that edits it.
* Vaults/groups: Addressed a group by a readable slug built from its name, the way contacts are, with its uuid still answering.
* App-wide: Offered full access to a free account in a banner at the top of the screens, which its reader can hide for good.
* API: Added an endpoint that hides the offer of full access, and said on the user whether and when it was hidden.
* Vaults/duplicates: Paused the search for duplicates in a vault while an import writes into it, and searched that vault once when the import ends.
* Everywhere: Asked search engines to leave out every page except the documentation, the guide and the marketplace.
* Shared links: Asked search engines not to index a private link or its password form, nor follow the links on them.
* Docs: Gave every documentation, guide and marketplace page a description, a canonical address and link preview tags.
* Instance: Added `MONICA_SEARCH_ENGINE_INDEXING` to keep every page of an instance out of search engines.
* UI: Added help bubbles, a question mark that opens a short explanation of a setting and a button to its full guide in the help centre.
* Settings/account/profile: Added a help bubble beside the email address explaining what the address is used for and how a new one is confirmed.
* Settings/account/security: Rebuilt the help bubble on the API key form with a title and a link to the API keys guide.
* Help bubbles: Opened the guide at the section of the help page that answers the question, when there is one.
* Settings/account/security: Added a help bubble to two-factor authentication explaining the app, security keys and recovery codes.
* Settings/account/security: Added a help bubble to connected assistants explaining what an assistant is and what it can do.
* Help: Explained in the two-factor guide how to use a security key instead of a code.
* Settings/account/security: Shortened the password and outside provider sections, and removed the repeated notice that a passkey skips the two-factor code.
* Settings/account/security: Moved the address for contacts and calendar applications out of the API keys panel into its own section, with a help bubble saying what it syncs.
* Settings/account/preferences: Added a help bubble to the time zone explaining that reminders keep the time zone they were created with.
* Settings/account/notifications: Added a help bubble to the email channel saying sign in links and security emails still arrive when it is off.
* Settings/account/entity-types: Added a help bubble explaining what a kind of record is.
* Settings/account/templates: Added a help bubble explaining what the choice of what a template describes decides.
* Settings/account/relationship-types: Added help bubbles on when the direction of a type is fixed, and on why a type you add never feeds the family tree.
* Settings: Removed the descriptions under several page titles that repeated what the screen already says.
* Top bar: Replaced the full access offer with a strip showing the free plan’s people and vault usage, each meter warning near its limit, with a way to upgrade or hide it for good.
* Vaults/groups: Split a group's page into an overview, a members tab and a files tab.
* Vaults/groups: Let somebody record an activity on a group, with the members who were there, so it lands on each of their pages.
* Vaults/groups: Let somebody keep notes about a group, shown in the group's shared history and on nobody's own page.
* Vaults/groups: Let somebody set reminders about a group, stopped when the group is deleted and brought back when it is restored.
* Vaults/groups: Let somebody keep files with a group, counted against the account's storage.
* Vaults/groups: Showed how many of a group's activities each member came to.
* Vaults/contacts: Named the group an activity was recorded on, on the timeline of each person who was there.
* Settings/transfer: Carried a group's notes, files, activities and reminders through the account export and import.
* API: Added endpoints to read and write the notes of a group.
* API: Added endpoints to list a group's activities and record one with the people who were there.
* API: Added endpoints for the reminders about a group, their dates and their answers.
* API: Added endpoints to list, upload, download and remove the files kept with a group.
* API: Named the group a life event or a reminder belongs to in what the API answers.
* MCP: Added tools for the notes, activities, reminders and files of a group.
* Auth: Let an instance offer any OpenID Connect provider as a way to sign in, under a name its operator chooses.
* Auth: Let an instance offer Keycloak, Auth0 and Okta as ways to sign in.
* Auth: Carried Microsoft sign in through OpenID Connect, and let an operator restrict it to one organisation.
* Auth: Sent somebody back with an explanation when a provider cannot be reached, instead of an error page.
* Admin/configuration: Added the settings of the new sign in providers to the instance settings.
* Support: Let somebody ask the people running the instance for help from inside the application, in one of five categories, with files that do not count against their storage.
* Support: Let somebody follow their requests, reply in them, mark them solved and reopen them under the same number.
* Admin/support: Added a support queue to the admin space, with views by status, filters, the account behind each request, internal notes and a status history.
* API: Added endpoints to open, list, read, answer and close support requests, and endpoints for administrators to work the queue with a key holding the administration scope.
* MCP: Added tools to open and follow support requests, and tools for administrators to work the support queue.
* Auth: Let an instance offer Apple as a way to sign in, once its package is installed.
* Admin/configuration: Added the Apple settings to the instance settings, with a notice when its package is missing.
* Admin/search: Added a screen showing which search engine the instance uses, whether it answers, how many documents each index holds beside the records the instance holds, and the total size of the indexes where the engine reports it.
* Admin/search: Let an administrator rebuild one search index, after a warning and a credential, written down in the administrator record.
* Possessions: Let somebody edit a possession from its page, with the values of its fields, all saved together or not at all.
* Vaults/possessions: A Valuations section records what a possession is worth over the years, never edited once recorded; the latest by date is its current value, read by the Overview and the Insurance section in place of the declared value.
* Possessions: The API and MCP list, show, record and delete the valuations of a possession, and the API attaches and removes their documents.
* Possessions: The API and MCP give each possession its current value, and list possessions compactly (name, status, type, location and current value) for a quick look at everything a vault holds.
* Vaults/possessions: A Provenance section records where a possession comes from, who has owned or held it and what proves it, oldest first, each date as precise as it is known; an event holds no money and may point at the transaction recording what it cost.
* Possessions: The API and MCP list, show, record, change and delete the provenance events of a possession.
* Vaults/possessions: A Locations section records where a possession is kept now and every stay since, newest first, with how long each lasted and the gaps between them; moving it closes the current stay and opens the next on the same day, and the location chosen on the possession form follows the same rule.
* Settings/locations: A location any stay of a possession refers to cannot be deleted, so the history of a possession is never lost.
* Possessions: The API and MCP list, show, correct and delete the stays of a possession, and move it elsewhere.
* Vaults/possessions: A Loans section records a possession lent to or borrowed from a contact of the vault, who has it now and when it is due back, with overdue loans flagged; a loan never changes the owner, only one can be active, and it can write two change of custody events into the provenance.
* Vaults/possessions: The contact of a loan is chosen from the vault's contacts, or written down with the loan in one step.
* Vaults/contacts: A contact's page lists the possessions they have had or lent; merging contacts carries their loans, and undoing the merge gives them back.
* Possessions: The API and MCP list, show, record, change and delete the loans of a possession.
* Auth: Registration opens on a password, and a passkey is offered under the button as "Use a passkey instead" wherever the connection and the browser can create one.
* Auth: The registration screen no longer warns about passkeys over a connection that is not secure.
* Reminders: The API and MCP list the dates of a whole vault (overdue, today, upcoming or history), the same ones as the vault dashboard.
* Reminders: The API and MCP list a vault's birthdays only, including those nobody asked to be reminded of, with the age each person turns.
* Example account: Filled the vault's Knowledge with eight folders of notes and lists.
* Contacts: Let somebody download or copy a contact as one Markdown document, to keep it or hand it to an assistant, with the same document over the API and the MCP server.
* MCP: A connected assistant now receives every capability in one listing, so a client that reads only the first page no longer misses most of them.
* MCP: The server tells an assistant how to add a relative without a record of their own, named or not.
* MCP: The server tells an assistant how to record an object somebody owns as a possession.
* Home: While registration is closed and the waiting list is switched on, a visitor can leave an email address at the root address to wait for an account.
* Admin/waiting list: An administrator can admit a waiting address, which emails a link that lets that person alone create an account while registration stays closed.
* Admin/waiting list: An administrator can admit a given number of the oldest waiting addresses at once.
* Admin/waiting list: An administrator can remove an address from the waiting list, which ends the link it was sent.
* API: The register endpoint accepts an admission from the waiting list while the instance refuses new accounts.
* Admin/billing: Added a screen showing what is on sale through Stripe, and which confirmations Stripe sends and has sent to the instance.
* Admin/billing: Showed the figures of the business on that screen: who holds full access and through what, the state of the subscriptions, the payments of this month and the last, and the refunds and disputes that ended access.
* Admin/billing: Let an administrator read the Stripe catalogue again instead of waiting for the hour, written down in the administrator record.
* Vaults/people: The list of people, its pickers and the API order names the way the language of the account files them: by given name, after a particle, with each letter of the language kept apart, or by a kana reading.
* MCP: An assistant can delete a contact, read and choose the columns of the people screen, and create, rename, reorder, stop offering and delete value lists and their values.
* API: Value lists and their values can be created, renamed, reordered, stopped and deleted, as on the settings screen.
* Field values: A field that is not in the section, or a repeated row carrying a key it does not know, is refused instead of silently ignored, and the row shape is documented for the API and the MCP server.
* Field values: "I do not know the year" is kept on a date inside a repeated field.
* Durations: A duration field and the duration of a life event go up to a year, and read in weeks, days, hours and minutes.
* Account settings: Deleting an account now works whatever it holds, including contacts linked to one another, a template chosen as the default of a vault and a listing somebody else installed.
* Account settings: A deletion that cannot be completed now changes nothing and tells the person nothing was deleted, for the owner and for an administrator.
* Account settings: The files of a deleted account are removed from the disk only once the account itself is gone, and a file that stays behind is reported.
* Life events: A life event records whether you were there, through an "I was there" switch that starts where its type suggests, and only one you were there for moves Last in touch, whatever its type, in the panel, the API and the MCP server.
* Life events: The details of the life event panel are laid out one per line, with a duration in minutes or hours and short choice lists as buttons, and the other people are added under Who else was there, with nobody chosen in advance on the dashboard.
* Hosting: An instance connected to Sentry counts accounts created and deleted, sign-ins accepted and refused, emails sent, assistant tool calls, and account imports, account exports and vCard exports, without sending anything personal.
* Hosting: The Docker image includes the Excimer extension, so setting a profiling share in Sentry shows where a slow request or job spends its time.
* Hosting: The example environment file lists the Sentry settings, and a monitoring page explains what is measured and how to turn on profiling.
* Admin/support: An administrator can keep a reply to a support request as a draft, shared by the administrators, then send it or discard it. The person who asked sees nothing and is not emailed until it is sent, and the queue marks the requests holding one. The API and the MCP server can save, send and discard a draft too.
* Life events: A contact’s timeline and the vault timeline name you last in the list of people when you were there, as in With Dwight and you, without adding your own contact to the life event.
* Keep in touch: A contact can carry a rhythm, from every week to every year or a number of days, and Monica suggests reconnecting once that long has passed since Last in touch, or since the rhythm started.
* Keep in touch: A suggestion can be snoozed until tomorrow, for a week, for a month or until a chosen day, without changing Last in touch or the rhythm.
* Keep in touch: Each vault has a Keep in touch page listing who needs attention, who is upcoming and everybody with a rhythm, with snooze, frequency and turn off on each row, and its dashboard has a Keep in touch tab.
* Keep in touch: A daily or weekly email lists the people who need attention across the vaults, chosen on the new Last in touch settings screen, and never sent when nobody needs attention.
* API/MCP: Rhythms, snoozes and the Keep in touch list can be read and changed through the API and the MCP server, and the notification preferences carry the Keep in touch email.
* Vaults/keep in touch: Each vault has a Keep in touch board above People, with one column per rhythm and one for the people not decided yet, where a person is moved by dragging their card or with its Move button, and the last move can be undone.
* Keep in touch: A span longer than two years now reads in years rather than in months.
* API/MCP: One lane of the Keep in touch board can be listed, with the count of every lane, through the API and the MCP server.
* Contacts: A contact can be marked as deceased from the menu of their page, with what is known of the date, a choice to keep or suspend each reminder, an optional life event and an optional reminder on the anniversary, and nothing about them is deleted or archived.
* Contacts: The date of death can be changed, which moves the anniversary reminder, and the deceased status can be removed, which reactivates the reminders the death suspended.
* Contacts: A deceased contact shows their age at death on their page when the years are known. The Deceased mark also appears in the list of people, in search, in relationships, in the family tree and in contact pickers. The list of people can be filtered by living or deceased contacts.
* Reminders: A reminder suspended when its contact was marked as deceased is listed with the reason on the contact page and the reminders screen, and can be reactivated on its own.
* Keep in touch: A deceased contact is left out of every Keep in touch list, count and email, and their rhythm comes back if the status is removed.
* API/MCP: A contact carries is_deceased and deceased_on, can be marked as deceased, have the date changed and the status removed, and a reminder suspended by a death can be reactivated, through the API and the MCP server.
* Imports: An export carries the deceased state and the reminders it suspended, a Monica 4 import marks a dead contact as deceased, and contacts imported from Monica 4 before this are marked from their imported death.
* Settings/value lists: The Currencies list picks any currency in use today from the standard, named in the reader's language, and every amount of a possession is counted in one of its currencies, in list order. `GET /currencies` and the list-currencies tool give the same list.
* Possessions: The currency picker shows each code with its localized name when available, and shows only the selected code beside the amount.
* Life events: A life event you were at with somebody else records whether you met in person, suggested by its type and never applied to life events recorded before. Every contact page shows Last seen, the day of the latest such meeting at the precision it is known to, linked to the life event, beside Last in touch. The API, the MCP server, exports and imports carry the answer, the default of each type and Last seen.
* Admin/configuration: Testimonials can be switched on or off in Instance settings, off by default through TESTIMONIALS_ENABLED, with a warning that says how many testimonials exist and that all are kept before it is switched off.
* Settings/testimonials: A person can share one testimonial with a display name, an optional website and photo and an agreement for publication on monicahq.com, follow it from review to the website, edit and resubmit it, and withdraw it at any time.
* Admin/testimonials: Administrators review testimonials in five views, approve or reject with a reason the author reads, copy what the website may show, mark one as published and confirm the removal of one its author withdrew.
* Account deletion: Deleting an account deletes its unpublished testimonials with their photos, and leaves a published one in the removal queue with no link left to the account.
* API/MCP: Testimonials, their moderation and their removal can be done through the API and the MCP server.
* Contacts: Resolve people in a vault by exact email address or phone number through REST, MCP, or the command line.
* Life events: Open the calendar from the date field and see the selected date in your preferred format.
* Self hosting: Supported Laravel Octane, with a Docker image that keeps Monica loaded between requests.
* Settings/preferences: A contact without a photo can be drawn with the Gravatar of one of their email addresses, off by default and turned on in Preferences with a help bubble and a guide section. Monica fetches and caches the picture itself, sending Gravatar only a hash of the address, and never a sensitive one.
* API/MCP: uses_gravatar can be read and changed through the API and the new get-me and update-my-preferences tools, and the picture of a contact is always an image (photo, Gravatar or initials as SVG), named by X-Avatar-Source, with avatar_url on every contact.
* Contacts: Added recurring dates written in the Chinese, Korean, Hebrew, Islamic civil, Islamic Umm al-Qura or Persian calendar.
* Contacts: Added the next Gregorian day beside a recurring date written in another calendar.
* Contacts: Added the birthday line counting years in the calendar the birthday is written in.
* Reminders: Added once and yearly reminders that follow the calendar a date is written in.
* Smart lists: Added date conditions that find recurring dates written in another calendar.
* CalDAV: Added one event per year for a recurring date written in another calendar.
* CardDAV: Added the calendar of a recurring date to synchronised cards.
* API: Added endpoints listing calendars, the months of a year and the days a date comes round.
* API: Added the calendar of a recurring date to field values, read and written.
* MCP: Added tools listing calendars, the months of a year and the days a date comes round.
* Settings/export: Added the calendar of a recurring date to account exports and imports.
* Vaults/possessions: Added the main photo of a possession beside its name in the list of possessions.
* Self hosting: The setup command waits up to a minute for the database and creates a missing SQLite file.
* Vaults/knowledge: Added the export of a note as a PDF, through the print window of the browser.
* Accounts: New accounts receive their default life event types with far fewer database queries.
* Vaults/life events: Added an optional end date to life events, from the dashboard, the page of a contact and the page of a group.
* Vaults/life events: Timelines show both dates and the number of days of a life event that lasts several days.
* Vaults/life events: Last in touch moves forward each day of a life event that lasts several days, and stops on its last day.
* Vaults/life events: Added days to the units of the duration of a life event.
* API and MCP: Added the end date to the creation and the update of a life event.
* Admin/support: The support queue lists the newest requests first, in the admin space, the API and the MCP server.
