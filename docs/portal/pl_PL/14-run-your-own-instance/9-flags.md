---
id: admin.flags
title: Włączaj i wyłączaj flagi
description: Dowiedz się, czym jest flaga, i włącz ją lub wyłącz dla wszystkich kont albo dla jednego konta, w panelu administracyjnym lub z wiersza poleceń.
slug: flagi
section: uruchom-wlasna-instancje
last_updated: 2026-12-05
---

# Włączaj i wyłączaj flagi

Flaga trzyma funkcję, która jest jeszcze rozwijana, poza zasięgiem wzroku, dopóki jej nie włączysz. Ta strona wyjaśnia, czym są flagi i jak przełączyć jedną dla wszystkich albo dla jednego konta.

*Dla administratorów instancji.*

## Czym jest flaga

Niektóre części Monici trafiają do użytku, zanim są skończone. Każda z nich stoi za flagą, a flaga jest wyłączona, dopóki administrator jej nie włączy. Możesz najpierw wypróbować funkcję na własnym koncie, a potem dać ją wszystkim, gdy jej zaufasz.

:::note
W nowej instancji każda flaga poza `mcp-server` jest wyłączona dla każdego konta. Funkcje stojące za pozostałymi są nieobecne dla wszystkich w twojej instancji, dopóki ich nie włączysz.
:::

Flaga dotyczy wyłącznie gotowości. Nigdy nie zależy od planu i działa tak samo w samodzielnie hostowanej instancji jak gdziekolwiek indziej.

Flagi są tymczasowe. Gdy funkcja jest skończona, nowa wersja Monici daje ją wszystkim, a jej flaga znika. Lista zmienia się więc z wersji na wersję i może być pusta. W chwili pisania zawiera nazwy takie jak `groups`, `carddav` i `vcard-export`. Traktuj je wyłącznie jako przykłady.

## Co widzą ludzie, gdy flaga jest wyłączona

Ten, kto ma wyłączoną flagę, nie widzi nic z danej funkcji: żadnej pozycji menu, żadnego przycisku, żadnej strony. Monica nie pokazuje jej wyszarzonej.

Wyłączenie flagi niczego nie usuwa. Wszystko, co ludzie zrobili za pomocą funkcji, jest zachowane i wraca, gdy flaga zostanie znów włączona.

## Otwórz ekran Flagi funkcji

Wybierz **Panel administracyjny** w górnym pasku, a potem **Flagi funkcji**, w części **Instancja** paska bocznego.

Ekran wymienia każdą flagę po jej nazwie. Pod nazwą wiersz w rodzaju „Włączona dla 3 z 12 kont” mówi, ile kont ją ma. Plakietka mówi **Włączona dla wszystkich kont** lub **Wyłączona dla wszystkich kont**. Jeśli ekran mówi **Nie zadeklarowano żadnej flagi**, każda funkcja twojej instancji jest już dostępna dla wszystkich.

## Przełącz flagę dla wszystkich kont

::::steps
:::step title="Wybierz flagę"
Obok flagi wybierz **Aktywuj dla wszystkich kont**.
:::

:::step title="Przeczytaj, co to robi"
Karta mówi, co za chwilę nastąpi. Wybierz **Aktywuj ją**.
:::

:::step title="Potwierdź, że to ty"
Podaj hasło, użyj klucza dostępu, jeśli go masz, albo wybierz **Wyślij mi link do potwierdzenia**. Przez chwilę nie pojawia się ponowna prośba.
:::
::::

Funkcja pojawia się dla każdego konta od następnej strony, jaką każda osoba otworzy. Konta utworzone później też ją mają.

Aby to cofnąć, wybierz **Dezaktywuj dla wszystkich kont**, potem **Dezaktywuj ją**.

:::warning
Dezaktywacja flagi dla wszystkich kont odbiera funkcję wszystkim naraz, od następnej otwartej strony. Ich dane są zachowane, ale nie mogą do nich dotrzeć, dopóki flaga nie zostanie znów włączona.
:::

## Przełącz flagę dla jednego konta

Powiedzmy, że Rachel Green poprosiła, aby wypróbować funkcję przed wszystkimi.

Otwórz **Konta** na pasku bocznym i wybierz jej konto (zobacz @doc(admin.accounts)). W sekcji **Flagi funkcji** każda flaga pokazuje **Włączone** lub **Wyłączone** dla tego konta. Wybierz **Włącz** lub **Wyłącz**. Zmiana jest natychmiastowa i ta nie prosi o hasło.

Link **Flagi dla wszystkich kont** w tej sekcji prowadzi z powrotem na główny ekran.

## Ostatnie przełączenie wygrywa

Flaga przełączona dla jednego konta dotyczy tylko tego konta, dopóki ktoś nie przełączy jej dla wszystkich kont. Przełączenie dla wszystkich kont zastępuje każdy wybór dokonany dla pojedynczego konta, w obu kierunkach.

Na przykład włączasz `groups` dla Rachel, a potem wyłączasz dla wszystkich kont. Rachel też ją traci. Włącz ją dla niej ponownie, a ma ją tylko ona.

## Z wiersza poleceń

Dwa polecenia robią to samo z terminala na serwerze. Nie proszą o hasło.

`monica:list-flags` pokazuje każdą flagę, czy jest włączona dla wszystkich kont i ile kont ją ma:

```
$ php artisan monica:list-flags
groups: off for every account, on for 1 of 12 accounts
mcp-server: on for every account, on for 12 of 12 accounts
Flags declared: 2.
```

Prawdziwa instancja wymienia więcej flag niż ten skrócony przykład. Gdy nie ma żadnej flagi, polecenie odpowiada `No flag is declared.`

`monica:switch-flag` przyjmuje nazwę flagi, potem `on` lub `off`, a potem dokładnie jedną z dwóch opcji: `--email=` z adresem osoby, której konto masz na myśli, albo `--every-account`.

```
$ php artisan monica:switch-flag groups on --email=rachel.green@fortunata.example
groups is now on for Rachel Green.

$ php artisan monica:switch-flag groups off --every-account
groups is now off for every account.
```

Polecenie odrzuca flagę, która nie istnieje, adres, którego nikt w instancji nie używa, stan inny niż `on` lub `off` oraz wywołanie z obiema opcjami lub z żadną. Adres jest dopasowywany bez względu na wielkość liter.

## Przełącznik serwera MCP

Jedna flaga jest inna: `mcp-server`. Nie czeka na ukończenie. Jest włączona od początku i pozostaje na liście na stałe. To twój sposób na wycofanie serwera MCP, który pozwala asystentom AI docierać do konta (zobacz @doc(security.assistants)), z jednego konta albo od wszystkich.

Gdy jest wyłączona dla konta, asystenci nie mogą już dotrzeć do tego konta, nie można podłączyć nowego asystenta, a strony o serwerze MCP znikają. Asystenci już połączeni są zachowani, a osoba czyta w swoich ustawieniach bezpieczeństwa, że serwer MCP jest na razie niedostępny.

## Co jest zapisywane

Każde przełączenie jest zapisywane na ekranie **Dziennik administratora**, z nazwą flagi i, dla pojedynczego konta, imieniem i nazwiskiem osoby. Przełączenie wykonane z wiersza poleceń też tam trafia.

## Dalsze kroki

- @doc(admin.accounts), aby otworzyć konto i zobaczyć jego flagi.
- @doc(admin.configuration), aby poznać ustawienia, które nie są flagami.
- @doc(admin.overview), aby poznać resztę panelu administracyjnego.
