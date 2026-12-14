---
id: admin.moderation
title: Moderuj zgłoszenia na rynek
description: Przeczytaj, co ktoś wysłał na rynek, wpuść to do katalogu albo odrzuć z podaniem powodu i dowiedz się, co otrzymuje autor.
slug: moderuj-zgloszenia-na-rynek
section: uruchom-wlasna-instancje
last_updated: 2026-12-05
---

# Moderuj zgłoszenia na rynek

Nic nie trafia na rynek twojej instancji, zanim administrator tego nie przeczyta. Ta strona pokazuje, gdzie czekają zgłoszenia, jak zaakceptować lub odrzucić jedno z nich i co otrzymuje autor.

*Dla administratorów instancji.*

@doc(marketplace.overview, "Rynek") to publiczny katalog szablonów i sekcji, które ludzie zbudowali i oferują wszystkim innym w instancji.

## Kolejka na razie jest pusta

Ludzie nie mogą jeszcze niczego zgłaszać. Ekran, na którym ktoś udostępnia szablon, mówi **Tworzenie oferty nie jest jeszcze dostępne**, a żadne ustawienie instancji nie otwiera tego wcześniej. Dopóki publikowanie nie zostanie zbudowane, **Przegląd rynku** pokazuje **Nic nie czeka**, a wszystko poniżej opisuje, co zrobisz, gdy zgłoszenia zaczną napływać.

Sam katalog jest wstrzymany przez flagę `marketplace`. @doc(admin.flags) wyjaśnia, jak włącza się flagę.

## Gdzie czekają zgłoszenia

W panelu administracyjnym wybierz **Przegląd rynku**, w części **Do obsłużenia**. **Przegląd** też mówi, ile zgłoszeń czeka, i zawiera link o nazwie **Otwórz moderację**.

Lista zawiera każdą wersję, która czeka na decyzję, od najstarszej. Każdy autor wysyła wersję oferty, więc oferta, która jest już w katalogu, wraca tutaj za każdym razem, gdy jej autor wyśle nową wersję. Wiersz podaje nazwę oferty, jej autora, kategorię, numer wersji, dzień wysłania i jak długo czeka.

## Przeczytaj zgłoszenie

::::steps
:::step title="Otwórz zgłoszenie"
Wybierz **Przeczytaj** w jego wierszu. Górna część ekranu powtarza autora, kategorię, wersję i dzień zgłoszenia.
:::

:::step title="Przeczytaj, co mówi autor"
**Co mówi autor** zawiera **Podsumowanie** i **Opis**, które ludzie przeczytają w katalogu. Gdy autor wyjaśnił aktualizację, **Co się zmieniło w tej wersji** ją pokazuje.
:::

:::step title="Przeczytaj, co ludzie zainstalują"
**Co ludzie zainstalują** pokazuje strukturę, którą ta wersja kopiuje do konta, dokładnie tak, jak ją zgłoszono. Jest pokazana jako tekst ustrukturyzowany (JSON), nie jako podgląd szablonu. Sprawdź, czy zgadza się z opisem i czy żadne pole nie zawiera czegoś, co nie powinno być publiczne.
:::

:::step title="Zdecyduj"
**Twoja decyzja** zawiera dwa wybory opisane niżej.
:::
::::

:::warning
Decyzja jest ostateczna. Gdy wersja zostanie zaakceptowana lub odrzucona, ekran mówi tylko, kto zdecydował, a panel administracyjny nie ma sposobu, aby to cofnąć.
:::

## Wpuść do katalogu

Wybierz **Wpuść do katalogu**. Monica potwierdza komunikatem **Jest w katalogu.**

- Wersja staje się tą, którą ludzie instalują z katalogu, od tej chwili.
- Nikt, kto ma wcześniejszą wersję, nie jest przenoszony. Kopia, którą ktoś już zainstalował, pozostaje dokładnie taka, jaka jest.
- Autor dostaje e-mail zatytułowany nazwą oferty, po której następuje **jest na rynku**. Wymienia zatwierdzoną wersję i zawiera przycisk **Zobacz to na rynku**.

## Odrzuć

Wpisz powód w **Dlaczego zostaje odrzucone**, a potem wybierz **Odrzuć tę wersję**. Powód jest wymagany, a autor czyta go słowo w słowo, więc napisz to, co musiałby poprawić.

Na przykład Ross Geller zgłasza wersję 2 szablonu o nazwie Koledzy z muzeum, a jedno pole prosi o adres domowy, którego opis nigdzie nie wspomina. Możesz napisać: „Pole Adres domowy nie jest wspomniane w opisie. Usuń je albo wyjaśnij, do czego służy, a potem wyślij nową wersję.”

- Wersja pozostaje poza katalogiem.
- Gdy wcześniejsza wersja tej samej oferty jest już w katalogu, ta wcześniejsza tam zostaje, a ludzie nadal ją instalują.
- Autor dostaje e-mail, który mówi, że wersji nie przyjęto, i pokazuje twój powód. Mówi też, że nic z tego, co autor zbudował, nie zostało ruszone i nic nie zostało usunięte z jego konta.

Autor odpowiada na odrzucenie, zgłaszając nową wersję, która wraca do tej kolejki.

## Co jest zachowywane

Obie decyzje są zapisywane na ekranie **Dziennik administratora**, z twoim imieniem, numerem wersji i nazwą oferty. Oferta zachowuje też nazwę administratora, który zdecydował, co widzi inny administrator, gdy otwiera wersję już rozstrzygniętą.

## Dalsze kroki

- @doc(admin.overview)
- @doc(admin.flags)
- @doc(admin.other-areas)
