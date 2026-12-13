---
id: import.monica-classic
title: Migrer depuis Monica classic
description: Exportez vos données de Monica classic dans un fichier JSON, lisez-le dans Monica, choisissez le coffre qui l’accueille et vérifiez ce qui a été importé.
slug: migrer-depuis-monica-classic
section: pour-commencer
last_updated: 2026-12-11
---

# Migrer depuis Monica classic

Reprenez dans cette version de Monica les personnes que vous aviez enregistrées dans Monica classic, la version précédente.

Monica classic s’appelle aussi Monica 4, et c’est le nom qu’emploient les écrans d’import. La migration se fait en deux temps : vous exportez vos données de Monica classic dans un seul fichier, puis vous importez ce fichier ici. Rien n’est écrit dans Monica tant que vous n’avez pas vu ce que contient le fichier et choisi où il va, vous pouvez donc lire le fichier d’abord et décider ensuite.

## Avant de commencer

- **Un compte Monica.** Si vous n’en avez pas encore, suivez d’abord @doc(start.create-account).
- **L’accès à votre compte Monica classic.** Vous devez vous y connecter une dernière fois, pour demander l’export.
- **Un coffre pour les données, ou de la place pour un nouveau.** L’import écrit tout dans un seul @doc(concepts.model, "coffre"), soit un coffre que vous avez déjà, soit un nouveau qu’il crée. La formule gratuite limite le nombre de contacts et de coffres d’un compte, comme le liste @doc(reference.limits). Si le fichier contient plus de contacts que la formule n’en permet, ou si un nouveau coffre dépasserait la limite, Monica refuse de démarrer et indique quelle limite bloque.

## Exporter vos données depuis Monica classic

Monica classic propose deux exports. Choisissez **Exporter en JSON**. L’export SQL est destiné aux personnes qui gèrent Monica classic sur leur propre serveur, et Monica ne sait pas le lire.

::::steps
:::step title="Ouvrir l’écran d’export"
Connectez-vous à Monica classic, ouvrez **Paramètres**, puis choisissez **Exporter les données**.
:::

:::step title="Demander l’export JSON"
Sous **Exporter en JSON**, choisissez **Exporter en JSON**. Monica classic indique **Votre export a été envoyé**, et l’export apparaît sous **Derniers exports** avec l’état **Envoyé**.

::screenshot{label="L’écran Exporter les données de Monica classic, avec les boutons Exporter en SQL et Exporter en JSON, et un export JSON listé comme Envoyé sous Derniers exports" src="1-classic.settings.export.webp"}
:::

:::step title="Attendre l’e-mail"
La préparation du fichier prend quelques minutes. Monica classic vous envoie un e-mail quand il est prêt.

::screenshot{label="L’e-mail de Monica classic indiquant que l’export des données est prêt à être téléchargé, avec un bouton Télécharger l’export" src="2-classic.email--export-ready.webp"}
:::

:::step title="Télécharger le fichier"
Choisissez **Télécharger l’export** dans l’e-mail, ou **Télécharger** à côté de l’export sur l’écran **Exporter les données**. Vous obtenez un fichier se terminant par `.json`. Gardez-le à un endroit où vous le retrouverez.
:::
::::

:::warning
Le fichier n’est pas chiffré. Il contient tout ce que renferme votre compte Monica classic : quiconque se le procure peut tout lire. Supprimez-le une fois l’import terminé.
:::

## Lire le fichier dans Monica

Monica lit d’abord tout le fichier et vous dit ce qu’il contient. Cette étape n’écrit rien.

::::steps
:::step title="Ouvrir l’import"
Dans Monica, ouvrez vos paramètres et choisissez **Importer**.
:::

:::step title="Choisir le fichier"
Choisissez le fichier `.json` que vous avez téléchargé dans **Le fichier à importer**, puis choisissez **Lire ce fichier**. Monica vous demande d’abord votre mot de passe ou votre clé d’accès, parce que le fichier contient tout un compte. Le fichier peut peser jusqu’à 512 Mo.
:::

:::step title="Vérifier ce que contient le fichier"
L’écran **Import depuis Monica 4** s’ouvre. Sous **Ce que contient le fichier**, Monica compte chaque type d’élément du fichier : contacts, rappels, notes, événements de vie, relations, etc. Quand un élément ne sera pas importé, le décompte le précise à côté.

::screenshot{label="L’écran Import depuis Monica 4, indiquant que le fichier est lu, avec Ce que contient le fichier listant le nombre de contacts, de rappels, d’appels, d’événements de vie, d’adresses, de notes et d’autres types" src="3-settings.accountImports.show--file-read.webp"}
:::
::::

