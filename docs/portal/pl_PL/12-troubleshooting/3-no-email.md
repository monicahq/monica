---
id: troubleshoot.no-email
title: Nie dostaję e-maili
description: Sprawdź folder ze spamem, swój adres i dziennik Wysłane e-maile, aby dowiedzieć się, dlaczego nie dotarł e-mail z logowaniem, hasłem lub przypomnieniem.
slug: nie-dostaje-e-maili
section: rozwiazywanie-problemow
last_updated: 2026-12-20
---

# Nie dostaję e-maili

E-mail, którego oczekiwano od Monici, nie dotarł: link do logowania, link do hasła, potwierdzenie albo przypomnienie.

## Sprawdź po swojej stronie

1. **Poczekaj minutę.** E-maile mogą potrzebować chwili.
2. **Zajrzyj do folderu ze spamem** i do każdego innego folderu, do którego twój program pocztowy sortuje wiadomości.
3. **Sprawdź adres.** Otwórz ustawienia i wybierz **Profil**. Monica pisze na adres pokazany tam i tylko na ten.
4. **Poproś ponownie.** Nowy link zastępuje stary, więc otwórz najnowszy e-mail.

## Sprawdź, czy Monica go wysłała

Jeśli możesz się zalogować, otwórz ustawienia, wybierz **Dzienniki** i spójrz na **Wysłane e-maile**. Wyjaśnia to @doc(account.logs).

- **E-mail jest wymieniony jako Dostarczone.** Twój dostawca poczty go przyjął. Zajrzyj jeszcze raz do spamu albo zapytaj dostawcę poczty.
- **Jest wymieniony jako Niedostarczone.** Nie dało się go dostarczyć. Sprawdź adres w swoim profilu.
- **Jest wymieniony jako W drodze.** Monica go wysłała. Niektóre instancje nigdy nie dowiadują się, co stało się dalej, więc tak może zostać nawet przy e-mailu, który dotarł.
- **Nie ma go na liście w ogóle.** Nigdy nie został wysłany. Następna sekcja jest dla osoby, która prowadzi twoją Monicę.

## Dla osoby, która prowadzi instancję

Gdy żaden e-mail nie wychodzi, sprawdź to, po kolei:

1. **Działa worker kolejki i obsługuje kolejki `high` i `low`.** Każdy e-mail wysyłany przez Monicę czeka w kolejce `high`, z wyjątkiem wiadomości testowej kanału powiadomień, która wychodzi od razu, oraz dziennego podsumowania i e-maila „Utrzymywanie kontaktu”, które wychodzą z kolejki `low`. Bez workera przetwarzającego te kolejki nic nie jest wysyłane.
2. **Skonfigurowano usługę poczty.** Sprawdź ustawienia poczty instancji, w środowisku albo na ekranie konfiguracji administratora.
3. **Mailer nie zapisuje do dziennika.** Przy mailerze `log` e-maile są zapisywane w dzienniku aplikacji zamiast być wysyłane. To przydatne na maszynie deweloperskiej, ale w normalnym użyciu nigdy nie jest tym, czego chcesz.

E-mail z przypomnieniem wymaga też, aby scheduler działał co minutę, jak wyjaśnia @doc(troubleshoot.reminder-not-received).

Na monicahq.com skontaktuj się z nami, jeśli oczekiwany e-mail wciąż nie przychodzi.
