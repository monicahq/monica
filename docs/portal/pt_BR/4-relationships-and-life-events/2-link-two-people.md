---
id: relationships.add
title: Relacionar duas pessoas
description: Registre como duas pessoas estão ligadas para que cada página mostre a outra, mesmo que você ainda não saiba o nome da outra pessoa.
slug: relacionar-duas-pessoas
section: relacoes-e-atividades
last_updated: 2026-12-20
---

# Relacionar duas pessoas

Registre como duas pessoas estão ligadas, para que a página de cada uma mostre a outra.

Digamos que você queira anotar que Ross é pai de Emma. Você adiciona a relação uma única vez, a partir de qualquer uma das páginas, e o Monica a mostra nas duas: Ross aparece como **pai ou mãe** de Emma, e Emma como **filho** de Ross.

## Antes de começar

É preciso que pelo menos uma das duas pessoas esteja no Monica. A outra pode já estar lá, ou você pode anotá-la a partir do próprio formulário de relação. @doc(contacts.add) explica como adicionar alguém.

## Adicione uma relação

::::steps
:::step title="Abra o formulário"
Na página de Ross, escolha a aba **Relações** e depois **Adicionar uma relação**. Na aba **Vista geral**, **Adicionar** em **Família próxima** abre o mesmo formulário.
:::

:::step title="Escolha o tipo"
Em **Tipo de relação**, escolha **Pai ou mãe ↔ Filho**. Os tipos são agrupados por natureza, como família, amoroso e amizade.
:::

:::step title="Confira quem tem cada papel"
O formulário coloca Ross no primeiro papel, **Pai ou mãe**, e pergunta quem tem o segundo, **Filho**. Se for o contrário, escolha **Trocar os dois papéis**. Os tipos que se leem da mesma forma dos dois lados, como **Irmão ou irmã** ou **Amizade**, não têm nada a trocar.

::screenshot{label="O formulário Adicionar uma relação para Ross Geller, com Pai ou mãe ↔ Filho escolhido, Ross como pai, Trocar os dois papéis e três maneiras de dizer quem é o filho" src="1-contacts.relationships.new.webp"}
:::

:::step title="Diga quem é a outra pessoa"
Escolha uma das três opções abaixo e preencha o que ela pedir.
:::

:::step title="Adicione a relação"
Leia a frase que o Monica mostra sob o formulário, como **Ross Geller é pai ou mãe de Emma Geller Green**, e escolha **Adicionar a relação**.
:::
::::

O Monica diz **A relação está registrada** e a mostra na aba **Relações**. Você não precisa adicioná-la de novo pelo lado de Emma: uma única relação aparece nas duas páginas ao mesmo tempo.

## Três maneiras de nomear a outra pessoa

- **Escolher alguém já anotado.** Pesquise o cofre pelo nome e escolha a pessoa. Use esta opção sempre que a outra pessoa já estiver no Monica.
- **Sei o nome.** Digite um nome e, se souber, um sobrenome. O Monica anota a pessoa para você.
- **Não sei o nome.** O Monica registra o papel e nada mais, como “um pai ou mãe sem nome”. Use quando você sabe que alguém existe, mas não sabe quem é, por exemplo a avó de Chandler.

Com as duas últimas opções, o formulário também oferece **Criar uma ficha de contato para esta pessoa**:

- Marcada, a nova pessoa entra na sua lista de pessoas como qualquer outra.
- Desmarcada, a nova pessoa se torna um contato parcial. Ela tem uma página própria, mas fica fora da sua lista de pessoas e da contagem do plano gratuito no monicahq.com. @doc(contacts.add) explica os contatos parciais.

## Relações familiares e árvore genealógica

Pais, filhos e parceiros também aparecem fora da aba **Relações**. A aba **Vista geral** mostra **Família próxima**, com os pais, os filhos e o parceiro atual, e a aba **Relações** desenha uma **Árvore genealógica** de pais, parceiros e filhos. Amigos, colegas e outras relações aparecem apenas na lista.

## Se o formulário recusar

- **Não há tipo de relação para escolher.** Sua conta não tem nenhum tipo de relação. Adicione um primeiro nas configurações da conta.
- **As duas pessoas precisam estar no mesmo cofre.** Uma relação liga duas pessoas de um mesmo cofre. O Monica não consegue ligar pessoas de cofres diferentes.
- **Ninguém pode ter uma relação consigo mesmo.** Você escolheu a pessoa cuja página está aberta.
- **Essas duas pessoas já estão vinculadas desta forma.** As duas pessoas já têm uma relação atual deste tipo, talvez adicionada a partir da página da outra. Abra-a na aba **Relações** para alterá-la. Uma relação que terminou não conta, então você pode ligar duas pessoas de novo depois de uma pausa.

## Pela API ou por um assistente

Tudo o que esta tela faz também pode ser feito pela [referência da API](/docs/api) e por um assistente conectado, como explica o [guia do MCP](/docs/mcp). Peça a ele para adicionar a esposa de Kevin, ou um filho cujo nome você não sabe, e ele os registra como contatos parciais, a menos que você peça uma ficha própria.

## Próximos passos

- @doc(relationships.edit, "Registrar quando uma relação terminou"), ou mudar o tipo dela.
- @doc(life-events.record, "Registrar algo que aconteceu") com as duas pessoas.
