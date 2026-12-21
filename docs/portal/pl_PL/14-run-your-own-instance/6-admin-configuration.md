---
id: admin.configuration
title: Zmień ustawienia instancji w panelu administracyjnym
description: Zmień ustawienie instancji w panelu administracyjnym, przywróć je do wartości wdrożenia, przeczytaj ostrzeżenia i zarejestruj bota Telegram.
slug: zmien-ustawienia-instancji
section: uruchom-wlasna-instancje
last_updated: 2026-12-20
---

# Zmień ustawienia instancji w panelu administracyjnym

Ekran **Ustawienia instancji** pozwala zmienić sposób działania instancji bez terminala i bez restartu. Ta strona pokazuje, jak zmienić ustawienie, jak je przywrócić i co ekran mówi po drodze.

*Dla administratorów instancji.*

Każde ustawienie na tym ekranie ma też zmienną środowiskową. @doc(hosting.configuration) wymienia je wszystkie wraz z wartościami domyślnymi. Użyj ekranu, gdy chcesz zmiany od razu, a środowiska, gdy chcesz mieć ją zapisaną razem z resztą wdrożenia.

## Otwórz ekran

Wybierz **Panel administracyjny** w górnym pasku, a potem **Ustawienia instancji**, w części **Instancja** paska bocznego. Jeśli nie widzisz **Panel administracyjny**, nie jesteś jeszcze administratorem: zobacz @doc(admin.first-administrator).

Ustawienia są uporządkowane w grupy: **Ta instancja**, **Konta**, **Logowanie**, **Logowanie przez zewnętrznego dostawcę**, **Przypomnienia i powiadomienia**, **Pliki**, **API**, **Co nowego** i **Usługi wychodzące**. Pod nimi znajduje się panel **Bot Telegrama** i, gdy coś w nim jest, **Już nieużywane**.

## Co pokazuje każde ustawienie

Każde ustawienie to jeden wiersz, ze zdaniem mówiącym, o czym rozstrzyga, i polem z wartością, której instancja przestrzega teraz. Obok nich:

- **Zmienna środowiskowa**: nazwa zmiennej, która dostarcza wartość, gdy nikt jej tu nie zmienił, na przykład `MONICA_MAGIC_LINK_DURATION_MINUTES`.
- **Przywróć**: ten przycisk jest tylko wtedy, gdy wartość zmieniono na tym ekranie. Ustawienie bez niego nadal działa na wartości wdrożenia.
- Zdanie w rodzaju „Ta instancja została wdrożona z 5. Ta wartość już nie obowiązuje.”, gdy wartość zapisana tutaj różni się od tej w środowisku.

## Zmień ustawienie

Powiedzmy, że linki do logowania wygasają zbyt szybko dla osób w twojej instancji. Domyślnie link działa 5 minut, a ty chcesz 15.

::::steps
:::step title="Znajdź ustawienie"
W części **Logowanie** znajdź „Jak długo link do logowania pozostaje ważny.”
:::

:::step title="Wpisz nową wartość"
Zastąp wartość liczbą `15`, a potem wybierz **Zapisz**. Ustawienie, które jest włączone lub wyłączone, oferuje **Tak** i **Nie** zamiast pola.
:::

:::step title="Potwierdź, że to ty"
Karta o nazwie **Potwierdź, że to ty** prosi o hasło. Możesz też użyć klucza dostępu, jeśli go masz, albo wybrać **Wyślij mi link do potwierdzenia**, aby dostać link e-mailem. Po potwierdzeniu Monica zapisuje ustawienie. Przez chwilę nie jesteś pytany ponownie.
:::
::::

Zmiana dotyczy każdego konta. Obowiązuje od następnej strony, jaką ktokolwiek otworzy, a praca w tle przejmuje ją w ciągu około minuty. Praca, która już trwała, kończy się według starej wartości.

Monica odrzuca wartość pozbawioną sensu i mówi dlaczego pod polem. Liczba musi być liczbą całkowitą, co najmniej 1. Domyślny rozmiar strony API nie może być większy niż jego największa strona, a darmowy limit miejsca nie może być większy niż płatny.

## Przywróć ustawienie

Wartość zapisana tutaj ma pierwszeństwo przed zmienną środowiskową, dopóki jest przechowywana. Edycja środowiska nie ma wpływu na to ustawienie, dopóki nie usuniesz zapisanej wartości.

Aby ją usunąć, wybierz **Przywróć**, potem **Przywróć**, i potwierdź, że to ty. Instancja wraca do wartości, którą dostarcza jej wdrożenie, a przycisk **Przywróć** znika.

## Sekrety

Sekret, na przykład hasło twojego serwera poczty, nigdy nie jest pokazywany ponownie. Pole pozostaje puste, a ekran mówi tylko „Sekret jest ustawiony. Nigdy nie jest pokazywany ponownie.” albo „Nie ustawiono żadnego sekretu.”

Aby zastąpić sekret, wpisz nowy, na przykład `your-new-secret`, i zapisz. Zapisanie pustego pola zostawia sekret bez zmian. Aby porzucić sekret przechowywany tutaj, wybierz **Wyczyść**, potem **Wyczyść**. Jeśli sekret dostarcza środowisko, instancja znów używa tamtego.

