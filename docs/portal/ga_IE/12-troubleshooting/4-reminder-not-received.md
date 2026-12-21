---
id: troubleshoot.reminder-not-received
title: Níor tháinig meabhrúchán
description: Oibrigh tríd na seiceálacha in ord, ó dháta agus crios ama an mheabhrúcháin go do chainéil, chun a fháil amach cén fáth nár tháinig sé.
slug: nior-thainig-meabhruchan
section: fabhtcheartu
last_updated: 2026-12-20
---

# Níor tháinig meabhrúchán

Téigh trí na seiceálacha seo in ord. Insíonn gach ceann acu cá bhféachaint. Míníonn @doc(reminders.how-they-work) an bealach iomlán ó mheabhrúchán go do bhosca isteach.

## 1. An bhfuil an meabhrúchán ann, agus an bhfuil sé gníomhach?

Oscail leathanach an teagmhálaí, ansin **Na meabhrúcháin go léir faoi …** ag bun an phainéil **Meabhrúcháin**. Oscail an meabhrúchán.

- **Deir a leathanach go bhfuil sé stoptha**, mar shampla **Ní sheoltar aon rud fad atá an taifead scriosta** nó **Níl aon dáta ag an meabhrúchán seo le leanúint**. Scriosadh a theagmhálaí, nó glanadh an dáta a léigh sé nó baineadh den teimpléad é. Liostaíonn @doc(reminders.answer) gach cás agus cad atá le déanamh.
- **Níl an dáta liostaithe go fóill.** Pleanálann Monica dátaí na míonna atá le teacht gach oíche. B’fhéidir nach dtaispeánfaidh meabhrúchán a chuir tú leis le haghaidh lae i bhfad amach a dháta go fóill.

## 2. An bhfuarthas freagra ar an dáta cheana?

Nuair a mharcáiltear dáta **Chuimhnigh mé** nó **Rinne mé dearmad**, ní sheoltar aon rud eile dó. Féach ar **Stair** an mheabhrúcháin.

## 3. An raibh sé ar an lá agus ag an am ceart?

Sroicheann meabhrúchán ar a lá, ag a am áitiúil, ina chrios ama féin, agus ní roimhe sin riamh. Sroicheann meabhrúchán a socraíodh do 9:00 in Nua-Eabhrac ag 15:00 i bPáras. Oscail an meabhrúchán le **Cuir in eagar** chun a **Crios ama** a fheiceáil, mar a mhíníonn @doc(reminders.create).

## 4. An bhfuil cainéal ar siúl agus ag obair?

Oscail do shocruithe agus roghnaigh **Fógraí**.

- **Tá gach cainéal as.** Taifeadann Monica an meabhrúchán ach ní sheolann sí aon rud. Cas ceann acu air.
- **Deir cainéal gur múchadh é.** Níor tháinig aon rud tríd go minic i ndiaidh a chéile, mar sin stop Monica den chainéal a úsáid agus chuir sí ríomhphost chugat. Réitigh an chúis agus cas air arís é. Féach @doc(notifications.channels).
- **Roghnaigh Seol tástáil** ar chainéal. Má thagann an tástáil, oibríonn an cainéal.

## 5. An ndeachaigh sé amach?

I do shocruithe, roghnaigh **Logaí**, ansin **Ríomhphoist seolta**. Liostaítear ríomhphost meabhrúcháin faoi fhocail an mheabhrúcháin. Má tá sé ann, tá an fhadhb idir Monica agus do bhosca isteach: féach @doc(troubleshoot.no-email).

Is féidir leat cóip a sheoladh chugat féin anois freisin: i **Meabhrúcháin** an taisceadáin, roghnaigh **Tuilleadh** ar an meabhrúchán, ansin **Seol tástáil chugam**.

## 6. Uaireanta ciúine agus achoimre laethúil

Má shocraigh tú uaireanta ciúine nó achoimre laethúil tríd an API, d’fhéadfadh meabhrúchán fanacht go dtí go gcríochnaíonn na huaireanta ciúine, nó teacht taobh istigh den achoimre ag an uair a roghnaigh tú.

## Don duine a ritheann an t-ásc

Teastaíonn dhá rud ó mheabhrúcháin a bheith ag rith an t-am ar fad:

- **An scedúlóir**, gach nóiméad. Pleanálann sé na dátaí gach oíche, agus seolann sé an méid atá dlite gach cúig nóiméad.
- **Oibrí scuaine** ag freastal ar na scuaineanna `high` agus `low`.

Mura ritheann an scedúlóir, ní sheoltar aon mheabhrúchán go deo, agus oibríonn teachtaireachtaí tástála fós, rud a fhágann go bhfuil sé éasca é a chailleadh.
