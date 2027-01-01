---
id: reminders.create
title: Ustaw przypomnienie
description: Poproś Monicę, aby powiedziała ci o osobie w wybranym dniu i o wybranej godzinie, jednorazowo lub według powtarzającego się harmonogramu.
slug: ustaw-przypomnienie
section: przypomnienia-i-powiadomienia
last_updated: 2027-01-01
---

# Ustaw przypomnienie

Poproś Monicę, aby powiedziała ci o czymś, co dotyczy osoby, w wybranym dniu, jednorazowo lub wielokrotnie.

Powiedzmy, że Joey ma w przyszłym tygodniu przesłuchanie i chcesz pamiętać, żeby zapytać go, jak poszło. Dodajesz przypomnienie na stronie Joeya, a Monica powie ci o tym w tym dniu.

Przypomnienie dodane tutaj należy do kontaktu. Przypomnienie o zadaniu dodaje asystent lub skrypt, tak jak wyjaśnia @doc(tasks.overview). Monica mówi ci o nim w samym dniu, o wybranej godzinie, raz na każdym włączonym kanale. Nigdy nie wysyła niczego przed tym dniem.

## Urodziny i inne daty

Do urodzin nie potrzebujesz tej strony. Gdy wpisujesz datę w sekcji kontaktu, na przykład **Urodziny**, zaznacz **Przypominaj mi o tej dacie**, a Monica zbuduje przypomnienie z samej daty. Pokazuje to @doc(start.first-contact). Przypomnienie zbudowane w ten sposób podąża za datą: zmień urodziny, a przypomnienie przesunie się razem z nimi. To samo pole jest pod każdą datą profilu, na przykład urodzinami zwierzaka: @doc(profiles.add) pokazuje gdzie.

Kroki poniżej wykorzystaj do wszystkiego innego.

## Dodaj przypomnienie

::::steps
:::step title="Otwórz formularz"
Na stronie Joeya wybierz kartę **Przegląd**. W panelu **Przypomnienia** wybierz **Dodaj**. W panelu otworzy się krótki formularz.

Aby zobaczyć pełny formularz, wybierz **Wszystkie przypomnienia Joeya** na dole panelu, a potem **Dodaj przypomnienie**.
:::

:::step title="Powiedz, czego dotyczy"
W polu **Jaka powinna być treść** (w krótkim formularzu **O czym mamy ci przypomnieć?**) wpisz `Zapytać Joeya, jak poszło przesłuchanie`. To tekst powiadomienia, które otrzymasz.

::screenshot{label="Formularz Dodaj przypomnienie, z polami Jaka powinna być treść, Data, Czas lokalny, Jak często i Strefa czasowa" src="1-contacts.reminders.new.webp"}
:::

:::step title="Wybierz dzień"
W polu **Data** wybierz pierwszy dzień, w którym ma przyjść powiadomienie. Nie może być w przeszłości, a jeśli wybierzesz dzisiaj, wybrana godzina musi jeszcze nadejść.
:::

:::step title="Wybierz, jak często"
W polu **Jak często** (w krótkim formularzu **Powtarzaj**) wybierz **Jednorazowo**, **Co tydzień**, **Co miesiąc** lub **Co rok**. Dla przypomnienia powtarzającego się **Co określoną liczbę** ustawia odstęp: **Co miesiąc** z `3` powiadamia co trzy miesiące.
:::

:::step title="Wybierz godzinę"
W polu **Czas lokalny** wybierz godzinę, o której chcesz się dowiedzieć. Domyślnie jest to 9:00. W krótkim formularzu wybierz **Zmień** obok **Godzina powiadomienia**, aby zobaczyć pole **Godzina** i strefę czasową.
:::

:::step title="Dodaj przypomnienie"
Wybierz **Dodaj przypomnienie**, albo **Dodaj przypomnienie** w krótkim formularzu.
:::
::::

Monica mówi **Przypomnienie zostało dodane.** i wymienia je w panelu **Przypomnienia** kontaktu oraz w **Przypomnienia** sejfu.

## Strefy czasowe

Każde przypomnienie ma własną strefę czasową, ustawioną po dodaniu na twoją. Zachowuje ją później, nawet jeśli zmienisz własną strefę czasową albo wyjedziesz. Przypomnienie na 9:00 w Nowym Jorku przychodzi o 9:00 w Nowym Jorku, gdziekolwiek jesteś.

Wybierz inną strefę w **Strefa czasowa**, gdy dzień dotyczy innego miejsca, na przykład urodziny znajomego po drugiej stronie świata.

## Zmień lub usuń przypomnienie

Na stronie przypomnień kontaktu otwórz menu przypomnienia i wybierz **Edytuj**. Możesz zmienić wszystko w formularzu. Zmiana daty, godziny, strefy czasowej lub częstotliwości anuluje terminy, które jeszcze nie nadeszły, i planuje nowe według nowego harmonogramu. Udzielone już odpowiedzi zostają zachowane.

Przypomnienie zbudowane z pola daty nie ma własnej daty do edycji. Zmień zamiast tego datę w sekcji kontaktu albo odznacz **Przypominaj mi o tej dacie**, aby je zatrzymać.

:::warning
Usunięcie przypomnienia je zatrzymuje. Nic więcej nie zostanie wysłane, a terminy czekające na odpowiedź zostaną odrzucone. Udzielone już odpowiedzi zostają zachowane. Przypomnienie czeka 30 dni w koszu sejfu, skąd można je przywrócić.
:::

Aby je usunąć, otwórz menu przypomnienia i wybierz **Usuń**, a potem **Usuń przypomnienie**.

## Wypróbuj przed tym dniem

Aby zobaczyć, jak wygląda przypomnienie w chwili, gdy dociera, otwórz **Przypomnienia** sejfu, wybierz **Więcej** przy przypomnieniu, a potem **Wyślij mi test** i **Wyślij**. Monica wyśle je do ciebie e-mailem od razu. Nic więcej się nie zmienia, a prawdziwe przypomnienie nadal przyjdzie w swoim dniu.

## Dalsze kroki

- @doc(reminders.answer, "Odpowiedz na przypomnienie"), gdy nadejdzie dzień.
- @doc(notifications.channels, "Wybierz, jak chcesz dostawać powiadomienia").
