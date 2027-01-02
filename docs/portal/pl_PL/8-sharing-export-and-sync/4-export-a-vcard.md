---
id: export.vcard
title: Eksportuj kontakt jako vCard
description: Pobierz jeden kontakt jako plik .vcf, który zaimportuje każda książka adresowa, aby przekazać go jednorazowo.
slug: eksportuj-vcard
section: udostepnianie-eksport-i-synchronizacja
last_updated: 2026-12-20
---

# Eksportuj kontakt jako vCard

vCard to mały plik z rozszerzeniem `.vcf`, który potrafi odczytać każda książka adresowa: aplikacja kontaktów w telefonie, program pocztowy albo inna kopia Monici. Wyeksportuj kontakt w ten sposób, gdy chcesz go przekazać jednorazowo albo zachować kopię kogoś, zanim go usuniesz.

## Wyeksportuj kontakt

::::steps
:::step title="Otwórz kontakt"
Otwórz stronę osoby, którą chcesz wyeksportować, na przykład Joey Tribbiani.
:::

:::step title="Wyeksportuj"
Otwórz menu obok **Edytuj kontakt** i wybierz **Eksportuj jako vCard**. Przeglądarka pobierze plik nazwany od kontaktu, na przykład `joey-tribbiani.vcf`.

::screenshot{label="Góra strony Joeya Tribbianiego, z przyciskiem Edytuj kontakt i przyciskiem menu obok niego" src="1-contacts.show.webp"}
:::

:::step title="Otwórz go gdzie indziej"
Otwórz plik na urządzeniu lub w programie, który ma otrzymać kontakt. Większość książek adresowych importuje go od razu.
:::
::::

## Co zawiera plik

Plik zawiera to, co rozumie książka adresowa: imię i nazwisko, pseudonim, urodziny i inne coroczne daty, adresy e-mail, numery telefonu, adresy pocztowe, stronę internetową, kategorie i zdjęcie. Wszystko inne, co zapisano w Monice, na przykład notatki, relacje i aktywności, zostaje w Monice.

:::warning
Plik zawiera pola oznaczone jako wrażliwe. Każdy, kto go otrzyma, może je przeczytać. Aby udostępnić tylko niektóre szczegóły, użyj zamiast tego @doc(sharing.create-link, "linku do udostępniania").
:::

## Więcej niż jeden kontakt

- **Grupa.** Na stronie grupy otwórz menu obok **Dodaj kogoś** i wybierz **Eksportuj jako vCard**. Plik zawiera kartę samej grupy, a potem kartę każdej osoby w niej.
- **Cały sejf albo całe konto.** **Eksportuj** w ustawieniach lub **Eksportuj ten sejf** w ustawieniach sejfu przygotowuje eksport Monica, plik `.json` zamiast vCard, który możesz pobierać przez siedem dni.

Aby zaimportować plik z kontaktami, wykonaj kroki z @doc(import.vcard). Aby wczytać kontakty z telefonu albo stale synchronizować telefon i sejf, skonfiguruj [CardDAV i CalDAV](/docs/carddav). Działa w obu kierunkach.

## Dalsze kroki

- @doc(integrations.overview, "Połącz Monicę z innymi narzędziami"), aby synchronizować na bieżąco.
