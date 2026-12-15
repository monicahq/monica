---
id: customise.possession-valuations
title: Zapisz, ile składnik mienia jest wart
description: Zapisuj szacunki wartości składnika mienia, każdy z jego datą, i czytaj, jak wartość zmieniała się na przestrzeni lat.
slug: zapisz-ile-skladnik-mienia-jest-wart
section: szablony-i-personalizacja
last_updated: 2026-11-20
---

# Zapisz, ile składnik mienia jest wart

Wycena mówi, ile jeden z twoich @doc(customise.possessions, "składników mienia") był wart w danym dniu i skąd pochodzi ta kwota: z twojego własnego szacunku, rzeczoznawcy, deklaracji ubezpieczeniowej, wyniku aukcji, porównywalnego ogłoszenia lub otrzymanej oferty. Najnowsza wycena według daty określa, ile składnik mienia jest wart teraz.

Monica Geller oszacowała pierścionek swojej babci na 1500 USD w 2019 roku, na podstawie ogłoszeń podobnych pierścionków. W marcu 2026 jubiler wycenił go na 2100 USD. Zapisuje obie wyceny, a wycena jubilera staje się aktualną wartością pierścionka.

Otwórz składnik mienia i wybierz **Wyceny** na liście jego sekcji. Liczba obok mówi, ile wycen zawiera.

## Dlaczego wycen się nie edytuje

Każda wycena jest zachowana dokładnie tak, jak ją zapisano, więc lista pokazuje, jak wartość zmieniała się na przestrzeni lat. Aby poprawić kwotę, zapisz nową wycenę zamiast zmieniać starą. Wycena z datą wcześniejszą niż obecna trafia do historii, a aktualna wartość zostaje tam, gdzie była.

Używaj wyceny zawsze, gdy ktoś podaje kwotę dla składnika mienia. **Zadeklarowana wartość**, którą podajesz przy dodawaniu składnika mienia, to koszt jego zastąpienia. Gdy składnik mienia ma wycenę, wycena zajmuje jej miejsce wszędzie tam, gdzie pokazywana jest aktualna wartość.

## Przeczytaj, ile jest wart

Na górze sekcji widać wartość:

- **Aktualna wartość**: kwota najnowszej wyceny, z jej typem i datą.
- **Zmiana względem poprzedniej wyceny**: o ile wzrosła lub spadła od wyceny poprzedzającej.
- **Ubezpieczono na**: co obejmuje jego aktywny @doc(customise.possession-insurance, "wpis ubezpieczenia"). Gdy jest to mniej niż aktualna wartość, strona mówi, o ile mniej.

Dwie kwoty są porównywane tylko wtedy, gdy są w tej samej walucie. Nic nie jest przeliczane.

**Przegląd** składnika mienia pokazuje tę samą aktualną wartość, jej źródło i zmianę, z linkiem do zapisania nowej. Sekcja **Ubezpieczenie** też porównuje z nią sumę ubezpieczenia.

## Zapisz wycenę

::::steps
:::step title="Otwórz formularz"
W sekcji **Wyceny** wybierz **Zapisz wycenę**. Możesz też wybrać **Zapisz wycenę** w menu obok **Edytuj**, na górze składnika mienia.

::screenshot{label="Strona Wyceny pierścionka zaręczynowego, z przyciskiem Zapisz wycenę i historią trzech wycen" src="1-possessions.valuations.index.webp"}
:::

:::step title="Powiedz, skąd pochodzi kwota"
Wybierz **Typ**, w polu **Data** podaj dzień, którego dotyczy kwota, i wybierz **Pewność**, jeśli wiesz, jak pewna jest kwota: pewna, prawdopodobna lub niepewna.
:::

:::step title="Wpisz kwotę"
Wypełnij pola **Kwota** i **Waluta**. Wiersz pod spodem mówi, co zmienia wycena: czy staje się aktualną wartością i o ile ją przesuwa.
:::

:::step title="Zapisz ją"
Dodaj, kto podał kwotę, w jaki sposób, numer referencyjny, link, pod którym można to sprawdzić, notatkę albo certyfikat lub ogłoszenie, jeśli chcesz, a potem wybierz **Dodaj wycenę**.
:::
::::

Wymagane są typ, data, kwota i jej waluta.

## Przeczytaj historię

Wyceny są wymienione od najnowszej, a ta, która daje aktualną wartość, jest oznaczona **Aktualna wartość**. Każda podaje swój typ, datę, kto ją podał, kwotę i jak zmieniła się względem poprzedniej, a potem pewność, metodę, numer referencyjny, link do źródła, notatkę i dołączone dokumenty.

## Usuń wycenę

Usuń wycenę tylko wtedy, gdy zapisano ją przez pomyłkę, na przykład wpisaną dwa razy. Wybierz **Usuń**, a ostrzeżenie powie, czym stanie się aktualna wartość po jej usunięciu.

:::warning
Usunięcia wyceny nie można cofnąć, a dołączone do niej dokumenty odchodzą razem z nią.
:::

Wybierz **Usuń** jeszcze raz, aby potwierdzić, albo **Zachowaj**, aby zostawić wszystko bez zmian. Usunięcie składnika mienia usuwa też jego wyceny.

## Przez API lub asystenta

Wyceny można też wyświetlać, zapisywać i usuwać przez [dokumentację API](/docs/api) i przez asystenta podłączonego tak, jak opisuje [przewodnik MCP](/docs/mcp).
