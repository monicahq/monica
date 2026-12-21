---
id: templates.import-export
title: Udostępnij szablon jako plik
description: Wyeksportuj szablon lub jedną sekcję jako plik i zaimportuj go na inne konto lub do innej instancji.
slug: udostepnij-szablon-jako-plik
section: szablony-i-personalizacja
last_updated: 2026-12-20
---

# Udostępnij szablon jako plik

Wyeksportuj szablon albo pojedynczą sekcję jako plik i zaimportuj go na inne konto, na monicahq.com lub w dowolnej innej instancji. Użyj tego, aby przenieść zbudowany szablon na nowe konto, dać go jednej osobie albo zachować kopię struktury, której dopracowanie zajęło sporo czasu.

## Co zawiera plik

Plik zawiera tylko strukturę: każdą stronę, sekcję i pole, w ułożonej przez ciebie kolejności, oraz listy wartości, z których pola wybierają. Nigdy nie zawiera kontaktów, notatek, przypomnień, plików ani zdjęć. Pole o nazwie **Pseudonim** jest eksportowane, ale pseudonimy, które w nim zapisano, nie.

:::note
Etykiety podróżują razem z plikiem. Jeśli pole nazwano od czyjegoś imienia, zmień jego nazwę, zanim plik opuści konto.
:::

## Eksportuj szablon

Eksportować można tylko szablon, który ma opublikowaną wersję.

::::steps
:::step title="Otwórz ekran udostępniania"
Otwórz szablon w ustawieniach, otwórz menu przycisku **Utwórz nową wersję** i wybierz **Udostępnij na rynku**, co brzmi **Eksportuj szablon**, gdy rynek nie jest otwarty na twoim koncie. Ekran **Udostępnij Przyjaciele**, z nazwą twojego szablonu, oferuje dwa sposoby udostępniania.
:::

:::step title="Otwórz plik"
W części **Eksportuj plik** wybierz **Zobacz, co jest w środku**, aby najpierw przeczytać plik, albo **Eksportuj szablon**, aby przejść od razu do niego.

::screenshot{label="Ekran udostępniania Podstawowego kontaktu, z częściami Eksportuj plik, Opublikuj na rynku i Co nigdy nie wychodzi, tak czy inaczej" src="1-settings.templateShare.index.webp"}
:::

:::step title="Zachowaj go"
Wybierz **Pobierz plik**, aby go zapisać, albo **Skopiuj do schowka**.
:::
::::

Plik to plik JSON nazwany od szablonu i jego wersji, na przykład `przyjaciele-v1.json`.

## Eksportuj jedną sekcję

Opublikowana sekcja może podróżować osobno, aby dodać ją do szablonu, który ktoś już ma. Przy sekcji w kreatorze wybierz **Udostępnij tę sekcję**, a potem wyeksportuj ją w ten sam sposób.

## Importuj szablon

::::steps
:::step title="Otwórz ekran importu"
W części **Szablony** wybierz **Importuj plik**.
:::

:::step title="Wklej plik"
Otwórz plik `.json` w edytorze tekstu, skopiuj całość i wklej ją w polu **Plik**, razem z zewnętrznymi nawiasami klamrowymi.

::screenshot{label="Ekran Importuj szablon, z polem do wklejenia pliku i przyciskiem Sprawdź ten plik" src="2-settings.templateImport.new.webp"}
:::

:::step title="Sprawdź go"
Wybierz **Sprawdź ten plik**. Monica czyta go, niczego nie importując, i mówi albo **Ten plik można zaimportować**, z nazwą, jaką przyjmie, jego strukturą i listami wartości, które przynosi, albo **Tego pliku nie można zaimportować**, z powodem.
:::

:::step title="Zaimportuj go"
Wybierz **Importuj jako wersję roboczą**.
:::
::::

Monica wyświetla komunikat **Szablon został zaimportowany**. Przychodzi jako wersja robocza i nic nie jest oferowane kontaktowi, dopóki go nie opublikujesz, jak pokazuje @doc(templates.change). Import nigdy nie rusza kontaktu, który już masz.

## Gdy plik spotyka się z tym, co już masz

- **Nazwa** zostaje taka, jaka jest, nawet jeśli masz już szablon o tej nazwie. Identyfikator URL dostaje dopisany numer, jeśli jest zajęty, na przykład `przyjaciele-2`.
- **Lista wartości**, którą już masz, pod tym samym kluczem, jest używana ponownie, zamiast być tworzona dwa razy.
- **Rodzaj profilu**, który już masz, jest używany ponownie. Brakujący zostaje utworzony.
- **Sekcje** są zawsze tworzone na nowo.

## Importuj jedną sekcję

Sekcja jest importowana na stronę wersji roboczej. Otwórz wersję roboczą w kreatorze, przejdź na stronę, do której należy, i wybierz **Importuj sekcję**. Reszta działa jak przy szablonie: wklej, sprawdź, a potem **Umieść to na tej stronie**. Ląduje na końcu strony.

## Dalsze kroki

- Przeczytaj @doc(marketplace.overview) o udostępnianiu wszystkim.
