---
id: export.markdown
title: Exportar um contacto como Markdown
description: Descarregue ou copie tudo o que registou sobre um contacto como um documento de texto, para o guardar ou o entregar a um assistente de IA.
slug: exportar-como-markdown
section: partilha-exportacao-e-sincronizacao
last_updated: 2026-11-20
---

# Exportar um contacto como Markdown

Markdown é texto simples com algumas marcas para títulos e listas, por isso lê-se bem tal como está e qualquer assistente de IA o entende. Exporte um contacto assim quando quiser perguntar a um assistente sobre alguém, como o que oferecer ao Jim no aniversário, ou para guardar uma cópia legível de tudo o que escreveu sobre essa pessoa.

## Descarregar ou copiar um contacto

::::steps
:::step title="Abrir o contacto"
Abra a página da pessoa que quer exportar, como Pam Beesly.
:::

:::step title="Descarregar o ficheiro"
Abra o menu junto a **Editar contacto** e escolha **Exportar como Markdown**. O navegador descarrega um ficheiro com o nome do contacto, como `pam-beesly.md`.

::screenshot{label="O topo da página de Phoebe Buffay, com o botão Editar contacto e o botão do menu ao lado" src="1-contacts.show.webp"}
:::

:::step title="Ou copiar o texto"
Escolha antes **Copiar como Markdown**. O mesmo texto é colocado na área de transferência, pronto a colar numa conversa com um assistente. A página indica **Copiado** quando estiver lá.
:::
::::

## O que o documento contém

O documento contém tudo o que a página do contacto mostra, pela mesma ordem:

- o nome, a alcunha e as outras formas de escrever o nome;
- todos os campos que têm um valor, sob a página e a secção a que pertencem;
- as relações, por categoria;
- as atividades, das mais recentes para as mais antigas, com quem mais estava presente;
- os grupos, os lembretes ativos e os empréstimos.

Uma parte sem nada é deixada de fora. Os títulos são escritos na sua língua, e o que escreveu mantém-se exatamente como o escreveu. O documento é gerado quando o pede e nunca é guardado.

:::warning
O documento inclui os campos que marcou como sensíveis. Quem ou o que o receber pode lê-los, incluindo a empresa por trás de um assistente. Retire o que não quer partilhar antes de o colar.
:::

## A partir de um programa ou de um assistente

O mesmo documento está disponível através da API e do servidor MCP, para que um assistente que tenha ligado possa ler um contacto inteiro num só passo. Pela API e pelo MCP, os valores sensíveis só são incluídos quando a chave tem o âmbito dos campos sensíveis. Consulte a [referência da API](/docs/api) e o [servidor MCP](/docs/mcp).

Cada exportação, seja descarregada, copiada ou obtida, fica registada no diário da sua conta.

## Passos seguintes

- @doc(export.vcard, "Exporte o contacto como vCard") para o colocar antes num livro de endereços.
- @doc(integrations.overview, "Ligue o Monica a outras ferramentas") para deixar um assistente ler diretamente os seus cofres.
