---
id: security.assistants
title: Zarządzanie połączonymi aplikacjami
description: Zobacz wszystkie aplikacje, którym zezwolono na dostęp do konta, aplikację Monica w telefonie lub asystenta AI, i odłącz te, których już nie używasz.
slug: polaczone-aplikacje
section: twoje-konto-i-bezpieczenstwo
last_updated: 2026-12-10
---

# Zarządzanie połączonymi aplikacjami

Niektóre aplikacje docierają do konta, prosząc cię o zalogowanie i zatwierdzenie, a nie za pomocą klucza API: aplikacja Monica w telefonie albo asystent AI, taki jak Claude czy ChatGPT. Każde zatwierdzenie to połączenie. Aplikacja działa w twoim imieniu, dopóki się nie wyloguje, nie pozostanie nieużywana przez 30 dni albo dopóki jej nie odłączysz.

Każda aplikacja loguje się w ten sam sposób. Monica otwiera jej stronę logowania, logujesz się jak zawsze, a potem Monica pyta **Połącz** i podaje nazwę aplikacji oraz adres, pod który cię odeśle. Wybierz **Zezwól** tylko wtedy, gdy samodzielnie rozpoczęto to połączenie, ponieważ aplikacja sama podaje swoją nazwę. Monica pyta o to za każdym razem, gdy aplikacja się łączy, nawet jeśli wcześniej jej zezwolono.

Aby połączyć aplikację w telefonie, zobacz @doc(security.mobile-app). [Przewodnik MCP](/docs/mcp) wyjaśnia, jak połączyć asystenta.

## Zobacz swoje połączone aplikacje

Otwórz swoje ustawienia i wybierz **Bezpieczeństwo i dostęp**. W części **Co działa w Twoim imieniu** otwórz **Połączone aplikacje**. Lista pokazuje każde połączenie, od najnowszego. Twój telefon pojawia się na przykład jako **Pixel 9**, a po nim **Monica for mobile**, to, co wolno aplikacji, kiedy się połączyła i kiedy ostatnio jej użyto. Asystent pojawia się pod własną nazwą. Gdy nic nie jest połączone, widać **Brak połączonych aplikacji**.

Każde logowanie to osobne połączenie. Dwa telefony to dwa wiersze, a asystent połączony dwa razy to także dwa wiersze. Aplikacja, która zamiast tego używa klucza API, jest wymieniona w części **Klucze API**. Zobacz @doc(security.api-keys).

:::note
Asystent połączony, zanim zaczęto wyświetlać połączenia, pojawia się jako jeden wiersz dla całego jego dostępu. Nadal działa, a jego odłączenie odcina cały ten dostęp.
:::

## Odłącz aplikację

Zrób to, gdy zgubisz telefon, go sprzedasz albo przestaniesz używać asystenta.

:::warning
Aplikacja traci dostęp od razu i musi znów poprosić cię o zgodę, zanim będzie mogła wrócić.
:::

::::steps
:::step title="Zacznij"
Wybierz **Odłącz** przy aplikacji.
:::

:::step title="Potwierdź"
Monica mówi, że aplikacja traci dostęp od razu, a twoje pozostałe połączenia zostają bez zmian. Wybierz **Odłącz**. Monica najpierw prosi o potwierdzenie, że to ty.
:::
::::

Monica mówi, że aplikację odłączono. Twoje pozostałe telefony, asystenci i klucze API nadal działają. Wylogowanie z aplikacji robi to samo dla tego jednego połączenia.

## Gdy asystent zgłasza problem

Gdy narzędzie Monici zawodzi, go brakuje lub wprowadza asystenta w błąd, asystent może wysłać zgłoszenie administratorom twojej Monici, aby mogli to narzędzie naprawić. Prosi się go, by opisał twoją prośbę własnymi słowami i pominął imiona, daty i inne szczegóły z twoich sejfów. Zgłoszenie podaje, z którego konta pochodzi.

Każde zgłoszenie pojawia się w dzienniku twojego konta, a wywołanie pojawia się w aktywności twoich integracji.

## Zobacz, co zrobiła aplikacja lub klucz

Otwórz swoje ustawienia, wybierz **Bezpieczeństwo i dostęp**, otwórz **Połączone aplikacje**, a potem wybierz **Zobacz aktywność integracji**. Lista pokazuje każde żądanie, które klucz API, połączona aplikacja lub asystent skierował do twojego konta, od najnowszego, także to, co tylko odczytał i czego Monica odmówiła. Wybierz **Aktywność** obok klucza lub aplikacji, aby zobaczyć tylko jej żądania.

Każde żądanie mówi, który klucz lub która aplikacja je wysłała, o co prosiła, jak się skończyło i ile trwało. Rozwiń je, aby zobaczyć adres internetowy, z którego przyszło, oraz wprowadzone zmiany, które pojawiają się także w @doc(account.logs). Aplikacja lub klucz, które usunięto, zachowują tu swoją nazwę, oznaczoną jako **Już niepołączone**.

Monica zachowuje tylko identyfikatory rekordów, o których mówiło żądanie, nigdy tego, co wysłano lub otrzymano. Żądania są usuwane po 90 dniach albo po okresie ustawionym przez twoją instancję.
