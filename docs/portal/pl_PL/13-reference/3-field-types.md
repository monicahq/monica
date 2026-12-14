---
id: reference.field-types
title: Typy pól
description: Zobacz każdy rodzaj pola, który może zawierać szablon, od krótkiego tekstu po adresy e-mail i numery telefonów, oraz co każdy z nich przechowuje.
slug: typy-pol
section: informacje-referencyjne
last_updated: 2026-12-05
---

# Typy pól

Każdy rodzaj pola, który możesz dodać do szablonu, pod nazwą, którą pokazuje kreator. @doc(templates.change) wyjaśnia, jak je dodać.

## Pola przechowujące odpowiedź

| Typ | Co przechowuje | Uwagi |
| --- | --- | --- |
| **Krótki tekst** | Jeden wiersz tekstu, do ustawionej długości | |
| **Długi tekst** | Kilka wierszy, dla wszystkiego, co wymaga akapitu | |
| **Liczba** | Liczbę, z własnym minimum, maksimum i miejscami po przecinku | |
| **Czas trwania** | Długość czasu, wpisywaną w minutach i pokazywaną w tygodniach, dniach, godzinach i minutach | Od jednej minuty do roku. Coś, co wraca, na przykład wizyta co trzy miesiące, jest przypomnieniem |
| **Tak lub nie** | Pojedyncze pole wyboru | |
| **URL** | Adres internetowy | Sprawdzany przed zapisaniem |
| **E-mail** | Adres e-mail oraz to, do czego służy, na przykład **Dom** lub **Praca** | Sprawdzany przed zapisaniem. Może identyfikować osobę, by wykrywać duplikaty |
| **Telefon** | Numer telefonu, zapisany tak, jak go wpisano, oraz to, do czego służy | Może identyfikować osobę, by wykrywać duplikaty |
| **Adres** | Ulicę, miasto, kod pocztowy i kraj w jednym bloku oraz to, do czego służy | |
| **Lista rozwijana** | Jedną opcję z listy wartości, w zamkniętym menu | Wymaga listy wartości |
| **Przyciski opcji** | Jedną opcję z listy wartości, wszystkie widoczne naraz | Wymaga listy wartości. Najlepiej przy mniej niż pięciu opcjach |
| **Wybór wielokrotny** | Kilka opcji z tej samej listy wartości | Wymaga listy wartości |
| **Data** | Dokładny dzień | Może uruchamiać przypomnienie |
| **Data powtarzalna** | Dzień, który wraca co roku, na przykład urodziny | Rok może być nieznany. Może uruchamiać przypomnienie |
| **Relacja do rekordu** | Odnośnik do innego rekordu, na przykład opiekuna zwierzęcia | Wybierasz, na jaki rodzaj rekordu może wskazywać |
| **Plik** | Dowolne przesłane dane, ograniczone do akceptowanych typów plików | Wlicza się do miejsca na dane |
| **Obraz** | Przesłane dane pokazywane jako obraz przy rekordzie. Jest zachowywany tak, jak go przesłano, chyba że osoba prowadząca twoją Monicę ustawiła rozmiar: zdjęcie JPEG, PNG lub WebP większe od niego jest wtedy zmniejszane do tego rozmiaru i zapisywane jako WebP, bez danych EXIF | Wlicza się do miejsca na dane |
| **Zdjęcie profilowe** | Jedno zdjęcie pokazywane na górze rekordu | Wlicza się do miejsca na dane |

## Pola, które grupują lub układają

| Typ | Co robi |
| --- | --- |
| **Grupa powtarzalna** | Grupa pól wypełnianych raz za razem, na przykład kilka adresów e-mail lub kilku opiekunów. Grupa powtarzalna nie może znajdować się wewnątrz innej grupy powtarzalnej |
| **Nagłówek** | Tytuł wewnątrz sekcji |
| **Separator** | Linia między dwiema grupami pól |
| **Tekst pomocy** | Notatka dla osoby wypełniającej sekcję |

## Opcje, które ma każde pole

- **Wymagane**: sekcji nie można zapisać bez niego.
- **Wrażliwe**: ukryte na ekranie, dopóki nie zostanie odkryte, i pomijane w linkach do udostępniania, chyba że je uwzględniono. Zobacz @doc(concepts.privacy).
- **Wyróżnione**: pokazywane w nagłówku rekordu, a także w jego sekcji.
- **Tekst pomocy** i **Tekst zastępczy**: wskazówki pokazywane osobie, która je wypełnia.

Typ pola jest stały po dodaniu. Aby go zmienić, usuń pole i dodaj inne.

## Jeszcze niedostępne

Kreator wymienia też typy oznaczone jako **Później**, których nie można jeszcze wybrać: **Dowolne etykiety**, **Relacja z określeniem**, **Kwota**, **Imię i nazwisko**, **Ocena**, **Tekst formatowany**, **Kolor**, **Położenie geograficzne** oraz **Wartość obliczana**.
