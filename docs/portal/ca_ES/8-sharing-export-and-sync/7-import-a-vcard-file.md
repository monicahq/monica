---
id: import.vcard
title: Importa un fitxer vCard
description: Porta els contactes d’un fitxer .vcf a una caixa forta, mira primer què conté el fitxer i tria què passa amb les persones que la caixa forta ja té.
slug: importa-un-fitxer-vcard
section: comparticio-exportacio-i-sincronitzacio
last_updated: 2026-12-20
---

# Importa un fitxer vCard

Un fitxer vCard, que acaba en `.vcf`, és el que exporta un telèfon, un proveïdor de correu o una altra aplicació de contactes. Conté un contacte o molts. Monica el llegeix, mostra què conté i afegeix els contactes a una caixa forta quan ho confirmes.

Pots començar la importació en dos llocs:

- **Des de la pàgina Persones d’una caixa forta.** Els contactes van a aquesta caixa forta, i ningú et pregunta on.
- **Des de la pantalla Importar de la teva configuració.** Tries la caixa forta, o en poses nom a una de nova, un cop llegit el fitxer.

## Abans de començar

- **Una manera de confirmar que ets tu.** Quan tries **Llegeix aquest fitxer**, Monica et demana que confirmis que ets tu, amb la contrasenya, una clau d’accés o un enllaç enviat a la teva adreça de correu electrònic.
- **Una caixa forta per als contactes, o lloc per a una de nova.** El pla gratuït limita quants contactes i quantes caixes fortes pot tenir un compte, com llista @doc(reference.limits). Si el fitxer superés un límit, Monica es nega a començar i diu quin.

## Importar el fitxer a una caixa forta

::::steps
:::step title="Obre la importació des de la caixa forta"
Obre la caixa forta i després **Persones**. Al menú al costat d’**Afegeix algú**, tria **Importa un fitxer vCard**. La pantalla indica la caixa forta on aniran els contactes.
:::

:::step title="Tria el fitxer"
Tria el teu fitxer `.vcf` i selecciona **Llegeix aquest fitxer**. Encara no s’escriu res. Monica llista quants contactes conté el fitxer i quants correus electrònics, números de telèfon, adreces i fotos porten.
:::

:::step title="Comença la importació"
Es mostra la caixa forta i no es pot canviar. Selecciona **Comença la importació**. Quan acaba, reps un correu electrònic i la pantalla mostra quants contactes han passat i quines targetes s’han deixat fora.
:::
::::

Aquesta via només admet un fitxer vCard. Una exportació de Monica enviada des d’una caixa forta es rebutja un cop llegida, i el motiu t’envia a la pantalla Importar de la teva configuració.

## Importar el fitxer des de la configuració

::::steps
:::step title="Obre la pantalla d’importació"
Obre **Configuració** i després **Importar**. La pantalla llista cada tipus de fitxer que accepta: una exportació de Monica 4 i una exportació de Monica, totes dues acabades en `.json`, i un fitxer vCard, acabat en `.vcf`.
:::

:::step title="Tria el fitxer"
Tria el teu fitxer `.vcf` i selecciona **Llegeix aquest fitxer**. Encara no s’escriu res, i Monica llista què conté el fitxer.
:::

:::step title="Tria la caixa forta"
Tria una caixa forta existent, o posa nom a una de nova. Un fitxer vCard no pregunta mai quin contacte ets tu, ja que no nomena ningú.
:::

:::step title="Comença la importació"
Selecciona **Comença la importació**. Quan acaba, reps un correu electrònic i la pantalla mostra quants contactes han passat i quines targetes s’han deixat fora.
:::
::::

## Quan ja hi ha persones a la caixa forta

Cada contacte importat recorda l’identificador de la targeta d’on ve. Quan la caixa forta ja conté contactes fets a partir de targetes d’aquest fitxer, Monica diu quants i ho pregunta una sola vegada per a tots:

- **Deixa’ls fora.** Aquesta és l’opció ja seleccionada.
- **Afegeix-los de nou com a contactes nous.** Cada parella apareix llavors a la pantalla Duplicats, on els pots fusionar.

Una importació només afegeix contactes. Mai no canvia un contacte que la caixa forta ja té, ni hi fusiona res, ni el substitueix.

## Què hi passa

Hi passen tots els noms, adreces de correu electrònic, números de telèfon, adreces postals, aniversaris i fotos incrustades. El que la plantilla del contacte no té on desar es queda a la targeta del contacte, i l’informe ho compta. Una foto donada com a adreça web no es descarrega, i l’informe la compta com a no importada.

Algunes targetes es deixen fora, i l’informe llista cadascuna amb la seva posició al fitxer i el nom que portava:

- una targeta malmesa o tallada;
- una targeta sense nom, organització, sobrenom, adreça de correu electrònic ni número de telèfon;
- una targeta de grup, que llista altres targetes com a membres.

Cada targeta del fitxer o s’importa o es llista, de manera que cap desapareix en silenci.

## Desfer una importació

Mentre la importació escriu, selecciona **Atura la importació** i després **Atura-la i desfés-la** per treure tot el que ha escrit. El teu compte queda com estava abans de començar.

## Passos següents

- @doc(export.vcard) per treure un contacte com a fitxer.
- @doc(import.monica-classic) per passar de Monica Classic.
