---
id: customise.profile-types
title: Utwórz rodzaj profilu
description: Utwórz rodzaj profilu dla rzeczy, które nie są osobami, takich jak rośliny czy firmy, obok wbudowanych Zwierząt.
slug: rodzaj-profilu
section: szablony-i-personalizacja
last_updated: 2026-12-20
---

# Utwórz rodzaj profilu

Profil przechowuje rekord czegoś, co nie jest osobą. Monica zaczyna od jednego rodzaju, **Zwierzęta**, a ty możesz utworzyć inne, takie jak **Rośliny** lub **Firmy**. @doc(profiles.add) wyjaśnia profile, a @doc(concepts.model) to, jak łączą się z kontaktami.

Otwórz ustawienia, a w części **Kontakty i typy** wybierz **Kontakty i nie tylko**. **Kontakty** są wymienione jako pierwsze, z oznaczeniem **Wbudowany**: to rodzaj, który prowadzi każdy sejf, i nie można go usunąć.

## Utwórz rodzaj profilu

::::steps
:::step title="Otwórz formularz"
Wybierz **Utwórz typ profilu**.
:::

:::step title="Nazwij go"
W polu **Nazwa, liczba pojedyncza** wpisz `Roślina`, a w polu **Nazwa, liczba mnoga** wpisz `Rośliny`. **Identyfikator URL** powstaje z nazwy, jeśli zostawisz to pole puste.

::screenshot{label="Formularz tworzenia rodzaju rekordu, z nazwami w liczbie pojedynczej i mnogiej, identyfikatorem, selektorami ikony i koloru oraz polem wyboru dostępności" src="1-settings.entityTypes.new.webp"}
:::

:::step title="Wybierz wygląd"
Wybierz wartości w polach **Ikona** i **Kolor**. Oznaczają ten rodzaj profilu na pasku bocznym sejfu.
:::

:::step title="Utwórz go"
Zostaw włączone **Można tworzyć nowe rekordy tego typu** i wybierz **Utwórz typ**.
:::
::::

Monica wyświetla komunikat **Typ został utworzony**.

:::note
Nowy rodzaj profilu pojawia się na pasku bocznym każdego sejfu, gdy tylko zostanie opublikowany jeden z jego szablonów. Do tego czasu nie ma niczego, od czego nowy profil mógłby zacząć, więc rodzaj pozostaje niewidoczny.
:::

Po zapisaniu profil pojawia się na swojej liście i otwiera się na własnej stronie, na której możesz go czytać i poprawiać. @doc(profiles.add) pokazuje, jak.

## Zmień kolejność, wyłącz albo usuń

- **Zmień kolejność.** Przeciągnij wiersz, aby zmienić kolejność, w jakiej rodzaje pojawiają się na pasku bocznym sejfu.
- **Wyłącz.** Przy rodzaju wyłącz **Można tworzyć nowe rekordy tego typu**. Nikt nie może dodawać nowych, a istniejące profile zostają.
- **Usuń.** Wybierz **Usuń ten typ**, a potem **Usuń typ**. Działa to tylko wtedy, gdy nie istnieje żaden profil tego rodzaju. W przeciwnym razie Monica mówi **Typ nadal zawiera rekordy i zostaje** i sugeruje zamiast tego wyłączenie.

## Dalsze kroki

- @doc(profiles.add, "Prowadź rekord zwierzaka").
