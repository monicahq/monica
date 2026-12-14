---
id: reminders.how-they-work
title: Jak przypomnienia do ciebie docierają
description: Dowiedz się, kiedy przypomnienie jest wysyłane, dlaczego zachowuje własną strefę czasową i co może je opóźnić.
slug: jak-przypomnienia-do-ciebie-docieraja
section: przypomnienia-i-powiadomienia
last_updated: 2026-09-29
---

# Jak przypomnienia do ciebie docierają

Kiedy dokładnie dostajesz informację, którym kanałem i co może przypomnienie wstrzymać.

## Przypomnienie i jego terminy

Przypomnienie to reguła: „Urodziny Chandlera, co roku 8 kwietnia, o 9:00 czasu nowojorskiego”. Każdy dzień, na który przypada reguła, to osobny termin, na który odpowiadasz oddzielnie. Przypomnienie, które się powtarza, ma wiele terminów, a przypomnienie jednorazowe ma jeden termin.

Monica nie przechowuje jednocześnie wszystkich przyszłych terminów. Każdej nocy planuje terminy przypadające w najbliższych miesiącach, domyślnie 90 dni, i dodaje kolejne w miarę upływu czasu. Dlatego **Przypomnienia** sejfu pokazują najbliższe kilka miesięcy, a nie najbliższe dziesięć lat.

Gdy zmieniasz harmonogram przypomnienia, Monica anuluje zaplanowane terminy i planuje nowe według nowej reguły. Terminy, na które już odpowiedziano, zostają takie, jakie były.

## W dniu przypomnienia

Termin przypada o swojej lokalnej godzinie, w strefie czasowej samego przypomnienia. Co kilka minut Monica wysyła wszystko, co już przypadło, raz na każdym włączonym kanale. Przypomnienie na 9:00 przychodzi więc o 9:00 albo kilka minut później.

Nic nie jest wysyłane przed tym dniem. Monica nigdy nie ostrzega na tydzień przed urodzinami: jeśli chcesz mieć czas na kupienie prezentu, dodaj drugie przypomnienie tydzień wcześniej.

## Dlaczego przypomnienie zachowuje własną strefę czasową

Każde przypomnienie jest ustawione w strefie czasowej wybranej przy jego dodaniu i ją zachowuje. Jeśli przeprowadzisz się z Nowego Jorku do Londynu, przypomnienie o urodzinach Chandlera nadal przyjdzie o 9:00 czasu nowojorskiego, czyli o 14:00 w Londynie. Monica robi to po to, aby data związana z miejscem nie przesuwała się przez podróż ani zmianę ustawienia. Edytuj przypomnienie, aby nadać mu inną strefę.

## Gdy kanał zawodzi

Jeśli kanał nie przyjmie powiadomienia, Monica próbuje ponownie, domyślnie do trzech prób łącznie. Jeśli na tym kanale nic nie dotrze kilka razy z rzędu, domyślnie pięć, Monica wyłącza kanał i wysyła ci e-mail z tematem **Telegram został wyłączony** albo z nazwą dowolnego innego kanału, który zawiódł, i mówi, co zwrócił. Nic nie przepada: popraw ustawienia, włącz kanał ponownie, a znów będzie przenosić powiadomienia. @doc(notifications.channels) pokazuje gdzie.

Liczby na tej stronie to wartości domyślne. Osoba, która prowadzi używaną przez ciebie Monicę, może je zmienić.

## Godziny ciszy i dzienne podsumowanie

Monica może wstrzymywać powiadomienia w godzinach ciszy, na przykład w nocy, i wysyłać je po ich zakończeniu. Może też złożyć powiadomienia z całego dnia w jedno podsumowanie, wysyłane o wybranej godzinie, zamiast jednej wiadomości dla każdego.

Oba ustawia się dziś przez [API](/docs/api). Żaden ekran w aplikacji jeszcze ich nie zmienia.

## Co zatrzymuje przypomnienie

- **Odpowiadasz na termin.** Wszystko, co jeszcze czekało na wysłanie dla tego terminu, zostaje odrzucone. @doc(reminders.answer) wyjaśnia odpowiedzi.
- **Usuwasz przypomnienie.** Nic więcej nie zostanie wysłane.
- **Kontakt zostaje usunięty.** Jego przypomnienia zatrzymują się razem z nim.
- **Data, którą czytało, znika.** Przypomnienie o urodzinach zatrzymuje się, gdy urodziny zostaną wyczyszczone, a nowe można zbudować, gdy wpiszesz datę ponownie. Zatrzymuje się też, gdy pole opuści szablon kontaktu, i rusza ponownie samo, gdy pole wróci.
- **Żaden kanał nie jest włączony.** Monica nadal zapisuje twoje przypomnienia, a widzisz je dopiero po otwarciu aplikacji.

## Dalsze kroki

- @doc(notifications.channels, "Wybierz, jak chcesz dostawać powiadomienia").
- @doc(reminders.create, "Ustaw przypomnienie").
