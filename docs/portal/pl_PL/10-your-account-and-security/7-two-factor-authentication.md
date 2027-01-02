---
id: security.two-factor
title: Włączanie uwierzytelniania dwuskładnikowego
description: Dodaj do logowania sześciocyfrowy kod z aplikacji uwierzytelniającej, aby samo skradzione hasło nie otworzyło twojego konta.
slug: uwierzytelnianie-dwuskladnikowe
section: twoje-konto-i-bezpieczenstwo
last_updated: 2026-12-20
---

# Włączanie uwierzytelniania dwuskładnikowego

Hasło można odgadnąć, użyć ponownie lub ukraść. Gdy uwierzytelnianie dwuskładnikowe jest włączone, Monica prosi też o sześciocyfrowy kod z aplikacji w telefonie, kod zmieniający się co trzydzieści sekund, którego nie da się zdobyć na odległość. Ktoś, kto pozna twoje hasło, nadal nie zaloguje się bez twojego telefonu.

Potrzebujesz aplikacji uwierzytelniającej w telefonie, działa każda. Klucz bezpieczeństwa robi to samo bez kodu, jak wyjaśniono poniżej.

## Włącz je

::::steps
:::step title="Otwórz ustawienia bezpieczeństwa"
Otwórz swoje ustawienia i wybierz **Bezpieczeństwo i dostęp**. W części **Logowanie** otwórz **Uwierzytelnianie dwuskładnikowe**, a obok **Aplikacja uwierzytelniająca** wybierz **Włącz**. Monica najpierw prosi o potwierdzenie, że to ty.

::screenshot{label="Sekcja Uwierzytelnianie dwuskładnikowe w ustawieniach bezpieczeństwa, z wierszem Aplikacja uwierzytelniająca i przyciskiem Włącz" src="1-settings.security.index.webp"}
:::

:::step title="Sparuj aplikację"
W aplikacji uwierzytelniającej dodaj konto i skieruj aparat na kwadrat, który pokazuje Monica. Bez aparatu wpisz klucz widoczny pod napisem **Nie masz kamery? Wpisz to w aplikacji.**
:::

:::step title="Sprawdź, że działa"
Wpisz sześć cyfr z aplikacji w polu **Kod sześciocyfrowy**, a potem wybierz **Włącz**.
:::

:::step title="Zapisz kody odzyskiwania"
Monica pokazuje osiem kodów odzyskiwania. Zapisz je teraz: pokazywane są tylko raz. @doc(security.recovery-codes) je wyjaśnia.
:::
::::

Nic się nie zmienia na koncie, dopóki kod nie zostanie przyjęty, więc nie możesz się zablokować podczas konfiguracji. Jeśli Monica mówi **Ten kod jest nieprawidłowy.**, sprawdź, czy aplikacja pokazuje aktualny kod, i spróbuj ponownie.

## Logowanie przy włączonej ochronie

Po haśle, linku do logowania lub zewnętrznej usłudze Monica pokazuje **Jeszcze jeden krok**. Wpisz kod z aplikacji w polu **Kod sześciocyfrowy** i wybierz **Zweryfikuj**.

Monica nie prosi o kod po użyciu klucza dostępu, ponieważ klucz dostępu potwierdza już, że masz urządzenie i że potrafisz je odblokować.

Jeśli zgubisz telefon, wpisz w tym samym polu jeden ze swoich kodów odzyskiwania. Każdy działa raz.

## Użyj klucza bezpieczeństwa zamiast kodu

Klucz bezpieczeństwa to coś, czego dotykasz, a nie kod, który wpisujesz: mały klucz USB lub NFC albo czytnik linii papilarnych lub blokada ekranu komputera lub telefonu. To drugi krok po haśle, dokładnie jak aplikacja, i możesz użyć jednego, drugiego albo obu.

W części **Bezpieczeństwo i dostęp** otwórz **Uwierzytelnianie dwuskładnikowe**, a obok **Klucze bezpieczeństwa** wybierz **Dodaj klucz bezpieczeństwa**, a potem postępuj zgodnie z prośbami przeglądarki. Pierwszy dodany klucz włącza uwierzytelnianie dwuskładnikowe i daje kody odzyskiwania, tak samo jak aplikacja.

Przy logowaniu **Jeszcze jeden krok** oferuje **Użyj klucza bezpieczeństwa lub klucza dostępu**. Dotknij klucza albo odblokuj urządzenie, gdy poprosi o to przeglądarka.

Jeśli usuniesz ostatni klucz, a żadna aplikacja nie jest sparowana, uwierzytelnianie dwuskładnikowe się wyłącza, a kody odzyskiwania przestają działać.

Klucz bezpieczeństwa tylko dodaje krok po haśle. Klucz dostępu zastępuje hasło i loguje samodzielnie: wyjaśnia to @doc(security.passkeys).

## Wyłącz je

W części **Bezpieczeństwo i dostęp** otwórz **Uwierzytelnianie dwuskładnikowe**, wybierz **Wyłącz**, a potem potwierdź.

:::warning
Wyłączenie usuwa sparowanie z aplikacją i twoje kody odzyskiwania. Ponownie loguje cię samo hasło, chyba że do konta dodano klucz bezpieczeństwa: Monica nadal o niego prosi, a twoje kody odzyskiwania nadal działają. Aby włączyć je z powrotem, parujesz aplikację od początku.
:::

Monica nie wysyła e-maila, gdy uwierzytelnianie dwuskładnikowe jest włączane lub wyłączane.
