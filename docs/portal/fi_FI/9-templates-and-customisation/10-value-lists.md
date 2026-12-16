---
id: customise.value-lists
title: Muuta listan tarjoamia vaihtoehtoja
description: Lisää, nimeä uudelleen tai poista käytöstä kentän tarjoamia vaihtoehtoja, kuten yhteystietoluokkia ja puhelinten nimikkeitä.
slug: arvolistat
section: mallit-ja-mukauttaminen
last_updated: 2026-12-14
---

# Muuta listan tarjoamia vaihtoehtoja

Arvolista sisältää vaihtoehdot, joita kenttä tarjoaa. Yhteystiedon **Luokka** valitaan kohdasta **Yhteystietoluokat**, puhelinnumeron nimike kohdasta **Puhelinten nimikkeet** ja niin edelleen. Nimeä arvot uudelleen sanoiksi, joita todella käytät, lisää omia ja aseta ne siihen järjestykseen, jossa haluat ne nähdä.

Avaa asetuksesi ja valitse kohdasta **Yhteystiedot ja tyypit** **Arvolistat**.

::screenshot{label="Arvolistat-näyttö, jossa toimitetut listat, kuten Sukupuolet, Yhteystietoluokat ja Puhelinten nimikkeet, kukin arvoineen" src="1-settings.valueLists.index.webp"}

## Lisää arvo

Sanotaan, että haluat luokan ihmisille, jotka tunnet Central Perkistä. Valitse kohdassa **Yhteystietoluokat** **Lisää arvo**, kirjoita `Central Perkin vakiasiakkaat` kohtaan **Arvon nimi** ja valitse **Lisää**. Monica sanoo **Arvo on lisätty.** ja lisää sen listan loppuun. Vedä se haluamaasi kohtaan: arvot tarjotaan siinä järjestyksessä, johon ne asetat.

## Nimeä arvo uudelleen

Valitse arvon kohdalla **Muokkaa** ja kirjoita uusi nimi. Kaikki, mikä sitä tarjoaa, ja jokainen yhteystieto, jolla se jo on, näyttää uuden nimen heti.

## Valitse suosikkimaasi

Osoitteen maa valitaan listasta, jossa on jokainen maailman maa, kukin nimettynä sinun kielelläsi. **Maat**-listasi päättää, mitkä tulevat ensin: nämä ovat suosikkisi, joten useimmin käyttämäsi maat ovat aina yhden näppäimenpainalluksen päässä. Laatikkoon kirjoittaminen rajaa listaa, joten `jap` löytää Japanin, olipa se suosikki tai ei.

Jos haluat lisätä suosikin, valitse kohdassa **Maat** **Lisää arvo**, valitse maa kohdasta **Maa** ja valitse **Lisää**. Se nimetään sen lukijan kielellä, joten Monica näyttää sinulle Liettuan ja ranskaksi lukevalle Lituanien. Listassa jo olevaa maata ei voi lisätä kahdesti.

Monica käyttää maata myös asetellakseen osoitteen niin kuin kyseisessä maassa kirjoitetaan: postinumero ennen kaupunkia Ranskassa, kaupunki, osavaltio ja postinumero samalla rivillä Yhdysvalloissa.

Paikalle, joka ei ole maa, kuten alueelle, jota haluat kohdella maana, kirjoita sen nimi kohtaan **Maa** ja valitse **Lisää** sen nimen perässä listan loppuun. Se näytetään täsmälleen niin kuin kirjoitit, ja siellä oleva osoite pitää osansa siinä järjestyksessä, jonka kirjoitit. Osoitteen maa toimii samoin: nimi, joka ei vastaa mitään maata, voidaan silti kirjata sellaisenaan.

:::note
Osoite, joka tallennettiin ennen kuin voit valita kaikista maista, säilyttää sisältämänsä maan, näytettynä sellaisena kuin se kirjoitettiin, kunnes valitset toisen.
:::

## Valitse valuutat, joilla lasket

Jokainen summa, jonka kirjaat @doc(customise.possessions, "omaisuudelle"), ilmoitetusta arvosta lainan vakuuteen, lasketaan jossakin valuutassa. **Valuutat**-listasi päättää, mitä sinulle tarjotaan, sen järjestyksessä, joten päivittäin käyttämäsi valuutat pysyvät ylhäällä ja ne, joita et koskaan käytä, pysyvät poissa tieltä.

Sanotaan, että Ross osti naamion rupioina kaivauksilla Indonesiassa. Valitse kohdassa **Valuutat** **Lisää arvo**, aloita kirjoittaa `rupia` kohtaan **Valuutta**, valitse **Indonesian rupia** ja valitse **Lisää**. Siitä lähtien jokaisen omaisuuden summan voi laskea siinä. Mikä tahansa nykyään käytössä oleva valuutta voidaan lisätä, kukin vain kerran.

Valuutta valitaan kirjoittamisen sijaan, koska Monican on tiedettävä, mitä valuuttaa arvo tarkoittaa: se nimeää sen lukijan kielellä ja kirjoittaa summat niin kuin kyseinen valuutta kirjoitetaan. Arvo, jonka kirjoitit nimenä ennen kuin valuutan sai valita, kertoo siitä muokatessasi ja kysyy, mitä valuuttaa se tarkoittaa. Siihen asti omaisuutta ei voi laskea siinä.

Kun valitset valuutan kohdalla **Lakkaa tarjoamasta**, se pysyy poissa uusista summista. Jokainen siinä jo laskettu summa säilyttää sen, ja tietueen muokkaaminen tarjoaa sitä yhä.

:::note
Summia ei koskaan muunneta. Holvi, jossa on euroja ja dollareita, näyttää yhden summan kummallekin.
:::

## Poista arvo käytöstä

Se, mitä voit tehdä, riippuu siitä, käyttääkö mikään arvoa. Jokainen arvo kertoo **ei vielä käytössä**, **käytetty kerran** tai kuinka monta kertaa sitä käytetään.

- **Arvon, jota mikään ei käytä,** voi poistaa. Valitse **Poista** ja sitten **Poista arvo**.
- **Käytössä olevaa arvoa** ei voi poistaa, jotta mikään jo kirjoitettu ei menetä vastaustaan. Valitse sen sijaan **Lakkaa tarjoamasta**. Sitä ei enää tarjota uusissa vastauksissa, ja jokainen yhteystieto, jolla se jo on, säilyttää sen. **Tarjoa taas** tuo sen takaisin paikalleen.

## Omat listat

Valitse **Lisää lista** tehdäksesi oman listan, kuten sen, miten tapasit jonkun. Mallin kenttä voi sitten valita vaihtoehtonsa siitä, kuten sivu @doc(templates.change) näyttää.

Tekemäsi listan voi nimetä uudelleen tai poistaa, ja sen poistaminen poistaa sen arvot. Ennen kuin poistat sellaisen, tarkista, ettei mikään mallisi kenttä valitse siitä: Monica ei tarkista tätä puolestasi. Tilisi mukana tulleita listoja ei voi poistaa, koska Monica itse lukee niistä.

## Seuraavat vaiheet

- @doc(templates.change, "Lisää kenttä") joka valitsee listastasi.
