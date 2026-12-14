---
id: templates.change-many
title: Zobacz, jak twoje rekordy używają szablonów, i zmień wiele naraz
description: Policz osoby, zwierzęta lub inne rekordy sejfu według szablonu i wersji, zobacz, które pola są wypełnione, i przenieś wiele rekordów na inny szablon za jednym razem.
slug: statystyki-i-zmiany-szablonow
section: szablony-i-personalizacja
last_updated: 2026-11-25
---

# Zobacz, jak twoje rekordy używają szablonów, i zmień wiele naraz

Każda osoba, zwierzę lub inny rekord w sejfie opiera się na szablonie i na jego konkretnej wersji. Z czasem rekordy w sejfie rozkładają się między kilka szablonów i kilka wersji. Strona **Statystyki** pokazuje ten rozkład na pierwszy rzut oka, mówi, które pola ludzie naprawdę wypełniają, i pozwala przenieść wiele rekordów na inny szablon jedną decyzją.

Jeśli nie znasz jeszcze szablonów, @doc(templates.introduction) wyjaśnia, czym są, a @doc(templates.versions) wyjaśnia, dlaczego rekord zostaje przy wersji, z którą powstał.

## Otwórz statystyki

Każda lista rekordów ma przycisk **Statystyki** obok przycisku dodawania: **Dodaj kogoś** na liście osób, **Dodaj zwierzę** na liście zwierząt i tak dalej dla każdego rodzaju rekordu, który utworzono. Na wąskim ekranie przycisk przechodzi do menu na górze listy.

Strona liczy wszystkie rekordy tego rodzaju w sejfie, w którym jesteś. Wyszukiwanie, filtr ani wybrana na liście strona nie zmieniają liczb. Wiersz pod tytułem, na przykład **Sejf Rodzina · Niezarchiwizowane: Zwierzęta**, przypomina, co jest liczone.

## Co pokazuje strona

### Przegląd

Liczby na górze:

- **Liczba rekordów**, na przykład **Zwierzęta 18**. Zarchiwizowane rekordy nie są w niej uwzględnione.
- **Używane szablony**: ile szablonów jest używanych przez co najmniej jeden z tych rekordów.
- **Na starszych wersjach**: ile rekordów używa innej wersji swojego szablonu niż ta, którą szablon publikuje teraz. Ta liczba jest ukryta, gdy wynosi zero.
- **Zarchiwizowane**, na przykład **Zarchiwizowane: Zwierzęta 2**. Zarchiwizowane rekordy są liczone tutaj i nigdzie indziej.

Dla osób pojawia się też liczba **Kontakty częściowe**. Kontakty częściowe wliczają się do sumy, są pokazane osobno i są pomijane przy wypełnieniu pól, bo nie są jeszcze wypełnione.

### Szablony

Jeden wiersz na szablon tego rodzaju:

- nazwa szablonu, oznaczona **Domyślny**, gdy nowe rekordy tego rodzaju zaczynają od niego w tym sejfie, i **Nieaktywny**, gdy jest wyłączony, ale nadal używany przez niektóre rekordy;
- ile rekordów go używa i ich udział w sumie, na przykład **14 zwierząt · 78%**;
- wersje, na których są te rekordy, na przykład **v3 · 11 rekordów** i **v2 · 3 rekordy**.

Wybierz wersję, aby otworzyć listę przefiltrowaną według tego szablonu i tej wersji. Wybierz **Pokaż: 14 zwierząt**, aby otworzyć listę przefiltrowaną tylko według szablonu. Lista pokazuje filtry na górze, na przykład **Szablon: Zwierzę** i **Wersja: v2**. Usuń jeden, wybierając go, albo wybierz **Wyczyść filtry**.

Szablon, którego nikt nie używa, nadal ma swój wiersz, z liczbą **0**, więc widać, że jest dostępny.

### Wypełnienie pól

Wybierz szablon i opcjonalnie jedną z jego wersji. Monica wymienia wszystkie pola tego szablonu, pogrupowane według sekcji, z liczbą rekordów, które je wypełniają, na przykład **Numer mikroczipa: 5 z 11 · 45%**.

- Druga liczba to rekordy, którym pole jest oferowane. Pole dodane w wersji 3 jest oferowane tylko rekordom na wersji 3, a Monica pisze pod nim **Dostępne od v3**.
- Rekord liczy się raz na pole, nawet gdy zawiera w nim kilka wartości.
- Wartość odłożona przez wcześniejszą zmianę szablonu nie jest liczona.
- Wybierz **Najpierw najniższe wypełnienie**, aby zobaczyć na górze pola, które ludzie pomijają, albo **Kolejność w formularzu**, aby czytać je tak, jak pokazuje je formularz.

Gdy nikt nie używa wybranego szablonu, Monica mówi **Żaden rekord nie używa jeszcze tego szablonu.**

## Przenieś wiele rekordów na inny szablon

Zmiana szablonu jednej osoby jest opisana w @doc(contacts.change-template). Gdy wiele rekordów wymaga tej samej zmiany, zrób to ze statystyk.

::::steps
:::step title="Wybierz szablon do opuszczenia"
W wierszu **Szablony** szablonu, który rekordy opuszczają, na przykład **Koń**, otwórz menu i wybierz **Zmień szablon…**. Menu oferuje to tylko wtedy, gdy wiersz ma rekordy i inny szablon może je przyjąć.
:::

