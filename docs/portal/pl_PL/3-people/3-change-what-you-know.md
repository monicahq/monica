---
id: contacts.edit
title: Zmień to, co wiesz o kimś
description: Edytuj po jednej sekcji strony kontaktu, dodaj drugi numer telefonu lub popraw imię i nazwisko oraz dowiedz się, jak ułożone są karty.
slug: zmien-to-co-wiesz-o-kims
section: osoby
last_updated: 2026-11-25
---

# Zmień to, co wiesz o kimś

Wypełnij sekcję strony kontaktu, dodaj drugi numer telefonu albo popraw imię i nazwisko.

Powiedzmy, że Chandler Bing ma nowy telefon służbowy i chcesz go zachować obok jego numeru komórkowego. Otwierasz jego stronę, edytujesz jedną sekcję i zapisujesz ją.

## Jak ułożona jest strona kontaktu

Strona kontaktu jest podzielona na karty, widoczne pod nazwą:

- **Przegląd** jest zawsze pierwsza. Pokazuje oś czasu kontaktu, jego najbliższą rodzinę i jego przypomnienia.
- Karty pośrodku pochodzą z szablonu kontaktu. W szablonie **Podstawowy kontakt**, od którego zaczyna Monica, są to **Ogólne**, **Sposoby kontaktu** i **Informacje**.
- **Relacje** są zawsze ostatnie. Karta wymienia, jak kontakt jest połączony z innymi osobami.

Każda karta szablonu zawiera sekcje, takie jak **Dane kontaktowe** lub **Adresy**, a każda sekcja zawiera pola. Liczba obok karty to liczba zapisanych na niej wpisów. @doc(concepts.model) wyjaśnia szablony i to, dlaczego dwa kontakty mogą mieć różne karty.

## Edytuj sekcję

Edytujesz po jednej sekcji naraz. Zapis obejmuje tylko tę sekcję, więc reszta strony zostaje dokładnie taka, jaka była.

::::steps
:::step title="Otwórz kartę"
Na stronie Chandlera wybierz **Sposoby kontaktu**.
:::

:::step title="Edytuj sekcję"
W sekcji **Dane kontaktowe** wybierz **Edytuj**. Sekcja przechodzi w tryb edycji i pokazuje w rogu **Edytowanie**.
:::

:::step title="Dodaj drugi numer telefonu"
W części **Telefony** wybierz **Dodaj kolejne**. Obok nowego wiersza wybierz z listy **Praca**, a potem wpisz numer.

::screenshot{label="Sekcja Dane kontaktowe Chandlera Binga w trybie edycji, z jego adresem e-mail, numerem komórkowym, przyciskiem Dodaj kolejne pod każdym z nich i przyciskiem Zapisz tę sekcję" src="1-contacts.sections.edit.webp"}
:::

:::step title="Zapisz sekcję"
Wybierz **Zapisz tę sekcję**.
:::
::::

Monica pokazuje **Zapisano.**, a **Dane kontaktowe** wymieniają teraz oba numery. Aby wyjść z trybu edycji bez zapisywania, wybierz **Anuluj**.

## Pola z wieloma wartościami

Niektóre pola zawierają kilka wartości, jak **Adresy e-mail** i **Telefony**. Każda wartość ma własny wiersz, a większość ma etykietę mówiącą, do czego służy, taką jak **Dom**, **Praca** lub **Komórkowy**.

- Wybierz **Dodaj kolejne**, aby dodać pusty wiersz.
- Wybierz **Usuń** przy wierszu, aby go wyjąć. Monica mówi **To zniknie, gdy zapiszesz sekcję**, a **Zachowaj** przywraca wiersz, jeśli zmienisz zdanie.

Pole może ustawiać własne limity, na przykład najmniejszą lub największą liczbę wierszy. Gdy któryś przekroczysz, Monica mówi o tym i nic nie zapisuje.

## Gdy sekcja nie chce się zapisać

Monica zachowuje to, co wpisano, i wskazuje pole, które wymaga uwagi:

- **… musi zostać wypełnione.** Szablon oznacza to pole jako wymagane. Wypełnij je albo wybierz **Anuluj**.
- **Inny rekord w tym sejfie ma już …** Pole musi być niepowtarzalne w sejfie, a inny kontakt ma już tę wartość. Sprawdź, czy edytujesz właściwą osobę, albo poszukaj duplikatu.

