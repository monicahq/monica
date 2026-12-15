---
id: duplicates.merge
title: Mesclar dois contatos
description: Mescle dois registros de uma mesma pessoa em um só, escolha o que manter onde eles discordam e desfaça a mesclagem se precisar.
slug: mesclar-dois-contatos
section: manter-os-registros-em-ordem
last_updated: 2026-11-23
---

# Mesclar dois contatos

Quando uma pessoa tem dois registros, mescle-os. Um registro permanece e o outro é absorvido por ele: as respostas, a foto, os lembretes e os links de compartilhamento dele passam para o outro. Nada é jogado fora, e você pode desfazer a mesclagem.

Digamos que o seu celular sincronizou uma segunda Phoebe Buffay, com o e-mail de trabalho, ao lado da Phoebe que você escreveu à mão. Você mantém o seu registro e traz o outro para dentro dele.

## Escolha qual registro permanece

O registro de cuja página você parte é o que permanece. O nome, o endereço e o modelo dele são mantidos. Então parta do melhor dos dois, geralmente o que você mesmo preencheu.

O contato que representa você pode permanecer, mas nunca pode ser absorvido por outro contato.

## Mova antes as relações e as atividades

Uma mesclagem traz o que está escrito no outro registro, mas não as relações dele nem as atividades de que ele participa. Elas ficam com o registro absorvido, fora de vista.

Antes de mesclar, abra a aba **Relações** do registro que vai sair, adicione de novo cada relação dele no registro que permanece e depois remova-as do que vai sair. Para as atividades, abra cada uma a partir do registro que vai sair e adicione a pessoa que permanece em **Quem estava lá**. @doc(relationships.edit) e @doc(life-events.record) mostram como.

## Mescle os dois

::::steps
:::step title="Parta do registro que permanece"
Na página da Phoebe, abra o menu ao lado de **Editar contato** e escolha **Mesclar**. Se o Monica sugeriu o par, você pode escolher **Comparar os dois** na lista de possíveis duplicados, como @doc(duplicates.review) explica.
:::

:::step title="Escolha o outro registro"
A tela **Mesclar alguém em Phoebe Buffay** lista todas as outras pessoas do cofre, em **Quem é a mesma pessoa?** Escolha **Comparar os dois** ao lado do segundo registro.

::screenshot{label="A tela Mesclar alguém em Phoebe Buffay, listando as outras pessoas do cofre em Quem é a mesma pessoa?, cada uma com Comparar os dois" src="1-contacts.merge.new.webp"}
:::

:::step title="Resolva no que eles discordam"
O Monica mostra os dois registros lado a lado. Onde os dois têm uma resposta diferente para a mesma pergunta, ele diz **Estes dois registros se contradizem aqui. Qual deles está certo?** Escolha a resposta a manter.
:::

:::step title="Resolva o que os dois têm"
Onde os dois têm a mesma entrada, como o mesmo endereço de e-mail, o Monica mostra **A mesma entrada duas vezes**. Escolha **Manter apenas uma vez** ou **Manter as duas entradas**.
:::

:::step title="Confira o que passa"
Em **O que passa**, o Monica conta as respostas, as entradas, os lembretes e os links de compartilhamento que passam para o registro que permanece, e os outros registros que apontarão para ele.
:::

:::step title="Mescle"
Leia **Isto absorve um contato** e escolha **Mesclar Phoebe Buffay em Phoebe Buffay**, com os nomes dos seus dois registros. Para voltar, escolha **Escolher outra pessoa**.
:::
::::

O Monica diz **Phoebe Buffay agora é um só contato** e que tudo o que o outro registro continha passou para o que permanece. Quando os dois registros não discordam em nada, a comparação diz **Nada a decidir**, e você só precisa confirmar.

## O que acontece com o outro registro

- Ele deixa de aparecer no cofre.
- As respostas, a foto, os lembretes e os links de compartilhamento dele agora pertencem ao registro que permanece, e os links de compartilhamento continuam funcionando. Um campo em outro lugar que o citava, como os **Cuidadores** de um animal de estimação, agora cita o registro que permanece.
- As respostas a perguntas que o registro que permanece não faz são postas de lado, não jogadas fora. O Monica as lista em **Posto de lado em vez de mostrado** antes de você mesclar, e você as encontra depois em **Respostas a perguntas que já não são feitas**. @doc(contacts.edit) mostra onde.
- O endereço antigo dele continua funcionando. Ele abre uma página dizendo onde a pessoa está agora, com um botão para abrir o registro que permanece.
- Se o registro que permanece era um contato parcial, ele passa a ser um contato completo. Quando os dois eram contatos parciais, isso conta um contato a mais no plano gratuito do monicahq.com, então a mesclagem é recusada quando o plano não tem mais lugar.

## Desfaça uma mesclagem

Depois de uma mesclagem, o registro que permanece mostra **Este registro absorveu outro**, com o nome do contato absorvido.

::::steps
:::step title="Abra o registro que permanece"
Abra o contato em que o outro registro foi mesclado.
:::

:::step title="Desfaça"
Escolha **Desfazer a mesclagem**.
:::
::::

O Monica diz **A mesclagem foi desfeita**: as duas pessoas voltam, cada uma com o que tinha antes. As respostas, os lembretes e os links de compartilhamento voltam para o registro de onde vieram.

O desfazer fica disponível sem limite de tempo, mas só para a última mesclagem em um registro, e só enquanto os dois registros ainda existirem. Depois que o registro que permanece é excluído, a mesclagem não pode mais ser desfeita.

## Próximos passos

- @doc(duplicates.review, "Revise os outros possíveis duplicados").
- @doc(contacts.list, "Encontre pessoas em um cofre") para conferir o resultado.
