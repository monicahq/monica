---
id: admin.flags
title: Kveiktu og slökktu á rofum
description: Lærðu hvað rofi er og kveiktu eða slökktu á honum fyrir alla aðganga eða einn aðgang, af stjórnendasvæðinu eða úr skipanalínunni.
slug: kveiktu-og-slokktu-a-rofum
section: rekstur-eigin-uppsetningar
last_updated: 2026-12-05
---

# Kveiktu og slökktu á rofum

Rofi heldur eiginleika sem er enn í smíðum úr augsýn þar til þú kveikir á honum. Þessi síða útskýrir hvað rofar eru og hvernig þú kveikir á rofa fyrir alla eða einn aðgang.

*Fyrir stjórnendur uppsetningar.*

## Hvað rofi er

Sumir hlutar Monicu eru gefnir út áður en þeir eru fullgerðir. Hver þeirra er á bak við rofa og rofi er slökktur þar til stjórnandi kveikir á honum. Þú getur prófað eiginleika á þínum eigin aðgangi fyrst og gefið öllum hann þegar þú treystir honum.

:::note
Á nýrri uppsetningu er slökkt á hverjum rofa nema `mcp-server` fyrir hvern aðgang. Eiginleikarnir á bak við hina eru fjarverandi fyrir alla á uppsetningunni þinni þar til þú kveikir á þeim.
:::

Rofi snýst um viðbúnað og ekkert annað. Hann er aldrei háður leið og virkar eins á uppsetningu sem er rekin á eigin netþjóni og annars staðar.

Rofar eru tímabundnir. Þegar eiginleiki er fullgerður gefur ný útgáfa af Monicu öllum hann og rofi hans hverfur. Listinn breytist því frá einni útgáfu til annarrar og hann getur verið tómur. Þegar þetta er skrifað geymir hann heiti eins og `groups`, `carddav` og `vcard-export`. Taktu þau aðeins sem dæmi.

## Hvað fólk sér þegar slökkt er á rofa

Sá sem hefur slökkt á rofa sér ekkert af eiginleikanum: enga valmyndarfærslu, engan hnapp, enga síðu. Monica sýnir hann ekki grámaðan.

Að slökkva á rofa eyðir engu. Það sem fólk bjó til með eiginleikanum er geymt og kemur aftur þegar kveikt er á rofanum á ný.

## Opnaðu skjáinn Eiginleikarofar

Veldu **Stjórnendasvæði** í efri stikunni og síðan **Eiginleikarofar**, undir **Uppsetning** á hliðarstikunni.

Skjárinn telur upp hvern rofa með heiti hans. Undir heitinu segir lína eins og „Kveikt fyrir 3 af 12 aðgöngum“ hversu margir aðgangar hafa hann. Merki segir **Kveikt fyrir alla aðganga** eða **Slökkt fyrir alla aðganga**. Ef skjárinn segir **Enginn rofi er skilgreindur** er hver eiginleiki uppsetningarinnar þegar öllum tiltækur.

## Kveiktu á rofa fyrir alla aðganga

::::steps
:::step title="Veldu rofann"
Veldu **Virkja fyrir alla aðganga** við hlið rofans.
:::

:::step title="Lestu hvað það gerir"
Spjald segir hvað er um það bil að gerast. Veldu **Virkja hann**.
:::

:::step title="Staðfestu að þetta sért þú"
Gefðu lykilorðið þitt, notaðu aðgangslykil ef þú átt einn, eða veldu **Senda mér staðfestingartengil**. Ekki er beðið um það aftur í smá stund.
:::
::::

Eiginleikinn birtist fyrir alla aðganga frá næstu síðu sem hver og einn opnar. Aðgangar sem eru stofnaðir síðar hafa hann líka.

Til að taka það til baka skaltu velja **Gera óvirkt fyrir alla aðganga** og síðan **Gera hann óvirkan**.

:::warning
Að gera rofa óvirkan fyrir alla aðganga fjarlægir eiginleikann fyrir alla í einu, frá næstu síðu sem þeir opna. Gögn þeirra eru geymd, en þeir ná ekki til þeirra fyrr en kveikt er á rofanum aftur.
:::

