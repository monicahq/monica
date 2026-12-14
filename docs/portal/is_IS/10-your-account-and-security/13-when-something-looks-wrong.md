---
id: security.suspicious-activity
title: Tölvupóstur segir að einhver hafi skráð sig inn
description: Finndu efni öryggispósts frá Monicu, skildu hvað hann þýðir og sjáðu hvað á að gera ef innskráningin var ekki frá þér.
slug: thegar-eitthvad-virdist-athugavert
section: adgangurinn-thinn-og-oryggi
last_updated: 2026-10-29
---

# Tölvupóstur segir að einhver hafi skráð sig inn

Monica sendir þér tölvupóst þegar eitthvað gerist með leiðina inn á aðganginn þinn. Oftast varst það þú. Þessi síða hjálpar þér að greina það og segir hvað á að gera þegar það varst ekki þú. Finndu efni tölvupóstsins sem þú fékkst hér að neðan.

## Misheppnuð innskráningartilraun á Monica-aðganginn þinn

Einhver skrifaði netfangið þitt og rangt lykilorð. Ef það varst þú skaltu líta fram hjá því. Ef ekki þekkir einhver netfangið þitt og er að giska: @doc(security.password, "breyttu lykilorðinu") í eitt sem þú notar hvergi annars staðar og @doc(security.two-factor, "kveiktu á tveggja þátta auðkenningu").

## Þú skráðir þig inn í Monica án lykilorðs

Einhver notaði innskráningartengil sem var sendur á netfangið þitt. Ef það varst ekki þú getur sá sem gerði það haft aðgang að pósthólfinu þínu. Tryggðu fyrst tölvupóstaðganginn þinn og breyttu svo lykilorðinu í Monicu.

## Þú skráðir þig inn í Monica með aðgangslykli

Aðgangslykill var notaður til að skrá sig inn. Ef það varst ekki þú skaltu fjarlægja aðgangslyklana sem þú þekkir ekki, eins og @doc(security.passkeys) sýnir, og breyta lykilorðinu.

## Þú skráðir þig inn í Monica með Google

Heiti þjónustunnar er breytilegt: GitHub, Google, Apple, Microsoft, Facebook eða önnur þjónusta sem þín Monica býður. Ef það varst ekki þú skaltu tryggja aðganginn þinn hjá þeirri þjónustu og aftengja hana svo frá Monicu, eins og @doc(signin.provider) sýnir.

## Innskráning frá nýjum stað á Monica-aðganginn þinn

Skráð var inn á aðganginn þinn frá netvistfangi sem Monica hafði ekki séð við síðustu innskráningu þína. Monica ber aðeins það vistfang saman við það fyrra: hún veit ekkert um tækið eða landið. Ferðalög, VPN, nýr sími eða jafnvel að netveitan þín breyti vistfanginu geta öll valdið þessu, svo oft er þetta ekkert. Ef þú þekkir ekki tímann skaltu breyta lykilorðinu.

## Aðgangslykli var bætt við, eða hann fjarlægður, á Monica-aðganginum þínum

Ef þú gerðir það ekki gæti einhver annar hafa komist inn á aðganginn þinn. Breyttu lykilorðinu strax og fjarlægðu alla aðgangslykla sem þú þekkir ekki.

## Lykilorð var sett, breytt eða fjarlægt

Efnin eru **Lykilorð var sett á Monica-aðganginn þinn**, **Lykilorðinu þínu í Monica var breytt** og **Lykilorðið þitt í Monica var fjarlægt**. Ef þú gerðir það ekki skaltu strax @doc(signin.forgot-password, "biðja um tengil til að velja nýtt lykilorð") og athuga aðgangslyklana þína og tengdar þjónustur.

## Google var aftengdur Monica-aðgangi þínum

Þjónusta skráir þig ekki lengur inn. Ekkert annað breyttist. Ef þú gerðir það ekki skaltu tengja hana aftur í öryggisstillingunum þínum.

## Tryggja aðganginn

Ef þú heldur að einhver annar hafi komist inn á aðganginn þinn:

1. @doc(security.password, "Breyttu lykilorðinu") í eitt sem þú notar hvergi annars staðar.
2. Í **Öryggi og aðgangur**, opnaðu **Tæki** undir **Hvar þú ert skráð inn** og fjarlægðu hvert tæki sem þú þekkir ekki. Það er beðið um að skrá sig inn aftur í næstu beiðni sinni. Til að binda enda á allar setur nema þá sem þú notar skaltu velja **Skrá út alls staðar annars staðar** og skrifa lykilorðið þitt.
3. Fjarlægðu alla aðgangslykla, API-lykla eða tengda aðstoðarmenn sem þú þekkir ekki, á sama stað.
4. @doc(security.two-factor, "Kveiktu á tveggja þátta auðkenningu").
5. Lestu @doc(account.logs, "virknisöguna þína") til að sjá hvað var gert.
