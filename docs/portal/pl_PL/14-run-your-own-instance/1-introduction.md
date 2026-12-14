---
id: hosting.introduction
title: Uruchom własną instancję
description: Dowiedz się, z czego składa się instancja Monici, co się zmienia, gdy prowadzisz własną, i którą stronę przeczytać do każdego zadania.
slug: uruchom-wlasna-instancje
section: uruchom-wlasna-instancje
last_updated: 2026-12-06
---

# Uruchom własną instancję

Monica jest otwartym oprogramowaniem i możesz uruchomić jej kopię na własnym serwerze. Ta kopia nazywa się instancją. Te strony są dla osoby, która ją prowadzi.

*Dla operatorów instancji hostowanej samodzielnie.*

## Ten sam produkt, bez limitów

Instancja, którą uruchamiasz, to ta sama Monica co na monicahq.com. Żadna funkcja nie jest zarezerwowana dla wersji hostowanej, a cały ten przewodnik dotyczy osób, które korzystają z twojej instancji.

Zmieniają się limity. Gdy instancja zostanie zadeklarowana jako hostowana samodzielnie, konto na niej nie ma limitu sejfów, kontaktów ani miejsca na pliki, nic nie jest oferowane do kupienia, a asystenci AI nie są spowalniani. @doc(reference.limits) wymienia każdą liczbę i mówi, które z nich możesz zmienić.

:::note
Instancja nie jest hostowana samodzielnie, dopóki tego nie zadeklarujesz, ustawiając `MONICA_SELF_HOSTED` na `true`. Bez tego na każde konto obowiązują limity planu darmowego z monicahq.com. Zobacz @doc(hosting.configuration).
:::

## Dwie role

Te strony mówią do dwóch osób, które często są tą samą osobą.

- **Operator** prowadzi serwer: instaluje Monicę, ustawia jej środowisko, dba, by działała, i wykonuje kopie zapasowe.
- **Administrator** ma konto na instancji i posiada dostęp administratora. Pracuje w panelu administracyjnym, wewnątrz Monici, i nigdy nie potrzebuje powłoki.

Każda strona mówi pod pierwszym akapitem, dla której z tych dwóch osób jest napisana.

## Z czego składa się instancja

- **Aplikacja internetowa.** Sama Monica, napisana w PHP, odpowiadająca w przeglądarce, w API i telefonom, które się z nią synchronizują.
- **Baza danych.** SQLite, MySQL, MariaDB lub PostgreSQL. Przechowuje wszystko, co ludzie zapisują.
- **Proces roboczy kolejki.** Proces, który wykonuje pracę w tle, taką jak wysyłanie e-maila, aby nikt nie czekał na to na ekranie.
- **Harmonogram.** Proces, który uruchamia prace o ustalonych porach. Co pięć minut dostarcza powiadomienia, których czas nadszedł, a co noc robi porządki.
- **Poczta wychodząca.** Monica wysyła e-mailem linki do logowania, powiadomienia o bezpieczeństwie i przypomnienia. Dopóki nie skonfigurujesz usługi pocztowej, zapisuje każdy e-mail w swoim dzienniku i niczego nie wysyła.
- **Przechowywanie plików.** Pliki i zdjęcia, które ludzie dołączają, domyślnie na dysku serwera lub w zasobniku zgodnym z S3.
- **Wyszukiwarka.** Opcjonalna. Bez niej Monica przeszukuje własną bazę danych.

## Licencja

Monica jest publikowana na licencji GNU Affero General Public License w wersji 3 lub nowszej (`AGPL-3.0-or-later`). Możesz ją uruchamiać, badać i zmieniać. Jeśli pozwalasz innym osobom korzystać ze zmienionej przez ciebie wersji, licencja wymaga zaoferowania im kodu źródłowego twoich zmian. Pełny tekst znajduje się w pliku `LICENSE.md` w repozytorium.

## Skonfiguruj swoją instancję

1. @doc(hosting.configuration). Każde ustawienie, które przekazujesz Monice przez środowisko.
2. @doc(hosting.install). Zainstaluj instancję za pomocą Docker Compose lub ze źródeł.

## Administruj swoją instancją

3. @doc(admin.first-administrator). Nikt nie jest administratorem, dopóki go nie wskażesz.
4. @doc(admin.overview). Co administrator może, a czego nigdy nie może.
5. @doc(admin.configuration). Zmień ustawienie bez dotykania serwera.
6. @doc(admin.accounts). Miejsce na pliki, dostęp, dezaktywacja i usuwanie.
7. @doc(admin.moderation). Przeglądaj to, co ludzie zgłaszają do rynku.
8. @doc(admin.flags). Zdecyduj, kto widzi funkcję, która jest jeszcze w budowie.
9. @doc(admin.other-areas). Zgłoszenia do pomocy, raporty agentów, opinie o dzienniku zmian i rozliczenia.

:::note
Ta sekcja jest wciąż pisana. Nie obejmuje jeszcze poczty, przechowywania plików, opcji logowania, wyszukiwania, kopii zapasowych, aktualizacji ani monitorowania.
:::
