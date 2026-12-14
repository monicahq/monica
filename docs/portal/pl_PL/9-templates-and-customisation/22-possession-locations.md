---
id: customise.possession-locations
title: Zapisz, gdzie składnik mienia jest przechowywany
description: Zapisz, gdzie składnik mienia jest przechowywany teraz, przenieś go gdzie indziej i śledź wszystkie miejsca, w których był.
slug: zapisz-gdzie-skladnik-mienia-jest-przechowywany
section: szablony-i-personalizacja
last_updated: 2026-11-20
---

# Zapisz, gdzie składnik mienia jest przechowywany

Rzeczy się przemieszczają. Zegarek idzie na tydzień do jubilera, obraz opuszcza korytarz i trafia do gabinetu, pudło z listami ląduje w magazynie na czas wyjazdu. Sekcja **Lokalizacje** jednego z twoich @doc(customise.possessions, "składników mienia") odpowiada na dwa pytania: gdzie jest teraz i gdzie był?

Stół do piłkarzyków Chandlera i Joeya stał w ich salonie od 1996, w 2004 trafił do magazynu, gdy się wyprowadzili, a w 2005 wrócił do nowego mieszkania Joeya. To trzy pobyty: jeden w salonie, jeden w magazynie i jeden u Joeya, gdzie stół jest teraz.

Otwórz składnik mienia i wybierz **Lokalizacje** na liście jego sekcji. Liczba obok mówi, ile ma pobytów.

## Pobyty i lokalizacje

Pobyt to jedno miejsce i dni, które składnik mienia tam spędził. Miejscem jest jedna z twoich @doc(customise.locations, "lokalizacji"), ustawiona raz w ustawieniach i wspólna dla wszystkich składników mienia. **Zarządzaj lokalizacjami** na górze sekcji je otwiera.

Pobyt bez dnia wyjazdu to pobyt otwarty: miejsce, w którym składnik mienia jest teraz. Składnik mienia ma co najwyżej jeden. To także lokalizacja pokazywana w **Całe mienie** i na stronie składnika mienia, więc oba miejsca nigdy się nie rozmijają.

## Przeczytaj, gdzie jest i gdzie był

Gdy składnik mienia ma pobyt otwarty, **Obecnie przechowywany w** pokazuje lokalizację wraz z otaczającymi miejscami, na przykład `Central Perk › Pokój na zapleczu`, oraz adres najbliższego miejsca, które go ma. Poniżej **Od** podaje dzień przybycia, **Czas tam** jak długo tam jest, a **Dlaczego tam jest** powód, który podano.

Gdy żaden pobyt nie jest otwarty, sekcja mówi, że składnik mienia nie jest teraz nigdzie przechowywany.

Dalej idą **Wszystkie pobyty**, od najnowszego, z liczbą pobytów i liczbą lokalizacji. Każdy pobyt podaje lokalizację, okres, jak długo trwał, powód i notatkę. Otwarty mówi **Tu teraz**. Gdy między dwoma pobytami nic nie zapisano, wiersz między nimi mówi, jak długo.

## Przenieś go gdzie indziej

Przeniesienie składnika mienia zamyka pobyt, w którym jest teraz, i otwiera następny, tego samego dnia.

::::steps
:::step title="Otwórz formularz"
W **Lokalizacje** wybierz **Przenieś gdzie indziej**.

::screenshot{label="Strona Lokalizacje pierścionka zaręczynowego, z przyciskiem Przenieś gdzie indziej i pobytem w sypialni w lokalizacji Mój dom" src="1-possessions.locationStays.index.webp"}
:::

:::step title="Wybierz, dokąd trafia"
Wybierz lokalizację w polu **Przenieś do**. Każda jest pokazana wraz z miejscami, w których się znajduje, więc dwie półki o tej samej nazwie da się odróżnić.
:::

:::step title="Powiedz, kiedy i dlaczego"
**Przeniesiono** zaczyna się od dziś. Zmień je, jeśli przeniesienie odbyło się wcześniej. Dodaj **Powód** i **Notatka**, jeśli warto je zapamiętać. Wiersz pod formularzem mówi, który pobyt się zamyka, a który otwiera.
:::

:::step title="Zapisz przeniesienie"
Wybierz **Przenieś**.
:::
::::

Przeniesienie jest odrzucane, gdy składnik mienia już jest w tej lokalizacji oraz gdy jego dzień wypada przed dniem rozpoczęcia pobytu otwartego. W tym drugim przypadku popraw zamiast tego pobyt otwarty.

Wybranie lokalizacji przy @doc(customise.possessions, "dodawaniu składnika mienia") otwiera jego pierwszy pobyt, w dniu dodania. Zmiana lokalizacji w formularzu edycji składnika mienia to przeniesienie z datą tego dnia, a jej wyczyszczenie zamyka pobyt otwarty tego dnia.

## Popraw pobyt

Pamięć nie zawsze jest dobra. Wybierz **Popraw** przy pobycie, aby zmienić jego lokalizację, dzień przybycia, dzień wyjazdu, powód lub notatkę. Zostaw **Przybycie** puste, gdy nie znasz dnia.

Poprawienie pobytu zmienia tylko ten pobyt. Pobyty przed nim i po nim zachowują swoje daty, więc popraw je także, jeśli się zmieniły. Dawny pobyt zawsze ma dzień wyjazdu. Pobyt otwarty go nie ma: przenieś składnik mienia, aby go zamknąć.

## Usuń pobyt

Wybierz **Usuń** przy pobycie zapisanym przez pomyłkę. Jego okres jest wtedy pokazany jako nieodnotowany, a sama lokalizacja zostaje w twoich lokalizacjach. Usunięcie pobytu otwartego zostawia składnik mienia bez bieżącej lokalizacji, dopóki go nie przeniesiesz.

:::warning
Usunięcia pobytu nie można cofnąć.
:::

Wybierz **Usuń** jeszcze raz, aby potwierdzić, albo **Zachowaj**, aby zostawić wszystko bez zmian. Usunięcie składnika mienia usuwa jego pobyty.

## Lokalizacji z historią nie można usunąć

Lokalizacji, do której odwołuje się jakikolwiek pobyt, bieżący lub dawny, nie można usunąć z twoich lokalizacji, więc historia twoich składników mienia nigdy nie ginie przypadkiem. Ustawienia mówią, ile jest tam pobytów. Najpierw popraw lub usuń te pobyty.

## Przez API lub asystenta

Pobyty można też wyświetlać, przenosić, poprawiać i usuwać przez [dokumentację API](/docs/api) i przez asystenta podłączonego tak, jak opisuje [przewodnik MCP](/docs/mcp).
