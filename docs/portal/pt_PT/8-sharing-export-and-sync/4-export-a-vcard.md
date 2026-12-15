---
id: export.vcard
title: Exportar um contacto como vCard
description: Descarregue um contacto como ficheiro .vcf que qualquer livro de endereços consegue importar, para o entregar uma só vez.
slug: exportar-um-vcard
section: partilha-exportacao-e-sincronizacao
last_updated: 2026-11-20
---

# Exportar um contacto como vCard

Um vCard é um pequeno ficheiro, terminado em `.vcf`, que qualquer livro de endereços sabe ler: a aplicação de contactos de um telemóvel, um programa de e-mail ou outra cópia do Monica. Exporte um quando quiser entregar um contacto uma só vez, ou guardar uma cópia de alguém antes de o eliminar.

## Exportar um contacto

::::steps
:::step title="Abrir o contacto"
Abra a página da pessoa que quer exportar, como Joey Tribbiani.
:::

:::step title="Exportar"
Abra o menu junto a **Editar contacto** e escolha **Exportar como vCard**. O navegador descarrega um ficheiro com o nome do contacto, como `joey-tribbiani.vcf`.

::screenshot{label="O topo da página de Joey Tribbiani, com o botão Editar contacto e o botão do menu ao lado" src="1-contacts.show.webp"}
:::

:::step title="Abri-lo noutro sítio"
Abra o ficheiro no dispositivo ou no programa que deve receber o contacto. A maioria dos livros de endereços importa-o de imediato.
:::
::::

## O que o ficheiro contém

O ficheiro contém o que um livro de endereços entende: o nome, a alcunha, o aniversário, os endereços de e-mail, os números de telefone, as moradas postais, o site e a fotografia. Tudo o resto que escreveu no Monica, como notas, relações e atividades, fica no Monica.

:::warning
O ficheiro inclui os campos que marcou como sensíveis. Quem o receber pode lê-los. Para partilhar apenas alguns dados, use antes @doc(sharing.create-link, "uma ligação de partilha").
:::

## O que não está disponível

- **Um contacto de cada vez.** Ainda não há forma de exportar um cofre inteiro ou a conta toda a partir da web.

Para trazer um ficheiro de contactos, siga @doc(import.vcard). Para trazer contactos de um telemóvel, ou manter um telemóvel e um cofre sempre em sintonia, configure [CardDAV e CalDAV](/docs/carddav). Funciona nos dois sentidos.

## Passos seguintes

- @doc(integrations.overview, "Ligue o Monica a outras ferramentas") para uma sincronização contínua.
