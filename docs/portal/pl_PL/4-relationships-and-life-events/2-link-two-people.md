---
id: relationships.add
title: Połącz dwie osoby
description: Zapisz, jak dwie osoby są ze sobą powiązane, aby strona każdej z nich pokazywała drugą, nawet gdy nie znasz jeszcze imienia tej drugiej osoby.
slug: polacz-dwie-osoby
section: relacje-i-aktywnosci
last_updated: 2026-12-20
---

# Połącz dwie osoby

Zapisz, jak dwie osoby są ze sobą powiązane, aby strona każdej z nich pokazywała drugą.

Powiedzmy, że chcesz zapisać, że Ross jest rodzicem Emmy. Dodajesz relację raz, z którejkolwiek strony, a Monica pokazuje ją na obu: Ross pojawia się u Emmy jako **rodzic**, a Emma u Rossa jako **dziecko**.

## Zanim zaczniesz

Musisz mieć w Monice przynajmniej jedną z tych dwóch osób. Drugą możesz już mieć albo możesz ją zapisać w samym formularzu relacji. @doc(contacts.add) wyjaśnia, jak dodać kogoś.

## Dodaj relację

::::steps
:::step title="Otwórz formularz"
Na stronie Rossa wybierz kartę **Relacje**, a potem **Dodaj relację**. Na karcie **Przegląd** przycisk **Dodaj** w sekcji **Najbliższa rodzina** otwiera ten sam formularz.
:::

:::step title="Wybierz rodzaj"
W polu **Rodzaj relacji** wybierz **Rodzic ↔ Dziecko**. Rodzaje są pogrupowane według rodzaju, na przykład rodzinne, romantyczne i przyjacielskie.
:::

:::step title="Sprawdź, kto ma jaką rolę"
Formularz umieszcza Rossa w pierwszej roli, **Rodzic**, i pyta, kto ma drugą, **Dziecko**. Jeśli jest odwrotnie, wybierz **Zamień obie role**. Rodzaje, które brzmią tak samo z obu stron, takie jak **Rodzeństwo** czy **Przyjaciel**, nie mają czego zamieniać.

::screenshot{label="Formularz Dodaj relację dla Rossa Gellera, z wybranym rodzajem Rodzic ↔ Dziecko, Rossem jako rodzicem, opcją Zamień obie role i trzema sposobami wskazania dziecka" src="1-contacts.relationships.new.webp"}
:::

:::step title="Wskaż drugą osobę"
Wybierz jedną z trzech opcji poniżej, a potem wypełnij to, o co prosi.
:::

:::step title="Dodaj relację"
Przeczytaj zdanie, które Monica pokazuje pod formularzem, na przykład **Ross Geller jest rodzic osoby Emma Geller Green**, a potem wybierz **Dodaj relację**.
:::
::::

Monica mówi **Relacja została zapisana.** i pokazuje ją na karcie **Relacje**. Nie musisz dodawać jej ponownie ze strony Emmy: jedna relacja jest widoczna na obu stronach naraz.

## Trzy sposoby wskazania drugiej osoby

- **Wybierz kogoś już zapisanego.** Wyszukaj osobę w sejfie po imieniu i nazwisku i wybierz ją. Użyj tego, gdy druga osoba jest już w Monice.
- **Znam imię.** Wpisz imię, a jeśli je znasz, także nazwisko. Monica zapisze tę osobę za ciebie.
- **Nie znam imienia.** Monica zapisuje samą rolę i nic więcej, na przykład „bezimienny rodzic”. Użyj tego, gdy wiesz, że ktoś istnieje, ale nie wiesz kto, na przykład w przypadku babci Chandlera.

Przy dwóch ostatnich opcjach formularz oferuje też **Utwórz kontakt dla tej osoby**:

- Gdy pole jest zaznaczone, nowa osoba trafia na twoją listę osób jak każda inna.
- Gdy pole jest odznaczone, nowa osoba staje się kontaktem częściowym. Ma własną stronę, ale nie ma jej na twojej liście osób ani w limicie planu darmowego na monicahq.com. @doc(contacts.add) wyjaśnia kontakty częściowe.

## Relacje rodzinne i drzewo genealogiczne

Rodzice, dzieci i partnerzy pojawiają się także poza kartą **Relacje**. Karta **Przegląd** pokazuje **Najbliższa rodzina**, czyli rodziców, dzieci i obecnego partnera, a karta **Relacje** rysuje **Drzewo genealogiczne** rodziców, partnerów i dzieci. Przyjaciele, współpracownicy i inne relacje pojawiają się tylko na liście.

## Gdy formularz nie pozwala dodać relacji

- **Nie ma żadnego rodzaju relacji do wyboru.** Twoje konto nie ma żadnych rodzajów relacji. Najpierw dodaj jeden w ustawieniach konta.
- **Obie osoby muszą być w tym samym sejfie.** Relacja łączy dwie osoby z jednego sejfu. Monica nie może łączyć osób z różnych sejfów.
- **Nikt nie może być w relacji z samym sobą.** Wybrano osobę, na której stronie jesteś.
- **Te dwie osoby są już połączone w ten sposób.** Te dwie osoby mają już bieżącą relację tego rodzaju, być może dodaną ze strony drugiej osoby. Otwórz ją na karcie **Relacje**, aby ją zmienić. Relacja, która się zakończyła, nie liczy się, więc po przerwie możesz połączyć te same osoby ponownie.

## Przez API lub asystenta

Wszystko, co można zrobić na tym ekranie, można zrobić także przez [dokumentację API](/docs/api) oraz przez asystenta połączonego tak, jak wyjaśnia [przewodnik MCP](/docs/mcp). Poproś go o dodanie żony Kevina albo dziecka, którego imienia nie znasz, a zapisze je jako kontakty częściowe, chyba że poprosisz o osobny rekord.

## Dalsze kroki

- @doc(relationships.edit, "Zapisz, kiedy relacja się zakończyła"), albo zmień jej rodzaj.
- @doc(life-events.record, "Zapisz coś, co się wydarzyło") obu osobom.
