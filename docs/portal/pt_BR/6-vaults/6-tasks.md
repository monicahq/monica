---
id: tasks.overview
title: Acompanhar o que você precisa fazer
description: Guarde as tarefas junto das pessoas e das coisas de que elas tratam, por um assistente ou pela API, e deixe que um lembrete as crie para você.
slug: tarefas
section: cofres
last_updated: 2027-01-01
---

# Acompanhar o que você precisa fazer

Uma tarefa é uma coisa que você pretende fazer: reservar uma mesa para o aniversário da Monica, devolver o livro do Ross, ligar para o veterinário sobre o Marcel. Ela fica em um cofre, junto das pessoas e das coisas de que trata.

:::note
As tarefas ainda não têm uma tela. Você as cria e conclui por um assistente conectado ao Monica, ou pela [API](/docs/api). A página **Cofres** conta as tarefas que faltam fazer em cada cofre, e os lembretes sobre uma tarefa aparecem com os seus outros lembretes.
:::

## O que uma tarefa guarda

- **Um título**, e uma descrição mais longa se você quiser.
- **Um dia** até o qual ela deve ser feita, ou nenhum. Ela não tem horário.
- **Do que ela trata**: pessoas, perfis, grupos, atividades, bens, notas ou listas do mesmo cofre. Uma tarefa pode tratar de vários deles.
- **Quem a faz.** É você, a menos que peça uma tarefa sem ninguém atribuído.
- **Outras tarefas.** Uma tarefa pode vir antes de outra, ou simplesmente estar relacionada com ela. O Monica avisa quando uma tarefa espera por outra, e ainda assim permite que você a conclua.

## Peça a um assistente

Depois que um assistente estiver conectado, como @doc(integrations.overview) mostra, diga a ele o que você quer em palavras simples:

- “Adicione uma tarefa para reservar uma mesa para o aniversário da Monica até sexta-feira, sobre a Monica.”
- “O que preciso fazer esta semana no meu cofre Friends?”
- “Reservei a mesa. Marque como feita.”

## Concluir, cancelar ou excluir

**Conclua** uma tarefa quando ela estiver feita. **Cancele-a** quando desistir dela e quiser guardar um registro. Nos dois casos ela pode ser reaberta.

:::warning
Uma tarefa excluída não vai para a lixeira. Ela some de vez, com os lembretes dela. Aquilo de que ela tratava permanece.
:::

## Receba lembretes de uma tarefa

Uma tarefa pode ter quantos lembretes você quiser, cada um em um dia próprio. Eles chegam pelos seus canais habituais, como @doc(reminders.how-they-work) explica. Concluir ou cancelar a tarefa os silencia. Reabri-la traz de volta as datas que ainda estão por vir.

## Deixe que um lembrete crie a tarefa

Alguns lembretes pedem que você faça algo a cada vez que chegam. Digamos que o aluguel do Chandler vença no primeiro dia de cada mês: peça a um assistente que faça o lembrete criar uma tarefa, e todo mês você encontra uma nova, com o nome do lembrete, para aquele dia e sobre o Chandler.

Só as datas que ainda estão por vir criam uma tarefa, e nunca duas para o mesmo dia. Alterar ou excluir o lembrete deixa como estão as tarefas já criadas.

A data do lembrete e a tarefa dele são encerradas separadamente. Concluir a tarefa não responde à data, e @doc(reminders.answer, "responder à data") não conclui a tarefa.

Um lembrete que lê um campo marcado como sensível cria tarefas que dizem tanto quanto o campo. Um assistente nunca as vê, e um script só as vê com uma chave de API autorizada a ler campos sensíveis.

## As tarefas em uma exportação

Quando você exporta a sua conta, as tarefas vão junto: o estado, o histórico, aquilo de que tratam, a ordem e os lembretes delas. Importar o arquivo as traz de volta, com algumas exceções que a importação lista para você:

- Os vínculos com bens, notas e listas ficam de fora, porque uma exportação ainda não os inclui.
- Qualquer outra pessoa a quem uma tarefa estava atribuída fica de fora. O que estava atribuído a você continua sendo seu.
- Um lembrete marcado para um único dia que já passou fica de fora.

## Próximos passos

- @doc(integrations.overview, "Conectar um assistente ou um script").
- @doc(reminders.create) sobre uma pessoa.
