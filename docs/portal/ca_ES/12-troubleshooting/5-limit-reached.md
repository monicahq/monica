---
id: troubleshoot.limit-reached
title: He arribat a un límit
description: Troba el límit que Monica nomena quan es nega a afegir una caixa forta, un contacte o un fitxer, i mira què hi pots fer.
slug: he-arribat-a-un-limit
section: resolucio-de-problemes
last_updated: 2026-09-29
---

# He arribat a un límit

Monica es nega a afegir una cosa i nomena un límit. La majoria de límits són del pla gratuït a monicahq.com. Una instància que algú gestiona al seu propi servidor no en té cap, tret de la mida d’un fitxer i el ritme de les peticions. @doc(reference.limits) llista tots els números.

Quan arribes a un límit, no s’elimina res del que ja és al teu compte. Monica només es nega a afegir el següent.

## El pla gratuït admet 1 caixa forta

Has intentat crear una segona caixa forta. El pla gratuït a monicahq.com n’admet una. Obtén l’accés complet des de **Facturació** a la configuració, o deixa tothom a la caixa forta que tens. @doc(vaults.introduction) explica quan ajuda una segona.

## El pla gratuït admet 30 contactes en total entre totes les caixes fortes

Has intentat afegir un contacte per sobre del pla gratuït. Els contactes parcials i el contacte que et representa a tu no compten. Pots:

- obtenir l’accés complet des de **Facturació** a la configuració;
- afegir algú com a @doc(contacts.add, "contacte parcial") en lloc d’això, quan només necessites un nom;
- fusionar les persones registrades dues vegades, com mostra @doc(duplicates.merge).

## Aquest fitxer faria que el compte superés l’emmagatzematge permès.

Les fotos i els fitxers compten per a l’emmagatzematge del teu compte: 100 MB al pla gratuït, i més amb l’accés complet. Treu les fotos o els fitxers que ja no necessitis, o obtén l’accés complet.

## Un fitxer és massa gran

Un sol fitxer pot arribar a 10 MB per defecte, i la foto d’una persona a 5 MB. Fes el fitxer més petit abans de pujar-lo.

## Massa peticions

Un script, un telèfon o un assistent ha enviat en nom teu més de 60 peticions en un minut. L’API i la sincronització del telèfon comparteixen aquest límit. Espera un minut i després fes anar l’script més a poc a poc. La [referència de l’API](/docs/api) explica com marcar el ritme de les peticions.

## Quan els números són diferents

Qui gestiona el teu Monica pot fixar altres límits. Quan ho fa, el missatge que veus indica el número que t’afecta.
