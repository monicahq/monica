---
id: customise.possession-maintenance
title: Zapisz prace wykonane przy składniku mienia
description: Zapisuj prace wykonane przy składniku mienia, po jednym wpisie na czynność, i zobacz, kiedy wypada następna.
slug: zapisz-prace-wykonane-przy-skladniku-mienia
section: szablony-i-personalizacja
last_updated: 2026-11-20
---

# Zapisz prace wykonane przy składniku mienia

Wpis konserwacji mówi, jakie prace wykonano przy jednym z twoich @doc(customise.possessions, "składników mienia"), kto je wykonał i kiedy należy je powtórzyć. Każdy wpis to jedna czynność przy jednej sztuce: inspekcja, czyszczenie, naprawa, renowacja. Lista wpisów to historia tego, jak dbano o składnik mienia.

Rachel Green oddaje zegarek swojej babci do serwisu u zegarmistrza 12 marca 2026 za 40 USD. Trafił tam jako **Zużyte**, a wrócił jako **Jak nowe**, i zegarmistrz prosi, aby przyniosła go ponownie za rok. Rachel dodaje jeden wpis konserwacji dla tej czynności. Gdy za rok zegarek znów trafi do serwisu, doda kolejny.

Otwórz składnik mienia i wybierz **Konserwacja** na liście jego sekcji, między **Pochodzenie** a **Wypożyczenia**. Liczba obok mówi, ile wpisów zawiera.

## Co zawiera wpis

- **Typ**: jaki to był rodzaj czynności. Wybierz jeden z: **Inspekcja**, **Czyszczenie**, **Serwis**, **Naprawa**, **Renowacja**, **Wymiana części**, **Konserwacja zachowawcza** lub **Inne**. Każdy typ ma na liście własny kolor.
- **Tytuł**: co zrobiono, w kilku słowach, na przykład `Coroczny serwis` lub `Nowy pasek`.
- **Wykonawca**: osoba lub warsztat, który wykonał czynność, zapisane jako tekst.
- **Data wykonania**: dzień, w którym wykonano czynność. Nie może być w przyszłości.
- **Koszt** i **Waluta**: ile kosztowała czynność. Koszt wymaga waluty i nie może być mniejszy niż zero.
- **Stan przed** i **Stan po**: stan, w jakim był składnik mienia przed czynnością i po niej. Razem pokazują, co czynność zmieniła.
- **Następny termin**: dzień, w którym czynność należy wykonać ponownie. Nie może być wcześniejszy niż dzień jej wykonania.
- **Opis**: co stwierdzono i co zrobiono, z tak dużą liczbą szczegółów, jak chcesz.

Stany to stany twojego konta, wymienione w kolejności, którą nadano im w @doc(customise.possession-conditions, "Stany mienia"). Zmień tam nazwę stanu, a każdy wpis pokaże nową nazwę. Usuń stan, a wpisy, które go wskazywały, pokażą po tej stronie **Nieodnotowane**.

Koszt jest zapisany tylko we wpisie. Nie jest wliczany do @doc(customise.possession-transactions, "transakcji") składnika mienia ani do jego zadeklarowanej wartości i nigdy nie jest przeliczany na inną walutę. Jeśli chcesz, aby pieniądze pojawiły się wśród transakcji, zapisz także transakcję.

## Dodaj wpis

::::steps
:::step title="Otwórz formularz"
W sekcji **Konserwacja** wybierz **Wpis konserwacji**. Formularz **Nowy wpis konserwacji** otwiera się nad listą.

::screenshot{label="Strona Konserwacja pierścionka zaręczynowego, z przyciskiem Wpis konserwacji oraz czyszczeniem i kontrolą oprawy na liście" src="1-possessions.maintenanceRecords.index.webp"}
:::

:::step title="Powiedz, co zrobiono"
Wybierz **Typ**, wpisz **Tytuł** i podaj dzień w polu **Data wykonania**.
:::

:::step title="Dodaj znane szczegóły"
Wypełnij pola **Wykonawca**, **Koszt**, **Waluta**, **Stan przed**, **Stan po**, **Następny termin** i **Opis**, jeśli znasz te informacje.

::screenshot{label="Formularz wpisu konserwacji, wypełniony czyszczeniem i kontrolą oprawy pierścionka zaręczynowego, z kosztem, stanami i datą następnego terminu" src="2-possessions.maintenanceRecords.edit.webp"}
:::

:::step title="Zapisz go"
Wybierz **Dodaj wpis**. Wpis trafia na listę, a liczba obok **Konserwacja** się aktualizuje.
:::
::::

Wymagane są typ, tytuł i data wykonania. Całą resztę można zostawić pustą i dodać później.

## Przeczytaj listę

Najnowsza czynność jest pierwsza. Gdy dwie czynności wykonano tego samego dnia, pierwsza jest ta, którą dodano później.

Każdy wpis podaje swój typ, tytuł, koszt (lub **Bez kosztów**), wykonawcę, dzień wykonania, stan przed i po (na przykład **Zużyte → Jak nowe**), dzień następnego terminu (lub **Nie zaplanowano**) i opis.

## Gdy termin minął

Najnowszy wpis ma oznaczenie **Zaległe**, gdy jego następny termin już minął. Następny termin ustawiony na dziś nie jest zaległy do jutra.

Zaległy może być tylko najnowszy wpis. Późniejsza czynność zastępuje harmonogram wcześniejszej: jeśli zegarek miał trafić do serwisu w lutym, a Rachel oddała go w marcu, termin lutowy przestaje mieć znaczenie i liczy się tylko ten ustawiony w marcu.

## Popraw lub usuń wpis

Każda czynność to osobny wpis. Gdy praca jest wykonywana ponownie, dodaj nowy wpis zamiast edytować stary, aby historia pozostała pełna.

Aby poprawić błąd, wybierz **Edytuj** przy wpisie. Formularz **Edytuj wpis konserwacji** otwiera się wypełniony. Zmień, co trzeba, i wybierz **Zapisz zmiany**. Kolejność listy i oznaczenie **Zaległe** zmieniają się razem z nią.

:::warning
Usunięcia wpisu nie można cofnąć, a historia konserwacji traci tę czynność.
:::

Wybierz **Usuń**, przeczytaj ostrzeżenie, a potem wybierz **Usuń** jeszcze raz albo **Zachowaj**, aby zostawić wszystko bez zmian. Usunięcie składnika mienia usuwa też jego wpisy konserwacji.

## Czego jeszcze nie ma

Do wpisu konserwacji nie można jeszcze dołączać dokumentów, takich jak faktura lub certyfikat z warsztatu. Na razie zapisz w opisie to, co z nich ważne.

## Przez API lub asystenta

Wpisy konserwacji można też wyświetlać, dodawać, zmieniać i usuwać przez [dokumentację API](/docs/api) i przez asystenta podłączonego tak, jak opisuje [przewodnik MCP](/docs/mcp).
