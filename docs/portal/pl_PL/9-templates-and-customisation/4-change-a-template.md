---
id: templates.change
title: Zmień szablon
description: Dodawaj, przesuwaj, zmieniaj nazwy lub usuwaj strony, sekcje i pola w wersji roboczej, a potem opublikuj wynik jako nową wersję.
slug: zmien-szablon
section: szablony-i-personalizacja
last_updated: 2026-11-25
---

# Zmień szablon

Dodawaj, przesuwaj, zmieniaj nazwy lub usuwaj strony, sekcje i pola szablonu, a potem opublikuj wynik jako nową wersję. Kontakty już korzystające z szablonu zachowują to, co pokazują, dopóki ich nie przeniesiesz, jak wyjaśnia @doc(templates.versions).

Otwórz ustawienia, wybierz **Szablony**, a potem **Otwórz** przy szablonie albo **Kontynuuj wersję roboczą**, jeśli wersja robocza już istnieje.

## Rozpocznij wersję roboczą

Opublikowanej wersji nie można zmienić. Kreator mówi **Ta wersja jest opublikowana, więc nie można jej zmienić**, a jego elementy sterujące są niedostępne.

::screenshot{label="Kreator szablonu Podstawowy kontakt, opublikowanego jako v1, z informacją, że nie można go zmienić, i przyciskiem Utwórz nową wersję" src="1-settings.templateBuilder.index.webp"}

Wybierz **Utwórz nową wersję**. Monica wyświetla komunikat **Wersja robocza zostaje rozpoczęta** i kopiuje do niej opublikowaną wersję. Opublikowana wersja pozostaje bez zmian, a każdy kontakt, który z niej korzysta, działa jak dotąd. Szablon ma najwyżej jedną wersję roboczą: jeśli istnieje, **Kontynuuj wersję roboczą** ją otwiera.

Aby porzucić wersję roboczą, wybierz **Usuń wersję roboczą**, a potem **Usuń to**. To, co zostało opublikowane, pozostaje bez zmian.

## Strony

Strona to karta na stronie kontaktu.

- **Dodaj stronę** i nadaj jej nazwę o długości jednego lub dwóch słów, na przykład `Praca`.
- W części **Ta strona** wybierz **Zmień nazwę**, **Zmień kolejność**, aby przesuwać karty w lewo i w prawo, albo **Usuń**.

Stronę można usunąć tylko wtedy, gdy nie zawiera żadnej sekcji, a szablon zawsze zachowuje co najmniej jedną stronę.

## Sekcje

- **Dodaj sekcję do Ogólne**, z nazwą karty, na której jesteś, dodaje sekcję. Wybierz jej znak, nadaj jej nazwę i wybierz **Dodaj**.
- **Zmień nazwę** zmienia jej nagłówek w tym szablonie.
- **Przenieś do** umieszcza ją na innej stronie.
- Przeciągnij ją za uchwyt, aby zmienić jej miejsce na stronie.
- **Usuń** zdejmuje ją z tego szablonu. Sama sekcja pozostaje nietknięta, a każdy inny szablon, który ją zawiera, jest bez zmian.

Sekcję może zawierać więcej niż jeden szablon. Gdy zmieniasz pole we wspólnej lub opublikowanej sekcji, Monica nadaje sekcji nową wersję, a pozostałe szablony zostają dokładnie takie, jakie były.

## Pola

- **Dodaj pole** otwiera stronę z pytaniami **Jak to się nazywa?** i **A jakiego rodzaju to rzecz?** Wpisz tekst w polu **Etykieta**, wybierz typ i wybierz **Dodaj pole**. Typ, który oferuje wybory, pyta też, z której listy wartości pochodzą te wybory, jak wyjaśnia @doc(customise.value-lists).
- Wybierz pole, aby otworzyć jego ustawienia: **Etykieta**, **Tekst pomocy** i **Tekst zastępczy** oraz to, czy jest **Wymagane**, **Wrażliwe** lub **Wyróżnione**. Wybierz **Zapisz pole**.
- Przeciągnij pole za uchwyt, aby przesunąć je w obrębie sekcji.
- Aby usunąć pole, otwórz je i wybierz **Usuń pole**, a potem potwierdź. Zostaje usunięte tylko z wersji roboczej. Opublikowana wersja je zachowuje.

Typ pola jest ustalony po jego dodaniu. Aby go zmienić, usuń pole i dodaj to, które chcesz.

### Pola wewnątrz grupy powtarzalnej

