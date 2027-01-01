---
id: vaults.delete
title: Usuń sejf
description: Dowiedz się, co usunięcie sejfu zabiera ze sobą, co sprawdzić wcześniej, i jak krok po kroku usunąć go na stałe.
slug: usun-sejf
section: sejfy
last_updated: 2027-01-01
---

# Usuń sejf

Usuń sejf, którego już nie potrzebujesz, razem ze wszystkim, co w nim jest.

:::warning
Usunięcie sejfu usuwa każdy kontakt i każdy profil w nim, razem ze wszystkim, co o nich zapisano. Nic w Monice nie przywraca sejfu, więc tego nie można cofnąć.
:::

## Co znika razem z sejfem

- **Każdy kontakt w nim**, z jego sekcjami, relacjami, aktywnościami i przypomnieniami. Ich przypomnienia się zatrzymują.
- **Każdy profil w nim**, na przykład twoje zwierzęta.
- **Każdy link do udostępniania jego kontaktów.** Każdy, kto ma jeden z tych linków, nie może go już otworzyć.

Twoje pozostałe sejfy nie są dotknięte, podobnie jak szablony, rodzaje relacji i typy aktywności ani ustawienia konta.

## Zanim go usuniesz

Jeśli chcesz zachować kogoś z sejfu, możesz najpierw zapisać tę osobę. Na jej stronie otwórz menu obok **Edytuj kontakt** i wybierz **Eksportuj jako vCard**. Zapisuje to jeden kontakt naraz jako plik, który odczyta telefon lub książka adresowa.

## Usuń sejf

::::steps
:::step title="Otwórz ustawienia sejfu"
W pasku bocznym sejfu wybierz **Ustawienia sejfu**.
:::

:::step title="Rozpocznij usuwanie"
W **Usuń ten sejf** wybierz **Usuń ten sejf**.

::screenshot{label="Panel Usuń ten sejf, mówiący, że wszystko zapisane w sejfie zostanie z nim usunięte i że nic nie przywraca sejfu" src="1-vaults.settings.index.webp"}
:::

:::step title="Przeczytaj potwierdzenie"
Monica pyta **Usunąć „Praca”?**, z nazwą twojego sejfu, i mówi, ile kontaktów zostanie z nim usuniętych.
:::

:::step title="Potwierdź"
Wybierz **Usuń sejf**. Aby przerwać, wybierz **Zachowaj**.
:::
::::

Monica mówi **Sejf został usunięty.** i zabiera cię do twojego domyślnego sejfu albo z powrotem do **Twoje sejfy**, jeśli lista sejfów jest włączona.

## Jeśli był to twój sejf domyślny

Gdy usuwany sejf jest domyślny, domyślnym zostaje inny z twoich sejfów, a nowe rekordy trafiają do niego. Potwierdzenie mówi o tym, zanim wybierzesz.

## Jeśli przycisk jest wyszarzony

Gdy lista sejfów jest wyłączona, tak jak na nowym koncie, twojego sejfu domyślnego nie można usunąć, bo to tam Monica cię przenosi po zalogowaniu. **Usuń ten sejf** jest wyszarzony i o tym mówi. Włącz **Pokaż listę sejfów** w **Preferencje**, a potem usuń sejf. @doc(account.preferences) wyjaśnia to ustawienie.

## Jeśli był to twój jedyny sejf

Gdy lista sejfów jest włączona, możesz usunąć ostatni sejf. Potwierdzenie ostrzega, że twoje konto nie będzie wtedy zawierać niczego. **Twoje sejfy** mówi **Jeszcze brak sejfu**, a **Utwórz pierwszy** zaczyna nowy sejf, który staje się domyślny.

## Dalsze kroki

- @doc(vaults.create, "Utwórz sejf"), aby zacząć od nowa.
- Przeczytaj @doc(concepts.model), aby dowiedzieć się, jak sejfy wpisują się w resztę Monici.
