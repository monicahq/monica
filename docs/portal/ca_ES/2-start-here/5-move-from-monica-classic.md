---
id: import.monica-classic
title: Migra des de Monica Classic
description: Exporta les teves dades de Monica Classic com a fitxer JSON, llegeix-lo a Monica, tria la caixa forta on va i comprova què ha arribat.
slug: migra-des-de-monica-classic
section: comenca-aqui
last_updated: 2026-12-11
---

# Migra des de Monica Classic

Porta les persones que vas registrar a Monica Classic, la versió anterior de Monica, a aquesta.

Monica Classic també s’anomena Monica 4, i aquest és el nom que fan servir les pantalles d’importació. El canvi es fa en dos passos: exportes les teves dades de Monica Classic en un sol fitxer, i després importes aquest fitxer aquí. No s’escriu res a Monica fins que has vist què conté el fitxer i has triat on va, així que pots llegir el fitxer primer i decidir després.

## Abans de començar

- **Un compte de Monica.** Si encara no en tens cap, segueix primer @doc(start.create-account).
- **Accés al teu compte de Monica Classic.** Hi has d’iniciar la sessió una vegada més, per demanar l’exportació.
- **Una caixa forta per a les dades, o lloc per a una de nova.** La importació escriu tot en una sola @doc(concepts.model, "caixa forta"), ja sigui una que ja tens o una de nova que crea. El pla gratuït limita quants contactes i caixes fortes té un compte, com llista @doc(reference.limits). Si el fitxer conté més contactes dels que permet el pla, o una caixa forta nova el superaria, Monica es nega a començar i diu quin límit ho impedeix.

## Exporta les teves dades de Monica Classic

Monica Classic ofereix dues exportacions. Tria **Exporta en JSON**. L’exportació SQL és per a qui executa Monica Classic al seu propi servidor, i Monica no la pot llegir.

::::steps
:::step title="Obre la pantalla d’exportació"
Inicia la sessió a Monica Classic, obre **Configuració** i tria **Exporta les dades**.
:::

:::step title="Demana l’exportació JSON"
Sota **Exporta en JSON**, tria **Exporta en JSON**. Monica Classic diu **S’ha enviat la teva exportació**, i l’exportació apareix sota **Últimes exportacions** com a **Enviat**.

::screenshot{label="La pantalla Exporta les dades de Monica Classic, amb els botons Exporta en SQL i Exporta en JSON, i una exportació JSON llistada com a Enviat sota Últimes exportacions" src="1-classic.settings.export.webp"}
:::

:::step title="Espera el correu"
Preparar el fitxer triga uns minuts. Monica Classic t’envia un correu quan és a punt.

::screenshot{label="El correu de Monica Classic que diu que l’exportació de dades és a punt per descarregar, amb un botó Descarrega l’exportació" src="2-classic.email--export-ready.webp"}
:::

:::step title="Descarrega el fitxer"
Tria **Descarrega l’exportació** al correu, o **Descarrega** al costat de l’exportació a la pantalla **Exporta les dades**. Obtindràs un fitxer que acaba en `.json`. Desa’l en un lloc on el trobis.
:::
::::

:::warning
El fitxer no està xifrat. Conté tot el que hi ha al teu compte de Monica Classic, així que qualsevol persona que en tingui una còpia ho pot llegir tot. Esborra’l quan la importació hagi acabat.
:::

## Llegeix el fitxer a Monica

Monica llegeix primer tot el fitxer i et diu què conté. Aquest pas no escriu res.

::::steps
:::step title="Obre Importar"
A Monica, obre la configuració i tria **Importar**.
:::

:::step title="Tria el fitxer"
A **El fitxer que cal importar**, tria el fitxer `.json` que has descarregat i després **Llegeix aquest fitxer**. Monica et demana primer la contrasenya o la clau d’accés, perquè el fitxer conté un compte sencer. El fitxer pot ocupar fins a 512 MB.
:::

:::step title="Comprova què conté el fitxer"
S’obre la pantalla **Importació des de Monica 4**. Sota **Què conté el fitxer**, Monica compta cada tipus de cosa del fitxer: contactes, recordatoris, notes, activitats, relacions i així successivament. Quan alguna cosa no hi arribarà, el recompte ho diu al costat.

::screenshot{label="La pantalla Importació des de Monica 4, que diu que el fitxer s’ha llegit, amb Què conté el fitxer llistant el recompte de contactes, recordatoris, trucades, activitats, adreces, notes i altres tipus" src="3-settings.accountImports.show--file-read.webp"}
:::
::::

