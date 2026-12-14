---
id: security.api-keys
title: Tworzenie klucza API
description: Utwórz klucz, dzięki któremu skrypt, asystent AI lub książka adresowa w telefonie działa w twoim imieniu, i dowiedz się, dlaczego Monica pokazuje go tylko raz.
slug: klucze-api
section: twoje-konto-i-bezpieczenstwo
last_updated: 2026-11-20
---

# Tworzenie klucza API

Klucz API pozwala skryptowi, asystentowi AI lub aplikacji kontaktów w telefonie działać w twoim imieniu, z dokładnie takim dostępem, jaki masz ty. @doc(integrations.overview) wyjaśnia, którego z nich potrzebujesz.

## Utwórz klucz

::::steps
:::step title="Otwórz ustawienia bezpieczeństwa"
Otwórz swoje ustawienia, wybierz **Bezpieczeństwo i dostęp**, otwórz **Klucze API** w części **Co działa w Twoim imieniu** i wybierz **Utwórz klucz**.

::screenshot{label="Sekcja Klucze API w ustawieniach bezpieczeństwa, z przyciskiem Utwórz klucz i bez żadnych kluczy" src="1-settings.security.index.webp"}
:::

:::step title="Nadaj mu nazwę"
W polu **Nazwa** wpisz coś, co rozpoznasz za rok, na przykład `Książka adresowa w telefonie` albo nazwę skryptu.
:::

:::step title="Powiedz, co będzie go używać"
W polu **Co będzie używać tego klucza** wybierz **Skrypt osobisty** lub **Asystent AI**. To tylko pozwala odróżnić twoje klucze na liście i w dziennikach. Nie zmienia niczego w tym, do czego klucz ma dostęp.
:::

:::step title="Zdecyduj o polach wrażliwych"
Zostaw wyłączone **Pozwól temu kluczowi czytać wartości pól oznaczonych jako wrażliwe**, chyba że urządzenie ich potrzebuje. Książkę adresową w telefonie mogą odczytać inne aplikacje w telefonie.
:::

:::step title="Utwórz go"
Wybierz **Utwórz klucz**. Monica najpierw prosi o potwierdzenie, że to ty.
:::
::::

:::warning
Skopiuj klucz teraz, przyciskiem **Skopiuj do schowka**. To jedyny raz, kiedy Monica może go pokazać: przechowuje tylko jego zakodowaną wersję. Jeśli go zgubisz, unieważnij go i utwórz inny.
:::

Klucz nigdy sam nie wygasa. Lista pokazuje, kiedy każdy klucz utworzono i ostatnio użyto.

## Użyj go w telefonie

Otwórz **Aplikacje kontaktów i kalendarza**, po **Klucze API**, aby zobaczyć adres. W aplikacji kontaktów w telefonie lub na komputerze użyj tego adresu, swojego adresu e-mail i klucza API jako hasła. Hasło do konta tam nie działa. [CardDAV i CalDAV](/docs/carddav) prowadzi przez każde urządzenie.

W przypadku skryptów [dokumentacja API](/docs/api) wyjaśnia, jak wysłać klucz.

## Unieważnij klucz

Wybierz **Unieważnij** przy kluczu, a potem potwierdź. Wszystko, co jeszcze go używa, przestaje działać od razu, a klucza nie da się odzyskać.
