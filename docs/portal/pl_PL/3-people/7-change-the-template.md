---
id: contacts.change-template
title: Zmień szablon kontaktu
description: Przenieś kogoś na inny szablon, zobacz z góry, co stanie się ze wszystkim, co o nim napisano, i wróć, jeśli zmienisz zdanie.
slug: zmien-szablon-kontaktu
section: osoby
last_updated: 2026-12-20
---

# Zmień szablon kontaktu

Strona każdego kontaktu ma kształt nadany przez szablon. Szablon decyduje, jakie karty, sekcje i pola pokazuje strona. Możesz w każdej chwili przenieść kogoś na inny szablon. To, co o nim napisano, nigdy nie jest usuwane, a ta strona wyjaśnia dokładnie, dokąd trafia każda część.

Jeśli nie znasz jeszcze szablonów, @doc(templates.introduction) wyjaśnia, czym są i dlaczego dwie osoby mogą mieć różne strony.

## Kiedy zmienić szablon

Zmień szablon kontaktu, gdy strona przestała pasować do osoby. Na przykład:

- Rachel Green została dodana z szablonem **Podstawowy kontakt**. Teraz pracuje z tobą, a dla niej powstał szablon **Współpracownik** z kartą **Praca** na jej biurko, zespół i przełożonego. Przeniesienie Rachel na **Współpracownik** daje jej tę kartę.
- Kontakt został przez pomyłkę utworzony z niewłaściwym szablonem i strona zadaje złe pytania.
- Chcesz usunąć szablon, a Monica odmawia, dopóki używają go jakieś osoby. Najpierw przenieś je na inny szablon.

Aby przenieść wiele osób naraz, na przykład wszystkich, którzy wciąż mają stary szablon, użyj zamiast tego strony **Statystyki** listy osób, jak wyjaśnia @doc(templates.change-many).

Nie musisz zmieniać szablonu, aby poprawić pojedynczą odpowiedź albo dodać pole jednej osobie. Edytuj zamiast tego sekcję, jak wyjaśnia @doc(contacts.edit). Nie jest to też potrzebne, aby dać komuś nowszą wersję szablonu, którego już używa: strona kontaktu sama to oferuje, jak wyjaśnia @doc(templates.apply-new-version).

## Zmień szablon

Szablon wybiera się na ekranie **Edytuj kontakt**, który zawiera to, czego szablon nie określa u osoby: jej zdjęcie, imię i nazwisko oraz sam szablon.

::::steps
:::step title="Otwórz Edytuj kontakt"
Otwórz stronę Rachel i wybierz **Edytuj kontakt**.
:::

:::step title="Otwórz listę szablonów"
W panelu **Szablon** otwórz listę pod **Szablon użyty dla Rachel**. Pokazuje każdy szablon, którego możesz używać dla kontaktów. Szablon z kilkoma opublikowanymi wersjami wymienia każdą z nich, a najnowsza jest oznaczona **Najnowsza**. Ten, którego Rachel używa teraz, jest zaznaczony.
:::

:::step title="Wybierz szablon"
Wybierz **Współpracownik**. Monica jeszcze niczego nie zmienia. Zamiast tego pojawia się okno z pytaniem **Przełączyć kontakt Rachel na szablon Współpracownik?** i dokładną listą tego, co stanie się ze stroną Rachel.
:::

:::step title="Przeczytaj, co się stanie, a potem potwierdź"
Przeczytaj listy w oknie, opisane poniżej. Gdy wszystko się zgadza, wybierz **Zmień szablon**. Aby zostawić wszystko tak, jak było, wybierz **Anuluj**.
:::
::::

Monica przenosi cię z powrotem na stronę Rachel, która pokazuje teraz karty i sekcje szablonu **Współpracownik**, i mówi **Rachel używa teraz szablonu Współpracownik.**

Panel **Szablon** pojawia się tylko wtedy, gdy jest z czego wybierać. Jeśli masz jeden szablon dla kontaktów, z jedną opublikowaną wersją, nie ma na co przełączać i panel nie jest pokazywany.

## Co mówi Monica, zanim potwierdzisz

Okno, które pojawia się po wybraniu szablonu, zaczyna się od **Żadne dane nie zostaną utracone.** Potem wymienia, tylko dla Rachel i tego szablonu:

- **Informacje przenoszone do sekcji Nieużywane odpowiedzi.** Każde pole jest nazwane, razem z sekcją, do której należy, na przykład **Alergie** w **Zdrowie**. To odpowiedzi, dla których nowy szablon nie ma miejsca.
- **Informacje, które wracają.** Odpowiedzi odłożone wcześniej, dla których nowy szablon znów ma miejsce.
- **Przypomnienia, które zostaną zatrzymane** oraz **przypomnienia, które znów działają**.

Lista pojawia się tylko wtedy, gdy coś w niej jest. Gdy okno nie pokazuje żadnej listy, nic nie przechodzi do Nieużywanych odpowiedzi.