Si Monica no pot llegir el fitxer, en diu el motiu, i no s’escriu res. El motiu més habitual és un fitxer que no és una exportació JSON de Monica Classic, com l’exportació SQL. Exporta de nou en JSON i puja el fitxer nou.

## Per què algunes coses no hi arribaran

Sota **Per què algunes coses no hi arribaran**, Monica dona el motiu i el nombre de coses que cobreix cada motiu. Els dos que veuràs més sovint són aquests:

- **La mateixa relació, vista des de l’altre costat, ha arribat una sola vegada.** Monica Classic registrava cada relació dues vegades, una des de cada persona. Ross és pare d’Emma, i Emma és filla de Ross: Monica ho registra una vegada, i es mostra a les dues pàgines.
- **No es guarda res d’aquest tipus en una caixa forta.** Algunes coses pertanyien al compte de Monica Classic i no a les persones que hi havia, com els seus altres usuaris, l’historial de canvis i les seves regles de recordatori. Monica no té lloc per a això en una caixa forta.

Llegeix aquesta llista abans de començar. Si hi surt alguna cosa que t’importa, pots conservar el fitxer igualment i decidir més tard.

## Tria on va

::::steps
:::step title="Tria una caixa forta"
Sota **On va el fitxer**, a **Caixa forta**, deixa **Una caixa forta nova** per posar-ho tot en una caixa forta pròpia, i dona-li un nom a **Nom de la nova caixa forta**. O tria una caixa forta que ja tinguis per afegir-hi les persones.

::screenshot{label="El plafó On va el fitxer, amb Una caixa forta nova triada, el nom Monica 4 per a la caixa forta nova, Cap d’ells no soc jo triat sota Quin d’aquests contactes ets tu, l’emmagatzematge que queda i el botó Comença la importació" src="4-settings.accountImports.show--where-it-goes.webp"}
:::

:::step title="Digues quin contacte ets tu"
A **Quin d’aquests contactes ets tu**, tria el contacte que et representa a Monica Classic, si n’hi ha. Aquest contacte s’uneix a tu a la caixa forta, i no se sobreescriu res del que ja havies registrat sobre tu. Tria **Cap d’ells no soc jo** en cas contrari.
:::

:::step title="Comença la importació"
Tria **Comença la importació**. Monica mostra el progrés i escriu el fitxer a la caixa forta. Pots sortir de la pantalla: Monica t’envia un correu quan acaba.
:::
::::

Quan el teu pla permet una altra caixa forta, una de nova és l’opció més segura la primera vegada. Tot el que ve de Monica Classic es queda junt, i si el resultat no és el que volies, pots esborrar aquesta caixa forta sense tocar res més, com explica @doc(vaults.delete).

Si no vols continuar, tria **Descarta aquesta importació** al final de la pantalla. El fitxer pujat s’esborra, i no s’ha escrit res a cap caixa forta. Un fitxer que ni comences ni descartes es descarta al cap de set dies.

:::note
Si importes dues vegades el mateix fitxer, Monica t’avisa que ja s’havia importat. Tornar-lo a importar afegeix una segona còpia de tot el que conté.
:::

## Comprova què ha arribat

Quan la importació ha acabat, la pantalla diu **La importació ha acabat.** i mostra **Què ha arribat**, tipus per tipus, amb el que ha arribat i el que s’ha deixat fora.

::screenshot{label="La pantalla Importació des de Monica 4 acabada, amb la taula Què ha arribat que llista per a cada tipus quantes coses han arribat i quantes s’han deixat fora" src="5-settings.accountImports.show--finished.webp"}

Sota **Exclosos, i per què**, Monica llista les coses que no han arribat, cadascuna amb el seu motiu. Per exemple, un recordatori d’una sola data que ja ha passat es deixa fora, i també les fotos i els documents quan aquest Monica no guarda fitxers.

Tria **Obre la caixa forta** per veure les teves persones. Pots tornar a trobar la importació en qualsevol moment sota **Importacions anteriors**, a la pantalla **Importar**.

Si atures una importació mentre s’executa, amb **Atura la importació**, Monica elimina tot el que havia escrit fins aleshores, i el teu compte queda com abans de començar.

## Què fer després

- Mira les teves persones a la caixa forta, com mostra @doc(contacts.list).
- Si la mateixa persona ja era a Monica, @doc(duplicates.review) la troba per tu.
- Llegeix @doc(concepts.model) per veure com s’organitzen les persones que has portat.
