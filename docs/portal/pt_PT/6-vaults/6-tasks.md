---
id: tasks.overview
title: Acompanhar o que tem de fazer
description: Guarde as tarefas junto das pessoas e das coisas a que dizem respeito, através de um assistente ou da API, e deixe que um lembrete as crie por si.
slug: tarefas
section: cofres
last_updated: 2027-01-01
---

# Acompanhar o que tem de fazer

Uma tarefa é uma coisa que tenciona fazer: reservar mesa para o aniversário da Monica, devolver o livro ao Ross, ligar ao veterinário por causa do Marcel. Fica num cofre, junto das pessoas e das coisas a que diz respeito.

:::note
As tarefas ainda não têm ecrã. Cria-as e conclui-as através de um assistente ligado ao Monica, ou através da [API](/docs/api). A página **Cofres** conta as tarefas que faltam fazer em cada cofre, e os lembretes sobre uma tarefa aparecem com os seus outros lembretes.
:::

## O que uma tarefa guarda

- **Um título**, e uma descrição mais longa se quiser.
- **Um dia** até ao qual deve ser feita, ou nenhum. Não tem hora.
- **Aquilo a que diz respeito**: pessoas, perfis, grupos, atividades, bens, notas ou listas do mesmo cofre. Uma tarefa pode dizer respeito a vários deles.
- **Quem a faz.** É você, a menos que peça uma tarefa sem ninguém atribuído.
- **Outras tarefas.** Uma tarefa pode vir antes de outra, ou simplesmente estar relacionada com ela. O Monica avisa-o quando uma tarefa aguarda outra, e mesmo assim permite que a conclua.

## Pedir a um assistente

Depois de ligar um assistente, como mostra @doc(integrations.overview), diga-lhe o que quer por palavras simples:

- «Adicione uma tarefa para reservar mesa para o aniversário da Monica até sexta-feira, sobre a Monica.»
- «O que tenho de fazer esta semana no meu cofre Amigos?»
- «Já reservei a mesa. Marque como feita.»

## Concluir, cancelar ou eliminar

**Conclua** uma tarefa quando estiver feita. **Cancele-a** quando desistir dela e quiser ficar com o registo. Em ambos os casos pode ser reaberta.

:::warning
Uma tarefa eliminada não vai para a reciclagem. Desaparece para sempre, com os seus lembretes. Aquilo a que dizia respeito fica.
:::

## Ser lembrado de uma tarefa

Uma tarefa pode ter quantos lembretes quiser, cada um num dia próprio. Chegam-lhe pelos seus canais habituais, como explica @doc(reminders.how-they-work). Concluir ou cancelar a tarefa silencia-os. Reabri-la traz de volta as datas ainda por vir.

## Deixar que um lembrete crie a tarefa

Alguns lembretes pedem-lhe que faça alguma coisa sempre que chegam. Imagine que a renda do Chandler vence no dia um de cada mês: peça a um assistente que faça o lembrete criar uma tarefa, e todos os meses encontra uma nova, com o nome do lembrete, para esse dia e sobre o Chandler.

Só as datas ainda por vir criam uma tarefa, e nunca duas para o mesmo dia. Alterar ou eliminar o lembrete deixa como estão as tarefas já criadas.

A data do lembrete e a sua tarefa são encerradas em separado. Concluir a tarefa não responde à data, e @doc(reminders.answer, "responder à data") não conclui a tarefa.

Um lembrete que lê um campo marcado como sensível cria tarefas que dizem tanto quanto o campo. Um assistente nunca as vê, e um script só as vê com uma chave API autorizada a ler campos sensíveis.

## As tarefas numa exportação

Quando exporta a sua conta, as tarefas vão com ela: o seu estado, o seu histórico, aquilo a que dizem respeito, a sua ordem e os seus lembretes. Importar o ficheiro trá-las de volta, com algumas exceções que a importação lhe apresenta:

- As ligações a bens, notas e listas ficam de fora, porque uma exportação ainda não os inclui.
- Qualquer outra pessoa a quem uma tarefa estava atribuída fica de fora. O que lhe estava atribuído a si continua a ser seu.
- Um lembrete definido para um único dia que já passou fica de fora.

## Passos seguintes

- @doc(integrations.overview, "Ligue um assistente ou um script").
- @doc(reminders.create) sobre uma pessoa.
