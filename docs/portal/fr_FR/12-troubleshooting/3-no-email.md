---
id: troubleshoot.no-email
title: Je ne reçois pas d’e-mails
description: Vérifiez vos courriers indésirables, votre adresse et l’historique des e-mails envoyés pour savoir pourquoi un e-mail de connexion, de mot de passe ou de rappel n’est pas arrivé.
slug: je-ne-recois-pas-d-e-mails
section: depannage
last_updated: 2026-12-20
---

# Je ne reçois pas d’e-mails

Un e-mail que vous attendiez de Monica n’est pas arrivé : un lien de connexion, un lien de mot de passe, une confirmation ou un rappel.

## Vérifier de votre côté

1. **Attendez une minute.** Les e-mails peuvent prendre un moment.
2. **Regardez dans vos courriers indésirables**, et dans tout autre dossier où votre programme de messagerie range les messages.
3. **Vérifiez l’adresse.** Ouvrez vos paramètres et choisissez **Profil**. Monica écrit à l’adresse affichée là, et seulement celle-là.
4. **Redemandez.** Un nouveau lien remplace l’ancien : ouvrez donc l’e-mail le plus récent.

## Vérifier si Monica l’a envoyé

Si vous pouvez vous connecter, ouvrez vos paramètres, choisissez **Historique**, et regardez **E-mails envoyés**. @doc(account.logs) l’explique.

- **L’e-mail est indiqué comme Distribué.** Votre fournisseur de messagerie l’a accepté. Regardez de nouveau dans les courriers indésirables, ou interrogez votre fournisseur de messagerie.
- **Il est indiqué comme Rejeté.** Il n’a pas pu être distribué. Vérifiez l’adresse dans votre profil.
- **Il est indiqué comme En cours d’acheminement.** Monica l’a envoyé. Certaines instances n’apprennent jamais ce qui s’est passé ensuite : cela peut donc rester ainsi, même pour un e-mail arrivé.
- **Il n’est pas listé du tout.** Il n’a jamais été envoyé. La section suivante s’adresse à la personne qui gère votre Monica.

## Pour la personne qui gère l’instance

Quand aucun e-mail ne part, vérifiez ceci, dans l’ordre :

1. **Un processus de file d’attente tourne, et sert les files `high` et `low`.** Chaque e-mail que Monica envoie attend dans la file `high`, sauf le message de test d’un canal de notification, qui part aussitôt, et le résumé quotidien et l’e-mail Garder le contact, qui partent de la file `low`. Sans processus qui traite ces files, rien n’est envoyé.
2. **Un service de messagerie est configuré.** Vérifiez les paramètres de messagerie de l’instance, dans l’environnement ou sur l’écran de configuration de l’administrateur.
3. **Le mailer n’écrit pas dans le journal.** Avec le mailer `log`, les e-mails sont écrits dans le journal de l’application au lieu d’être envoyés. C’est utile sur une machine de développement, et jamais ce que vous voulez en production.

Un e-mail de rappel demande aussi que le planificateur tourne chaque minute, comme l’explique @doc(troubleshoot.reminder-not-received).

Sur monicahq.com, contactez-nous si un e-mail que vous attendez continue de manquer.