Zanim wybierzesz szablon, wiersz **Zmiana szablonu będzie miała pewne konsekwencje.** podaje te same zasady ogólnie. Wybierz **Czytaj dalej**, aby go rozwinąć.

## Co dzieje się z każdym rodzajem informacji

Zmiana szablonu zmienia stronę, a nie to, co zapisano. Oto, dokąd trafia wszystko.

### Odpowiedzi, które mają miejsce w nowym szablonie

Odpowiedź przechodzi do pasującego pola nowego szablonu. Pole pasuje, gdy zadaje to samo pytanie w ten sam sposób: to samo pole, tego samego typu, na przykład data dla daty. Monica najpierw szuka w tej samej sekcji, a potem gdziekolwiek indziej w szablonie.

Urodziny Rachel, zapisane w **Podstawowy kontakt**, pojawiają się w polu urodzin szablonu **Współpracownik**, jeśli ten szablon je ma. Jego przypomnienie nadal działa, nietknięte.

### Odpowiedzi, które nie mają miejsca w nowym szablonie

Odpowiedź bez pasującego pola trafia do **Nieużywane odpowiedzi**. Nie jest usuwana. Przestaje być widoczna na stronie, bo strona nie zadaje już tego pytania, ale Monica ją zachowuje.

Aby zobaczyć te odpowiedzi, otwórz menu obok **Edytuj kontakt**, wybierz **Historia wersji**, a potem **Nieużywane odpowiedzi**. Ekran **Odpowiedzi na pytania, które nie są już zadawane** wymienia każdą z nich i to, kiedy przestała być używana.

Nieużywana odpowiedź wraca sama, gdy tylko kontakt znów używa szablonu z pasującym polem, niezależnie od tego, czy przeniesiesz osobę z powrotem, czy dodasz pole do szablonu.

Plik przechowywany w takim polu, na przykład zeskanowana wizytówka, jest zachowany razem z odpowiedzią i wraca razem z nią.

### Przypomnienia

Przypomnienie na datę, która trafia do **Nieużywane odpowiedzi**, zostaje zatrzymane i mówi dlaczego. Gdy jest zatrzymane, niczego nie wysyła. Rusza ponownie, gdy data wraca.

Przypomnienie na datę, która ma miejsce w nowym szablonie, nadal działa.

### Co nigdy się nie zmienia

Niektóre rzeczy należą do osoby, a nie do szablonu, i zmiana szablonu nigdy ich nie dotyka:

- imię i nazwisko oraz sposób ich zapisu;
- zdjęcie;
- relacje, aktywności i grupy;
- sejf, w którym osoba się znajduje.

### Historia wersji

Przed zmianą czegokolwiek Monica zachowuje kopię strony Rachel taką, jaka była, w jej **Historia wersji**. Historia pokazuje, jakiego szablonu i jakiej wersji używała, i od kiedy do kiedy.

## Wróć

Jeśli nowy szablon był pomyłką, masz dwa sposoby powrotu.

- **Wybierz ponownie stary szablon.** W **Edytuj kontakt** wybierz szablon, którego Rachel używała wcześniej. Odpowiedzi, które trafiły do **Nieużywane odpowiedzi**, znów mają swoje pola, więc wracają, a ich przypomnienia znów działają.
- **Przywróć z historii wersji.** Otwórz **Historia wersji** z menu obok **Edytuj kontakt**, znajdź wpis szablonu, którego używała wcześniej, i wybierz **Przywróć**. To przywraca ją dokładnie do tej wersji.

W obu przypadkach nic nie ginie po drodze tam i z powrotem.

Możesz przywrócić tylko wersję, która jest nadal opublikowana, szablonu, który jest nadal włączony. Gdy tak nie jest, historia mówi dlaczego obok wpisu.

## Przez API lub asystenta

Skrypty i asystenci AI mogą zrobić to samo, według tych samych zasad i z tymi samymi odmowami.

- [Dokumentacja API](/docs/api) opisuje, jak wyświetlić podgląd zmiany szablonu i jak ją wykonać, po jednym kontakcie.
- Połączony asystent pokazuje podgląd zmiany, mówi ci, co się stanie, i pyta, zanim cokolwiek zmieni. [Przewodnik MCP](/docs/mcp) wyjaśnia, jak go połączyć, a @doc(security.assistants), jak nim zarządzać.

## Czego jeszcze nie możesz zrobić

- **Zmienić szablonu pojedynczego profilu**, na przykład jednego zwierzęcia. Profile zmieniają szablon wszystkie razem, na stronie **Statystyki** ich listy, jak wyjaśnia @doc(templates.change-many).
- **Wybrać szablonu, który jest wyłączony.** Wyłączony szablon nie jest oferowany. Osoba, która już go używa, zachowuje go, dopóki jej nie przeniesiesz.

## Dalsze kroki

- @doc(templates.build-your-own, "Zbuduj własny szablon"), aby dać osobom stronę, która do nich pasuje.
- @doc(templates.versions), aby zrozumieć, czym jest wersja szablonu.
- @doc(reminders.how-they-work), aby zobaczyć, jak przypomnienia podążają za twoimi odpowiedziami.
