---
id: vaults.settings
title: Zmień nazwę, kolor, domyślny szablon i sekcje sejfu
description: Zmień nazwę sejfu, jego kolor i opis, wybierz szablon, od którego zaczynają nowe kontakty w nim, i wybierz, które sekcje pokazuje.
slug: zmien-nazwe-kolor-domyslny-szablon-i-sekcje-sejfu
section: sejfy
last_updated: 2026-11-25
---

# Zmień nazwę, kolor, domyślny szablon i sekcje sejfu

Każdy sejf ma własne ustawienia: jak się nazywa, jaki ma kolor, od jakiego szablonu zaczynają nowe kontakty w nim i które sekcje pokazuje.

Te ustawienia są na karcie **Ogólne**. Karta **Kosz** obok zawiera to, co usunięto z sejfu: @doc(vaults.trash) to wyjaśnia.

Aby je otworzyć, przejdź do sejfu i wybierz **Ustawienia sejfu** w jego pasku bocznym.

::screenshot{label="Ekran Ustawienia sejfu dla sejfu Osobiste, z sekcjami Jak nazywa się ten sejf, Od czego zaczyna się nowy kontakt, Co pokazuje ten sejf i Usuń ten sejf" src="1-vaults.settings.index.webp"}

## Zmień nazwę lub kolor

::::steps
:::step title="Zmień dane"
W **Jak nazywa się ten sejf** zmień **Nazwa**, **Opis** albo **Kolor**.
:::

:::step title="Zapisz"
Wybierz **Zapisz zmiany** pod tym panelem.
:::
::::

Monica mówi **Sejf został zapisany.** Nowa nazwa i kolor pojawiają się od razu w przełączniku sejfów i w **Twoje sejfy**. Nic wewnątrz sejfu się nie zmienia.

## Wybierz, od czego zaczyna nowy kontakt

Szablon decyduje, jakie karty, sekcje i pola ma strona kontaktu. Każdy sejf ma jeden domyślny szablon dla nowych kontaktów, a **Dodaj kogoś** go używa, chyba że wybierzesz inny w formularzu. @doc(concepts.model) wyjaśnia szablony.

::::steps
:::step title="Wybierz szablon"
W **Od czego zaczyna się nowy kontakt** otwórz **Domyślny szablon**. Lista grupuje opublikowane wersje każdego z twoich szablonów kontaktu i oznacza najnowszą jako **(najnowsza)**.
:::

:::step title="Zapisz"
Wybierz **Zapisz zmiany** pod tym panelem.
:::
::::

Monica mówi **Szablon został zapisany.** Tylko kontakty, które dodasz od teraz, zaczynają od niego: kontakty już będące w sejfie zachowują szablon, na którym je zapisano. Aby przenieść jeden z nich na inną wersję, zobacz @doc(contacts.edit).

Na liście pojawiają się tylko opublikowane wersje. Wersja robocza, nad którą jeszcze pracujesz, nie jest oferowana, dopóki jej nie opublikujesz.

Jeśli usuniesz szablon, którego sejf używa jako domyślnego, sejf zostaje bez niego. Formularz nowego kontaktu mówi wtedy **Ten sejf nie ma szablonu, od którego mogłyby zaczynać nowe kontakty**, dopóki nie wybierzesz tutaj innego domyślnego.

## Wybierz, które sekcje pokazuje sejf

Pasek boczny sejfu ma trzy sekcje pod **Pulpit**, **Przypomnienia** i **Ustawienia sejfu**:

| Sekcja | Co zawiera |
| --- | --- |
| **Osoby** | Kontakty sejfu, rodzaje rekordów utworzone przez ciebie, i jego grupy |
| **Rzeczy** | Mienie sejfu. Pojawia się dopiero, gdy twoje konto ma typ mienia |
| **Wiedza** | Notatki i listy sejfu |

Jeśli w tym sejfie nigdy nie używasz którejś z nich, możesz ją ukryć.

::::steps
:::step title="Przestaw przełączniki"
W **Co pokazuje ten sejf** wyłącz każdą sekcję, której nie używasz. Słowo obok każdego przełącznika mówi **Widoczne** albo **Ukryte**.
:::

:::step title="Zapisz"
Wybierz **Zapisz zmiany** pod tym panelem.
:::
::::

Monica mówi **Sejf został zapisany.** Ukryte sekcje znikają z paska bocznego tego sejfu, a ukryta sekcja **Osoby** znika też z wyszukiwania: osoby z tego sejfu nie są znajdowane z jego wyszukiwarki ani przy wyszukiwaniu we wszystkich sejfach. Paski boczne twoich pozostałych sejfów nie są dotknięte.

Ukrycie sekcji niczego nie usuwa i nigdy nie jest sposobem na zachowanie czegoś w prywatności:

- Kontakt, mienie lub notatka nadal otwierają się z linku, przypomnienia lub zakładki.
- API i połączeni asystenci nadal czytają i zmieniają wszystko w tej sekcji.
- Ponowne włączenie przełącznika i zapisanie przywraca sekcję taką, jaka była.

## Dalsze kroki

- @doc(vaults.delete, "Usuń sejf"), którego już nie potrzebujesz.
- @doc(contacts.add, "Dodaj osobę") z nowym ustawieniem domyślnym.