Si Monica ne peut pas lire le fichier, elle dit pourquoi, et rien n’est écrit. La raison la plus fréquente est un fichier qui n’est pas un export JSON de Monica classic, comme l’export SQL. Exportez de nouveau en JSON et envoyez le nouveau fichier.

## Pourquoi certains éléments ne seront pas importés

Sous **Pourquoi certains éléments ne seront pas importés**, Monica donne la raison et le nombre d’éléments que chacune concerne. Les deux que vous verrez le plus souvent sont celles-ci :

- **La même relation, vue de l’autre côté, a été importée une seule fois.** Monica classic enregistrait chaque relation deux fois, une depuis chaque personne. Ross est le parent d’Emma, et Emma est l’enfant de Ross : Monica l’enregistre une seule fois, et cela apparaît sur les deux pages.
- **Rien de ce type n’est conservé dans un coffre.** Certains éléments appartenaient au compte Monica classic plutôt qu’aux personnes qu’il contient, comme ses autres utilisateurs, son historique de modifications et ses règles de rappel. Monica n’a pas de place pour eux dans un coffre.

Lisez cette liste avant de commencer. Si un élément qui vous importe y figure, vous pouvez quand même garder le fichier et décider plus tard.

## Choisir où va le fichier

::::steps
:::step title="Choisir un coffre"
Sous **Où va le fichier**, dans **Coffre**, gardez **Un nouveau coffre** pour tout mettre dans un coffre à part, et donnez-lui un nom dans **Nom du nouveau coffre**. Ou choisissez un coffre que vous avez déjà pour y ajouter les personnes.

::screenshot{label="Le panneau Où va le fichier, avec Un nouveau coffre choisi, le nom Monica 4 pour le nouveau coffre, Je ne suis aucun d’eux choisi sous Lequel de ces contacts est vous, le stockage restant, et le bouton Démarrer l’import" src="4-settings.accountImports.show--where-it-goes.webp"}
:::

:::step title="Indiquer quel contact est vous"
Dans **Lequel de ces contacts est vous**, choisissez le contact qui vous représente dans Monica classic, s’il y en a un. Ce contact vous rejoint dans le coffre, et rien de ce que vous aviez déjà enregistré sur vous n’est écrasé. Sinon, choisissez **Je ne suis aucun d’eux**.
:::

:::step title="Démarrer l’import"
Choisissez **Démarrer l’import**. Monica affiche sa progression et écrit le fichier dans le coffre. Vous pouvez quitter l’écran : Monica vous envoie un e-mail quand c’est terminé.
:::
::::

Quand votre formule permet un coffre de plus, un nouveau coffre est le choix le plus prudent la première fois. Tout ce qui vient de Monica classic reste ensemble, et si le résultat n’est pas celui que vous vouliez, vous pouvez supprimer ce coffre sans toucher à rien d’autre, comme l’explique @doc(vaults.delete).

Si vous ne voulez pas continuer, choisissez **Jeter cet import** au bas de l’écran. Le fichier envoyé est supprimé, et rien n’a été écrit dans aucun coffre. Un fichier que vous ne démarrez ni ne jetez est jeté au bout de sept jours.

:::note
Si vous importez deux fois le même fichier, Monica vous avertit qu’il a déjà été importé. L’importer de nouveau ajoute une seconde copie de tout ce qu’il contient.
:::

## Vérifier ce qui a été importé

Quand l’import est terminé, l’écran indique **L’import est terminé** et affiche **Ce qui a été importé**, type par type, avec ce qui a été importé et ce qui a été laissé de côté.

::screenshot{label="L’écran Import depuis Monica 4 terminé, avec le tableau Ce qui a été importé listant pour chaque type combien d’éléments ont été importés et combien ont été laissés de côté" src="5-settings.accountImports.show--finished.webp"}

Sous **Ce qui a été laissé de côté, et pourquoi**, Monica liste les éléments qui n’ont pas été importés, chacun avec sa raison. Par exemple, un rappel pour une date unique déjà passée est laissé de côté, de même que les photos et les documents quand cette Monica ne conserve pas de fichiers.

Choisissez **Ouvrir le coffre** pour voir vos personnes. Vous pouvez retrouver l’import à tout moment sous **Imports précédents**, sur l’écran **Importer**.

Si vous arrêtez un import en cours avec **Arrêter l’import**, Monica supprime tout ce qu’elle avait déjà écrit, et votre compte est comme avant le début de l’import.

## Quoi faire ensuite

- Parcourez vos personnes dans le coffre, comme le montre @doc(contacts.list).
- Si la même personne était déjà dans Monica, @doc(duplicates.review) les retrouve pour vous.
- Lisez @doc(concepts.model) pour voir comment sont organisées les personnes que vous avez importées.
