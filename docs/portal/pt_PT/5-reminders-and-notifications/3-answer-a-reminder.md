---
id: reminders.answer
title: Responder a um lembrete
description: Diga ao Monica se se lembrou ou se esqueceu quando chega o dia de um lembrete, e veja o que está em atraso ou a chegar.
slug: responder-a-um-lembrete
section: lembretes-e-notificacoes
last_updated: 2027-01-01
---

# Responder a um lembrete

Quando chega o dia de um lembrete, diga ao Monica se fez aquilo de que ele tratava. A sua resposta encerra essa data, para tudo o que ainda aguardava envio para ela e é guardada para que possa ver, ao longo do tempo, com quem mantém contacto.

## Onde os lembretes aguardam

Cada data em que um lembrete cai aguarda a sua resposta em três sítios:

- **Na página do contacto.** O painel **Lembretes** do separador **Vista geral** lista as datas dele, em **Todos**, **Em atraso**, **Hoje** e **A caminho**.
- **Na página de lembretes do contacto.** Escolha **Todos os lembretes sobre Chandler** no fim desse painel. Acrescenta um **Histórico** das datas já respondidas e mostra quantas delas se lembrou e esqueceu nos últimos 12 meses.
- **No cofre.** Na barra lateral do cofre, escolha **Lembretes**. **A seguir** lista todas as datas ainda por vir no cofre, com as que estão em atraso primeiro. Em **Agrupado por**, escolha **Quando é enviado** ou **Contacto**.

::screenshot{label="O ecrã Lembretes do cofre no separador A seguir, com um lembrete em atraso sobre Chandler Bing que mostra Lembrei-me e Esqueci-me, e depois os lembretes seguintes" src="1-reminders.index.webp"}

Os **Lembretes** do cofre têm também dois outros separadores. **Enviados** lista os lembretes já entregues e em que canal. **Histórico** lista as respostas que deu.

## Perguntar a um assistente o que vem a caminho

Um assistente ligado ao Monica pode responder à mesma pergunta que o painel do cofre de uma só vez: «O que tenho de recordar hoje e esta semana no meu cofre Amigos?» Lista o que está em atraso, o que cai hoje e o que chega nos próximos sete dias, para cada contacto e grupo do cofre. Peça um período mais longo, até um ano, e ele olha mais para a frente.

Para perguntar só por aniversários, diga-o: «De quem é o aniversário hoje e quais estão a chegar?» O assistente encontra então também os aniversários para os quais ninguém pediu lembrete e diz a idade que cada pessoa faz quando o ano de nascimento é conhecido. Um aniversário escrito num campo marcado como sensível fica oculto a um assistente.

Leia @doc(integrations.overview) para ligar um assistente. Um script pode fazer a mesma pergunta através da [API](/docs/api).

## Responder a uma data

Na data, escolha uma das duas respostas:

- **Lembrei-me**, se fez aquilo de que o lembrete tratava. Pode escolhê-la a partir do próprio dia.
- **Esqueci-me**, se o dia passou. Pode escolhê-la a partir do dia seguinte.

O Monica diz **Guardado como lembrado** ou **Guardado como esquecido** e passa a data para o histórico.

Uma resposta é definitiva. Depois de responder a uma data, não pode alterar a resposta, e nada do que ainda aguardava envio para essa data é enviado. O próprio lembrete continua: um aniversário anual volta no ano seguinte, com uma nova data para responder.

Uma data a que não responda fica em **Em atraso**. Não impede que as datas seguintes cheguem.

Um lembrete também pode criar uma tarefa sempre que chega, como explica @doc(tasks.overview). A data e a tarefa são encerradas em separado: responder à data não conclui a tarefa, e concluir a tarefa não responde à data.

## Quando um lembrete para

Um lembrete pode parar por si, e a sua página diz então porquê:

- **Nada é enviado enquanto o registo estiver eliminado.** O contacto a que se refere foi eliminado.
- **Este lembrete não tem nenhuma data a seguir.** Lia uma data de um campo, e a data foi apagada. Escreva de novo a data no contacto, com **Lembrar-me desta data** assinalado, para construir um novo lembrete.
- **Este lembrete não tem nenhum campo para ler.** O campo que ele lia foi retirado do modelo do contacto. Volte a pôr o campo e o lembrete recomeça por si.
- **Nada é enviado enquanto a tarefa estiver fechada.** Reabra a tarefa e as datas ainda por vir voltam.

## Passos seguintes

- Leia @doc(reminders.how-they-work) para saber exatamente quando um lembrete chega até si.
- @doc(reminders.create, "Definir outro lembrete").
