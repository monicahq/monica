---
id: templates.versions
title: Dlaczego szablony mają wersje
description: Dowiedz się, dlaczego opublikowanie nowej wersji szablonu zostawia twoje kontakty bez zmian i jak nadrabiają zaległość, gdy zdecydujesz.
slug: dlaczego-szablony-maja-wersje
section: szablony-i-personalizacja
last_updated: 2026-09-29
---

# Dlaczego szablony mają wersje

Dlaczego zmiana szablonu nie zmienia twoich kontaktów i jak nadrabiają zaległość, gdy tego chcesz.

## Szablon jest publikowany w wersjach

Szablon to kształt strony kontaktu: jej karty, sekcje na każdej karcie i pola w każdej sekcji. Ideę wyjaśnia @doc(concepts.model).

Nigdy nie zmieniasz szablonu w miejscu. Pracujesz na **wersji roboczej**, z której nie korzysta żaden kontakt, a gdy jest gotowa, **publikujesz** ją. Publikacja zamraża tę wersję dokładnie taką, jaka jest. Następna zmiana zaczyna nową wersję roboczą obok niej, która po opublikowaniu staje się kolejną wersją.

Szablon ma naraz najwyżej jedną wersję roboczą. Jego **Historia wersji** wymienia każdą wersję, kiedy została opublikowana, co zawiera i co zmieniło się względem poprzedniej.

## Kontakty zostają przy swojej wersji

Każdy kontakt wskazuje jedną wersję jednego szablonu. Gdy publikujesz wersję 2, kontakty na wersji 1 zostają na wersji 1. Ich strony wyglądają dokładnie tak jak wcześniej i nic z zapisanych danych się nie przesuwa.

Nowy kontakt zaczyna od wersji, którą jego sejf wskazuje jako domyślną, a ta nie zmienia się po opublikowaniu nowszej. Aby nowe kontakty zaczynały od wersji 2, wybierz ją w ustawieniach sejfu, tak jak pokazuje @doc(vaults.settings). Kontakty już zapisane nadrabiają zaległość dopiero wtedy, gdy je przeniesiesz, jeden po drugim, przyciskiem **Zastosuj wersję 2** na ich stronie. @doc(templates.apply-new-version) pokazuje, jak to zrobić.

Załóżmy, że publikujesz wersję 2 swojego szablonu dla przyjaciół, z nową sekcją **Jak się poznaliśmy**. Rachel, zapisana w zeszłym roku, nadal pokazuje wersję 1, dopóki nie zastosujesz do niej wersji 2. Gdy wybierzesz wersję 2 w ustawieniach sejfu, osoby, które dodasz od tej chwili, zaczynają od niej.

## Dlaczego to działa w ten sposób

Uważamy, że nic nie powinno zmieniać się pod twoimi stopami. Szablon jest wspólny dla wielu kontaktów, a jego zmiana inaczej przestawiłaby wszystkie ich strony naraz, być może ukrywając coś, na czym polegasz. Wersje sprawiają, że każda zmiana jest świadoma, i pozwalają zobaczyć jej skutek na jednej osobie, zanim przeniesiesz pozostałe.

## Nic z zapisanych danych nie ginie

Przeniesienie kontaktu na inną wersję nigdy nie usuwa żadnej odpowiedzi:

- **Przed przeniesieniem** Monica robi migawkę kontaktu, aby **Historia wersji** kontaktu mogła pokazać, z jakich wersji korzystał, i przywrócić go do wcześniejszej.
- **Odpowiedź w polu, którego nowa wersja już nie ma**, jest odłożona na bok, a nie usunięta. Czeka w części **Odpowiedzi na pytania, które nie są już zadawane** i wraca sama, jeśli pole się pojawi. @doc(contacts.edit) pokazuje, gdzie znaleźć te odpowiedzi.

## Dalsze kroki

- @doc(templates.build-your-own, "Zbuduj własny szablon kontaktu").
- @doc(templates.apply-new-version, "Przenieś kontakt na nową wersję").
