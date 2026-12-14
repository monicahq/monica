---
id: hosting.monitoring
title: Monitorowanie instancji w Sentry
description: Połącz własną Monicę z Sentry, aby widzieć jej błędy, liczyć, co robi, i znajdować, gdzie wolna strona traci czas.
slug: monitorowanie-instancji-w-sentry
section: informacje-referencyjne
last_updated: 2026-12-04
---

# Monitorowanie instancji w Sentry

Ta strona jest dla osoby, która prowadzi własną Monicę. Jeśli korzystasz z Monici na monicahq.com, nie ma tu nic do ustawienia.

[Sentry](https://sentry.io) to usługa monitorowania. Gdy twoja Monica zna adres projektu w Sentry, wysyła tam trzy rodzaje informacji:

- **Błędy**, każdy z tym, co do niego doprowadziło, aby można było dowiedzieć się o problemie, zanim powiedzą o nim osoby korzystające z twojej instancji.
- **Pomiary**, czyli liczniki tego, co robi instancja: ile osób zalogowało się w tym tygodniu, ile e-maili wyszło, jak często asystent wywołał narzędzie.
- **Profile**, które pokazują, gdzie wolna strona lub wolne zadanie w tle traci czas, funkcja po funkcji.

Nie potrzebujesz niczego z tego, by prowadzić Monicę. Użyj tego, gdy chcesz wiedzieć, że instancja działa prawidłowo, bez czytania jej dzienników, albo gdy coś działa wolno i chcesz wiedzieć dlaczego.

## Połącz instancję

Utwórz projekt w Sentry, rodzaju Laravel, i skopiuj adres, który Sentry mu nadaje (zaczyna się od `https://` i kończy liczbą). Potem ustaw go w konfiguracji instancji:

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

Od tej chwili błędy i pomiary trafiają do Sentry. Zostaw adres pusty, a nic w ogóle nie opuści twojej instancji.

## Ustawienia

| Ustawienie | Co robi | Domyślnie |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | Adres twojego projektu w Sentry. Dopóki jest pusty, nic nie jest wysyłane. | Pusty |
| `SENTRY_ENABLE_METRICS` | Wysyła pomiary opisane poniżej. Ustaw na `false`, aby zachować błędy i zatrzymać liczniki. | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | Udział żądań i zadań, które Sentry śledzi od początku do końca, od `0` do `1`. | Wyłączone |
| `SENTRY_PROFILES_SAMPLE_RATE` | Udział tych śledzonych żądań i zadań, które są dodatkowo profilowane, od `0` do `1`. | Wyłączone |

`0.1` oznacza jedno na dziesięć. `1` oznacza wszystkie, co jest dobre podczas wypróbowywania i kosztowne na zajętej instancji.

## Co jest mierzone

Każdy pomiar to licznik. Sentry pokazuje, ile razy coś się wydarzyło w wybranym okresie, i pozwala podzielić licznik według jego atrybutów.

| Pomiar | Liczony, gdy | Atrybuty |
| --- | --- | --- |
| `account.created` | Ktoś tworzy konto | `method`: `password`, `passkey` lub `provider` |
| `account.deleted` | Konto zostaje usunięte | `requested_by`: `owner` lub `administrator` |
| `sign_in` | Osoba się loguje albo zostaje odrzucona | `method`: `password`, `email_link`, `passkey` lub `provider`. `outcome`: `accepted` lub `refused` |
| `email.sent` | E-mail wychodzi | `type`: rodzaj e-maila, na przykład `login_failed` lub `new_login`, albo `other` dla e-maila, którego Monica nie zachowuje w dzienniku konta |
| `mcp.tool_called` | Asystent połączony przez MCP wywołuje narzędzie | `tool`: nazwa narzędzia lub `unknown`. `outcome`: `succeeded`, `refused`, `invalid_parameters` lub `error` |
| `data.transferred` | Kończy się eksport konta, import konta lub eksport vCard | `kind`: `account_export`, `account_import` lub `vcard_export`. `outcome`: `succeeded`, `failed` lub `refused` |

Kilka szczegółów ułatwia czytanie liczników:

- Logowanie z uwierzytelnianiem dwuskładnikowym liczy się raz, gdy kończy się drugi krok.
- Aplikacja lub asystent używający swojego klucza lub połączenia to nie logowanie, więc nie jest liczone.
- Eksport grupy jako vCard liczy jedno dla każdej karty w pliku.
- Coś, co cofnięto przed zakończeniem z powodu błędu, nie jest liczone jako zrobione.

Żądania, zapytania do bazy danych i zadania nie są tu mierzone: ich czasy trwania i tak trafiają do Sentry, gdy ustawisz udział śledzenia.

## Znajdź, gdzie wolna strona traci czas

Profilowanie potrzebuje dwóch rzeczy.

Po pierwsze, śledzenie musi być włączone, ponieważ Monica profiluje tylko żądanie lub zadanie, które Sentry już śledzi. Ustaw oba udziały:

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

Przy tych wartościach Sentry śledzi jedno żądanie na dziesięć i profiluje każde, które śledzi. Udział profilowania bez udziału śledzenia nie profiluje niczego.

Po drugie, PHP potrzebuje rozszerzenia Excimer, które zapisuje, co robi kod w trakcie działania. Obraz Docker Monici już je zawiera. Jeśli instalujesz Monicę na własnym serwerze, zainstaluj je poleceniem `pecl install excimer` i włącz, a potem uruchom PHP ponownie. Bez niego każda strona nadal działa, a Sentry po prostu nie otrzymuje profilu.

W Sentry otwórz wolne żądanie w części **Traces**. Jego profil jest dołączony i pokazuje, które funkcje zajęły czas.

:::note
Kontrola stanu pod `/up` nigdy nie jest śledzona ani profilowana, więc usługa monitorowania sprawdzająca ją co minutę nie zapełnia twojego projektu w Sentry.
:::

## Co opuszcza twoją instancję

Monica nigdy nie wysyła do Sentry zawartości książki adresowej. Pomiar niesie tylko wartości wymienione wyżej, wszystkie wybrane ze stałej listy: nigdy konta, osoby, sejfu, adresu e-mail ani niczego, co ktoś napisał. Monica trzyma też wyłączone zbieranie przez Sentry danych osobowych, takich jak adresy osób wysyłających żądania.

Raport o błędzie zawiera miejsce w kodzie, w którym do niego doszło, a profil zawiera nazwy funkcji, które działały.

## Dalsze kroki

- Sprawdź liczby, z którymi pracuje Monica, w @doc(reference.limits).
- Zobacz, jakie e-maile wysyła twoja instancja, w @doc(reference.emails).
