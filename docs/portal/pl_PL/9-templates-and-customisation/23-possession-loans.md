---
id: customise.possession-loans
title: Zapisz, u kogo jest składnik mienia
description: Zapisz składnik mienia pożyczony komuś lub od kogoś, zobacz, u kogo jest teraz, i oznacz go jako zwrócony.
slug: zapisz-u-kogo-jest-skladnik-mienia
section: szablony-i-personalizacja
last_updated: 2026-11-20
---

# Zapisz, u kogo jest składnik mienia

Rzeczy opuszczają twoje ręce bez zmiany właściciela. Aparat jedzie z przyjacielem na wakacje, obraz trafia do muzeum na wystawę, wiertarka przychodzi od sąsiada na weekend. Sekcja **Wypożyczenia** jednego z twoich @doc(customise.possessions, "składników mienia") odpowiada na dwa pytania: u kogo jest teraz i kiedy ma wrócić?

Ross pożyczył swój keyboard Phoebe 2 maja na koncert, a ona obiecała oddać go do 10. To jedno wypożyczenie: wypożyczony Phoebe, aktywne, termin zwrotu 10 maja.

Otwórz składnik mienia i wybierz **Wypożyczenia** na liście jego sekcji. Liczba obok mówi, ile ma wypożyczeń.

## Wypożyczenia i własność

Wypożyczenie nigdy nie zmienia właściciela składnika mienia, więc nic nie dodaje do jego @doc(customise.possession-transactions, "transakcji"). Zapisuje osobę, kierunek i kilka dni.

- **Wypożyczone na zewnątrz** oznacza, że składnik mienia opuścił twoje ręce. **Wypożyczone z zewnątrz** oznacza, że trafił do nich od kogoś innego.
- Wypożyczenie jest **Zaplanowane**, **Aktywna** lub **Zwrócone**. Składnik mienia ma co najwyżej jedno aktywne wypożyczenie, bo nie może być w dwóch miejscach naraz.
- Osobą jest jeden z twoich kontaktów w tym samym sejfie, więc wypożyczenie pojawia się także na jego stronie.

## Zobacz, u kogo jest

Gdy wypożyczenie jest aktywne, panel na górze sekcji mówi, kto ma składnik mienia, od kiedy i kiedy ma wrócić. Po upływie terminu mówi, ile dni temu to było. Bez aktywnego wypożyczenia sekcja mówi, że składnik mienia nie jest teraz nikomu pożyczony.

Dalej idą **Wszystkie wypożyczenia**, od najnowszego, z liczbą wypożyczeń i liczbą tych, które były wypożyczone na zewnątrz. Każde wypożyczenie podaje osobę, status, okres, cel, stan, w jakim składnik mienia wyszedł, stan, w jakim wrócił, lub termin zwrotu, oraz ewentualną kaucję. Status brzmi **Teraz u nich** dla aktywnego wypożyczenia, **Zaległe** po upływie terminu zwrotu, **Zaplanowane** lub **Zwrócone**.

## Pożycz go komuś

::::steps
:::step title="Otwórz formularz"
W **Wypożyczenia** wybierz **Dodaj wypożyczenie**.

::screenshot{label="Strona Wypożyczenia pierścionka zaręczynowego, z przyciskiem Dodaj wypożyczenie i wypożyczeniem dla Rachel Green na liście jako zwróconym" src="1-possessions.loans.index.webp"}
:::

:::step title="Powiedz, w którą stronę"
Wybierz **Wypożyczone na zewnątrz** lub **Wypożyczone z zewnątrz** w polu **Kierunek** oraz **Status**. Nowe wypożyczenie zaczyna się jako aktywne.
:::

:::step title="Wybierz osobę"
Wpisz imię w polu **Kontakt** i wybierz osobę spośród swoich kontaktów w tym sejfie. Gdy nikt nie pasuje, wybierz **Utwórz**, aby zapisać nowy kontakt razem z wypożyczeniem. Potrzebne jest tylko imię, resztę jego strony można uzupełnić później.
:::

:::step title="Dodaj szczegóły"
**Rozpoczęto** zaczyna się od dziś. Dodaj dzień w polu **Termin zwrotu**, stan, w jakim wyszedł, kaucję i jej walutę oraz **Cel**, jeśli warto je zapamiętać. Wiersz pod formularzem podsumowuje, co zapisuje wypożyczenie.

::screenshot{label="Formularz wypożyczenia, wypełniony wypożyczeniem pierścionka zaręczynowego dla Rachel Green, z datami, stanami i celem" src="2-possessions.loans.edit.webp"}
:::

:::step title="Zapisz wypożyczenie"
Wybierz **Dodaj wypożyczenie**.
:::
::::

Wypożyczenie jest odrzucane, gdy inne wypożyczenie tego samego składnika mienia jest już aktywne. Najpierw oznacz tamto jako zwrócone.

## Oznacz je jako zwrócone

Gdy składnik mienia wraca, wybierz **Oznacz jako zwrócone** na panelu lub przy wypożyczeniu. Formularz otwiera się ze statusem ustawionym na **Zwrócone** i **Data zwrotu** ustawioną na dziś. Dodaj stan, w jakim wrócił, a potem wybierz **Zapisz zmiany**.

## Zachowaj je w pochodzeniu

Niektóre wypożyczenia należą do historii składnika mienia: obraz pokazany na wystawie, zegarek sfotografowany do książki. Zaznacz **Dodaj do pochodzenia**, a wypożyczenie zapisze w @doc(customise.possession-provenance, "pochodzeniu") zmianę przechowywania na początku i kolejną na końcu. Edycja wypożyczenia utrzymuje oba w zgodzie, a odznaczenie pola je usuwa. Wypożyczenia osobiste można pominąć.

## Edytuj lub usuń wypożyczenie

Wybierz **Edytuj** przy wypożyczeniu, aby zmienić cokolwiek. Wybierz **Usuń** przy wypożyczeniu zapisanym przez pomyłkę.

:::warning
Usunięcia wypożyczenia nie można cofnąć. Jego zdarzenia pochodzenia są usuwane razem z nim.
:::

Wybierz **Usuń** jeszcze raz, aby potwierdzić, albo **Zachowaj**, aby zostawić wszystko bez zmian. Osoba zostaje w twoich kontaktach. Usunięcie składnika mienia usuwa jego wypożyczenia.

## Na stronie osoby

Osoba, która miała lub pożyczyła któryś z twoich składników mienia, ma na swojej stronie panel **Wypożyczenia**, a każde wypożyczenie prowadzi do składnika mienia. Usunięcie tego kontaktu zachowuje wypożyczenie, które wskazuje wtedy usunięty kontakt. Scalenie dwóch kontaktów łączy ich wypożyczenia, a cofnięcie scalenia je oddaje.

## Przez API lub asystenta

Wypożyczenia można też wyświetlać, zapisywać, zmieniać i usuwać przez [dokumentację API](/docs/api) i przez asystenta podłączonego tak, jak opisuje [przewodnik MCP](/docs/mcp).
