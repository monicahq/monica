---
id: security.passkeys
title: Dodawanie i usuwanie kluczy dostępu
description: Dodaj klucz dostępu do konta, nadaj mu nazwę, którą rozpoznasz, i usuń go, gdy nie używasz już tego urządzenia.
slug: dodawanie-i-usuwanie-kluczy-dostepu
section: twoje-konto-i-bezpieczenstwo
last_updated: 2026-11-01
---

# Dodawanie i usuwanie kluczy dostępu

Klucz dostępu jest przechowywany na telefonie, komputerze lub kluczu bezpieczeństwa i odblokowywany odciskiem palca, twarzą albo kodem PIN urządzenia. Nie ma niczego do wpisywania, więc nie da się go wyłudzić. Po dodaniu możesz @doc(signin.passkey, "logować się nim").

Klucze dostępu wymagają bezpiecznego połączenia, czyli adresu zaczynającego się od `https`. Bez niego wiersz **Klucze dostępu** w ustawieniach bezpieczeństwa mówi **Niedostępne**, a po otwarciu wyjaśnia dlaczego i nie oferuje niczego więcej.

## Dodaj klucz dostępu

::::steps
:::step title="Otwórz ustawienia bezpieczeństwa"
Otwórz swoje ustawienia i wybierz **Bezpieczeństwo i dostęp**.
:::

:::step title="Dodaj go"
Otwórz **Klucze dostępu**, w części **Logowanie**, i wybierz **Dodaj klucz dostępu**. Monica najpierw prosi o potwierdzenie, że to ty.
:::

:::step title="Potwierdź na urządzeniu"
Przeglądarka lub urządzenie prosi o utworzenie klucza dostępu, z użyciem odcisku palca, twarzy albo blokady urządzenia.
:::
::::

Klucz dostępu pojawia się na liście z nazwą urządzenia, na którym się znajduje, oraz z datą dodania i ostatniego użycia. Monica wysyła ci e-mail z tematem **Do twojego konta Monica dodano klucz dostępu**.

Jeśli zamkniesz monit urządzenia, Monica mówi **Nie dodano klucza dostępu. Monit został zamknięty.** Jeśli to urządzenie już go ma, mówi **To urządzenie ma już tutaj klucz dostępu.**

## Zmień nazwę klucza dostępu

Wybierz **Zmień nazwę** przy kluczu dostępu, wpisz nazwę, którą rozpoznasz, na przykład `Laptop służbowy`, i wybierz **Zapisz**.

## Usuń klucz dostępu

Wybierz **Usuń** przy kluczu dostępu, a potem jeszcze raz **Usuń**, aby potwierdzić. To urządzenie już cię nie loguje. Monica wysyła ci e-mail z tematem **Z twojego konta Monica usunięto klucz dostępu**.

:::warning
Jeśli to twój ostatni klucz dostępu, a konto nie ma hasła, jedynym sposobem logowania staje się link wysłany na twój adres e-mail. Monica ostrzega cię przed usunięciem. Jeśli chcesz mieć inny sposób wejścia, najpierw ustaw hasło, jak pokazuje @doc(security.password).
:::

## Logowanie wyłącznie kluczami dostępu

Mając klucz dostępu na urządzeniu, które posiadasz, możesz w ogóle usunąć hasło, więc nie zostaje nic do wyłudzenia. Zobacz @doc(security.password).
