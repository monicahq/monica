---
id: reminders.answer
title: Responder a um lembrete
description: Diga ao Monica se você se lembrou ou esqueceu quando chega o dia de um lembrete, e encontre o que está atrasado ou por vir.
slug: responder-a-um-lembrete
section: lembretes-e-notificacoes
last_updated: 2027-01-01
---

# Responder a um lembrete

Quando chega o dia de um lembrete, diga ao Monica se você fez aquilo de que ele tratava. Sua resposta encerra essa data, impede que qualquer coisa ainda pendente de envio seja enviada para ela e fica guardada, para que você veja com o tempo com quem mantém contato.

## Onde os lembretes esperam

Cada data em que um lembrete cai espera a sua resposta em três lugares:

- **Na página do contato.** O painel **Lembretes** da aba **Vista geral** lista as datas dele, em **Todos**, **Atrasado**, **Hoje** e **Por vir**.
- **Na página de lembretes do contato.** Escolha **Todos os lembretes de Chandler** na parte de baixo desse painel. Ela acrescenta um **Histórico** das datas já respondidas e mostra quantas delas você lembrou e esqueceu nos últimos 12 meses.
- **No cofre.** Na barra lateral do cofre, escolha **Lembretes**. **A seguir** lista todas as datas ainda por vir no cofre, com as atrasadas primeiro. Em **Agrupado por**, escolha **Quando é enviado** ou **Contato**.

::screenshot{label="A tela Lembretes do cofre na aba A seguir, com um lembrete atrasado sobre Chandler Bing mostrando Lembrei e Esqueci, e depois os lembretes por vir" src="1-reminders.index.webp"}

**Lembretes** do cofre também tem duas outras abas. **Enviados** lista os lembretes já entregues e em qual canal. **Histórico** lista as respostas que você deu.

## Perguntar a um assistente o que vem por aí

Um assistente conectado ao Monica pode responder à mesma pergunta do painel do cofre de uma só vez: “O que preciso lembrar hoje e esta semana no meu cofre Friends?” Ele lista o que está atrasado, o que cai hoje e o que vem nos próximos sete dias, para todos os contatos e grupos do cofre. Peça um período mais longo, de até um ano, e ele olha mais adiante.

Para perguntar só sobre aniversários, diga isso: “De quem é o aniversário hoje e quais estão chegando?” O assistente então também encontra os aniversários para os quais ninguém pediu lembrete e diz a idade que cada pessoa faz quando o ano de nascimento é conhecido. Um aniversário escrito em um campo marcado como sensível continua oculto para um assistente.

Leia @doc(integrations.overview) para conectar um assistente. Um script pode perguntar o mesmo pela [API](/docs/api).

## Responder a uma data

Na data, escolha uma das duas respostas:

- **Lembrei**, se você fez aquilo de que o lembrete tratava. Você pode escolhê-la a partir do próprio dia.
- **Esqueci**, se o dia passou. Você pode escolhê-la a partir do dia seguinte.

O Monica diz **Guardado como lembrado** ou **Guardado como esquecido** e move a data para o histórico.

Uma resposta é definitiva. Depois que você responde a uma data, não pode mudar a resposta, e nada que ainda esperava para ser enviado para essa data sai. O lembrete em si continua: um aniversário anual volta no ano seguinte, com uma nova data para responder.

Uma data que você deixa sem resposta fica em **Atrasado**. Isso não impede que as próximas datas cheguem.

Um lembrete também pode criar uma tarefa a cada vez que chega, como @doc(tasks.overview) explica. A data e a tarefa são encerradas separadamente: responder à data não conclui a tarefa, e concluir a tarefa não responde à data.

## Quando um lembrete é interrompido

Um lembrete pode ser interrompido sozinho, e a página dele então diz por quê:

- **Nada é enviado enquanto o registro estiver excluído.** O contato de que ele trata foi excluído.
- **Este lembrete não tem data para seguir.** Ele lia uma data de um campo, e a data foi apagada. Escreva a data de novo no contato, com **Lembrar-me desta data** marcado, para criar um novo lembrete.
- **Este lembrete não tem campo para ler.** O campo que ele lia foi retirado do modelo do contato. Coloque o campo de volta, e o lembrete recomeça sozinho.
- **Nada é enviado enquanto a tarefa estiver encerrada.** Reabra a tarefa, e as datas que ainda estão por vir voltam.

## Próximos passos

- Leia @doc(reminders.how-they-work) para saber exatamente quando um lembrete chega a você.
- @doc(reminders.create, "Criar outro lembrete").
