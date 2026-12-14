---
id: concepts.privacy
title: Què conserva Monica i qui ho pot veure
description: Mira què emmagatzema Monica sobre tu i els teus contactes, què poden veure i què no els administradors, i què surt del teu compte.
slug: que-conserva-monica-i-qui-ho-pot-veure
section: el-teu-compte-i-la-seguretat
last_updated: 2026-11-27
---

# Què conserva Monica i qui ho pot veure

Què s’emmagatzema sobre tu i les persones que registres, i qui hi pot accedir.

## El teu compte és només teu

Un compte pertany a una sola persona. Ningú més hi inicia la sessió, i ningú no s’uneix a les teves caixes fortes. Les persones de qui escrius no n’estan mai assabentades, i no tenen accés al que has escrit. @doc(concepts.model) explica la idea.

## Què veu l’administrador del teu Monica

Cada instància de Monica, monicahq.com inclosa, té administradors que se’n cuiden: dels comptes, de l’emmagatzematge i de la configuració. Les seves pantalles mostren què és un compte, mai què hi ha dins de les caixes fortes:

- **Veuen:** el teu nom i la teva adreça de correu, quan es va crear el compte i quan s’hi va iniciar la sessió per darrer cop, com hi inicies la sessió i si la verificació en dos passos està activada, quantes caixes fortes i contactes tens, i quant d’emmagatzematge fas servir.
- **No veuen mai a través de les seves pantalles:** els teus contactes, el que has escrit sobre ells, els teus recordatoris ni els teus fitxers.

Un assistent connectat al teu compte també pot enviar als administradors un informe sobre una eina que no ha funcionat. Se li demana que deixi fora els detalls de les teves caixes fortes, però el que escriu depèn de l’assistent. Consulta @doc(security.assistants).

El que un administrador fa a un compte, com ara desactivar-lo, queda registrat amb el seu nom. Un administrador també pot esborrar un compte i tot el que conté, normalment perquè el seu propietari ho ha demanat al suport. El registre d’això conserva el número del compte i res més sobre tu.

## Què surt del teu compte, i només quan tu ho decideixes

- **Un enllaç de compartició** mostra un contacte, amb el que has triat, a qui el tingui. @doc(sharing.what-a-link-shows) en llista exactament el contingut.
- **Un fitxer vCard** conté un contacte, camps marcats com a sensibles inclosos. Consulta @doc(export.vcard).
- **Una clau API o un assistent connectat** actua en nom teu, amb el teu accés. Consulta @doc(integrations.overview).

## Camps marcats com a sensibles

Un camp marcat com a sensible en una plantilla està amagat a la pantalla fins que el reveles. Queda fora dels enllaços de compartició tret que l’hi incloguis, fora de la llibreta d’adreces del mòbil tret que la clau ho permeti, i fora de les columnes de la llista de persones. No és un pany: qualsevol persona que hagi iniciat la sessió al teu compte el pot revelar.

## Com es guarden els secrets

- **La teva contrasenya** s’emmagatzema codificada, de manera que no es pot tornar a llegir, ni tan sols un administrador.
- **El vincle de la verificació en dos passos i els codis de recuperació** s’emmagatzemen xifrats.
- **Els enllaços d’inici de sessió, els enllaços de compartició i les claus API** s’emmagatzemen codificats. Per això Monica mostra cada clau i cada enllaç de compartició només una vegada.

## Què registra Monica sobre tu

Els teus @doc(account.logs, "registres") conserven cada acció al teu compte, amb l’hora i l’adreça d’internet, i una còpia de cada correu que t’han enviat, sense els enllaços. Els pots llegir en qualsevol moment. S’esborren amb el teu compte.

## Qui n’és responsable

A monicahq.com, nosaltres gestionem el servei, i s’apliquen les nostres [condicions](https://monicahq.com/terms) i la nostra [política de privadesa](https://monicahq.com/privacy). En una instància que algú executa al seu propi servidor, aquesta persona té les teves dades i decideix com es guarden i se’n fan còpies de seguretat.
