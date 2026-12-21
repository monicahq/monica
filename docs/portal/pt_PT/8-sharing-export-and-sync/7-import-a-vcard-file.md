---
id: import.vcard
title: Importar um ficheiro vCard
description: Traga os contactos de um ficheiro .vcf para um cofre, veja primeiro o que o ficheiro contém e escolha o que acontece às pessoas que o cofre já tem.
slug: importar-um-ficheiro-vcard
section: partilha-exportacao-e-sincronizacao
last_updated: 2026-12-20
---

# Importar um ficheiro vCard

Um ficheiro vCard, terminado em `.vcf`, é o que um telemóvel, um fornecedor de e-mail ou outra aplicação de contactos exporta. Contém um contacto ou muitos. O Monica lê-o, mostra o que contém e adiciona os contactos a um cofre depois de confirmar.

Pode iniciar a importação em dois sítios:

- **A partir da página Pessoas de um cofre.** Os contactos vão para esse cofre, e nada lhe pergunta para onde.
- **A partir do ecrã Importar das suas definições.** Escolhe o cofre, ou dá nome a um novo, depois de o ficheiro ser lido.

## Antes de começar

- **Uma forma de confirmar que é você.** Quando escolhe **Ler este ficheiro**, o Monica pede-lhe que confirme que é você, com a sua palavra-passe, uma chave de acesso ou uma ligação enviada para o seu endereço de e-mail.
- **Um cofre para os contactos, ou espaço para um novo.** O plano gratuito limita quantos contactos e cofres uma conta tem, como lista @doc(reference.limits). Se o ficheiro ultrapassar um limite, o Monica recusa-se a começar e diz qual.

## Importar o ficheiro para um cofre

::::steps
:::step title="Abrir a importação a partir do cofre"
Abra o cofre e depois **Pessoas**. No menu junto a **Adicionar alguém**, escolha **Importar um ficheiro vCard**. O ecrã indica o cofre para onde os contactos vão.
:::

:::step title="Escolher o ficheiro"
Escolha o seu ficheiro `.vcf` e selecione **Ler este ficheiro**. Ainda nada é escrito. O Monica indica quantos contactos o ficheiro contém e quantos e-mails, números de telefone, moradas e fotografias eles trazem.
:::

:::step title="Iniciar a importação"
O cofre é mostrado e não pode ser alterado. Selecione **Iniciar a importação**. Quando termina, recebe um e-mail e o ecrã mostra quantos contactos passaram e que fichas ficaram de fora.
:::
::::

Este caminho aceita apenas um ficheiro vCard. Uma exportação do Monica enviada a partir de um cofre é recusada depois de lida, e o motivo encaminha-o para o ecrã Importar das suas definições.

## Importar o ficheiro a partir das definições

::::steps
:::step title="Abrir o ecrã de importação"
Abra **Configurações** e depois **Importar**. O ecrã lista cada tipo de ficheiro que aceita: uma exportação do Monica 4 e uma exportação do Monica, ambas terminadas em `.json`, e um ficheiro vCard, terminado em `.vcf`.
:::

:::step title="Escolher o ficheiro"
Escolha o seu ficheiro `.vcf` e selecione **Ler este ficheiro**. Ainda nada é escrito, e o Monica lista o que o ficheiro contém.
:::

:::step title="Escolher o cofre"
Escolha um cofre existente, ou dê nome a um novo. Um ficheiro vCard nunca pergunta qual é o contacto que o representa, porque não nomeia ninguém.
:::

:::step title="Iniciar a importação"
Selecione **Iniciar a importação**. Quando termina, recebe um e-mail e o ecrã mostra quantos contactos passaram e que fichas ficaram de fora.
:::
::::

## Quando já há pessoas no cofre

Cada contacto importado recorda o identificador da ficha de onde veio. Quando o cofre já contém contactos criados a partir de fichas deste ficheiro, o Monica diz quantos e pergunta uma só vez para todos eles:

- **Deixá-los de fora.** É a opção já selecionada.
- **Adicioná-los novamente como novos contactos.** Cada par aparece então no ecrã dos Duplicados, onde os pode fundir.

Uma importação apenas adiciona contactos. Nunca altera, funde nem substitui um contacto que o cofre já contém.

## O que passa

Todos os nomes, endereços de e-mail, números de telefone, moradas postais, aniversários e fotografias incorporadas passam. O que o modelo de contacto não tem campo para receber fica na ficha do contacto, e o relatório conta-o. Uma fotografia dada como endereço web não é descarregada, e o relatório conta-a como não trazida.

Algumas fichas ficam de fora, e o relatório lista cada uma com a sua posição no ficheiro e o nome que tinha:

- uma ficha danificada ou cortada;
- uma ficha sem nome, organização, alcunha, endereço de e-mail nem número de telefone;
- uma ficha de grupo, que lista outras fichas como membros.

Cada ficha do ficheiro ou é importada ou é listada, pelo que nenhuma desaparece em silêncio.

## Anular uma importação

Enquanto a importação está a escrever, selecione **Parar a importação** e depois **Parar e anular** para remover tudo o que escreveu. A sua conta fica como estava antes de começar.

## Passos seguintes

- @doc(export.vcard) para exportar um contacto como ficheiro.
- @doc(import.monica-classic) para passar do Monica Classic.
