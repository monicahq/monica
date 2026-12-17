---
id: customise.value-lists
title: Zmień wybory oferowane przez listę
description: Dodawaj, zmieniaj nazwy lub wycofuj wybory oferowane przez pole, takie jak kategorie kontaktów i etykiety telefonów.
slug: listy-wartosci
section: szablony-i-personalizacja
last_updated: 2026-12-14
---

# Zmień wybory oferowane przez listę

Lista wartości zawiera wybory oferowane przez pole. **Kategoria** kontaktu wybiera z listy **Kategorie kontaktów**, etykieta numeru telefonu z listy **Etykiety telefonów** i tak dalej. Zmień nazwy wartości na słowa, których naprawdę używasz, dodaj własne i ułóż je w kolejności, w jakiej chcesz je widzieć.

Otwórz ustawienia, a w części **Kontakty i typy** wybierz **Listy wartości**.

::screenshot{label="Ekran Listy wartości, z dostarczonymi listami, takimi jak Płcie, Kategorie kontaktów i Etykiety telefonów, każda z swoimi wartościami" src="1-settings.valueLists.index.webp"}

## Dodaj wartość

Załóżmy, że chcesz mieć kategorię dla osób, które znasz z Central Perk. Na liście **Kategorie kontaktów** wybierz **Dodaj wartość**, wpisz `Stali bywalcy Central Perk` w polu **Nazwa wartości** i wybierz **Dodaj**. Monica wyświetla komunikat **Wartość została dodana**, na końcu listy. Przeciągnij ją tam, gdzie chcesz: wartości są oferowane w kolejności, w jakiej je ułożono.

## Zmień nazwę wartości

Wybierz **Edytuj** przy wartości i wpisz nową nazwę. Wszystko, co ją oferuje, i każdy kontakt, który już ją ma, od razu pokazuje nową nazwę.

## Wybierz ulubione kraje

Kraj adresu wybiera się z listy wszystkich krajów świata, każdy nazwany w twoim języku. Twoja lista **Kraje** decyduje, które są pierwsze: to twoje ulubione, więc kraje, których używasz najczęściej, są zawsze o jedno naciśnięcie klawisza stąd. Pisanie w polu zawęża listę, więc `jap` znajduje Japonię niezależnie od tego, czy jest ulubiona.

Aby dodać ulubiony, wybierz **Dodaj wartość** na liście **Kraje**, wybierz kraj w polu **Kraj** i wybierz **Dodaj**. Jest nazwany w języku tego, kto czyta, więc Monica pokazuje tobie Litwę, a komuś czytającemu po francusku Lituanie. Kraju, który już jest na liście, nie można dodać dwa razy.

Monica używa też kraju, aby ułożyć adres tak, jak pisze się go w tym kraju: kod pocztowy przed miejscowością we Francji, miejscowość, stan i kod ZIP w jednym wierszu w Stanach Zjednoczonych.

Dla miejsca, które nie jest krajem, na przykład regionu, który chcesz traktować jak kraj, wpisz jego nazwę w polu **Kraj** i wybierz **Dodaj** z tą nazwą, na końcu listy. Jest pokazywany dokładnie tak, jak go napisano, a adres w nim zachowuje swoje części w kolejności, w jakiej je wpisano. Kraj adresu działa tak samo: nazwę, która nie pasuje do żadnego kraju, nadal można zapisać, tak jak ją napisano.

:::note
Adres zapisany, zanim można było wybierać z każdego kraju, zachowuje kraj, który zawiera, pokazany tak, jak go napisano, dopóki nie wybierzesz innego.
:::

## Wybierz waluty, w których liczysz

Każda kwota zapisana przy @doc(customise.possessions, "składniku mienia"), od jego zadeklarowanej wartości po kaucję wypożyczenia, jest liczona w jakiejś walucie. Twoja lista **Waluty** decyduje, które są oferowane, w swojej kolejności, więc waluty używane codziennie zostają na górze, a te, których nie używasz nigdy, nie przeszkadzają.

Załóżmy, że Ross kupił maskę za rupie podczas wykopalisk w Indonezji. Na liście **Waluty** wybierz **Dodaj wartość**, zacznij wpisywać `rupia` w polu **Waluta**, wybierz **rupia indonezyjska** i wybierz **Dodaj**. Od tej chwili każdą kwotę składnika mienia można liczyć w niej. Można dodać każdą walutę używaną dziś, każdą tylko raz.

Walutę się wybiera, a nie wpisuje, bo Monica musi wiedzieć, jaką walutę oznacza wartość: nazywa ją w języku tego, kto czyta, i zapisuje kwoty tak, jak zapisuje się tę walutę. Wartość wpisana jako nazwa, zanim można było wybierać walutę, mówi o tym przy edycji i pyta, jaką walutę oznacza. Dopóki jej nie wybierzesz, składniki mienia nie mogą być w niej liczone.

Wybranie **Przestań oferować** przy walucie wyłącza ją z nowych kwot. Każda kwota już w niej policzona ją zachowuje, a edycja tego rekordu nadal ją oferuje.

:::note
Kwoty nigdy nie są przeliczane. Sejf zawierający euro i dolary pokazuje jedną sumę dla każdej waluty.
:::

## Wycofaj wartość

To, co możesz zrobić, zależy od tego, czy cokolwiek używa wartości. Każda wartość mówi **jeszcze nieużywane**, **użyte raz** albo ile razy jest używana.

- **Wartość, której nic nie używa**, można usunąć. Wybierz **Usuń**, a potem **Usuń wartość**.
- **Wartości w użyciu** nie można usunąć, aby nic z zapisanych danych nie straciło swojej odpowiedzi. Wybierz zamiast tego **Przestań oferować**. Przestaje być oferowana w nowych odpowiedziach, a każdy kontakt, który już ją ma, ją zachowuje. **Oferuj ponownie** przywraca ją na dawne miejsce.

## Własne listy

Wybierz **Dodaj listę**, aby stworzyć własną listę, na przykład o tym, jak kogoś poznano. Pole w szablonie może wtedy wybierać swoje opcje z niej, jak pokazuje @doc(templates.change).

Utworzoną listę można przemianować lub usunąć, a jej usunięcie usuwa jej wartości. Zanim usuniesz jedną, sprawdź, czy żadne pole w twoich szablonach nie wybiera z niej: Monica tego za ciebie nie sprawdza. List, które pojawiły się razem z kontem, nie można usunąć, bo sama Monica z nich czyta.

## Dalsze kroki

- @doc(templates.change, "Dodaj pole"), które wybiera z twojej listy.
