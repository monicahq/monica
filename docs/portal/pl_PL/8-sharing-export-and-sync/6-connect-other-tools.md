---
id: integrations.overview
title: Połącz Monicę z innymi narzędziami
description: Wybierz między synchronizacją z telefonem, API i asystentem AI, aby inne oprogramowanie mogło dotrzeć do twoich rekordów.
slug: polacz-z-innymi-narzedziami
section: udostepnianie-eksport-i-synchronizacja
last_updated: 2026-09-29
---

# Połącz Monicę z innymi narzędziami

Monica oferuje trzy sposoby, aby inne oprogramowanie mogło dotrzeć do tego, co zapisano. Różnią się tym, kto z nich korzysta i co potrafią. Szczegóły są w linkowanych poniżej przewodnikach, a ta strona pomaga wybrać jeden z nich.

## Telefon i komputer: CardDAV i CalDAV

Użyj tego, aby widzieć kontakty z Monici w aplikacjach kontaktów i kalendarza, których już używasz.

- **Kontakty** synchronizują się w obu kierunkach. Każdy sejf pojawia się jako książka adresowa. Osoba dodana w telefonie pojawia się w Monice, a zmiana w Monice trafia do telefonu.
- **Kalendarze** są tylko do odczytu. Każdy sejf oferuje kalendarz swoich powtarzających się dat, na przykład urodzin, oraz listę przypomnień czekających na odpowiedź, dla aplikacji obsługujących listy zadań.

Skonfiguruj to, korzystając z [CardDAV i CalDAV](/docs/carddav).

## Twoje własne skrypty: API

Użyj tego, gdy piszesz program, który czyta lub zmienia twoje rekordy, na przykład aby zaimportować osoby z innego systemu. API odpowiada w formacie JSON, a skrypt loguje się kluczem API tworzonym w ustawieniach. Klucz dociera do pól oznaczonych jako wrażliwe tylko wtedy, gdy przy jego tworzeniu zaznaczysz **Pozwól temu kluczowi czytać wartości pól oznaczonych jako wrażliwe**, jak pokazuje @doc(security.api-keys).

Przeczytaj [dokumentację API](/docs/api).

## Asystent AI: MCP

Użyj tego, aby asystent, taki jak Claude lub ChatGPT, w rozmowie wyszukiwał osoby, dodawał je albo kształtował twoje szablony. Asystent łączy się za pomocą klucza API albo przez zalogowanie się do Monici w twoim imieniu. W dowolnej chwili możesz odłączyć asystenta w ustawieniach.

Skorzystaj z [przewodnika po MCP](/docs/mcp).

## Co mają wspólnego wszystkie trzy

- **Działają jako ty.** Wszystko, co zrobi telefon, skrypt lub asystent, jest robione w twoim imieniu, według tych samych zasad co na ekranach, z których korzystasz.
- **Docierają tylko do twojego konta.** Klucz ani połączenie nigdy nie dociera do rekordów kogokolwiek innego.
- **Mają limity zapytań.** API i CardDAV razem przyjmują 60 zapytań na minutę na osobę. Na monicahq.com asystent ma własny limit 60 zapytań na minutę. Instancja prowadzona na własnym serwerze nie ustala limitu dla asystentów.

## Który wybrać

| Chcesz | Użyj |
| --- | --- |
| Zobaczyć kontakty z Monici w telefonie | CardDAV |
| Zobaczyć urodziny w aplikacji kalendarza | CalDAV |
| Jednorazowo zaimportować osoby z innego systemu | API |
| Zadawać pytania o swoje kontakty zwykłymi słowami | MCP |
| Przekazać komuś jeden kontakt | Żadnego z nich: @doc(export.vcard, "wyeksportuj vCard") albo @doc(sharing.create-link, "udostępnij link") |
