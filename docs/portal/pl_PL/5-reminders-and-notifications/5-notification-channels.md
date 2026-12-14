---
id: notifications.channels
title: Wybierz, jak chcesz dostawać powiadomienia
description: Włącz lub wyłącz kanały powiadomień w aplikacji, e-mailem, przez Telegram i SMS-em oraz wyślij test, aby zobaczyć, co przychodzi.
slug: wybierz-jak-chcesz-dostawac-powiadomienia
section: przypomnienia-i-powiadomienia
last_updated: 2026-10-29
---

# Wybierz, jak chcesz dostawać powiadomienia

Kanał to sposób, w jaki Monica może się z tobą skontaktować. Każde przypomnienie, którego termin nadszedł, wychodzi raz na każdym włączonym kanale, więc kanały wybierasz raz, a nie dla każdego przypomnienia.

Aby je zobaczyć, otwórz ustawienia i wybierz **Powiadomienia**.

::screenshot{label="Ekran ustawień Powiadomienia, z włączonymi kanałami W aplikacji i E-mail, każdy z przyciskiem Wyślij test i podglądem tego, co przychodzi" src="1-settings.notifications.index.webp"}

## Kanały

- **W aplikacji.** Karta wsuwa się w prawym dolnym rogu dowolnej strony, na której jesteś, i zostaje, dopóki jej nie zamkniesz. Dociera do ciebie tylko wtedy, gdy korzystasz z Monici. Jest włączony od początku.
- **E-mail.** Jeden e-mail na powiadomienie, wysyłany na adres, którego używasz do logowania. Jest włączony od początku.
- **Telegram.** Wiadomość w rozmowie z botem Monici.
- **SMS.** Krótka wiadomość tekstowa na podany numer telefonu.

Telegram i SMS-y pojawiają się tylko wtedy, gdy osoba prowadząca twoją Monicę je skonfigurowała. Jeśli ich nie widzisz, twoja instancja ich nie oferuje.

Każdy kanał obsługuje przypomnienia, których termin nadszedł, oraz dzienne podsumowanie, jeśli o nie poprosisz.

## Włącz lub wyłącz kanał

Użyj przełącznika obok nazwy kanału. Monica zapisuje zmianę od razu.

Gdy kanał jest jedynym, który jeszcze działa, uwaga pod nim o tym mówi, bo jego wyłączenie oznacza, że nic do ciebie nie dotrze. Nadal możesz go wyłączyć: Monica nadal zapisuje twoje przypomnienia, a widzisz je po otwarciu aplikacji.

## Czego wyłączenie e-maila nie zatrzymuje

Kanał E-mail obsługuje tylko przypomnienia i dzienne podsumowanie. E-maile dotyczące twojego konta zawsze trafiają na adres, którego używasz do logowania, niezależnie od tego, co mówi ten ekran: linki do logowania, zmiany hasła, ostrzeżenia dotyczące bezpieczeństwa i e-mail informujący, że Monica wyłączyła kanał.

## Sprawdź, czy kanał działa

Wybierz **Wyślij test** przy kanale. Monica mówi **Wiadomość testowa jest w drodze.** i wysyła ją tylko tym kanałem. Jeśli kanał ją odrzuci, Monica pokazuje, co zwrócił.

## Połącz Telegram

::::steps
:::step title="Rozpocznij połączenie"
W części **Telegram** wybierz **Połącz Telegram**. Telegram otwiera rozmowę z botem Monici.
:::

:::step title="Rozpocznij rozmowę"
W Telegramie rozpocznij rozmowę z botem. Bot mówi Monice, dokąd wysyłać, więc nie ma nic do wpisywania.
:::

:::step title="Sprawdź połączenie"
Po powrocie do **Powiadomienia** Telegram mówi **Połączono** i jest dla ciebie włączony. Wybierz **Wyślij test**.
:::
::::

Aby później wysyłać do innej rozmowy w Telegramie, wybierz **Połącz inną rozmowę**.

## Połącz telefon dla SMS-ów

Dostawca SMS-ów przyjmuje każdy numer, nawet błędny, więc Monica prosi o potwierdzenie, że numer jest twój, zanim cokolwiek wyśle.

::::steps
:::step title="Wpisz numer"
W części **SMS** wpisz swój numer w polu **Numer telefonu**, z kodem kraju, na przykład `+1 212 555 0120`.
:::

:::step title="Poproś o kod"
Wybierz **Wyślij mi kod**. Monica wysyła na numer sześciocyfrowy kod SMS-em.
:::

:::step title="Wpisz kod z powrotem"
W polu **Kod** wpisz kod, a potem wybierz **Potwierdź**. Domyślnie kod działa 10 minut, a masz pięć prób. Jeśli wygasł albo wykorzystano próby, wybierz **Wyślij kolejny kod**: nowy kod zastępuje stary. Możesz prosić raz na minutę, a łącznie o trzy kody dla jednego numeru.
:::

:::step title="Włącz kanał"
Włącz kanał, a potem wybierz **Wyślij test**.
:::
::::

:::warning
Użyj numeru, który należy tylko do ciebie. Każdy, kto może czytać wiadomości na nim, przeczyta wszystko, co mówi ci Monica.
:::

## Usuń numer lub rozmowę w Telegramie

Gdy zmieniasz telefon albo przestajesz używać Telegramu, wybierz **Usuń konfigurację** pod kanałem. Monica prosi o potwierdzenie, a potem usuwa numer albo zapomina rozmowę i wyłącza kanał. Nic więcej tam nie jest wysyłane, nawet powiadomienie, które czekało. Aby znów użyć kanału, skonfiguruj go od początku.

Jeśli SMS-y nie są już oferowane na twoim koncie, komunikat mówiący, że twój numer jest zachowany, oferuje **Usuń numer**.

## Gdy Monica wyłącza kanał

Jeśli na kanale nic nie dotrze kilka razy z rzędu, Monica wyłącza go i wysyła ci o tym e-mail. Kanał mówi wtedy **Wyłączony po tym, jak przestał działać**, wraz z tym, co zwrócił. Usuń przyczynę, na przykład zmieniony numer telefonu, a potem włącz go ponownie. @doc(reminders.how-they-work) wyjaśnia ponowne próby.

## Godziny ciszy i dzienne podsumowanie

Wstrzymywanie powiadomień w nocy albo składanie powiadomień z całego dnia w jedno podsumowanie ustawia się dziś przez [API](/docs/api). Ten ekran jeszcze ich nie zmienia.

## Dalsze kroki

- @doc(notifications.inbox, "Czytaj powiadomienia w aplikacji").
- @doc(reminders.create, "Ustaw przypomnienie"), aby wypróbować swoje kanały.
