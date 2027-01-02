---
id: account.preferences
title: Wybór języka, formatów i strefy czasowej
description: Ustaw język, formaty czasu i daty, separatory liczb, strefę czasową, listę sejfów oraz przewodnik po pierwszych krokach, których Monica używa dla ciebie na każdym urządzeniu.
slug: preferencje
section: twoje-konto-i-bezpieczenstwo
last_updated: 2027-01-01
---

# Wybór języka, formatów i strefy czasowej

Otwórz swoje ustawienia i wybierz **Preferencje**. Każda opcja zapisuje się, gdy tylko ją wybierzesz, i podąża za tobą na każde urządzenie, z którego się logujesz.

::screenshot{label="Ekran Preferencje z polami Język, Format godziny, Format daty, Format liczb, Linki i wyborem strefy czasowej" src="1-settings.preferences.index.webp"}

## Język i formaty

- **Język** to język, w którym Monica jest wyświetlana. Monica jest dostępna w 33 językach. Nazwy twoich kontaktów są także sortowane tak, jak sortuje je ten język.
- **Format godziny** to **24-godzinny**, jak 14:00, albo **12-godzinny**, jak 2:00 PM.
- **Format daty** określa kolejność dnia, miesiąca i roku. Lista pokazuje każdy wybór jako przykładową datę, na przykład 21/09/2026. Pierwszy z nich odpowiada zwykłej kolejności w twoim języku.
- **Format liczb** określa separatory w liczbie. Lista pokazuje każdy wybór jako przykład, na przykład 1,234.56. Pierwszy z nich odpowiada twojemu językowi.
- **Linki** określają, czym zapisany jest adres sejfu lub osoby: **Czytelne nazwy**, na przykład `/vaults/personal/contacts/rachel-green`, albo **Identyfikatory**, czyli ciąg liter i cyfr, który nigdy nie zmienia się razem z nazwą. Adresy, które już zapisano, działają w obu przypadkach.

Wiersz u dołu sekcji pokazuje czas i datę tak, jak zapisze je Monica.

## Gravatar

Gravatar, dostępny pod adresem gravatar.com, to bezpłatna usługa, w której ludzie przypisują obraz do swojego adresu e-mail. Wiele stron używa jej, aby pokazać twarz obok imienia. Jeśli Rachel Green ma obraz w usłudze Gravatar dla `rachel@friends.example`, każda strona, która zna ten adres, może pokazać jej obraz.

Włącz **Używaj usługi Gravatar dla kontaktów bez zdjęcia**, aby Monica robiła to samo. Osoba, której nie dodano zdjęcia, pojawia się wtedy z obrazem wybranym przez nią w usłudze Gravatar zamiast swoich inicjałów, wszędzie tam, gdzie Monica ją pokazuje: na listach, na jej stronie, w wyszukiwaniu i na pulpicie. Monica sprawdza jej adresy e-mail w kolejności, w jakiej pokazuje je jej strona, i używa pierwszego, który ma obraz. Osoba bez obrazu w usłudze Gravatar zachowuje swoje inicjały.

Ustawienie jest wyłączone, dopóki go nie włączysz. Zdjęcie przesłane przez ciebie zawsze ma pierwszeństwo, więc włączenie ustawienia nigdy nie zastępuje wybranego przez ciebie obrazu.

### Czego dowiaduje się Gravatar

Monica pyta usługę Gravatar w twoim imieniu, ze swojego własnego serwera, nigdy z twojej przeglądarki. Gravatar otrzymuje zaszyfrowaną postać adresu e-mail, której nie potrafi zamienić z powrotem na adres. Nigdy nie otrzymuje samego adresu, imienia tej osoby, twojego imienia ani twojego adresu IP i nigdy nie dowiaduje się, że zapytanie pochodzi od ciebie.

Monica przechowuje otrzymany obraz do tygodnia, więc usługa Gravatar jest pytana rzadko. Obraz jest tylko pokazywany: nie jest zapisywany jako zdjęcie osoby i nie jest częścią eksportu ani tego, co synchronizuje twój telefon.

:::note
Adres e-mail oznaczony jako wrażliwy nigdy nie jest wysyłany do usługi Gravatar.
:::

## Strefa czasowa

Wyszukaj miasto, w którym jesteś, albo jego kraj i wybierz je z listy. Możesz też kliknąć mapę albo wybrać **Użyj mojego urządzenia**, aby przyjąć strefę czasową zgłaszaną przez przeglądarkę.

Twoja strefa czasowa decyduje o tym, jak zapisywane są dla ciebie daty i godziny. Nie przesuwa ustawionych już przypomnień: każde zachowuje strefę czasową, z którą utworzono, jak wyjaśnia @doc(reminders.how-they-work).

## Lista sejfów

Logowanie, kliknięcie logo i wyjście z ustawień prowadzą prosto do twojego domyślnego sejfu. Aby otworzyć inny sejf, użyj przełącznika sejfów u góry ekranu, który oferuje też **Nowy sejf**.

Jeśli masz kilka sejfów i wolisz za każdym razem wybierać jeden z nich, przejdź do części **Sejfy** i włącz **Pokaż listę sejfów**. Monica pokazuje wtedy w tych miejscach **Twoje sejfy**, z jedną kartą dla każdego sejfu.

Na nowym koncie lista jest wyłączona. Jeśli twoje konto powstało przed styczniem 2027 roku, lista pozostaje włączona, dopóki jej nie wyłączysz.

Gdy lista jest wyłączona, domyślnego sejfu nie można usunąć, ponieważ właśnie tam prowadzi cię Monica. Jego przycisk **Usuń ten sejf** jest wyszarzony i mówi dlaczego. Aby go usunąć, najpierw włącz z powrotem **Pokaż listę sejfów**. Pozostałe sejfy nadal można usuwać. @doc(vaults.delete) wyjaśnia, co usuwa skasowanie sejfu.

Jeśli nie masz żadnego sejfu, Monica i tak pokazuje **Twoje sejfy**, aby można było utworzyć pierwszy.

## Przewodnik po pierwszych krokach

Przewodnik to mały panel w rogu każdego ekranu. Zawiera osiem kroków, od dodania pierwszego kontaktu po dostosowanie szablonu kontaktu. Każdy krok prowadzi na ekran, na którym się go wykonuje, i zostaje odhaczony, gdy tylko go wykonasz, w dowolnej kolejności i z dowolnego ekranu.

Wybierz **Zminimalizuj przewodnik**, aby zostawić tylko jego tytuł i twój postęp, albo **Ukryj przewodnik**, aby go usunąć. Aby go przywrócić, włącz **Pokaż przewodnik po pierwszych krokach** w części **Przewodnik po pierwszych krokach**.

Twój postęp zostaje zachowany, gdy przewodnik jest ukryty, a to, co zrobisz w tym czasie, nadal się liczy. Późniejsze usunięcie rekordu nie cofa wykonanego kroku.

Na nowym koncie przewodnik jest włączony. Jeśli twoje konto powstało przed styczniem 2027 roku, przewodnik jest wyłączony, dopóki go nie włączysz. Monica odhacza wtedy te kroki, o których potrafi stwierdzić, że są już przez ciebie wykonane.

## Język na ekranie logowania

Język wybrany na ekranie logowania obowiązuje na tym ekranie i przez resztę tej wizyty, nawet wbrew języku zapisanemu tutaj. Aby zmienić go na stałe, zmień go tutaj.