## Kveiktu á rofa fyrir einn aðgang

Segjum að Rachel Green hafi beðið um að fá að prófa eiginleika á undan öllum öðrum.

Opnaðu **Aðgangar** á hliðarstikunni og veldu aðgang hennar (sjá @doc(admin.accounts)). Í hlutanum **Eiginleikarofar** sýnir hver rofi **Kveikt** eða **Slökkt** fyrir þennan aðgang. Veldu **Kveikja** eða **Slökkva**. Breytingin er strax og þessi biður ekki um lykilorð.

Tengillinn **Rofar fyrir alla aðganga** í þeim hluta fer með þig aftur á aðalskjáinn.

## Síðasta breyting gildir

Rofi sem er breytt fyrir einn aðgang gildir um þann aðgang einan, þar til einhver breytir rofanum fyrir alla aðganga. Breyting fyrir alla aðganga kemur í stað hvers vals sem var gert fyrir einn aðgang, í hvora áttina sem er.

Til dæmis kveikirðu á `groups` fyrir Rachel og slekkur svo fyrir alla aðganga. Rachel missir hann líka. Kveiktu á honum fyrir hana aftur og hún ein hefur hann.

## Úr skipanalínunni

Tvær skipanir gera hið sama úr skipanalínu á netþjóninum. Þær biðja ekki um lykilorð.

`monica:list-flags` sýnir hvern rofa, hvort kveikt er á honum fyrir alla aðganga og hversu margir aðgangar hafa hann:

```
$ php artisan monica:list-flags
groups: off for every account, on for 1 of 12 accounts
mcp-server: on for every account, on for 12 of 12 accounts
Flags declared: 2.
```

Raunveruleg uppsetning telur upp fleiri rofa en þetta stytta dæmi. Með engan rofa svarar skipunin `No flag is declared.`

`monica:switch-flag` tekur heiti rofans, síðan `on` eða `off`, síðan nákvæmlega annan af tveimur valkostum: `--email=` með netfangi manneskjunnar sem þú átt við, eða `--every-account`.

```
$ php artisan monica:switch-flag groups on --email=rachel.green@fortunata.example
groups is now on for Rachel Green.

$ php artisan monica:switch-flag groups off --every-account
groups is now off for every account.
```

Skipunin hafnar rofa sem er ekki til, netfangi sem enginn notar á uppsetningunni, stöðu annarri en `on` eða `off`, og kalli með báðum valkostunum eða hvorugum. Netfangið er borið saman óháð há- og lágstöfum.

## Rofinn fyrir MCP-þjóninn

Einn rofi er öðruvísi: `mcp-server`. Hann bíður ekki eftir að vera fullgerður. Kveikt er á honum frá upphafi og hann helst á listanum fyrir fullt og allt. Hann er leið þín til að draga MCP-þjóninn til baka, sem lætur gervigreindaraðstoðarmenn ná til aðgangs (sjá @doc(security.assistants)), fyrir einn aðgang eða alla.

Þegar slökkt er á honum fyrir aðgang ná aðstoðarmenn ekki lengur til þess aðgangs, ekki er hægt að tengja nýjan aðstoðarmann og síðurnar um MCP-þjóninn hverfa. Aðstoðarmennirnir sem eru þegar tengdir eru geymdir og manneskjan les í öryggisstillingum sínum að MCP-þjónninn er ekki tiltækur í bili.

## Hvað er skráð

Sérhver breyting á rofa er skrifuð í **Stjórnendaannáll**, með heiti rofans og, fyrir einn aðgang, nafni manneskjunnar. Breyting úr skipanalínunni er líka skrifuð þar.

## Næstu skref

- @doc(admin.accounts) til að opna aðgang og sjá rofa hans.
- @doc(admin.configuration) fyrir stillingarnar sem eru ekki rofar.
- @doc(admin.overview) fyrir restina af stjórnendasvæðinu.
