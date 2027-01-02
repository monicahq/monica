---
id: duplicates.review
title: Przejrzyj możliwe duplikaty
description: Zobacz, które kontakty Monica uważa za tę samą osobę, dlaczego je zaproponowała, i oznacz pary, które nią nie są.
slug: przejrzyj-mozliwe-duplikaty
section: utrzymywanie-porzadku-w-rekordach
last_updated: 2026-12-20
---

# Przejrzyj możliwe duplikaty

Monica szuka w sejfie osób, które mogą być tą samą osobą, i pokazuje je na liście do twojej decyzji. Tylko proponuje: nic nie zostaje scalone, dopóki tego nie wybierzesz.

## Jak Monica je znajduje

Monica proponuje parę, gdy:

- **Ich imiona są podobne.** Dwa kontakty, których imiona brzmią niemal tak samo, na przykład „Phoebe Buffay” i „Phoebe Bufay”.
- **Mają wspólny szczegół, który kogoś identyfikuje.** Dwa kontakty z tym samym adresem e-mail lub tym samym numerem telefonu, bez względu na imiona.

Każda para podaje powód, dla którego została zaproponowana, na przykład **ich imiona są podobne** albo **mają wspólny phoebe.buffay@smellycat.example**.

Kontakt, który reprezentuje ciebie, nigdy nie jest proponowany.

Monica szuka w tle, w trzech momentach: krótko po dodaniu kontaktu lub zmianie jego nazwy, co noc w całym sejfie i za każdym razem, gdy o to poprosisz. Wyszukiwanie nocne zauważa też szablon, który właśnie zyskał pole identyfikujące. Gdy import zapisuje dane do sejfu, Monica czeka i przeszukuje ten sejf raz, po zakończeniu importu.

## Otwórz listę

::::steps
:::step title="Otwórz osoby w sejfie"
Na pasku bocznym sejfu wybierz **Osoby**.
:::

:::step title="Otwórz duplikaty"
Otwórz menu obok **Dodaj kogoś**, a potem wybierz **Zarządzaj duplikatami**. Ekran **Osoby, które mogą być tą samą osobą** wyświetla każdą parę w sekcji **Możliwe duplikaty**.

::screenshot{label="Ekran Osoby, które mogą być tą samą osobą, na którym Joey Tribbiani i Joseph Tribbiani są wymienieni jako możliwy duplikat, z przyciskiem Porównaj je" src="1-vaults.duplicates.index.webp"}
:::
::::

Gdy nie ma żadnej pary do przejrzenia, ekran pokazuje **Nic nie wygląda na zdublowane**.

## Poszukaj jeszcze raz teraz

Aby szukać bez czekania na noc, wybierz **Szukaj duplikatów**. Monica odpowiada **Trwa szukanie duplikatów.** Wyszukiwanie działa w tle, więc wróć na ekran za chwilę, aby zobaczyć, co znalazła. Podczas importu do sejfu Monica odpowiada zamiast tego **Wyszukiwanie czeka na zakończenie importu.** i sama przeszukuje sejf po jego zakończeniu.

## Zdecyduj o parze

Dla każdej pary wybierz jedno z dwóch działań:

- **Porównaj je**, jeśli mogą być tą samą osobą. Monica otwiera oba rekordy obok siebie, gotowe do scalenia. Resztę wyjaśnia @doc(duplicates.merge).
- **Dwie różne osoby**, jeśli nie są. Phoebe i jej siostra bliźniaczka Ursula mają to samo nazwisko i tę samą twarz, ale to dwie osoby.

:::note
**Dwie różne osoby** to decyzja ostateczna. Monica odpowiada **Ta para nie będzie już podnoszona.** i nigdy więcej nie zaproponuje tych dwóch osób sobie nawzajem.
:::

## Dalsze kroki

- @doc(duplicates.merge, "Scal dwa kontakty"), które są tą samą osobą.
