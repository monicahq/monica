---
id: admin.other-areas
title: Pozostałe części panelu administracyjnego
description: Sprawdź, do czego służą wsparcie, raporty agentów, opinie o liście zmian i płatności, co włącza każdą z tych części i co możesz w niej robić.
slug: pozostale-czesci-panelu-administracyjnego
section: uruchom-wlasna-instancje
last_updated: 2026-12-06
---

# Pozostałe części panelu administracyjnego

Cztery części panelu administracyjnego mają znaczenie tylko w niektórych instancjach. Dla każdej ta strona mówi, do czego służy, co ją włącza i co możesz w niej robić.

*Dla administratorów instancji.*

@doc(admin.overview) przedstawia panel administracyjny jako całość. Każda zmiana, którą wprowadzasz w częściach poniżej, jest zapisywana na ekranie **Dziennik administratora**.

## Zgłoszenia do wsparcia

**Do czego:** czytanie i odpowiadanie na to, co ludzie wysyłają z pozycji **Pomoc i wsparcie** w menu pod ich zdjęciem. Przydatne w każdej instancji, w której administrator nie jest jedyną osobą z niej korzystającą.

**Włączane przez:** `MONICA_SUPPORT_ENABLED=true` w środowisku. Domyślnie jest wyłączone i nie można tego zmienić na ekranie **Ustawienia instancji**. Gdy jest wyłączone, ta część i każdy ekran wsparcia są nieobecne, a już napisane zgłoszenia są zachowane. Ludzie widzą tę pozycję tylko wtedy, gdy instancja ma co najmniej jednego aktywnego administratora, aby zgłoszenie nigdy nie czekało na nikogo.

**Co możesz robić:**

- **Czytaj kolejkę.** Widoki to **Do obsłużenia**, **Czeka na użytkownika**, **Rozwiązane** i **Wszystkie**. Nowe zgłoszenia i odpowiedzi od osób, na które czekano, trafiają do **Do obsłużenia**. Możesz szukać i filtrować według **Kategoria**, **GitHub** i **Wiek**.
- **Odpowiedz.** Otwórz zgłoszenie i napisz w części **Odpowiedz**. Odpowiedź jest wysyłana osobie e-mailem i pokazywana w jej zgłoszeniach, podpisana twoim imieniem. **Następnie przenieś je do statusu** wybiera status, jaki zgłoszenie przyjmuje, gdy wybierzesz **Wyślij odpowiedź**.
- **Zostaw notatkę wewnętrzną.** Wybierz **Notatka wewnętrzna**, napisz, potem **Dodaj notatkę**. Widzą ją tylko administratorzy, a osoba nigdy nie dowiaduje się, że istnieje.
- **Zmień status.** Wybierz jeden w **Status** i wybierz **Przeprowadzka**. **Historia statusów** zachowuje, kto je przeniósł i kiedy.
- **Powiąż issue z GitHuba.** W części **Powiązane issue z GitHuba** wpisz issue jako `owner/repository#number` albo wklej jego adres, potem wybierz **Link**. Nie potrzeba konta ani tokenu GitHub: Monica zapisuje odwołanie i nigdy nie łączy się z GitHubem. Osoba widzi powiązane issue przy swoim zgłoszeniu. **Usuń powiązanie** zdejmuje jedno.
- **Czytaj załączniki.** Pliki wysłane przez osobę pojawiają się pod jej wiadomością i możesz je pobrać. Odpowiedź nie może zawierać pliku.

**O tym zgłoszeniu** pokazuje konto, jego dostęp, język, wersję Monici, ile konto zajmuje i kiedy się zarejestrowało, z przyciskiem **Otwórz to konto**.

## Raporty agentów

**Do czego:** czytanie problemów, które asystent AI napotkał podczas pracy na czyimś koncie. Gdy narzędzie Monici zawodzi, brakuje go albo jest źle opisane, asystent może wysłać raport narzędziem `submit-feedback`.

**Włączane przez:** nic. Ta część jest zawsze i pozostaje pusta, dopóki asystent nie wyśle raportu. Raporty zostają w twojej instancji i nie są nigdzie indziej wysyłane, więc ta część jest przydatna wszędzie tam, gdzie ludzie łączą asystenta.