:::step title="Sprawdź, które rekordy się przenoszą"
Monica pokazuje partię, na przykład **Koń · 4 zwierzęta · Sejf Rodzina**. Obejmuje wszystkie niezarchiwizowane rekordy tego szablonu w tym sejfie. Aby wziąć tylko rekordy z jednej wersji, wybierz tę wersję nad liczbą. Wybierz **Pokaż: 4 zwierzęta**, aby zobaczyć je na liście.
:::

:::step title="Wybierz, dokąd trafiają"
W polu **Przenieś do** wybierz szablon, którego mają używać rekordy. Oferowany jest każdy inny szablon, który jest włączony i ma opublikowaną wersję. Rekordy trafiają na wersję, którą publikuje teraz. Potem wybierz **Podgląd zmian**.
:::

:::step title="Przeczytaj podgląd"
Monica oblicza, co zrobiłoby przeniesienie, jeszcze niczego nie zmieniając, tak jak opisano poniżej. Wybierz **Wstecz**, aby zmienić wybór.
:::

:::step title="Potwierdź"
Wybierz **Przenieś: 4 zwierzęta**. Liczba to liczba rekordów, które według podglądu można przenieść.
:::
::::

Monica pokazuje potem wynik. Duża partia chwilę trwa: strona pokazuje postęp i aktualizuje się sama. Możesz ją opuścić i wrócić.

### Zaktualizuj rekordy do najnowszej wersji ich szablonu

Gdy niektóre rekordy szablonu są na starszej wersji, jego wiersz oferuje **Zaktualizuj do v3…**, z nazwą wersji, którą szablon publikuje teraz. To te same trzy kroki, z już ustawionym celem i tylko rekordami na starszych wersjach. Skorzystać z tego może nawet sejf z jednym szablonem.

### Co mówi podgląd

Podgląd nazywa przeniesienie, na przykład **Koń → Zwierzę v3**, mówi, ile rekordów można przenieść, i liczy:

- **Rekordy gotowe do przeniesienia**;
- **Rekordy bez odłożonych ani przywróconych wartości pól**: ich strona po prostu zmienia kształt;
- **Rekordy z odłożonymi wartościami pól**: niektóre ich wartości nie mają odpowiadającego pola w nowym szablonie;
- **Rekordy z przywróconymi wartościami pól**: wartości odłożone przez wcześniejszą zmianę wracają, bo nowy szablon znów ma dla nich pole;
- **Przypomnienia wstrzymane** i **Przypomnienia wznowione**.

Wybierz **Szczegóły według pól**, aby zobaczyć każde dotknięte pole i ilu rekordów dotyczy, na przykład **Nazwa stajni · 2 zwierzęta**.

**Odłożone** oznacza, że Monica zachowuje wartość, ale już jej nie pokazuje, bo strona już o nią nie pyta. Nic nie jest usuwane. Odłożona wartość wraca sama, gdy tylko rekord znów używa szablonu z odpowiadającym polem. W przypadku osoby możesz przeczytać te wartości w sekcji **Nieużywane odpowiedzi**, jak wyjaśnia @doc(contacts.change-template).

Jeśli inna zmiana szablonu już przenosi część rekordów, podgląd je wymienia i mówi, ile zostaje w tej partii. Te rekordy są pomijane.

### Co dzieje się podczas przenoszenia

Każdy rekord jest przenoszony dokładnie tak jak pojedynczy kontakt: Monica najpierw zachowuje jego obecny stan w historii wersji, potem przenosi każdą wartość do odpowiadającego pola, odkłada to, co nie ma miejsca, i wstrzymuje przypomnienia dotyczące tego, co odłożyła. Każdy rekord możesz cofnąć z jego historii wersji.

Rekord, który zmienił się po podglądzie, na przykład dlatego, że ktoś przeniósł go ręcznie, jest pomijany zamiast przenoszony na coś, czego nikt nie oglądał. Tak samo rekord zarchiwizowany lub usunięty w międzyczasie. Pozostałe nadal się przenoszą.

### Wynik

Wynik mówi, ile rekordów przeniesiono, pominięto lub nie udało się przenieść, na przykład **Przeniesiono 3 zwierzęta · 1 pominięto**, i podaje powód dla każdego rekordu, który się nie przeniósł, na przykład **Szablon tego zwierzęcia zmienił się po podglądzie.** Statystyki liczą tylko rekordy, które naprawdę zostały przeniesione.

Wybierz **Pokaż dotknięte zwierzęta**, aby otworzyć listę pokazującą tylko rekordy przeniesione przez tę zmianę, albo **Wróć do statystyk**. Filtr pojawia się nad listą i możesz go usunąć jak każdy inny.

## Czego nie możesz zrobić

- Przenieść rekordów z jednego sejfu do drugiego ani zmienić osoby w zwierzę. Zmiana szablonu zostawia rekord tam, gdzie jest, i tego rodzaju, jakiego jest.
- Wybierać rekordów jeden po jednym. Partia to szablon albo jedna jego wersja w jednym sejfie. Rodzaj rekordu może zawierać tysiące rekordów, a wybieranie spośród nich to zadanie przefiltrowanej listy.
- Przenieść rekordów na starszą wersję innego szablonu. Partia zawsze trafia na wersję, którą szablon publikuje teraz.
