---
id: troubleshoot.reminder-not-received
title: Przypomnienie nie dotarło
description: Przejdź po kolei przez sprawdzenia, od daty i strefy czasowej przypomnienia po twoje kanały, aby znaleźć powód, dla którego nie dotarło.
slug: przypomnienie-nie-dotarlo
section: rozwiazywanie-problemow
last_updated: 2026-09-29
---

# Przypomnienie nie dotarło

Przejdź po kolei przez te sprawdzenia. Każde mówi, gdzie szukać. @doc(reminders.how-they-work) wyjaśnia całą drogę od przypomnienia do twojej skrzynki.

## 1. Czy przypomnienie istnieje i jest aktywne?

Otwórz stronę kontaktu, a potem **Wszystkie przypomnienia o …** na dole panelu **Przypomnienia**. Otwórz przypomnienie.

- **Jego strona mówi, że jest zatrzymane**, na przykład **Nic nie jest wysyłane, dopóki rekord jest usunięty** albo **To przypomnienie nie ma daty do śledzenia**. Jego kontakt został usunięty albo data, którą czytało, została wyczyszczona lub zdjęta z szablonu. @doc(reminders.answer) wymienia każdy przypadek i to, co robić.
- **Daty jeszcze nie ma na liście.** Monica planuje daty na najbliższe miesiące co noc. Przypomnienie dodane przed chwilą na odległy dzień może jeszcze nie pokazywać swojej daty.

## 2. Czy na datę już odpowiedziano?

Gdy data zostanie oznaczona jako **Pamiętałem** albo **Zapomniałem**, nic więcej nie jest dla niej wysyłane. Zajrzyj do sekcji **Historia** przypomnienia.

## 3. Czy to był właściwy dzień i godzina?

Przypomnienie przychodzi w swoim dniu, o swojej lokalnej godzinie, we własnej strefie czasowej, i nigdy wcześniej. Przypomnienie ustawione na 9:00 w Nowym Jorku przychodzi o 15:00 w Paryżu. Otwórz przypomnienie przyciskiem **Edytuj**, aby zobaczyć pole **Strefa czasowa**, jak wyjaśnia @doc(reminders.create).

## 4. Czy kanał jest włączony i działa?

Otwórz ustawienia i wybierz **Powiadomienia**.

- **Każdy kanał jest wyłączony.** Monica zapisuje przypomnienie, ale niczego nie wysyła. Włącz któryś.
- **Kanał mówi, że został wyłączony.** Kilka razy z rzędu nic przez niego nie przeszło, więc Monica przestała go używać i wysłała ci e-mail. Usuń przyczynę i włącz go z powrotem. Zobacz @doc(notifications.channels).
- **Wybierz Wyślij test** przy kanale. Jeśli test dotrze, kanał działa.

## 5. Czy zostało wysłane?

W ustawieniach wybierz **Dzienniki**, a potem **Wysłane e-maile**. E-mail z przypomnieniem jest wymieniony pod brzmieniem przypomnienia. Jeśli tam jest, problem leży między Monicą a twoją skrzynką: zobacz @doc(troubleshoot.no-email).

Możesz też teraz wysłać sobie kopię: w sekcji **Przypomnienia** sejfu wybierz **Więcej** przy przypomnieniu, a potem **Wyślij mi test**.

## 6. Godziny ciszy i dzienne podsumowanie

Jeśli ustawiono godziny ciszy lub dzienne podsumowanie przez API, przypomnienie może poczekać do końca godzin ciszy albo dotrzeć w podsumowaniu o wybranej godzinie.

## Dla osoby, która prowadzi instancję

Przypomnienia wymagają, aby cały czas działały dwie rzeczy:

- **Scheduler**, co minutę. Planuje daty co noc i co pięć minut wysyła to, co jest do wysłania.
- **Worker kolejki** obsługujący kolejki `high` i `low`.

Jeśli scheduler nie działa, żadne przypomnienie nigdy nie jest wysyłane, a wiadomości testowe nadal działają, co łatwo przeoczyć.
