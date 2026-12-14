---
id: concepts.privacy
title: Mit őriz a Monica, és ki láthatja
description: Nézd meg, mit tárol a Monica rólad és a névjegyeidről, mit láthatnak és mit nem láthatnak a rendszergazdák, és mi hagyja el a fiókodat.
slug: adatvedelem
section: fiok-es-biztonsag
last_updated: 2026-11-27
---

# Mit őriz a Monica, és ki láthatja

Mi van eltárolva rólad és az emberekről, akiket rögzítesz, és ki férhet hozzá.

## A fiókod csak a tiéd

Egy fiók egyetlen embert fogad be. Rajtad kívül senki nem jelentkezik be, és senki nem csatlakozik a széfjeidhez. Azok az emberek, akikről írsz, soha nem tudnak róla, és nincs hozzáférésük ahhoz, amit írtál. A @doc(concepts.model) elmagyarázza az elgondolást.

## Mit lát a Monicád rendszergazdája

A Monica minden példányának, a monicahq.comot is beleértve, vannak rendszergazdái, akik gondoskodnak róla: a fiókjairól, a tárhelyéről és a beállításairól. A képernyőik azt mutatják, mi egy fiók, de soha nem azt, mi van a széfjeiben:

- **Látják:** a nevedet és az e-mail-címedet, mikor jött létre a fiók, és mikor jelentkeztek be utoljára, hogyan jelentkezel be, és be van-e kapcsolva a kétlépcsős azonosítás, hány széfed és névjegyed van, és mennyi tárhelyet használsz.
- **A képernyőiken soha nem látják:** a névjegyeidet, azt, amit róluk írtál, az emlékeztetőidet vagy a fájljaidat.

A fiókodhoz csatlakoztatott asszisztens is küldhet a rendszergazdáknak jelentést egy eszközről, amely nem működött. Arra kérik, hogy hagyja ki a széfjeid részleteit, de hogy mit ír, az az asszisztensen múlik. Lásd a @doc(security.assistants) oldalt.

Amit egy rendszergazda egy fiókkal tesz, például kikapcsolja, az az ő nevéhez kötve van feljegyezve. A rendszergazda egy fiókot és mindent, ami benne van, törölhet is, rendszerint azért, mert a tulajdonosa ezt kérte az ügyfélszolgálattól. Erről a feljegyzés a fiók számát őrzi meg, rólad semmi mást.

## Ami elhagyja a fiókodat, és csak akkor, ha te úgy döntesz

- **A megosztási hivatkozás** egy névjegyet mutat meg, azzal, amit kiválasztottál, annak, akinél a hivatkozás van. A @doc(sharing.what-a-link-shows) pontosan felsorolja, mit.
- **A vCard-fájl** egy névjegyet tartalmaz, a bizalmas mezőket is. Lásd a @doc(export.vcard) oldalt.
- **Az API-kulcs vagy a csatlakoztatott asszisztens** a nevedben jár el, a te hozzáféréseddel. Lásd a @doc(integrations.overview) oldalt.

## A bizalmas mezők

Az a mező, amelyet egy sablonban bizalmasnak jelöltek, rejtve van a képernyőn, amíg meg nem jeleníted. A megosztási hivatkozásokból kimarad, hacsak nem veszed bele, a telefonod címjegyzékéből kimarad, hacsak a kulcs nem engedi, és kimarad a személyek listájának oszlopaiból is. Nem zár: bárki, aki be van jelentkezve a fiókodba, megjelenítheti.

## Hogyan őrződnek a titkok

- **A jelszavad** összekeverve van tárolva, így nem olvasható vissza, még egy rendszergazda által sem.
- **A kétlépcsős párosításod és a helyreállítási kódjaid** titkosítva vannak tárolva.
- **A bejelentkezési hivatkozások, a megosztási hivatkozások és az API-kulcsok** összekeverve vannak tárolva. Ezért mutatja a Monica minden kulcsot és minden megosztási hivatkozást csak egyszer.

## Mit jegyez fel a Monica rólad

A @doc(account.logs, "naplóid") megőrzik a fiókodon végzett minden műveletet az idejével és az internetcímmel, és minden neked küldött e-mail másolatát, a hivatkozásai nélkül. Bármikor elolvashatod őket. A fiókoddal együtt törlődnek.

## Ki felel

A monicahq.com oldalon mi üzemeltetjük a szolgáltatást, és a [feltételeink](https://monicahq.com/terms) és az [adatvédelmi irányelveink](https://monicahq.com/privacy) érvényesek. Azon a példányon, amelyet valaki a saját szerverén üzemeltet, ő tartja az adataidat, és ő dönt arról, hogyan őrzi és menti őket.
