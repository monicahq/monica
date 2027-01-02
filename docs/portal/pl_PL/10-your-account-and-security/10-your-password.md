---
id: security.password
title: Zmiana, ustawienie i usunięcie hasła
description: Zmień hasło, gdy je znasz, ustaw je, jeśli konto go nie ma, albo usuń je i polegaj na innych sposobach logowania.
slug: twoje-haslo
section: twoje-konto-i-bezpieczenstwo
last_updated: 2026-12-20
---

# Zmiana, ustawienie i usunięcie hasła

Otwórz swoje ustawienia i wybierz **Bezpieczeństwo i dostęp**. W części **Logowanie** otwórz **Hasło**. Zobaczysz to, co dotyczy twojego konta: formularz zmiany hasła, formularz jego ustawienia albo sposób na jego usunięcie. Każda zmiana najpierw prosi o potwierdzenie, że to ty, hasłem, kluczem dostępu albo linkiem wysłanym e-mailem przez Monicę, a potem Monica domyślnie nie pyta o to ponownie przez trzy godziny.

Wybierz hasło, którego nie używasz nigdzie indziej. Długie hasło jest lepsze niż skomplikowane.

## Zmień hasło

::::steps
:::step title="Wpisz obecne"
Wpisz je w polu **Aktualne hasło**.

::screenshot{label="Sekcja Hasło w ustawieniach bezpieczeństwa, z polami aktualnego, nowego i potwierdzonego hasła oraz przyciskiem Zapisz" src="1-settings.security.index.webp"}
:::

:::step title="Wpisz nowe"
Wpisz je w polu **Nowe hasło** i jeszcze raz w polu **Potwierdź nowe hasło**. Musi mieć co najmniej 12 znaków, w tym wielkie i małe litery, cyfrę i symbol, i nie może być hasłem znanym z wycieku danych.
:::

:::step title="Zapisz"
Wybierz **Zapisz**.
:::
::::

Monica mówi **Twoje hasło zostało zmienione.** Sesja trwa dalej, a następnym razem wpisujesz nowe hasło. Monica wysyła ci e-mail z tematem **Twoje hasło do Monica zostało zmienione**. **Ostatnia zmiana** pod formularzem mówi, kiedy hasło zmieniono po raz ostatni.

Zmiana hasła wylogowuje cię w każdej innej przeglądarce, w której masz otwartą sesję. Połączone aplikacje i klucze API nadal działają.

Jeśli nie pamiętasz obecnego hasła, skorzystaj zamiast tego z @doc(signin.forgot-password).

## Ustaw hasło

Konto utworzone przez zewnętrzną usługę lub klucz dostępu nie ma hasła. Wiersz **Hasło** mówi wtedy **Nieustawione**, a po otwarciu **To konto nie ma hasła.** Aby je dodać, wpisz je w polach **Nowe hasło** i **Potwierdź nowe hasło**, zgodnie z tymi samymi zasadami, i wybierz **Ustaw hasło**.

Monica mówi **Twoje hasło zostało ustawione.** i wysyła ci e-mail z tematem **Na twoim koncie Monica ustawiono hasło**.

## Usuń hasło

Hasło to jedyna rzecz, którą ktoś może od ciebie wyłudzić. Jeśli logujesz się kluczem dostępu albo zewnętrzną usługą, możesz się bez niego obejść.

::::steps
:::step title="Zacznij"
Wybierz **Usuń hasło**.
:::

:::step title="Potwierdź"
Przeczytaj ostrzeżenie, a potem jeszcze raz wybierz **Usuń hasło**. Aby zrezygnować, wybierz **Zachowaj moje hasło**.
:::
::::

Monica mówi **Twoje hasło zostało usunięte.** i wysyła ci e-mail z tematem **Twoje hasło do Monica zostało usunięte**. Twoje klucze dostępu, połączona usługa i link wysłany na twój adres e-mail nadal cię logują. Hasło możesz ustawić ponownie w dowolnej chwili.

Ta opcja pojawia się tylko wtedy, gdy konto ma inny sposób wejścia. W przeciwnym razie Monica odmawia, na przykład: **Najpierw dodaj klucz dostępu. Usunięcie hasła bez niego zostawiłoby tylko link wysyłany e-mailem.**
