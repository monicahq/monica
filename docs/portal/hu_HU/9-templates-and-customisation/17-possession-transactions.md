---
id: customise.possession-transactions
title: Rögzítsd, mi cserélt gazdát
description: Rögzíts minden alkalmat, amikor pénz vagy tulajdonjog cserélt gazdát egy vagyontárgynál, és nézd meg, hogyan olvasható ki belőlük a megszerzése.
slug: rogzitsd-mi-cserelt-gazdat
section: sablonok-es-testreszabas
last_updated: 2026-11-20
---

# Rögzítsd, mi cserélt gazdát

A tranzakció az a pillanat, amikor pénz vagy tulajdonjog gazdát cserélt egy @doc(customise.possessions, "vagyontárgyadnál"): a nap, amikor megvetted, a kifizetett szállítási díj, az örökség, amely hozzád juttatta, az eladás, amely elvitte.

Monica Geller vett egy konyhai robotgépet 299 $-ért plusz 24 $ adóért, 15 $-t fizetett a kiszállításáért, később pedig 40 $ javítási díjat. Tranzakcióként rögzítve a vagyontárgy oldala megmondja neki, mikor jutott hozzá, mennyibe került neki, és mennyibe került azóta.

Nyiss meg egy vagyontárgyat, és válaszd a **Tranzakciók** lehetőséget a szakaszai listájában. A mellette lévő szám megmondja, hány tranzakciót tartalmaz.

## Miért fontos

Az első vásárlás, csere, kapott ajándék vagy örökség a vagyontárgy **megszerzése**. A szakasz teteje ezt olvassa vissza:

- **Megszerzés**: a nap, valamint hogyan és kitől.
- **Megszerzési ár**: annak a tranzakciónak az összege, a saját pénznemében.
- **Költségek azóta**: a díjak, adók, szállítás és más, attól a naptól kezdve elköltött pénz, a visszatérítések levonásával.

Semmi sem másolódik magára a vagyontárgyra, így a tranzakció javítása mindhármat kijavítja. A vagyontárgy **Áttekintés** nézete a **Megszerzés** és **Kitől** sorát ugyanabból a tranzakcióból olvassa.

Az összegek soha nem számítódnak át. A megszerzésétől eltérő pénznemű költségek kimaradnak a **Költségek azóta** összegből, és az alatta lévő sor megmondja, hányat hagyott ki.

## Tranzakció rögzítése

::::steps
:::step title="Nyisd meg az űrlapot"
A **Tranzakciók** alatt válaszd a **Tranzakció hozzáadása** gombot.

::screenshot{label="Az Eljegyzési gyűrű Tranzakciók oldala, a Tranzakció hozzáadása gombbal és a felsorolt Tiffany-vásárlással" src="1-possessions.transactions.index.webp"}
:::

:::step title="Mondd meg, mi történt"
Válassz egy típust a **Típus** mezőben. A vásárlás, eladás, csere, kapott ajándék, adott ajándék és örökség megváltoztatja, ki a tulajdonos; a visszatérítés, díj, adó, szállítás és egyéb csak a pénzt mozgatja. A következő mező egy hozzá illő nevet kér, például **Eladó** vásárlásnál.
:::

:::step title="Add meg az összegeket"
Töltsd ki az **Összeg**, **Adó**, **Díjak** és **Szállítás** mezők közül azokat, amelyeket ismersz, és válaszd ki a **Pénznem** mezőben azt a pénznemet, amelyben vannak. Az alatta lévő sor gépelés közben összeadja őket. Az **Összesen** mezőt csak akkor töltsd ki, ha a valódi végösszeg eltér ettől az összegtől.
:::

:::step title="Mentsd el"
Ha szeretnéd, adj meg dátumot, hivatkozási számot, egy hivatkozást, ahol ellenőrizhető, vagy egy jegyzetet, majd válaszd a **Tranzakció hozzáadása** gombot.
:::
::::

Csak a típus kötelező, és egy pénznem, miután megadtál egy összeget. Egy dátum vagy ár nélkül megőrzött örökséget is érdemes rögzíteni: úgy jelenik meg, hogy **Ismeretlen dátum**, és a legrégebbinek számít.

## Olvasd a listát

A lista a legújabb tranzakciót mutatja elöl. A **Tulajdonjog-változások** a vásárlásokat, eladásokat, ajándékokat, cseréket és öröklést mutatja; a **Minden tranzakció** hozzáteszi a díjakat, adókat, szállítást és visszatérítéseket. Minden tranzakció megadja az összesenjét és azt, hogyan jött ki, a négy összegét, a jegyzetét, a hivatkozási számát és hivatkozását, valamint hogy mikor adták hozzá és módosították utoljára. A megszerzést **Megszerzés** jelölés kíséri.

## Őrizd meg a számlát vagy nyugtát

Válassz egy fájlt a **Számla vagy nyugta** alatt, miközben tranzakciót adsz hozzá, vagy a **Számla vagy nyugta csatolása** alatt egy már rögzített tranzakciónál, majd válaszd a **Csatolás** gombot. Minden dokumentum megmutatja a nevét, a fajtáját és a méretét, és megnyílik, ha kiválasztod. A dokumentum a fiókod tárhelyébe számít bele.

Egy dokumentum eltávolításához válaszd mellette az **Eltávolítás** gombot, és erősítsd meg. A tranzakció törlése a dokumentumait is eltávolítja.

## Javítás vagy törlés

Válaszd a **Szerkesztés** gombot egy tranzakciónál, hogy megnyisd az űrlapban, módosítsd, amit szükséges, és válaszd a **Módosítások mentése** gombot.

:::warning
A tranzakció törlése nem vonható vissza. Ha ez volt a megszerzés, a következő legkorábbi vásárlás, csere, kapott ajándék vagy örökség veszi át a helyét, és a figyelmeztetés megnevezi, még mielőtt megerősítenéd.
:::

Válaszd a **Törlés** gombot, olvasd el a figyelmeztetést, majd válaszd újra a **Törlés** gombot, vagy a **Megtartás** gombot, hogy úgy hagyd, ahogy volt. A vagyontárgy törlése a tranzakcióit is törli. A törölt tranzakcióhoz kapcsolt @doc(customise.possession-provenance, "eredet-esemény") megmarad, a kapcsolat nélkül.

## A tranzakciók előtt rögzített vagyontárgyak

Az a vagyontárgy, amelyet korábban vásároltként, ajándékként, örököltként vagy elkészítettként rögzítettek, egyetlen tranzakciót tartalmaz, amely ezt mondja, azzal a dátummal, amellyel addig is rögzítve volt, megnevezve azt, akitől származott. Nincsenek összegei, mert nem rögzítettek ilyet: szerkeszd, hogy hozzáadd az árat.

## Az API-ból vagy egy asszisztenssel

A tranzakciók az [API-referencia](/docs/api) segítségével és egy csatlakoztatott asszisztenssel is felsorolhatók, rögzíthetők, módosíthatók és törölhetők, a dokumentumaik pedig csatolhatók és eltávolíthatók, ahogy az [MCP-útmutató](/docs/mcp) elmagyarázza.
