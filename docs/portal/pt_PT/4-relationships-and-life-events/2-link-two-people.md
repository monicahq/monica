---
id: relationships.add
title: Ligar duas pessoas
description: Registe como duas pessoas estão ligadas, para que cada página mostre a outra, mesmo quando ainda não sabe o nome da outra pessoa.
slug: ligar-duas-pessoas
section: relacoes-e-atividades
last_updated: 2026-12-20
---

# Ligar duas pessoas

Registe como duas pessoas estão ligadas, para que a página de cada uma mostre a outra.

Imagine que quer anotar que Ross é pai de Emma. Adiciona a relação uma só vez, a partir de qualquer das duas páginas, e o Monica mostra-a em ambas: Ross aparece como **pai ou mãe** de Emma, e Emma como **filho** de Ross.

## Antes de começar

Precisa de ter pelo menos uma das duas pessoas no Monica. A outra pode já lá estar, ou pode registá-la no próprio formulário da relação. @doc(contacts.add) explica como adicionar alguém.

## Adicionar uma relação

::::steps
:::step title="Abrir o formulário"
Na página de Ross, escolha o separador **Relações** e depois **Adicionar uma relação**. No separador **Vista geral**, **Adicionar** em **Família próxima** abre o mesmo formulário.
:::

:::step title="Escolher o tipo"
Em **Tipo de relação**, escolha **Pai ou mãe ↔ Filho**. Os tipos estão agrupados por categoria, como família, amoroso e amizade.
:::

:::step title="Verificar quem tem cada papel"
O formulário coloca Ross no primeiro papel, **Pai ou mãe**, e pergunta quem tem o segundo, **Filho**. Se for ao contrário, escolha **Trocar os dois papéis**. Os tipos que se leem da mesma forma de ambos os lados, como **Irmão ou irmã** ou **Amizade**, não têm nada para trocar.

::screenshot{label="O formulário Adicionar uma relação para Ross Geller, com Pai ou mãe ↔ Filho escolhido, Ross como pai, Trocar os dois papéis, e três formas de dizer quem é o filho" src="1-contacts.relationships.new.webp"}
:::

:::step title="Dizer quem é a outra pessoa"
Escolha uma das três opções abaixo e preencha o que ela pede.
:::

:::step title="Adicionar a relação"
Leia a frase que o Monica mostra por baixo do formulário, como **Ross Geller é pai ou mãe de Emma Geller Green**, e depois escolha **Adicionar a relação**.
:::
::::

O Monica diz **A relação está registada** e mostra-a no separador **Relações**. Não precisa de a adicionar de novo do lado de Emma: uma só relação lê-se a partir das duas páginas ao mesmo tempo.

## Três formas de indicar a outra pessoa

- **Escolher alguém já anotado.** Procure o cofre pelo nome e escolha a pessoa. Use esta opção sempre que a outra pessoa já estiver no Monica.
- **Sei o nome.** Escreva um nome próprio e, se o souber, um apelido. O Monica regista a pessoa por si.
- **Não sei o nome.** O Monica regista apenas o papel e mais nada, como «um pai ou mãe sem nome». Use-a quando sabe que alguém existe mas não sabe quem é, por exemplo a avó de Chandler.

Com as duas últimas opções, o formulário oferece também **Criar uma ficha de contacto para esta pessoa**:

- Se estiver assinalada, a nova pessoa entra na sua lista de pessoas como qualquer outra.
- Se ficar por assinalar, a nova pessoa torna-se um contacto parcial. Tem uma página própria, mas fica fora da sua lista de pessoas e fora da contagem do plano gratuito no monicahq.com. @doc(contacts.add) explica os contactos parciais.

## Relações familiares e árvore genealógica

Pais, filhos e companheiros aparecem também fora do separador **Relações**. O separador **Vista geral** mostra a **Família próxima**, com os pais, os filhos e o companheiro atual, e o separador **Relações** desenha uma **Árvore genealógica** de pais, companheiros e filhos. Amigos, colegas e outras relações aparecem apenas na lista.

## Se o formulário recusar

- **Não há nenhum tipo de relação para escolher.** A sua conta não tem tipos de relação. Acrescente primeiro um nas definições da conta.
- **As duas pessoas têm de estar no mesmo cofre.** Uma relação liga duas pessoas de um mesmo cofre. O Monica não consegue ligar pessoas de cofres diferentes.
- **Ninguém pode ter uma relação consigo próprio.** Escolheu a pessoa cuja página está a ver.
- **Estas duas pessoas já estão ligadas desta forma.** As duas pessoas já têm uma relação atual deste tipo, talvez adicionada a partir da página da outra. Abra-a no separador **Relações** para a alterar. Uma relação que terminou não conta, por isso pode ligar de novo as duas pessoas depois de uma pausa.

## Pela API ou por um assistente

Tudo o que se faz neste ecrã pode também ser feito através da [referência da API](/docs/api) e por um assistente ligado como explica o [guia do MCP](/docs/mcp). Peça-lhe para adicionar a mulher de Kevin, ou um filho cujo nome desconhece, e ele regista-os como contactos parciais, a menos que peça uma ficha própria.

## Passos seguintes

- @doc(relationships.edit, "Registar quando uma relação terminou"), ou alterar o seu tipo.
- @doc(life-events.record, "Registar algo que aconteceu") às duas pessoas.
