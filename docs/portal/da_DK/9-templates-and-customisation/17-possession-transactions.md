---
id: customise.possession-transactions
title: Registrer, hvad der skiftede hænder
description: Registrer hver gang penge eller ejerskab skiftede hænder for en ejendel, og se, hvordan dens erhvervelse læses ud fra dem.
slug: registrer-hvad-der-skiftede-hander
section: skabeloner-og-tilpasning
last_updated: 2026-11-20
---

# Registrer, hvad der skiftede hænder

En transaktion er et øjeblik, hvor penge eller ejerskab skiftede hænder for en af dine @doc(customise.possessions, "ejendele"): den dag, du købte den, forsendelsen, du betalte, arven, der bragte den til dig, salget, der tog den væk.

Monica Geller købte en køkkenmaskine for 299 $ plus 24 $ i afgift, betalte 15 $ for at få den sendt og betalte senere et reparationsgebyr på 40 $. Når det er registreret som transaktioner, fortæller ejendelens side hende, hvornår hun fik den, hvad den kostede hende, og hvad den har kostet siden.

Åbn en ejendel, og vælg **Transaktioner** i listen over dens afsnit. Tallet ved siden af viser, hvor mange den indeholder.

## Hvorfor det betyder noget

Det første køb, den første ombytning, den første modtagne gave eller den første arv er ejendelens **erhvervelse**. Øverst i afsnittet læses den tilbage:

- **Erhvervet**: dagen, og hvordan og fra hvem.
- **Erhvervelsespris**: totalen for den transaktion, i dens valuta.
- **Omkostninger siden**: de gebyrer, afgifter, den forsendelse og de andre udgifter, der er brugt fra den dag, fratrukket eventuelle refusioner.

Intet kopieres over på selve ejendelen, så når du retter transaktionen, rettes alle tre. Ejendelens **Overblik** læser sine linjer **Erhvervet** og **Fra** fra den samme transaktion.

Beløb bliver aldrig omregnet. Omkostninger i en anden valuta end erhvervelsen er ikke med i **Omkostninger siden**, og linjen under siger, hvor mange der er udeladt.

## Registrer en transaktion

::::steps
:::step title="Åbn formularen"
Vælg **Tilføj en transaktion** i **Transaktioner**.

::screenshot{label="Siden Transaktioner for forlovelsesringen med knappen Tilføj en transaktion og købet hos Tiffany i listen" src="1-possessions.transactions.index.webp"}
:::

:::step title="Angiv, hvad der skete"
Vælg en **Type**. Køb, salg, ombytning, modtaget gave, givet gave og arv ændrer, hvem der ejer den. Refusion, gebyr, afgift, forsendelse og andet flytter kun penge. Det næste felt får et navn, der passer, for eksempel **Sælger** ved et køb.
:::

:::step title="Indtast tallene"
Udfyld **Beløb**, **Afgift**, **Gebyrer** og **Forsendelse**, så vidt du kender dem, og vælg den **Valuta**, de er i. Linjen nedenunder lægger dem sammen, mens du skriver. Udfyld kun **Total**, når den rigtige total afviger fra den sum.
:::

:::step title="Gem den"
Tilføj, hvis du vil, en dato, et referencenummer, et link, hvor det kan kontrolleres, eller en note, og vælg derefter **Tilføj transaktion**.
:::
::::

Kun typen er påkrævet, og en valuta, så snart du indtaster et tal. En arv, du husker uden dato eller pris, er stadig værd at registrere: den står som **Ukendt dato** og tæller som den ældste.

## Læs listen

Listen viser den nyeste transaktion først. **Ejerskifter** viser køb, salg, gaver, ombytninger og arv. **Alle transaktioner** tilføjer gebyrer, afgifter, forsendelse og refusioner. Hver transaktion giver sin total og hvordan den nåedes, sine fire tal, sin note, sin reference og sit link, og hvornår den blev tilføjet og sidst ændret. Erhvervelsen har et mærke med **Erhvervelse**.

## Gem fakturaen eller kvitteringen

Vælg en fil under **Faktura eller kvittering**, mens du tilføjer en transaktion, eller under **Vedhæft en faktura eller en kvittering** på en transaktion, der allerede er registreret, og vælg derefter **Vedhæft**. Hvert dokument viser sit navn, sin art og sin størrelse og åbner, når du vælger det. Et dokument tæller med i din kontos lagerplads.

For at fjerne et dokument vælger du **Fjern** ved siden af det og bekræfter. Når du sletter en transaktion, fjernes dens dokumenter med den.

## Ret eller slet en

Vælg **Redigér** på en transaktion, ændr det, du skal ændre, og vælg **Gem ændringer**.

:::warning
Sletning af en transaktion kan ikke fortrydes. Når den var erhvervelsen, træder det næste tidligste køb, den næste ombytning, modtagne gave eller arv i dens sted, og advarslen nævner den, før du bekræfter.
:::

Vælg **Slet**, læs advarslen, og vælg derefter **Slet** igen, eller **Behold den** for at lade den være, som den var. Når du sletter en ejendel, slettes dens transaktioner med den. En @doc(customise.possession-provenance, "begivenhed i proveniensen"), der er knyttet til en slettet transaktion, bliver, men uden tilknytningen.

## Ejendele registreret før transaktionerne

En ejendel, der tidligere blev registreret som købt, som gave, som arvet eller som lavet nu, har én transaktion, der siger det, på den dato, den havde, med navnet på den, den kom fra. Den har ingen tal, da der ikke blev registreret nogen: redigér den for at tilføje prisen.

## Fra API’et eller en assistent

Transaktioner kan også vises i en liste, registreres, ændres og slettes, og deres dokumenter kan vedhæftes og fjernes, gennem [API-referencen](/docs/api) og af en assistent, der er tilsluttet, som [MCP-vejledningen](/docs/mcp) forklarer.
