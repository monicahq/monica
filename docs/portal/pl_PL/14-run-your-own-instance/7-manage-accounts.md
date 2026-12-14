---
id: admin.accounts
title: Zarządzaj kontami
description: Znajdź konto w panelu administracyjnym, zmień jego limit miejsca lub dostęp bezterminowy, zablokuj właścicielowi logowanie, przełącz dla niego flagę albo usuń je na stałe.
slug: zarzadzaj-kontami
section: uruchom-wlasna-instancje
last_updated: 2026-12-05
---

# Zarządzaj kontami

W panelu administracyjnym możesz znaleźć dowolne konto w swojej instancji i na nim działać. Ta strona omawia każdą rzecz, którą możesz zrobić, i co zmienia dla osoby, do której konto należy.

*Dla administratorów instancji.*

Widzisz, czym jest konto, nigdy tego, co jest w jego sejfach. @doc(admin.overview) wyjaśnia tę granicę. Wszystko, co tu robisz, jest zapisywane w dzienniku administratora pod twoim imieniem.

## Znajdź konto

W panelu administracyjnym wybierz **Konta**. Lista pokazuje każde konto, od najnowszego, domyślnie po 20 na stronę. Każdy wiersz podaje imię i adres osoby, dzień dołączenia oraz „dezaktywowane” lub „usunięte”, gdy to dotyczy.

Wpisz część adresu lub nazwy w **Adres lub nazwa**, a potem wybierz **Sprawdź**. Listę możesz zawęzić dalej:

- **Stan**: konta, które mogą się logować, dezaktywowane, takie, których osobę usunięto, albo takie, na których nikogo nie ma.
- **Dołączenie**: ostatnie 7 dni, 30 dni lub 12 miesięcy.
- **Flaga**: konta, dla których włączona jest dana flaga.
- **Dostęp**: jak konto ma pełny produkt. Ten filtr nie występuje w samodzielnie hostowanej instancji, która nikogo nie rozlicza.

**Wyczyść** przywraca całą listę. Wybierz nazwę, aby otworzyć konto.

## Przeczytaj stronę konta

**Konto** pokazuje, kiedy je utworzono, ile sejfów i kontaktów zawiera oraz gdzie działa. **Osoba** pokazuje jej imię i nazwisko, adres i to, czy jest potwierdzony, jak się loguje, czy uwierzytelnianie dwuskładnikowe jest włączone i kiedy ostatnio się logowała.

W instancji, która rozlicza ludzi, panel **Płatności** dodaje to, za co konto płaci. Samodzielnie hostowana instancja go nie pokazuje.

:::note
Instancja jest uznawana za hostowaną samodzielnie tylko wtedy, gdy `MONICA_SELF_HOSTED` jest włączone, a domyślnie jest wyłączone. Dopóki go nie włączysz, twoja instancja mierzy przestrzeń i pokazuje ekrany płatności. Zobacz @doc(hosting.configuration).
:::

Gdy konto jest twoje, informuje o tym komunikat. Możesz zmienić własny limit miejsca i dostęp bezterminowy, ale nie możesz stąd dezaktywować ani usunąć siebie.

## Zmień limit miejsca

W części **Limity i dostęp** wiersz **Przestrzeń** pokazuje, ile konto zajmuje, i jego limit, jeśli go ma.

::::steps
:::step title="Otwórz formularz"
Wybierz **Zmień limit**.
:::

:::step title="Wpisz limit"
Wpisz nowy limit w **Limit w bajtach**. Zostaw puste, aby nie było żadnego limitu.
:::

:::step title="Zapisz"
Wybierz **Zapisz limit**.
:::
::::

Limit niższy niż to, co konto już zajmuje, niczego nie usuwa. Odrzuca kolejne wgrywanie, dopóki konto nie wróci poniżej limitu. @doc(reference.limits) wymienia limity, z jakimi konto zaczyna.

W samodzielnie hostowanej instancji żadne konto nie jest mierzone. Wiersz mówi „bez ograniczeń”, a choć przycisk jest, zapisana liczba nie jest stosowana.

## Przyznaj lub wycofaj dostęp bezterminowy

