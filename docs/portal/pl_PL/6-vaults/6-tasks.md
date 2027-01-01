---
id: tasks.overview
title: Pilnuj tego, co masz do zrobienia
description: Trzymaj zadania przy osobach i rzeczach, których dotyczą, obsługuj je przez asystenta lub API i pozwól, aby przypomnienia tworzyły je za ciebie.
slug: pilnuj-tego-co-masz-do-zrobienia
section: sejfy
last_updated: 2027-01-01
---

# Pilnuj tego, co masz do zrobienia

Zadanie to jedna rzecz, którą zamierzasz zrobić: zarezerwować stolik na urodziny Moniki, oddać Rossowi książkę, zadzwonić do weterynarza w sprawie Marcela. Jest przechowywane w sejfie, przy osobach i rzeczach, których dotyczy.

:::note
Zadania nie mają jeszcze własnego ekranu. Tworzy się je i wykonuje przez asystenta połączonego z Monicą albo przez [API](/docs/api). Strona **Sejfy** liczy zadania, które zostały jeszcze do zrobienia w każdym sejfie, a przypomnienia o zadaniu pojawiają się razem z innymi twoimi przypomnieniami.
:::

## Co zawiera zadanie

- **Tytuł** i, jeśli chcesz, dłuższy opis.
- **Dzień**, do którego ma być zrobione, albo żaden. Nie ma godziny.
- **Czego dotyczy**: osób, profili, grup, aktywności, mienia, notatek lub list z tego samego sejfu. Jedno zadanie może dotyczyć kilku z nich.
- **Kto je wykonuje.** Ty, chyba że poprosisz o zadanie nieprzypisane nikomu.
- **Inne zadania.** Zadanie może poprzedzać inne zadanie albo po prostu być z nim w relacji. Monica informuje, kiedy zadanie czeka na inne, i nadal pozwala je wykonać.

## Poproś asystenta

Po połączeniu asystenta, tak jak pokazuje @doc(integrations.overview), powiedz mu zwykłymi słowami, czego chcesz:

- „Dodaj zadanie: zarezerwować do piątku stolik na urodziny Moniki, dotyczy Moniki”.
- „Co mam do zrobienia w tym tygodniu w sejfie Przyjaciele?”
- „Stolik zarezerwowany. Oznacz zadanie jako wykonane”.

## Wykonaj, anuluj lub usuń

**Wykonaj** zadanie, gdy jest zrobione. **Anuluj** je, gdy rezygnujesz i chcesz zachować po nim ślad. Jedno i drugie można otworzyć ponownie.

:::warning
Usunięte zadanie nie trafia do kosza. Znika na dobre razem ze swoimi przypomnieniami. To, czego dotyczyło, zostaje.
:::

## Przypomnienia o zadaniu

Zadanie może mieć dowolnie wiele przypomnień, każde w swoim dniu. Docierają do ciebie zwykłymi kanałami, tak jak wyjaśnia @doc(reminders.how-they-work). Wykonanie lub anulowanie zadania je wycisza. Ponowne otwarcie przywraca terminy, które dopiero nadejdą.

## Pozwól, aby przypomnienie tworzyło zadanie

Niektóre przypomnienia za każdym razem proszą, żeby coś zrobić. Powiedzmy, że czynsz Chandlera trzeba płacić pierwszego dnia każdego miesiąca: poproś asystenta, aby przypomnienie tworzyło zadanie, a co miesiąc znajdziesz nowe, nazwane tak jak przypomnienie, z terminem na ten dzień i dotyczące Chandlera.

Zadania tworzą tylko terminy, które dopiero nadejdą, i nigdy nie powstają dwa na ten sam dzień. Zmiana lub usunięcie przypomnienia nie rusza zadań już utworzonych.

Termin przypomnienia i jego zadanie zamyka się osobno. Wykonanie zadania nie jest odpowiedzią na termin, a @doc(reminders.answer, "odpowiedź na termin") nie wykonuje zadania.

Przypomnienie, które czyta pole oznaczone jako wrażliwe, tworzy zadania mówiące tyle samo co to pole. Asystent nigdy ich nie widzi, a skrypt widzi je tylko z kluczem API, który pozwala czytać pola wrażliwe.

## Zadania w eksporcie

Gdy eksportujesz swoje konto, jego zadania są eksportowane razem z nim: ich stan, historia, to, czego dotyczą, ich kolejność i przypomnienia. Zaimportowanie pliku przywraca je, z kilkoma wyjątkami, które import wymienia:

- Powiązania z mieniem, notatkami i listami są pomijane, ponieważ eksport jeszcze ich nie przenosi.
- Inna osoba, której przypisano zadanie, jest pomijana. To, co przypisano tobie, pozostaje twoje.
- Przypomnienie ustawione na jeden dzień, który już minął, jest pomijane.

## Dalsze kroki

- @doc(integrations.overview, "Połącz asystenta lub skrypt").
- @doc(reminders.create) o osobie.