**Co zawiera raport:** rodzaj (**Błąd**, **Brakujące narzędzie**, **Niejasny opis** lub **Ulepszenie**), wagę (**Blokuje zadanie**, **Wymaga obejścia** lub **Drobna**), **O co poprosiła osoba** (parafrazowane przez asystenta, bez nazw i szczegółów z sejfu), **Co próbował zrobić agent**, **Co poszło nie tak** oraz **Proponowana poprawka**, której nikt nie sprawdził. Osoba, dla której asystent pracował, widzi o tym jeden wiersz we własnym dzienniku.

**Co możesz robić:** filtrować według statusu, **Rodzaj** i **Waga**. Raport ze statusem **Nowe** można przenieść przez **Akceptuj** lub **Odhacz**, zaakceptowany przez **Oznacz jako naprawione** lub **Odhacz**, a naprawiony lub odrzucony przez **Otwórz ponownie**. **Dodaj notatkę** zostawia notatkę dla pozostałych administratorów. **Kopiuj jako Markdown** kopiuje cały raport, na przykład aby wkleić go do issue.

## Opinie o liście zmian

**Do czego:** czytanie komentarzy i głosów, które ludzie zostawiają przy „Co nowego”, liście zmian wprowadzonych w Monice.

**Włączane przez:** `MONICA_CHANGELOG_ENABLED=true`, domyślnie wyłączone, albo to samo ustawienie w grupie **Co nowego** na ekranie **Ustawienia instancji** (zobacz @doc(admin.configuration)). Gdy jest wyłączone, „Co nowego”, jego link i ta część są nieobecne. Komentarze i głosy są zachowane. Zostają w twojej instancji, więc włączenie ma sens tylko wtedy, gdy chcesz usłyszeć osoby, które z niej korzystają.

**Co możesz robić:**

- **Sprawdzaj.** Nowe komentarze czekają w **Do sprawdzenia**, dopóki nie wybierzesz **Oznacz jako sprawdzony**. Pozostałe widoki to **Prywatny**, **Ukryte** i **Wszystkie komentarze**.
- **Odpowiadaj.** Odpowiedź na komentarz publiczny jest pokazana pod nim dla wszystkich, podpisana twoim imieniem i plakietką **Administrator**. Odpowiedź na komentarz prywatny jest wysyłana e-mailem jego autorowi i nikt inny jej nie widzi. Odpowiedź oznacza też komentarz jako sprawdzony.
- **Ukrywaj.** **Ukryj w „Co nowego”** zdejmuje komentarz publiczny ze strony dla wszystkich poza jego autorem. **Pokaż ponownie** go przywraca. Ukrycie komentarza oznacza go także jako sprawdzony. Komentarza prywatnego nie można ukryć, bo nikt inny go nie widzi.
- **Czytaj głosy.** **Głosy** wymieniają zmiany opublikowane w ostatnich 30 dniach, wraz z tym, ile osób lubi lub nie lubi każdą z nich.

## Płatności

**Do czego:** sprawdzenie, czy instancja, która sprzedaje dostęp, może przyjąć płatność przez Stripe. Ma to sens na monicahq.com i w żadnej zwykłej samodzielnie hostowanej instancji.

**Włączane przez:** ta część jest zawsze widoczna. Gdy `MONICA_SELF_HOSTED` ma wartość true, co ustawia przykładowy plik środowiska, ekran mówi tylko **Ta instancja nie przyjmuje płatności, więc nie ma nic do pokazania o Stripe.** Ta wartość jest ustawiana w środowisku i jest tylko do odczytu na ekranie **Ustawienia instancji**. Bez tej zmiennej Monica zachowuje się jak instancja, która sprzedaje dostęp.

**Co pokazuje w przeciwnym razie:**

- **Co jest w sprzedaży.** Każda oferta i jej kwota w każdej walucie, odczytane ze Stripe. Instancja odczytuje ten katalog ponownie raz na godzinę. **Odczytaj katalog ponownie** robi to od razu, więc cena zmieniona w Stripe dociera do każdego ekranu cennika bez czekania.
- **Potwierdzenia ze Stripe.** Czy Stripe ma włączony punkt końcowy dla tej instancji, jakich potwierdzeń nie wysyła i ile przyszło w ostatnich 7 i 30 dniach.
- **Co przynosi rozliczanie.** Ile kont ma pełny dostęp i dzięki czemu, stan subskrypcji, zwrotów i sporów z ostatnich 30 dni oraz płatności według miesięcy.

**Sprawdź ponownie** uruchamia całą kontrolę jeszcze raz.

## Dalsze kroki

- @doc(admin.moderation)
- @doc(admin.configuration)
- @doc(hosting.configuration)
