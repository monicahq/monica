---
id: export.markdown
title: Exportar um contato como Markdown
description: Baixe ou copie tudo o que você registrou sobre um contato como um documento de texto, para guardá-lo ou entregá-lo a um assistente de IA.
slug: exportar-como-markdown
section: compartilhamento-exportacao-e-sincronizacao
last_updated: 2026-11-20
---

# Exportar um contato como Markdown

Markdown é texto simples com algumas marcas para títulos e listas, então se lê bem do jeito que está e qualquer assistente de IA o entende. Exporte um contato assim quando quiser perguntar a um assistente sobre alguém, como o que dar ao Jim de aniversário, ou guardar uma cópia legível de tudo o que você escreveu sobre a pessoa.

## Baixe ou copiar um contato

::::steps
:::step title="Abra o contato"
Abra a página da pessoa que você quer exportar, como Pam Beesly.
:::

:::step title="Baixe o arquivo"
Abra o menu ao lado de **Editar contato** e escolha **Exportar como Markdown**. O navegador baixa um arquivo com o nome do contato, como `pam-beesly.md`.

::screenshot{label="O topo da página de Phoebe Buffay, com o botão Editar contato e o botão de menu ao lado" src="1-contacts.show.webp"}
:::

:::step title="Ou copie o texto"
Escolha **Copiar como Markdown** em vez disso. O mesmo texto vai para a área de transferência, pronto para colar em uma conversa com um assistente. A página diz **Copiado** quando ele está lá.
:::
::::

## O que o documento contém

O documento contém tudo o que a página do contato mostra, na mesma ordem:

- o nome, o apelido e as outras formas de escrever o nome;
- todos os campos que têm um valor, sob a página e a seção a que pertencem;
- as relações, por categoria;
- as atividades, das mais recentes às mais antigas, com quem mais estava lá;
- os grupos, os lembretes ativos e os empréstimos.

Uma parte sem nada dentro é omitida. Os títulos são escritos no seu idioma, e o que você escreveu fica exatamente como você escreveu. O documento é gerado quando você o pede e nunca é armazenado.

:::warning
O documento inclui os campos que você marcou como sensíveis. Qualquer pessoa ou coisa a quem você o entregar pode lê-los, inclusive a empresa por trás de um assistente. Remova o que você não quer compartilhar antes de colá-lo.
:::

## Por um programa ou um assistente

O mesmo documento está disponível pela API e pelo servidor MCP, de modo que um assistente que você conectou pode ler um contato inteiro em uma única etapa. Pela API e pelo MCP, os valores sensíveis só são incluídos quando a chave tem o escopo de campos sensíveis. Veja a [referência da API](/docs/api) e o [servidor MCP](/docs/mcp).

Toda exportação, seja baixada, copiada ou obtida, é gravada no diário da sua conta.

## Próximos passos

- @doc(export.vcard, "Exporte o contato como vCard") para colocá-lo em uma agenda de contatos.
- @doc(integrations.overview, "Conecte o Monica a outras ferramentas") para deixar um assistente ler seus cofres diretamente.
