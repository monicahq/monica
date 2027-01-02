---
id: export.vcard
title: Exportar um contato como vCard
description: Baixe um contato como um arquivo .vcf que qualquer agenda de contatos consegue importar, para entregá-lo uma única vez.
slug: exportar-um-vcard
section: compartilhamento-exportacao-e-sincronizacao
last_updated: 2026-12-20
---

# Exportar um contato como vCard

Um vCard é um pequeno arquivo, terminado em `.vcf`, que qualquer agenda de contatos consegue ler: o aplicativo de contatos de um celular, um programa de e-mail ou outra cópia do Monica. Exporte um quando quiser entregar um contato uma única vez, ou guardar uma cópia de alguém antes de excluí-lo.

## Exporte um contato

::::steps
:::step title="Abra o contato"
Abra a página da pessoa que você quer exportar, como Joey Tribbiani.
:::

:::step title="Exporte"
Abra o menu ao lado de **Editar contato** e escolha **Exportar como vCard**. O navegador baixa um arquivo com o nome do contato, como `joey-tribbiani.vcf`.

::screenshot{label="O topo da página de Joey Tribbiani, com o botão Editar contato e o botão de menu ao lado" src="1-contacts.show.webp"}
:::

:::step title="Abra em outro lugar"
Abra o arquivo no dispositivo ou no programa que deve receber o contato. A maioria das agendas o importa na hora.
:::
::::

## O que o arquivo contém

O arquivo contém o que uma agenda de contatos entende: o nome, a alcunha, o aniversário e as outras datas anuais, os endereços de e-mail, os números de telefone, os endereços postais, o site, as categorias e a foto. Tudo o mais que você escreveu no Monica, como notas, relações e atividades, fica no Monica.

:::warning
O arquivo inclui os campos que você marcou como sensíveis. Qualquer pessoa que o receba pode lê-los. Para compartilhar apenas alguns dados, use @doc(sharing.create-link, "um link de compartilhamento") em vez disso.
:::

## Mais de um contato

- **Um grupo.** Na página de um grupo, abra o menu ao lado de **Adicionar alguém** e escolha **Exportar como vCard**. O arquivo contém o cartão do próprio grupo e depois um cartão para cada pessoa nele.
- **Um cofre inteiro ou toda a sua conta.** **Exportar** nas suas configurações, ou **Exportar este cofre** nas configurações do cofre, prepara uma exportação do Monica, um arquivo `.json` e não um vCard, que você pode baixar por sete dias.

Para trazer um arquivo de contatos, siga @doc(import.vcard). Para trazer contatos de um celular, ou manter um celular e um cofre sempre em sincronia, configure [CardDAV e CalDAV](/docs/carddav). Funciona nos dois sentidos.

## Próximos passos

- @doc(integrations.overview, "Conecte o Monica a outras ferramentas") para sincronização contínua.
