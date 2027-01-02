---
id: reminders.answer
title: Odpowiedz na przypomnienie
description: Powiedz Monice, czy pamiętano o sprawie, czy o niej zapomniano, gdy nadejdzie dzień przypomnienia, i sprawdź, co jest zaległe lub nadchodzi.
slug: odpowiedz-na-przypomnienie
section: przypomnienia-i-powiadomienia
last_updated: 2027-01-01
---

# Odpowiedz na przypomnienie

Gdy nadejdzie dzień przypomnienia, powiedz Monice, czy zrobiono to, czego dotyczyło. Twoja odpowiedź zamyka ten termin, zatrzymuje wszystko, co jeszcze czekało na wysłanie, i jest zachowywana, aby z czasem było widać, z kim utrzymujesz kontakt.

## Gdzie czekają przypomnienia

Każdy termin, na który przypada przypomnienie, czeka na twoją odpowiedź w trzech miejscach:

- **Na stronie kontaktu.** Panel **Przypomnienia** na karcie **Przegląd** wymienia jego terminy pod **Wszystkie**, **Zaległe**, **Dziś** i **Nadchodzące**.
- **Na stronie przypomnień kontaktu.** Wybierz **Wszystkie przypomnienia Chandlera** na dole tego panelu. Dodaje ona **Historia** terminów, na które już odpowiedziano, i pokazuje, ile z nich zapamiętano, a ile zapomniano w ciągu ostatnich 12 miesięcy.
- **W sejfie.** W pasku bocznym sejfu wybierz **Przypomnienia**. **Nadchodzące** wymienia każdy termin, który jeszcze nadejdzie w sejfie, z zaległymi na początku. Pod **Grupowane według** wybierz **Kiedy jest wysyłane** albo **Kontakt**.

::screenshot{label="Ekran Przypomnienia sejfu na karcie Nadchodzące, z jednym zaległym przypomnieniem o Chandlerze Bingu z przyciskami Pamiętałem i Zapomniałem, a pod nim nadchodzące przypomnienia" src="1-reminders.index.webp"}

**Przypomnienia** sejfu mają też dwie inne karty. **Wysłane** wymienia przypomnienia już dostarczone i kanał, którym je wysłano. **Historia** wymienia udzielone odpowiedzi.

## Zapytaj asystenta, co nadchodzi

Asystent połączony z Monicą może odpowiedzieć na to samo pytanie co pulpit sejfu, jednym zapytaniem: „Co mam do zapamiętania dzisiaj i w tym tygodniu w sejfie Przyjaciele?” Wymienia to, co jest zaległe, co wypada dziś i co nadchodzi w ciągu następnych siedmiu dni, dla każdego kontaktu i grupy sejfu. Poproś o dłuższy okres, do roku, a zajrzy dalej w przyszłość.

Aby zapytać tylko o urodziny, powiedz to: „Kto ma dziś urodziny i czyje urodziny się zbliżają?” Asystent znajdzie wtedy także urodziny, o których nikt nie prosił o przypomnienie, i powie, ile lat kończy każda osoba, gdy znany jest rok urodzenia. Urodziny zapisane w polu oznaczonym jako wrażliwe pozostają ukryte przed asystentem.

Przeczytaj @doc(integrations.overview), aby połączyć asystenta. Skrypt może zadać to samo pytanie przez [API](/docs/api).

## Odpowiedz na termin

W danym terminie wybierz jedną z dwóch odpowiedzi:

- **Pamiętałem**, jeśli zrobiono to, czego dotyczyło przypomnienie. Możesz ją wybrać od samego dnia.
- **Zapomniałem**, jeśli dzień minął. Możesz ją wybrać od następnego dnia.

Monica mówi **Zapisano jako zapamiętane.** albo **Zapisano jako zapomniane.** i przenosi termin do historii.

Odpowiedź jest ostateczna. Po odpowiedzi na termin nie można jej zmienić, a nic, co jeszcze czekało na wysłanie dla tego terminu, nie zostanie wysłane. Samo przypomnienie trwa dalej: coroczne urodziny wracają za rok, z nowym terminem do odpowiedzi.

Termin, na który nie odpowiesz, pozostaje pod **Zaległe**. Nie powstrzymuje to nadejścia kolejnych terminów.

Przypomnienie może też tworzyć zadanie za każdym razem, gdy przypada, tak jak wyjaśnia @doc(tasks.overview). Termin i zadanie zamyka się osobno: odpowiedź na termin nie wykonuje zadania, a wykonanie zadania nie jest odpowiedzią na termin.

## Gdy przypomnienie się zatrzymuje

Przypomnienie może zatrzymać się samo, a jego strona mówi wtedy dlaczego:

- **Nic nie jest wysyłane, dopóki rekord jest usunięty.** Kontakt, którego dotyczy, został usunięty.
- **To przypomnienie nie ma daty do śledzenia.** Czytało datę z pola, a data została wyczyszczona. Wpisz datę ponownie przy kontakcie, z zaznaczonym **Przypominaj mi o tej dacie**, aby zbudować nowe przypomnienie.
- **To przypomnienie nie ma pola do odczytania.** Pole, które czytało, zostało usunięte z szablonu kontaktu. Przywróć pole, a przypomnienie ruszy ponownie samo.
- **Nic nie jest wysyłane, dopóki zadanie jest zamknięte.** Zadanie zostało wykonane lub anulowane. Otwórz zadanie ponownie, a terminy, które dopiero nadejdą, wrócą.

## Dalsze kroki

- Przeczytaj @doc(reminders.how-they-work), aby wiedzieć dokładnie, kiedy przypomnienie do ciebie dociera.
- @doc(reminders.create, "Ustaw kolejne przypomnienie").
