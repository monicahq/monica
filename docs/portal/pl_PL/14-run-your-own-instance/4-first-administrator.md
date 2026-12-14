---
id: admin.first-administrator
title: Zostań administratorem
description: Wyznacz pierwszego administratora swojej instancji z wiersza poleceń, a potem przyznawaj i wycofuj dostęp administratora w panelu administracyjnym.
slug: zostan-administratorem
section: uruchom-wlasna-instancje
last_updated: 2026-12-05
---

# Zostań administratorem

Nowa instancja nie ma administratora. Ta strona pokazuje, jak wyznaczyć pierwszego z wiersza poleceń oraz jak później dać ten sam dostęp komuś innemu albo go odebrać.

*Dla osób prowadzących samodzielnie hostowaną instancję.*

## Dlaczego potrzebujesz polecenia

Nikt nie zostaje administratorem przez rejestrację, nawet pierwsza osoba, która utworzy konto. Dopóki nie uruchomisz poniższego polecenia, @doc(admin.overview, "panel administracyjny") odpowiada wszystkim „nie znaleziono”.

Polecenie działa tylko na koncie, które już istnieje, więc najpierw tworzysz własne, tak samo jak każdy inny.

:::note
Jedynym wyjątkiem jest konto przykładowe. Zasilenie bazy danych na instancji, która nie jest produkcyjna, tworzy Monicę Geller i czyni ją administratorką.
:::

## Wyznacz pierwszego administratora

::::steps
:::step title="Utwórz swoje konto"
Otwórz swoją instancję w przeglądarce i zarejestruj się. @doc(start.create-account) przeprowadza cię przez to.
:::

:::step title="Uruchom polecenie"
Na serwerze, z folderu, w którym zainstalowano Monicę, uruchom polecenie z adresem, którym się zarejestrowano:

```
php artisan monica:make-administrator --email=monica.geller@centralperk.example
```

`--email` to jedyna opcja. Wielkość liter w adresie nie ma znaczenia.
:::

:::step title="Otwórz panel administracyjny"
Odśwież Monicę w przeglądarce. W górnym pasku, obok **Ustawienia konta**, stoi teraz przycisk **Panel administracyjny**. Wybierz go.
:::
::::

Gdy się udało, polecenie odpowiada twoim imieniem i nazwiskiem:

```
Monica Geller now administers this instance.
```

Odmawia w dwóch przypadkach i w żadnym nic nie zmienia:

| Polecenie odpowiada | Co to znaczy |
| --- | --- |
| `Nobody on this instance uses the address rachel.green@fortunata.example.` | Żadne konto nie ma tego adresu. Sprawdź pisownię albo najpierw się zarejestruj. |
| `Monica Geller already administers this instance.` | Ta osoba jest już administratorem. |

## Przyznaj dostęp administratora komuś innemu

Gdy jesteś w środku, wiersz poleceń nie jest już potrzebny. Osoba musi już mieć konto w twojej instancji, bo nikt nie jest zapraszany do panelu administracyjnego z zewnątrz.

::::steps
:::step title="Otwórz listę administratorów"
W panelu administracyjnym wybierz **Administratorzy**.
:::

:::step title="Rozpocznij przyznawanie"
W części **Dodaj administratora** wybierz **Przyznaj dostęp administratora**.
:::

:::step title="Wskaż osobę"
Wpisz adres konta tej osoby w polu **Ich adres**, a potem wybierz **Przyznaj**.
:::
::::

Przycisk **Panel administracyjny** pojawia się u tej osoby od następnej strony. Lista pokazuje, kto przyznał dostęp i kiedy. Dla pierwszego administratora widnieje „wyznaczony z konsoli”.

Zanim go przyznasz, wiedz, co dajesz. Administrator może wyszukać dowolne konto, dezaktywować je lub usunąć oraz zmieniać sposób działania całej instancji. Nie może zobaczyć, co znajduje się w sejfie. @doc(admin.overview) opisuje te granice.

Jeśli adres do nikogo nie należy, formularz odpowiada „Nikt na tej instancji nie używa tego adresu.”

## Odbierz dostęp administratora

:::warning
Wycofanie dostępu działa natychmiast. Osoba traci każdy ekran panelu administracyjnego, także ten, który ma już otwarty.
:::

Na ekranie **Administratorzy** wybierz **Wycofaj** przy danej osobie, a potem **Wycofaj to**. Jej własne konto i wszystko w nim pozostaje bez zmian. Możesz przyznać dostęp ponownie później.

Dwie zasady chronią instancję przed utratą ostatniego administratora:

- Nie możesz wycofać własnego dostępu. Twój wiersz mówi **To ty** i nie ma przycisku. Musi to zrobić inny administrator.
- Dopóki na liście jest tylko jeden administrator, nikt nie ma przycisku **Wycofaj**, a ekran mówi: „W tej instancji jest jeden administrator, więc nikomu nie można odebrać dostępu. Najpierw nadaj go drugiej osobie.”

Jeśli kiedykolwiek utracisz dostęp do jedynego konta administratora, uruchom polecenie ponownie dla innego konta.

## Gdy administrator jest dezaktywowany

Administrator, którego konto zdezaktywowano (zobacz @doc(admin.accounts)), nie może się zalogować, więc nie dotrze do panelu administracyjnego. Pozostaje na liście **Administratorzy**, oznaczony jako **Nie może się zalogować**. Jego dostęp jest zachowany, nie wycofany: działa znowu, gdy tylko konto zostanie aktywowane ponownie.

Nie możesz też dezaktywować własnego konta, z tego samego powodu.

Dalej przeczytaj @doc(admin.overview), aby zobaczyć, co robi każda część, a potem przejrzyj @doc(admin.configuration, "ustawienia instancji").
