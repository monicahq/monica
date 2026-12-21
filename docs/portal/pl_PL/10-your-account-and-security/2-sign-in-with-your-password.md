---
id: signin.password
title: Logowanie hasłem
description: Zaloguj się adresem e-mail i hasłem, zdecyduj, czy pozostać zalogowanym, i dowiedz się, co mówi Monica, gdy odmawia.
slug: logowanie-haslem
section: twoje-konto-i-bezpieczenstwo
last_updated: 2026-12-20
---

# Logowanie hasłem

Zaloguj się adresem e-mail i hasłem, które wybrano przy tworzeniu konta.

::::steps
:::step title="Otwórz ekran logowania"
Przejdź do swojej Monici, na przykład monicahq.com. Otwiera się ekran **Witaj ponownie**.

::screenshot{label="Formularz logowania z polami Adres e-mail, Hasło, Pamiętaj mnie przez 30 dni, odnośnikiem Nie pamiętasz hasła? i przyciskiem Kontynuuj" src="1-auth.login.new.webp"}
:::

:::step title="Wpisz swoje dane"
Wpisz swój **Adres e-mail** i swoje **Hasło**.
:::

:::step title="Wybierz, czy pozostać zalogowanym"
Pole **Pamiętaj mnie przez … dni** jest domyślnie zaznaczone. Pokazuje liczbę dni, przez które twoja Monica utrzymuje cię zalogowanego, czyli 400, chyba że osoba ją prowadząca wybrała inną liczbę. Zostaw je zaznaczone na komputerze, z którego korzystasz tylko ty, a na komputerze współdzielonym lub publicznym odznacz je.
:::

:::step title="Kontynuuj"
Wybierz **Kontynuuj**. Jeśli włączono uwierzytelnianie dwuskładnikowe, Monica poprosi następnie o kod, jak opisuje @doc(security.two-factor).
:::
::::

## Gdy Monica odmawia

Monica mówi **Te dane uwierzytelniające nie zgadzają się z naszymi zapisami.** Mówi tak samo, niezależnie od tego, czy adres jest nieznany, hasło jest błędne, czy konta nie można używać. To celowe: inny komunikat zdradzałby obcej osobie, które adresy mają konto.

Za każdym razem, gdy ktoś poda błędne hasło do istniejącego konta, Monica wysyła jego właścicielowi e-mail z tematem **Nieudana próba zalogowania na twoje konto Monica**. Jeśli to była twoja próba, możesz go zignorować. Jeśli nie, zobacz @doc(security.suspicious-activity).

Po pięciu nieudanych próbach z tego samego miejsca dla tego samego adresu Monica na chwilę przestaje przyjmować kolejne i mówi **Zbyt wiele prób zalogowania. Spróbuj ponownie za … sekund.** Poczekaj, a potem spróbuj jeszcze raz.

## Inne sposoby logowania

- @doc(signin.magic-link), jeśli wolisz nie wpisywać hasła.
- @doc(signin.passkey), jeśli go dodano.
- @doc(signin.forgot-password), jeśli już go nie pamiętasz.
