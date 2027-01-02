---
id: admin.overview
title: Do czego służy panel administracyjny
description: Zrozum, co administrator może robić w panelu administracyjnym, co zawiera każda część, co pozostaje poza zasięgiem i jak każde działanie jest zapisywane.
slug: panel-administracyjny
section: uruchom-wlasna-instancje
last_updated: 2026-12-20
---

# Do czego służy panel administracyjny

Panel administracyjny to miejsce, w którym dbasz o instancję jako całość: o jej konta, o to, co ludzie zgłaszają, o jej ustawienia i zapis decyzji. Ta strona wyjaśnia, co robi każda część i czego administrator nigdy nie może.

*Dla administratorów instancji.*

## Instancja, nie sejfy

Każda osoba w Monice ma własne konto, a to, co w nim przechowuje, należy tylko do niej. Administrator ma ponad swoje konto jedną dodatkową możliwość: zarządzanie instancją. To jedyna podwyższona możliwość w Monice.

Wchodzisz przyciskiem **Panel administracyjny** w górnym pasku, a wracasz do własnego konta przez **Opuść panel administracyjny**. Gdy jesteś w środku, baner przypomina: „Patrzysz na instancję, nie na swoje konto. Wszystko, co tu zmienisz, dotyczy każdego konta w niej.”

Aby wejść po raz pierwszy, zobacz @doc(admin.first-administrator).

## Części panelu

Panel administracyjny otwiera się na **Przegląd**. Liczy to, co instancja zawiera od instalacji (konta, osoby, sejfy, kontakty, przestrzeń i wysłane e-maile), ile zgłoszeń na rynek czeka na decyzję, ile osób niedawno się zalogowało lub zarejestrowało oraz co się stało z e-mailami wysłanymi przez instancję: dostarczone, odrzucone, oznaczone jako spam albo jeszcze w drodze. **Policz ponownie** odświeża liczby.

Pozostałe części są pogrupowane według tego, co w nich robisz.

**Do obsłużenia** zawiera to, co czeka na decyzję:

- **Przegląd rynku**: szablony, które ludzie zgłosili na @doc(marketplace.overview, "rynek"), a które zatwierdzasz lub odrzucasz. Zobacz @doc(admin.moderation).
- **Raporty agentów**: problemy, które agenci AI napotkali podczas pracy na czyimś koncie, każdy z tym, o co poproszono, i poprawką, którą proponuje agent.
- **Lista oczekujących**: adresy, które odwiedzający zostawili, by czekać na konto, gdy rejestracja jest zamknięta. Przyjęcie jednego z nich wysyła tej osobie e-mailem link do utworzenia konta.

**Osoby** zawiera to, kto jest w instancji:

- **Konta**: wyszukaj konto, zmień jego limity, dezaktywuj je lub usuń. Zobacz @doc(admin.accounts).
- **Administratorzy**: wszyscy, którzy mogą wejść do panelu administracyjnego, oraz miejsce do przyznawania i wycofywania tego dostępu.

**Instancja** zawiera to, jak instancja działa:

- **Ustawienia instancji**: to, co rządzi instancją, zmieniane bez dotykania serwera. Zobacz @doc(admin.configuration).
- **Wyszukiwarka**: której wyszukiwarki używa instancja, czy odpowiada i co zawiera każdy indeks.
- **Płatności**: czy instancja może przyjąć płatność przez Stripe i co przyniosło rozliczanie. Samodzielnie hostowana instancja nie przyjmuje płatności, więc ten ekran nie ma tam nic do pokazania.
- **Flagi funkcji**: możliwości wciąż rozwijane, włączane dla każdego konta albo dla jednego. Zobacz @doc(admin.flags).
- **Dziennik administratora**: zapis wszystkiego, co zrobiono w panelu administracyjnym.

@doc(admin.other-areas) opisuje części, które nie mają własnej strony.

## Części, które pojawiają się tylko po włączeniu

Dwie części nie istnieją, dopóki nie zostanie włączona stojąca za nimi funkcja. Obie są domyślnie wyłączone.