## Zmień nazwę

Nazwa nie należy do żadnej sekcji, ponieważ każdy kontakt ją ma, niezależnie od szablonu.

::::steps
:::step title="Otwórz Edytuj kontakt"
Na stronie kontaktu wybierz **Edytuj kontakt**.
:::

:::step title="Popraw nazwę"
W części **Zmień nazwę** popraw dowolną jej część: **Imię**, **Nazwisko**, **Pseudonim** i resztę. **Czyta się jako** decyduje, czy na początku jest imię, czy nazwisko.

::screenshot{label="Panel Zmień nazwę w Edytuj kontakt dla Chandlera Binga, z wypełnionym imieniem, nazwiskiem i pseudonimem" src="2-contacts.edit.webp"}
:::

:::step title="Zapisz nazwę"
Wybierz **Zapisz nazwę**.
:::
::::

Monica pokazuje **Zapisano.**, a potem **Nazywa się teraz Chandler Bing**, z nową nazwą.

Adres strony kontaktu jest budowany z jego nazwy, więc zmienia się razem z nią. Zakładka do starego adresu przestaje działać. Otwórz kontakt z **Osoby** i dodaj do zakładek nowy adres.

## Odpowiedzi na pytania, które nie są już zadawane

Szablon może się zmienić. Jeśli pole znika z wersji szablonu, której używa kontakt, to, co w nim zapisano, nie zostaje usunięte. Monica je ukrywa i zachowuje.

Aby zobaczyć te odpowiedzi, otwórz menu obok **Edytuj kontakt**, wybierz **Historia wersji**, a potem **Nieużywane odpowiedzi**. Ekran **Odpowiedzi na pytania, które nie są już zadawane** wymienia każdą ukrytą odpowiedź i to, kiedy przestała być używana. Gdy przywrócisz pole w szablonie, odpowiedzi same wracają na stronę kontaktu. Przeniesienie kogoś na inny szablon odkłada odpowiedzi w ten sam sposób, jak wyjaśnia @doc(contacts.change-template).

## Gdy gotowa jest nowa wersja szablonu

Gdy szablon używany przez kontakt ma nowszą wersję, jego strona pokazuje **Wersja 2 szablonu Podstawowy kontakt jest gotowa**, z numerami i nazwą twojego własnego szablonu. Nic na stronie się nie zmienia, dopóki nie wybierzesz **Zastosuj wersję 2**. Zastosowanie zmienia to, jakie sekcje i pola pokazuje kontakt, a wszystko, co już zapisano, zostaje.

## Zrób z kogoś kontakt częściowy

Kontakt częściowy jest dla kogoś, kogo znasz tylko przez inną osobę, jak partner współpracownika albo dziecko przyjaciela. Aby zrobić z pełnego kontaktu częściowy:

1. Otwórz jego stronę i wybierz **Edytuj kontakt**.
2. Nad **Usuń kontakt** wybierz **Zrób kontakt częściowy**.
3. Przeczytaj, co się zmienia, a potem wybierz **Zrób kontakt częściowy** ponownie.

Wtedy osoba:

- znika z list **Wszyscy** i **Ulubione**, a pojawia się w części **Kontakty częściowe**;
- nie wlicza się już do planu darmowego na monicahq.com;
- znika z książek adresowych i kalendarza urodzin synchronizowanych z twoimi telefonami, dopóki znów nie będzie pełnym kontaktem;
- zachowuje wszystko, co o niej zapisano, w tym relacje, aktywności i przypomnienia, i nadal jest znajdowana przez wyszukiwanie.

Gdy nikt nie jest z nią połączony, potwierdzenie mówi, że znajdziesz ją tylko w części **Kontakty częściowe** albo przez wyszukiwanie.

Kontakt, który reprezentuje ciebie, jest zawsze pełnym kontaktem, więc przycisk pozostaje na nim niedostępny. Aby ponownie zrobić z kogoś pełny kontakt, użyj paska u góry jego strony. @doc(contacts.add) wyjaśnia kontakty częściowe.

## Dalsze kroki

- @doc(contacts.photo, "Dodaj zdjęcie") do kontaktu.
- @doc(contacts.list, "Znajdź osoby w sejfie"), gdy twoja lista urośnie.
