---
id: concepts.privacy
title: Co Monica przechowuje i kto może to zobaczyć
description: Zobacz, co Monica przechowuje o tobie i twoich kontaktach, co mogą, a czego nie mogą zobaczyć administratorzy oraz co opuszcza twoje konto.
slug: prywatnosc
section: twoje-konto-i-bezpieczenstwo
last_updated: 2026-11-27
---

# Co Monica przechowuje i kto może to zobaczyć

Co jest przechowywane o tobie i o osobach, które zapisujesz, oraz kto może to zobaczyć.

## Twoje konto należy tylko do ciebie

Konto należy do jednej osoby. Nikt inny się do niego nie loguje i nikt nie dołącza do twoich sejfów. Osoby, o których piszesz, nigdy się o tym nie dowiadują i nie mają dostępu do tego, co napisano. @doc(concepts.model) wyjaśnia ten pomysł.

## Co widzi administrator twojej Monici

Każda instancja Monici, także monicahq.com, ma administratorów, którzy się nią opiekują: jej kontami, jej miejscem na dane i jej ustawieniami. Ich ekrany pokazują, czym jest konto, nigdy tego, co jest w jego sejfach:

- **Widzą:** twoje imię i adres e-mail, kiedy konto utworzono i kiedy ostatnio się do niego zalogowano, jak się logujesz i czy uwierzytelnianie dwuskładnikowe jest włączone, ile masz sejfów i kontaktów oraz ile miejsca na dane zajmujesz.
- **Nigdy nie widzą przez swoje ekrany:** twoich kontaktów, tego, co o nich napisano, twoich przypomnień ani plików.

Asystent połączony z twoim kontem może też wysłać administratorom zgłoszenie o narzędziu, które nie zadziałało. Prosi się go, by pominął szczegóły twoich sejfów, ale to, co napisze, zależy od asystenta. Zobacz @doc(security.assistants).

To, co administrator robi z kontem, na przykład jego wyłączenie, jest zapisywane pod jego nazwiskiem. Administrator może też usunąć konto wraz ze wszystkim, co w nim jest, zwykle dlatego, że jego właściciel poprosił o to wsparcie. Zapis o tym zachowuje numer konta i nic więcej o tobie.

## Co opuszcza twoje konto, i tylko wtedy, gdy tak zdecydujesz

- **Link do udostępniania** pokazuje jeden kontakt, z tym, co wybrano, każdemu, kto go ma. @doc(sharing.what-a-link-shows) wymienia dokładnie co.
- **Plik vCard** zawiera jeden kontakt, także pola oznaczone jako wrażliwe. Zobacz @doc(export.vcard).
- **Klucz API lub połączony asystent** działa w twoim imieniu, z twoim dostępem. Zobacz @doc(integrations.overview).

## Pola oznaczone jako wrażliwe

Pole oznaczone w szablonie jako wrażliwe jest ukryte na ekranie, dopóki go nie odkryjesz. Jest pomijane w linkach do udostępniania, chyba że je uwzględnisz, pomijane w książce adresowej telefonu, chyba że klucz na to pozwala, i pomijane w kolumnach listy osób. To nie jest zamek: każdy zalogowany na twoje konto może je odkryć.

## Jak przechowywane są sekrety

- **Twoje hasło** jest przechowywane w postaci zakodowanej, więc nie można go odczytać, nawet przez administratora.
- **Twoje sparowanie dwuskładnikowe i kody odzyskiwania** są przechowywane w postaci zaszyfrowanej.
- **Linki do logowania, linki do udostępniania i klucze API** są przechowywane w postaci zakodowanej. Dlatego Monica pokazuje każdy klucz i każdy link do udostępniania tylko raz.

## Co Monica zapisuje o tobie

Twoje @doc(account.logs, "dzienniki") przechowują każde działanie na koncie, z jego czasem i adresem internetowym, oraz kopię każdego e-maila wysłanego do ciebie, bez jego linków. Możesz je przeczytać w dowolnej chwili. Są usuwane razem z kontem.

## Kto za to odpowiada

Na monicahq.com to my prowadzimy usługę i obowiązują nasz [regulamin](https://monicahq.com/terms) oraz nasza [polityka prywatności](https://monicahq.com/privacy). Na instancji, którą ktoś prowadzi na własnym serwerze, to ta osoba przechowuje twoje dane i decyduje, jak są trzymane i archiwizowane.
