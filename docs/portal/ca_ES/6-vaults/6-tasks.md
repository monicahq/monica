---
id: tasks.overview
title: Porta el control del que has de fer
description: Guarda les tasques al costat de les persones i les coses de què tracten, amb un assistent o amb l’API, i deixa que un recordatori te les creï.
slug: tasques
section: caixes-fortes
last_updated: 2027-01-01
---

# Porta el control del que has de fer

Una tasca és una cosa que tens la intenció de fer: reservar taula per a l’aniversari de Monica, tornar a Ross el seu llibre, trucar al veterinari per en Marcel. Viu en una caixa forta, al costat de les persones i les coses de què tracta.

:::note
Les tasques encara no tenen pantalla. Les crees i les completes amb un assistent connectat a Monica, o amb l’[API](/docs/api). La pàgina **Caixes fortes** compta les tasques que queden per fer a cada caixa forta, i els recordatoris sobre una tasca apareixen amb els teus altres recordatoris.
:::

## Què conté una tasca

- **Un títol**, i una descripció més llarga si la vols.
- **Un dia** abans del qual s’ha de fer, o cap. No té hora.
- **De què tracta**: persones, perfils, grups, activitats, béns, notes o llistes de la mateixa caixa forta. Una tasca pot tractar de diversos d’aquests.
- **Qui la fa.** Ets tu, tret que demanis una tasca no assignada a ningú.
- **Altres tasques.** Una tasca pot anar abans d’una altra, o simplement estar-hi relacionada. Monica t’avisa quan una tasca n’espera una altra, i tot i així et deixa completar-la.

## Demana-ho a un assistent

Quan hi hagis connectat un assistent, com mostra @doc(integrations.overview), digues-li què vols amb paraules corrents:

- «Afegeix una tasca per reservar taula per a l’aniversari de Monica abans de divendres, sobre Monica.»
- «Què he de fer aquesta setmana a la meva caixa forta Amics?»
- «Ja he reservat la taula. Marca-ho com a fet.»

## Completa, cancel·la o esborra

**Completa** una tasca quan estigui feta. **Cancel·la-la** quan hi hagis renunciat i en vulguis conservar constància. En tots dos casos es pot reobrir.

:::warning
Una tasca esborrada no va a la paperera. Desapareix per sempre, amb els seus recordatoris. Allò de què tractava es queda.
:::

## Rep recordatoris d’una tasca

Una tasca pot tenir tants recordatoris com vulguis, cadascun en un dia propi. T’arriben pels teus canals habituals, com explica @doc(reminders.how-they-work). Completar o cancel·lar la tasca els silencia. Reobrir-la recupera les dates que encara han de venir.

## Deixa que un recordatori creï la tasca

Alguns recordatoris et demanen que facis alguna cosa cada vegada que arriben. Imagina que el lloguer de Chandler venç el primer dia de cada mes: demana a un assistent que faci que el recordatori creï una tasca, i cada mes en trobes una de nova, amb el nom del recordatori, per a aquell dia i sobre Chandler.

Només les dates que encara han de venir creen una tasca, i mai dues per al mateix dia. Canviar o esborrar el recordatori deixa tal com estan les tasques ja creades.

La data del recordatori i la seva tasca es tanquen per separat. Completar la tasca no respon la data, i @doc(reminders.answer, "respondre la data") no completa la tasca.

Un recordatori que llegeix un camp marcat com a sensible crea tasques que diuen tant com diu el camp. Un assistent no les veu mai, i un script només les veu amb una clau API autoritzada a llegir els camps sensibles.

## Les tasques en una exportació

Quan exportes el teu compte, les tasques hi van: el seu estat, la seva història, allò de què tracten, el seu ordre i els seus recordatoris. Importar el fitxer les recupera, amb algunes excepcions que la importació et llista:

- Els enllaços amb béns, notes i llistes queden fora, perquè una exportació encara no els inclou.
- Qualsevol altra persona a qui s’hagués assignat una tasca queda fora. El que estava assignat a tu continua sent teu.
- Un recordatori fixat per a un sol dia que ja ha passat queda fora.

## Passos següents

- @doc(integrations.overview, "Connecta un assistent o un script").
- @doc(reminders.create) sobre una persona.
