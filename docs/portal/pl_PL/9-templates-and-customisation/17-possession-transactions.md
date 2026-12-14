---
id: customise.possession-transactions
title: Zapisz, co przeszło z rąk do rąk
description: Zapisuj każdy moment, w którym pieniądze lub własność zmieniły rąk w związku ze składnikiem mienia, i zobacz, jak z nich odczytywane jest nabycie.
slug: zapisz-co-przeszlo-z-rak-do-rak
section: szablony-i-personalizacja
last_updated: 2026-11-20
---

# Zapisz, co przeszło z rąk do rąk

Transakcja to moment, w którym pieniądze lub własność przeszły z rąk do rąk w związku z jednym z twoich @doc(customise.possessions, "składników mienia"): dzień zakupu, zapłacona wysyłka, spadek, dzięki któremu trafił do ciebie, sprzedaż, która go zabrała.

Monica Geller kupiła robot kuchenny za 299 USD plus 24 USD podatku, zapłaciła 15 USD za wysyłkę, a później 40 USD za naprawę. Gdy te wydatki zapisano jako transakcje, strona składnika mienia podaje, kiedy go dostała, ile ją kosztował i ile kosztował od tamtej pory.

Otwórz składnik mienia i wybierz **Transakcje** na liście jego sekcji. Liczba obok mówi, ile ich zawiera.

## Dlaczego to ważne

Pierwszy zakup, wymiana, otrzymany prezent lub spadek to **nabycie** składnika mienia. Na górze sekcji widać:

- **Nabycie**: dzień oraz sposób i od kogo.
- **Cena nabycia**: suma tej transakcji, w jej walucie.
- **Koszty od**: opłaty, podatki, wysyłka i inne wydatki od tego dnia, pomniejszone o zwroty.

Nic nie jest kopiowane na sam składnik mienia, więc poprawienie transakcji poprawia wszystkie trzy. **Przegląd** składnika mienia odczytuje swoje wiersze **Nabycie** i **Od** z tej samej transakcji.

Kwoty nigdy nie są przeliczane. Koszty w innej walucie niż nabycie są pomijane w polu **Koszty od**, a wiersz pod spodem mówi, ile ich pominięto.

## Zapisz transakcję

::::steps
:::step title="Otwórz formularz"
W sekcji **Transakcje** wybierz **Dodaj transakcję**.

::screenshot{label="Strona Transakcje pierścionka zaręczynowego, z przyciskiem Dodaj transakcję i zakupem w Tiffany na liście" src="1-possessions.transactions.index.webp"}
:::

:::step title="Powiedz, co się stało"
Wybierz **Typ**. Zakup, sprzedaż, wymiana, otrzymany prezent, podarowany prezent i spadek zmieniają właściciela. Zwrot, opłata, podatek, wysyłka i inne tylko przesuwają pieniądze. Następne pole przyjmuje nazwę odpowiednią do typu, na przykład **Sprzedawca** przy zakupie.
:::

:::step title="Wpisz kwoty"
Wypełnij znane ci pola **Kwota**, **Podatek**, **Opłaty** i **Wysyłka** oraz wybierz w polu **Waluta** walutę, w której są podane. Wiersz poniżej sumuje je w trakcie pisania. Wypełnij **Razem** tylko wtedy, gdy rzeczywista suma różni się od wyliczonej sumy.
:::

:::step title="Zapisz ją"
Dodaj datę, numer referencyjny, link, pod którym można to sprawdzić, lub notatkę, jeśli chcesz, a potem wybierz **Dodaj transakcję**.
:::
::::

Wymagany jest tylko typ oraz waluta, gdy wpisujesz kwotę. Spadek zapamiętany bez daty i ceny też warto zapisać: pokazuje **Data nieznana** i jest liczony jako najstarszy.

## Przeczytaj listę

Lista pokazuje najnowszą transakcję jako pierwszą. **Zmiany właściciela** pokazują zakupy, sprzedaże, prezenty, wymiany i spadki, a **Wszystkie transakcje** dodają opłaty, podatki, wysyłkę i zwroty. Każda transakcja podaje swoją sumę i sposób jej obliczenia, cztery kwoty, notatkę, numer referencyjny i link oraz czas dodania i ostatniej zmiany. Nabycie ma oznaczenie **Nabycie**.

## Zachowaj fakturę lub paragon

Wybierz plik w polu **Faktura lub paragon** podczas dodawania transakcji albo w sekcji **Dołącz fakturę lub paragon** przy już zapisanej transakcji, a potem wybierz **Dołącz**. Każdy dokument pokazuje swoją nazwę, rodzaj i rozmiar, a wybranie go otwiera. Dokument wlicza się do miejsca na dane twojego konta.

Aby go odłączyć, wybierz **Usuń** obok niego i potwierdź. Usunięcie transakcji usuwa też jej dokumenty.

## Popraw lub usuń transakcję

Wybierz **Edytuj** przy transakcji, aby otworzyć ją w formularzu, zmień, co trzeba, i wybierz **Zapisz zmiany**.

:::warning
Usunięcia transakcji nie można cofnąć. Gdy była to transakcja nabycia, jej miejsce zajmuje następny najwcześniejszy zakup, wymiana, otrzymany prezent lub spadek, a ostrzeżenie wymienia go przed potwierdzeniem.
:::

Wybierz **Usuń**, przeczytaj ostrzeżenie, a potem wybierz **Usuń** jeszcze raz albo **Zachowaj**, aby zostawić wszystko bez zmian. Usunięcie składnika mienia usuwa też jego transakcje. @doc(customise.possession-provenance, "Zdarzenie pochodzenia") powiązane z usuniętą transakcją zostaje, ale bez powiązania.

## Składniki mienia zapisane przed transakcjami

Składnik mienia zapisany wcześniej jako kupiony, podarowany, odziedziczony lub wykonany ma teraz jedną transakcję, która to mówi, z datą, jaką miał, i osobą, od której pochodzi. Nie ma kwot, bo żadnych nie zapisano: edytuj ją, aby dodać cenę.

## Przez API lub asystenta

Transakcje można też wyświetlać, zapisywać, zmieniać i usuwać, a ich dokumenty dołączać i usuwać, przez [dokumentację API](/docs/api) i przez asystenta podłączonego tak, jak opisuje [przewodnik MCP](/docs/mcp).
