---
id: import.monica-classic
title: Przejdź z Monica Classic
description: Wyeksportuj dane z Monica Classic do pliku JSON, odczytaj go w Monice, wybierz sejf, do którego trafią, i sprawdź, co przeszło.
slug: przejdz-z-monica-classic
section: zacznij-tutaj
last_updated: 2026-12-11
---

# Przejdź z Monica Classic

Przenieś osoby zapisane w Monica Classic, wcześniejszej wersji Monici, do tej wersji.

Monica Classic nazywana jest też Monica 4 i taką nazwę noszą ekrany importu. Przeniesienie ma dwa kroki: eksportujesz dane z Monica Classic do jednego pliku, a potem importujesz ten plik tutaj. Nic nie jest zapisywane w Monice, dopóki nie zobaczysz, co zawiera plik, i nie wybierzesz, dokąd trafia, więc możesz najpierw przeczytać plik, a zdecydować dopiero potem.

## Zanim zaczniesz

- **Konto w Monice.** Jeśli jeszcze go nie masz, najpierw wykonaj kroki z @doc(start.create-account).
- **Dostęp do konta w Monica Classic.** Musisz zalogować się tam jeszcze raz, aby poprosić o eksport.
- **Sejf na dane albo miejsce na nowy.** Import zapisuje wszystko w jednym @doc(concepts.model, "sejfie"), w takim, który już masz, albo w nowym, który tworzy. Plan darmowy ogranicza liczbę kontaktów i sejfów na koncie, jak wymienia @doc(reference.limits). Jeśli plik zawiera więcej kontaktów, niż pozwala plan, albo nowy sejf przekroczyłby limit, Monica odmawia rozpoczęcia i mówi, który limit stoi na przeszkodzie.

## Wyeksportuj dane z Monica Classic

Monica Classic oferuje dwa eksporty. Wybierz **Eksportuj do JSON**. Eksport SQL jest przeznaczony dla osób, które prowadzą Monica Classic na własnym serwerze, i Monica nie jest w stanie go odczytać.

::::steps
:::step title="Otwórz ekran eksportu"
Zaloguj się do Monica Classic, otwórz **Ustawienia**, a potem wybierz **Eksport danych**.
:::

:::step title="Poproś o eksport JSON"
W części **Eksportuj do JSON** wybierz **Eksportuj do JSON**. Monica Classic informuje **Twój eksport został zgłoszony**, a eksport pojawia się w części **Ostatnie eksporty** ze statusem **Zgłoszono**.

::screenshot{label="Ekran Eksport danych w Monica Classic, z przyciskami Eksportuj do SQL i Eksportuj do JSON oraz eksportem JSON widocznym jako Zgłoszono w części Ostatnie eksporty" src="1-classic.settings.export.webp"}
:::

:::step title="Poczekaj na wiadomość e-mail"
Przygotowanie pliku trwa kilka minut. Gdy będzie gotowy, Monica Classic wyśle ci wiadomość e-mail.

::screenshot{label="Wiadomość od Monica Classic z informacją, że eksport danych jest gotowy do pobrania, z przyciskiem Pobierz eksport" src="2-classic.email--export-ready.webp"}
:::

:::step title="Pobierz plik"
Wybierz **Pobierz eksport** w wiadomości albo **Pobierz** obok eksportu na ekranie **Eksport danych**. Dostajesz plik z rozszerzeniem `.json`. Zachowaj go w miejscu, w którym go znajdziesz.
:::
::::

:::warning
Plik nie jest zaszyfrowany. Zawiera wszystko, co jest na twoim koncie w Monica Classic, więc każdy, kto go zdobędzie, może to wszystko przeczytać. Usuń go po zakończeniu importu.
:::

## Odczytaj plik w Monice

Monica najpierw odczytuje cały plik i mówi ci, co zawiera. Ten krok niczego nie zapisuje.

::::steps
:::step title="Otwórz Importuj"
W Monice otwórz swoje ustawienia i wybierz **Importuj**.
:::

:::step title="Wybierz plik"
W polu **Plik do zaimportowania** wybierz pobrany plik `.json`, a potem wybierz **Odczytaj ten plik**. Monica najpierw prosi o twoje hasło lub klucz dostępu, ponieważ plik zawiera całe konto. Plik może mieć do 512 MB.
:::

:::step title="Sprawdź, co zawiera plik"
Otwiera się ekran **Import z Monica 4**. W części **Co zawiera plik** Monica zlicza każdy rodzaj rzeczy w pliku: kontakty, przypomnienia, notatki, aktywności, relacje i tak dalej. Jeśli coś nie zostanie przeniesione, mówi o tym liczba obok.

::screenshot{label="Ekran Import z Monica 4 z informacją, że plik został odczytany, i częścią Co zawiera plik, wymieniającą liczbę kontaktów, przypomnień, rozmów, aktywności, adresów, notatek i innych rodzajów" src="3-settings.accountImports.show--file-read.webp"}
:::
::::