Dostęp bezterminowy daje kontu pełny produkt, bez płatności i bez faktury, tak jakby dokonano jednorazowego zakupu.

W wierszu **Dostęp bezterminowy** wybierz **Przyznaj dostęp na całe życie**, potem **Przyznaj**. Działa od razu.

Aby go odebrać, wybierz **Wycofaj dostęp bezterminowy**, potem **Wycofaj to**. Konto wraca do darmowego planu. Jeśli dostęp został kupiony, zamówienie pozostaje w zapisie, oznaczone jako zwrócone. Nic nie jest usuwane.

W samodzielnie hostowanej instancji limity darmowego planu nie dotyczą nikogo, więc przyciski są, ale przyznanie niczego nie zmienia dla osoby.

## Dezaktywuj konto

Dezaktywacja powstrzymuje osobę przed używaniem Monici bez usuwania czegokolwiek. Użyj jej, gdy musisz kogoś zablokować i możesz chcieć go później wpuścić z powrotem.

:::warning
Dezaktywacja zamyka osobie dostęp natychmiast, na każdym urządzeniu i przez każdy klucz. Nic nie jest usuwane i możesz to cofnąć w dowolnej chwili.
:::

W części **Dezaktywuj to konto** wybierz **Dezaktywuj konto**, potem **Dezaktywuj tę osobę**. Od tej chwili:

- Nie może się zalogować, ani hasłem, ani linkiem wysłanym e-mailem, ani kluczem dostępu, ani przez dostawcę takiego jak Google.
- Otwarta sesja zatrzymuje się przy następnym kliknięciu i odsyła na stronę logowania.
- Jej @doc(security.api-keys, "klucze API") są odrzucane. Dotyczy to także urządzeń, które synchronizują kontakty przez CardDAV, ponieważ używają klucza API.
- Jej @doc(security.assistants, "połączeni asystenci") i @doc(security.mobile-app, "aplikacja mobilna") są odrzucani.

Jej sejfy, kontakty, klucze API i połączenia pozostają tam, gdzie były. Żadne z nich nie jest unieważniane.

Aby to cofnąć, otwórz konto, wybierz **Aktywuj konto ponownie**, potem **Aktywuj tę osobę ponownie**. Może znów się logować, a jej klucze i połączenia działają jak wcześniej.

## Przełącz flagę dla jednego konta

Sekcja **Flagi funkcji** na stronie konta wymienia każdą flagę z przyciskiem **Włącz** lub **Wyłącz**. Flaga przełączona tutaj dotyczy tylko tego konta, dopóki ktoś nie przełączy jej dla wszystkich kont. @doc(admin.flags) wyjaśnia, do czego służą flagi.

## Usuń konto

Usunięcie kasuje konto i wszystko w nim: każdy sejf, każdy kontakt, każdy zapisany plik, każdy klucz API i każdą sesję. W instancji, która rozlicza ludzi, trwająca subskrypcja jest najpierw zatrzymywana, a dni już opłacone nie są zwracane.

Możesz usunąć dowolne konto z wyjątkiem własnego. Aby usunąć swoje, zobacz @doc(account.delete).

:::warning
Usunięcia konta nie można cofnąć. Potem nic nie da się odzyskać, ani tobie, ani osobie. Jeśli chcesz tylko kogoś zablokować, dezaktywuj konto.
:::

::::steps
:::step title="Otwórz potwierdzenie"
Na dole strony konta, w części **Usuń to konto**, wybierz **Usuń konto**.
:::

:::step title="Wpisz adres"
W polu **Adres e-mail** wpisz adres konta dokładnie tak, jak pokazuje go okno, na przykład `rachel.green@fortunata.example`. Wielkość liter nie ma znaczenia. Gdy na koncie nikogo nie ma, okno prosi zamiast tego o **Numer konta**.
:::

:::step title="Potwierdź"
Wybierz **Usuń konto**. Wracasz do listy z komunikatem „Konto zostało usunięte.”
:::
::::

Dziennik administratora zachowuje numer konta i nic więcej o tym, do kogo należało. Jeśli coś pójdzie nie tak, na przykład nie da się połączyć ze Stripe, aby zatrzymać subskrypcję, nic nie jest usuwane, a okno mówi, żeby spróbować ponownie.