**Grupa powtarzalna** zawiera pola, o które pyta się ponownie przy każdym wpisie, na przykład osobę i rolę każdego opiekuna zwierzęcia. Otwórz grupę powtarzalną i wybierz **Dodaj pole wewnątrz**. Grupa powtarzalna nie może znajdować się wewnątrz innej grupy powtarzalnej.

### Pola wrażliwe i wyróżnione

- **Wrażliwe** ukrywa wartość na ekranie, dopóki jej nie odsłonisz, i pomija ją w linku udostępniania, chyba że dołączysz pola wrażliwe. To nie jest blokada: każdy, kto jest zalogowany na twoje konto, może ją odsłonić.
- **Wyróżnione** pokazuje wartość w nagłówku strony kontaktu, a także w jej sekcji.

Monica używa też niektórych pól do wykrywania duplikatów, na przykład pól e-mail i telefonu w szablonie **Podstawowy kontakt**. Tego ustawienia nie można dziś zmienić w kreatorze.

## Opublikuj wersję roboczą

Wybierz **Opublikuj tę wersję**. Monica informuje, że wersja jest opublikowana, i od tej chwili nie można jej zmienić.

:::note
Gdy szablon ma kilka stron, przed publikacją każda strona musi zawierać co najmniej jedną sekcję. Najpierw usuń pustą stronę albo dodaj do niej sekcję.
:::

Publikacja nie zmienia żadnego kontaktu. Aby przenieść kontakty na nową wersję, zobacz @doc(templates.apply-new-version). Aby nowe kontakty zaczynały od niej, wybierz ją jako domyślny szablon w @doc(vaults.settings, "ustawieniach sejfu").

## Co opisuje szablon

Gdy tworzysz szablon, **Co opisuje** mówi, czy jest przeznaczony dla kontaktów, czy dla jednego rodzaju rekordu utworzonego przez ciebie, na przykład **Zwierzęta**. Decyduje to o tym, gdzie szablon jest oferowany: szablon dla kontaktów pojawia się tylko przy dodawaniu kontaktu, a szablon dla zwierząt tylko przy dodawaniu zwierzęcia.

Tego wyboru nie można później zmienić, bo każdy rekord utworzony z szablonem pokazywałby wtedy pola przeznaczone dla czegoś innego. Jeśli wybrano niewłaściwie, utwórz inny szablon, a ten usuń, dopóki nic go nie używa.

## Zmień nazwę szablonu albo go usuń

Przy szablonie wybierz **Edytuj**, aby zmienić pola **Nazwa** i **Opis**. Jego identyfikator URL, czyli krótka nazwa w adresie, nigdy się nie zmienia, więc stare linki nadal działają.

Aby usunąć szablon, wybierz **Usuń szablon** na tym samym ekranie, a potem potwierdź. Monica odmawia, dopóki jakikolwiek kontakt korzysta z którejś z jego wersji, i mówi **Szablon nadal wyświetla rekordy i zostaje**. Najpierw przenieś te kontakty do innego szablonu, jeden po drugim, jak wyjaśnia @doc(contacts.change-template), albo wszystkie naraz ze statystyk listy, jak wyjaśnia @doc(templates.change-many). Identyfikator URL usuniętego szablonu pozostaje zajęty, więc stary link nigdy nie trafi do czegoś innego.

Twojego ostatniego szablonu dla kontaktów nie można usunąć, bo nowy sejf zaczyna od niego twój własny kontakt. Ekran mówi o tym zamiast przycisku. Gdy usuwasz szablon, od którego sejf zaczyna nowe rekordy, ten sejf przechodzi na **Podstawowy kontakt** albo, gdy Podstawowego kontaktu już nie ma, na następny szablon dostarczony przez Monicę, a potem na jeden z twoich własnych.

Ekrany wspominają o wyłączeniu szablonu zamiast jego usunięcia. Z poziomu przeglądarki nie ma jeszcze takiego przycisku.

## Dostarczone szablony

Szablony dostarczane przez Monicę, takie jak **Podstawowy kontakt**, **Podstawowe zwierzę** i **Zwierzę**, są wymienione w części **Dostarczone z Monicą**. Działają takie, jakie są, a lista sugeruje skopiowanie jednego z nich przed zmianą. Postępuj zgodnie z @doc(templates.build-your-own), aby zrobić własną kopię.

## Dalsze kroki

- @doc(templates.apply-new-version, "Przenieś kontakty na nową wersję").
- @doc(templates.import-export, "Udostępnij szablon jako plik").