Jeśli Monica nie może odczytać pliku, mówi dlaczego i nic nie zostaje zapisane. Najczęstszy powód to plik, który nie jest eksportem JSON z Monica Classic, na przykład eksport SQL. Wyeksportuj dane ponownie jako JSON i prześlij nowy plik.

## Dlaczego niektóre rzeczy nie przejdą

W części **Dlaczego niektóre rzeczy nie przejdą** Monica podaje powód i liczbę rzeczy, których każdy powód dotyczy. Dwa, które zobaczysz najczęściej, to:

- **Ta sama relacja, widziana z drugiej strony, przeszła tylko raz.** Monica Classic zapisywała każdą relację dwa razy, raz z każdej strony. Ross jest rodzicem Emmy, a Emma dzieckiem Rossa: Monica zapisuje to raz i widać to na obu stronach.
- **Nic tego rodzaju nie jest przechowywane w sejfie.** Niektóre rzeczy należały do konta Monica Classic, a nie do osób w nim zapisanych, na przykład jego inni użytkownicy, historia zmian i reguły przypomnień. Monica nie ma dla nich miejsca w sejfie.

Przeczytaj tę listę, zanim zaczniesz. Jeśli coś, na czym ci zależy, jest na liście, nadal możesz zachować plik i zdecydować później.

## Wybierz, dokąd trafią dane

::::steps
:::step title="Wybierz sejf"
W części **Gdzie ma trafić plik**, w polu **Sejf**, zostaw **Nowy sejf**, aby umieścić wszystko w osobnym sejfie, i nadaj mu nazwę w polu **Nazwa nowego sejfu**. Albo wybierz sejf, który już masz, aby dodać do niego osoby.

::screenshot{label="Panel Gdzie ma trafić plik, z wybranym Nowy sejf, nazwą Monica 4 dla nowego sejfu, wybraną opcją Żaden z tych kontaktów to nie ja w części Który z tych kontaktów to ty, pozostałą przestrzenią i przyciskiem Rozpocznij import" src="4-settings.accountImports.show--where-it-goes.webp"}
:::

:::step title="Wskaż, który kontakt to ty"
W polu **Który z tych kontaktów to ty** wybierz kontakt, który reprezentuje ciebie w Monica Classic, jeśli taki istnieje. Ten kontakt dołącza do ciebie w sejfie, a nic z tego, co już zapisano o tobie, nie zostaje nadpisane. W przeciwnym razie wybierz **Żaden z tych kontaktów to nie ja**.
:::

:::step title="Rozpocznij import"
Wybierz **Rozpocznij import**. Monica pokazuje postęp i zapisuje plik w sejfie. Możesz opuścić ekran: Monica wyśle ci wiadomość e-mail, gdy skończy.
:::
::::

Gdy twój plan pozwala na kolejny sejf, nowy sejf jest bezpieczniejszym wyborem za pierwszym razem. Wszystko z Monica Classic zostaje razem, a jeśli wynik nie spełnia oczekiwań, możesz usunąć ten sejf, nie dotykając niczego innego, jak wyjaśnia @doc(vaults.delete).

Jeśli nie chcesz iść dalej, wybierz **Odrzuć ten import** na dole ekranu. Przesłany plik zostaje usunięty i nic nie zostało zapisane w żadnym sejfie. Plik, którego nie rozpoczniesz ani nie odrzucisz, jest odrzucany po siedmiu dniach.

:::note
Jeśli zaimportujesz ten sam plik dwa razy, Monica ostrzega, że był już importowany. Ponowny import dodaje drugą kopię wszystkiego, co zawiera.
:::

## Sprawdź, co przeszło

Gdy import się skończy, ekran mówi **Import się zakończył.** i pokazuje **Co przeszło**, rodzaj po rodzaju, z tym, co przeszło i co zostało pominięte.

::screenshot{label="Zakończony ekran Import z Monica 4, z tabelą Co przeszło, wymieniającą dla każdego rodzaju, ile przeszło, a ile zostało pominiętych" src="5-settings.accountImports.show--finished.webp"}

W części **Pominięte i dlaczego** Monica wymienia rzeczy, które nie przeszły, każdą z powodem. Na przykład przypomnienie na jedną datę, która już minęła, zostaje pominięte, tak samo jak zdjęcia i dokumenty, gdy ta Monica nie przechowuje plików.

Wybierz **Otwórz sejf**, aby zobaczyć swoje osoby. Import możesz w każdej chwili znaleźć ponownie w części **Wcześniejsze importy** na ekranie **Importuj**.

Jeśli zatrzymasz import w trakcie, przyciskiem **Zatrzymaj import**, Monica usuwa wszystko, co do tej pory zapisała, a twoje konto wraca do stanu sprzed rozpoczęcia.

## Dalsze kroki

- Przejrzyj swoje osoby w sejfie, jak pokazuje @doc(contacts.list).
- Jeśli ta sama osoba była już w Monice, @doc(duplicates.review) znajdzie ją za ciebie.
- Przeczytaj @doc(concepts.model), aby zobaczyć, jak zorganizowane są osoby, które zostały przeniesione.
