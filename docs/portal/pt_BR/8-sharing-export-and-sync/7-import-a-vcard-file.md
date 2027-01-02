---
id: import.vcard
title: Importar um arquivo vCard
description: Traga os contatos de um arquivo .vcf para um cofre, veja antes o que o arquivo contém e escolha o que acontece com as pessoas que o cofre já tem.
slug: importar-um-arquivo-vcard
section: compartilhamento-exportacao-e-sincronizacao
last_updated: 2026-12-20
---

# Importar um arquivo vCard

Um arquivo vCard, terminado em `.vcf`, é o que um celular, um provedor de e-mail ou outro aplicativo de contatos exporta. Ele contém um contato ou muitos. O Monica o lê, mostra o que ele contém e adiciona os contatos a um cofre depois que você confirma.

Você pode iniciar a importação em dois lugares:

- **Pela página Pessoas de um cofre.** Os contatos vão para esse cofre, e nada pergunta onde.
- **Pela tela Importar das suas configurações.** Você escolhe o cofre, ou dá nome a um novo, depois que o arquivo é lido.

## Antes de começar

- **Uma forma de confirmar que é você.** Quando você escolhe **Ler este arquivo**, o Monica pede que você confirme que é você, com a sua senha, uma chave de acesso ou um link enviado ao seu endereço de e-mail.
- **Um cofre para os contatos, ou lugar para um novo.** O plano gratuito limita quantos contatos e cofres uma conta tem, como @doc(reference.limits) lista. Se o arquivo ultrapassar um limite, o Monica se recusa a começar e diz qual.

## Importe o arquivo em um cofre

::::steps
:::step title="Abra a importação pelo cofre"
Abra o cofre e depois **Pessoas**. No menu ao lado de **Adicionar alguém**, escolha **Importar um arquivo vCard**. A tela indica o cofre para onde os contatos vão.
:::

:::step title="Escolha o arquivo"
Escolha o seu arquivo `.vcf` e selecione **Ler este arquivo**. Nada é gravado ainda. O Monica lista quantos contatos o arquivo contém e quantos e-mails, telefones, endereços e fotos eles trazem.
:::

:::step title="Inicie a importação"
O cofre é mostrado e não pode ser alterado. Selecione **Iniciar a importação**. Quando ela termina, você recebe um e-mail, e a tela mostra quantos contatos vieram e quais cartões ficaram de fora.
:::
::::

Este caminho aceita apenas um arquivo vCard. Uma exportação do Monica enviada a partir de um cofre é recusada depois de lida, e o motivo leva você à tela Importar das suas configurações.

## Importe o arquivo pelas configurações

::::steps
:::step title="Abra a tela de importação"
Abra **Configurações** e depois **Importar**. A tela lista cada tipo de arquivo que ela aceita: uma exportação do Monica 4 e uma exportação do Monica, ambas terminadas em `.json`, e um arquivo vCard, terminado em `.vcf`.
:::

:::step title="Escolha o arquivo"
Escolha o seu arquivo `.vcf` e selecione **Ler este arquivo**. Nada é gravado ainda, e o Monica lista o que o arquivo contém.
:::

:::step title="Escolha o cofre"
Escolha um cofre existente ou dê nome a um novo. Um arquivo vCard nunca pergunta qual contato é você, pois não nomeia ninguém.
:::

:::step title="Inicie a importação"
Selecione **Iniciar a importação**. Quando ela termina, você recebe um e-mail, e a tela mostra quantos contatos vieram e quais cartões ficaram de fora.
:::
::::

## Quando as pessoas já estão no cofre

Cada contato importado lembra o identificador do cartão de onde veio. Quando o cofre já tem contatos criados a partir de cartões deste arquivo, o Monica diz quantos e pergunta uma única vez por todos eles:

- **Deixá-los de fora.** Esta é a escolha já selecionada.
- **Adicioná-los de novo como novos contatos.** Cada par aparece então na tela Duplicados, onde você pode mesclá-los.

Uma importação apenas adiciona contatos. Ela nunca altera, mescla nem substitui um contato que o cofre já tem.

## O que vem junto

Todos os nomes, endereços de e-mail, números de telefone, endereços postais, aniversários e fotos incorporadas vêm junto. O que o modelo do contato não tem como guardar em um campo fica no cartão do contato, e o relatório conta isso. Uma foto dada como endereço da web não é baixada, e o relatório a conta como não trazida.

Alguns cartões ficam de fora, e o relatório lista cada um com a posição no arquivo e o nome que ele tinha:

- um cartão danificado ou cortado;
- um cartão sem nome, organização, alcunha, endereço de e-mail nem telefone;
- um cartão de grupo, que lista outros cartões como membros.

Todo cartão do arquivo é importado ou listado, então nenhum desaparece em silêncio.

## Desfaça uma importação

Enquanto a importação está gravando, selecione **Parar a importação** e depois **Parar e desfazer** para remover tudo o que ela gravou. Sua conta fica como estava antes de ela começar.

## Próximos passos

- @doc(export.vcard) para tirar um contato como arquivo.
- @doc(import.monica-classic) para vir do Monica Classic.