- **Zgłoszenia do wsparcia** pojawiają się w części **Do obsłużenia**, gdy ludzie mogą pisać do administratorów z poziomu Monici. Czytasz tam każde zgłoszenie i odpowiadasz na nie. Włącza się je przez `MONICA_SUPPORT_ENABLED`.
- **Opinie o liście zmian** pojawiają się, gdy instancja pokazuje „Co nowego”. Zawierają komentarze i głosy, które ludzie tam zostawili. Włącza się je przez `MONICA_CHANGELOG_ENABLED` albo na ekranie **Ustawienia instancji**.

Dopóki któraś z nich jest wyłączona, jej ekrany odpowiadają „nie znaleziono”, nawet administratorowi. @doc(hosting.configuration) wymienia oba ustawienia.

## Czego administrator nigdy nie może

Monica obiecuje ludziom, że to, co zapisują o swoim życiu, pozostaje ich. Panel administracyjny jest zbudowany wokół tej obietnicy.

- Czytać tego, co jest w sejfie. Widzisz, czym jest konto: kto w nim jest, jak się loguje, ile sejfów i kontaktów zawiera, ile miejsca zajmuje. Nigdy nie widzisz kontaktu, notatki, pola ani pliku przechowywanego w sejfie i żaden ekran do nich nie prowadzi. Do ciebie dociera to, co ktoś zdecydował się wysłać: tekst i pliki zgłoszenia do wsparcia oraz raport agenta, który agent formułuje bez nazw i szczegółów z sejfu.
- Zalogować się jako ktoś inny. Panel administracyjny nie ma sposobu, aby działać jako inna osoba ani otworzyć jej konto.
- Nadać sobie dostępu ani go sobie odebrać. Dostęp pochodzi od innego administratora albo z wiersza poleceń, a wycofać go może tylko inny administrator.
- Dezaktywować ani usunąć własnego konta stąd. To chroni administratora przed przypadkowym zablokowaniem samego siebie.
- Zmieniać zapisu zdarzeń. Niczego w dzienniku administratora nie można edytować ani usunąć.

@doc(concepts.privacy) wyjaśnia tę samą granicę od strony osób korzystających z twojej instancji.

## Kto może tu wejść

Tylko administrator, który może się zalogować. Dla wszystkich innych każdy adres panelu administracyjnego odpowiada „nie znaleziono”, jakby nie istniał: dla odwiedzającego, dla osoby ze zwykłym kontem i dla administratora, którego konto zdezaktywowano.

Niektóre zmiany każą ci najpierw potwierdzić, że to ty, hasłem, kluczem dostępu albo linkiem wysłanym e-mailem, bo dotyczą każdego konta: zmiana ustawienia instancji, włączenie flagi dla wszystkich kont i przebudowa indeksu wyszukiwania.

## Dziennik administratora

Każde działanie wykonane w panelu administracyjnym jest zapisywane na ekranie **Dziennik administratora**, od najnowszego, z informacją, kto je wykonał i kiedy. Wpisy są pogrupowane według dni. Możesz zawęzić zapis do jednego administratora, a strona konta ma przycisk **Zobacz rekord tego konta**, który zawęża go do tego konta.

Dziennik zapisuje:

- zatwierdzenie lub odrzucenie zgłoszenia na rynek;
- dezaktywację, ponowną aktywację lub usunięcie konta oraz zmianę jego limitu miejsca lub dostępu bezterminowego;
- przyznanie lub wycofanie dostępu administratora, także z wiersza poleceń;
- zmianę ustawienia instancji lub jego przywrócenie oraz rejestrację bota Telegram;
- przełączenie flagi, dla jednego konta albo dla wszystkich;
- rozpoczęcie przebudowy indeksu wyszukiwania i ponowne odczytanie katalogu Stripe;
- odpowiedź na zgłoszenie do wsparcia, zmianę jego statusu albo dodanie do niego notatki;
- sprawdzenie, ukrycie lub odpowiedź na komentarz w „Co nowego”;
- zmianę statusu raportu agenta albo dodanie do niego notatki.

Gdy konto zostaje usunięte, dziennik zachowuje jego numer i nic więcej o tym, do kogo należało.

:::note
Wpisy zapisuje w tle proces roboczy kolejki. Jeśli nowe działanie nie pojawia się w dzienniku, sprawdź, czy proces działa.
:::
