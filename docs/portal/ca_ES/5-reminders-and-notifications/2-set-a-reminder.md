---
id: reminders.create
title: Crea un recordatori
description: Demana a Monica que t’avisi sobre una persona el dia i l’hora que triïs, una sola vegada o amb una periodicitat.
slug: crea-un-recordatori
section: recordatoris-i-notificacions
last_updated: 2027-01-01
---

# Crea un recordatori

Demana a Monica que t’avisi d’alguna cosa relacionada amb una persona, el dia que triïs, una sola vegada o una vegada i una altra.

Imagina que Joey té una audició la setmana vinent, i vols recordar-te de preguntar-li com ha anat. Afegeixes un recordatori a la pàgina de Joey, i Monica t’avisa aquell dia.

Un recordatori que afegeixes aquí pertany a un contacte. Els recordatoris sobre una tasca els afegeix un assistent o un script, com explica @doc(tasks.overview). Monica t’avisa el dia mateix, a l’hora que triïs, una vegada per cada canal que hagis activat. Mai no envia res abans del dia.

## Aniversaris i altres dates

No necessites aquesta pàgina per a un aniversari. Quan escrius una data a una secció d’un contacte, com ara **Aniversari**, marca **Recorda’m aquesta data**, i Monica construeix el recordatori a partir de la data mateixa. @doc(start.first-contact) ho mostra. Un recordatori construït així segueix la data: si canvies l’aniversari, el recordatori es mou amb ell. La mateixa casella és sota cada data d’un perfil, com ara l’aniversari d’un animal de companyia: @doc(profiles.add) mostra on.

Fes servir els passos següents per a tota la resta.

## Afegeix un recordatori

::::steps
:::step title="Obre el formulari"
A la pàgina de Joey, tria la pestanya **Resum**. Al plafó **Recordatoris**, tria **Afegir**. S’hi obre un formulari curt.

Per veure el formulari complet, tria **Tots els recordatoris sobre Joey** a la part baixa del plafó, i després **Afegeix un recordatori**.
:::

:::step title="Indica de què tracta"
A **Què hauria de dir** (**Què vols que et recordem?** al formulari curt), escriu `Pregunta-li a Joey com ha anat l’audició`. Aquest és el text de la notificació que reps.

::screenshot{label="El formulari Afegeix un recordatori, amb Què hauria de dir, Data, Hora local, Cada quant i Fus horari" src="1-contacts.reminders.new.webp"}
:::

:::step title="Tria el dia"
A **Data**, tria el primer dia en què vols rebre l’avís. No pot ser al passat, i si tries avui, l’hora que triïs encara ha de ser per venir.
:::

:::step title="Tria cada quant"
A **Cada quant** (**Repetició** al formulari curt), tria **Una vegada i prou**, **Cada setmana**, **Cada mes** o **Cada any**. Per a un recordatori periòdic, **Cada tants** fixa l’interval: **Cada mes** amb `3` t’avisa cada tres mesos.
:::

:::step title="Tria l’hora"
A **Hora local**, tria l’hora a la qual vols rebre l’avís. La predeterminada són les 9:00. Al formulari curt, tria **Canvia** al costat de **Hora de l’avís** per veure l’**Hora** i el fus horari.
:::

:::step title="Afegeix-lo"
Tria **Afegir el recordatori**, o **Afegeix el recordatori** al formulari curt.
:::
::::

Monica diu **S’ha afegit el recordatori.** i el llista al plafó **Recordatoris** del contacte i als **Recordatoris** de la caixa forta.

## Fusos horaris

Cada recordatori té el seu propi fus horari, que és el teu quan l’afegeixes. El conserva després, encara que canviïs el teu fus horari més tard o viatgis. Un recordatori per a les 9:00 a Nova York arriba a les 9:00 de Nova York, siguis on siguis.

Tria un altre fus horari a **Fus horari** quan el dia pertany a un altre lloc, per exemple l’aniversari d’un amic a l’altra banda del món.

## Canvia o esborra un recordatori

A la pàgina de recordatoris del contacte, obre el menú del recordatori i tria **Edita**. Pots canviar qualsevol cosa del formulari. Canviar la data, l’hora, el fus horari o cada quant cancel·la les dates que queden per venir i en planifica de noves a partir del nou calendari. Les respostes que ja has donat es conserven.

Un recordatori construït a partir d’un camp de data no té data pròpia per editar. Canvia la data a la secció del contacte, o desmarca **Recorda’m aquesta data** per aturar-lo.

:::warning
Esborrar un recordatori l’atura. No s’envia res més, i les dates que esperen resposta se suprimeixen. Les respostes que ja has donat es conserven. El recordatori espera 30 dies a la paperera de la caixa forta, d’on es pot restaurar.
:::

Per esborrar-lo, obre el menú del recordatori i tria **Esborrar**, i després **Esborra el recordatori**.

## Prova-ho abans del dia

Per veure com és un recordatori quan arriba, obre els **Recordatoris** de la caixa forta, tria **Més** al recordatori, i després **Envia’m una prova** i **Envia’l**. Monica te l’envia per correu a l’instant. No canvia res més, i el recordatori real continua arribant el seu dia.

## Passos següents

- @doc(reminders.answer, "Respon el recordatori") quan arribi el dia.
- @doc(notifications.channels, "Tria com t’avisen").