## Ustawienia, których nie możesz tu zmienić

Ustawienie, którego nie możesz zmienić, pozostaje na ekranie, z powodem pod nim:

- „Ustalone przez wdrożenie tej instancji.” Ustawienie opisuje samo wdrożenie. To, czy instancja jest hostowana samodzielnie, jest jedynym ustawieniem tego rodzaju i rozstrzyga o tym wyłącznie środowisko.
- „Niedostępne na tym serwerze, ponieważ jego pakiet nie jest zainstalowany.” Ustawienie dotyczy czegoś, co wymaga opcjonalnego pakietu: Telegrama, wiadomości tekstowych albo jednego z zewnętrznych dostawców logowania. Najpierw zainstaluj pakiet.

## Ostrzeżenia przed ryzykowną zmianą

Kilka zmian coś odbiera. W ich przypadku pierwsze kliknięcie **Zapisz** pokazuje ostrzeżenie, a ty wybierasz **Zapisz** ponownie, aby kontynuować.

| Zmiana | Co się dzieje |
| --- | --- |
| Wyłączenie linków do logowania | Linki już wysłane e-mailem przestają działać, a kto je ma, potrzebuje innej drogi do środka. |
| Otwarcie rejestracji | Każdy, kto dotrze do instancji, może utworzyć konto, dopóki jej ponownie nie zamkniesz. |
| Wyłączenie opinii | Nikt nie może już udostępnić ani edytować opinii. |
| Przechowywanie powiadomień przez mniej miesięcy | Starsze powiadomienia są usuwane przy następnym czyszczeniu, na stałe. |
| Przechowywanie niepowiązanych plików przez mniej dni | Pliki odłączone dawniej mogą zostać usunięte, a przywrócenie rekordu nie przywraca ich już. |
| Zastąpienie tokenu lub sekretu bota Telegram | Telegram przestaje docierać do instancji, dopóki nie zarejestrujesz bota ponownie. |

Ostrzeżenie o Telegramie pokazuje się tylko wtedy, gdy bot jest zarejestrowany i aktualny.

## Panel bota Telegrama

Ludzie łączą Telegram, rozmawiając z botem, a Telegram przekazuje to, co mówią, dopiero gdy zna adres twojej instancji. Panel **Bot Telegrama** podaje Telegramowi ten adres.

Panel pokazuje, czy bot jest zarejestrowany i od kiedy, oraz **Adres przekazany Telegramowi**. Jeśli od rejestracji coś się zmieniło (adres instancji, token bota albo sekret), mówi, że rejestracja jest nieaktualna, i prosi o ponowną rejestrację.

:::note
Telegram wymaga pakietu `laravel-notification-channels/telegram`, którego obraz Dockera nie zawiera. Bez niego trzy ustawienia Telegrama są tylko do odczytu, a przyciski panelu nic nie robią.
:::

1. W części **Usługi wychodzące** zapisz token swojego bota.
2. Wybierz **Wygeneruj sekret**. Monica zapisuje nowy losowy sekret, którym Telegram dowodzi swoich wywołań. Nigdy go nie widzisz. Jeśli rejestracja opiera się na bieżącym sekrecie, ostrzeżenie prosi o ponowne wybranie **Wygeneruj sekret**.
3. Wybierz **Zarejestruj w Telegramie** i potwierdź, że to ty.

Gdy **Zarejestruj w Telegramie** nie jest dostępne, panel mówi, czego brakuje: „Najpierw ustaw token bota.”, „Najpierw ustaw sekret.” albo że Telegram wywołuje tylko adres HTTPS, do którego może dotrzeć z internetu. Jeśli adres bota jest pusty, rejestracja wypełnia go tym, co zgłasza Telegram.

**Sprawdź w Telegramie** niczego nie zmienia i potrzebuje tylko tokenu. Mówi, dokąd Telegram wysyła teraz wiadomości (do tej instancji, gdzie indziej albo nigdzie) i czy ostatnie dostarczenie się nie powiodło. Nie może potwierdzić sekretu, ponieważ Telegram nie mówi, który ma.

## Wartości już nieużywane

Gdy nowsza wersja Monici porzuca ustawienie, zapisana przez ciebie wartość pozostaje przechowywana i nic jej już nie czyta. Monica ją zachowuje i wymienia w części **Już nieużywane** pod jej nazwą, więc aktualizacja nigdy po cichu nie usuwa żadnej twojej decyzji.

Aby uporządkować ekran, wybierz **Usuń**, potem **Usuń to**, i potwierdź, że to ty. To nie zmienia niczego w działaniu instancji.

## Co jest zapisywane

Każda zmiana, każda przywrócona wartość, każda usunięta wartość i każda rejestracja bota są zapisywane na ekranie **Dziennik administratora**. W przypadku sekretu dziennik mówi, że się zmienił, i nigdy, co zawiera.

## Dalsze kroki

- @doc(hosting.configuration), aby poznać każde ustawienie i jego wartość domyślną.
- @doc(admin.flags), aby udostępnić funkcję, która jest jeszcze rozwijana.
- @doc(admin.overview), aby poznać resztę panelu administracyjnego.
