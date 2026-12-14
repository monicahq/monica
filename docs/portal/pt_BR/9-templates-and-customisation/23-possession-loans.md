---
id: customise.possession-loans
title: Registre quem está com um bem
description: Registre um bem emprestado a alguém ou tomado emprestado de alguém, veja quem está com ele agora e marque-o como devolvido.
slug: registre-quem-esta-com-um-bem
section: modelos-e-personalizacao
last_updated: 2026-11-20
---

# Registre quem está com um bem

As coisas saem das suas mãos sem mudar de dono. Uma câmera vai para um amigo nas férias, um quadro vai para um museu para uma exposição, uma furadeira vem do vizinho para um fim de semana. A seção **Empréstimos** de um dos seus @doc(customise.possessions, "bens") responde a duas perguntas: quem está com ele agora e quando ele deve voltar?

Ross emprestou o teclado dele a Phoebe em 2 de maio, para um show, e ela prometeu devolvê-lo até o dia 10. É um empréstimo: emprestado a Phoebe, ativo, a devolver em 10 de maio.

Abra um bem e escolha **Empréstimos** na lista das suas seções. O número ao lado diz quantos empréstimos ele tem.

## Empréstimos e propriedade

Um empréstimo nunca muda quem é o dono do bem, então não acrescenta nada às @doc(customise.possession-transactions, "transações") dele. Ele registra uma pessoa, um sentido e alguns dias.

- **Emprestado** significa que o bem saiu das suas mãos. **Emprestado de** significa que ele chegou às suas de outra pessoa.
- Um empréstimo é **Planejado**, **Ativo** ou **Devolvido**. Um bem tem no máximo um empréstimo ativo, já que não pode estar em dois lugares ao mesmo tempo.
- A pessoa é um dos seus contatos do mesmo cofre, então o empréstimo também aparece na página dela.

## Veja quem está com ele

Quando um empréstimo está ativo, um painel no alto da seção diz quem está com o bem desde quando e quando ele deve voltar. Passado o dia de devolução, diz há quantos dias isso foi. Sem um empréstimo ativo, a seção diz que ele não está emprestado a ninguém agora.

**Todos os empréstimos** vêm em seguida, do mais recente ao mais antigo, com quantos empréstimos há e quantos deles foram emprestados. Cada empréstimo mostra a pessoa, um status, o período, a finalidade, e o estado em que ele saiu, o estado em que voltou ou o dia de devolução, e qualquer caução. O status aparece como **Neste momento com ele** para um empréstimo ativo, **Atrasado** quando o dia de devolução passou, **Planejado** ou **Devolvido**.

## Empreste-o a alguém

::::steps
:::step title="Abra o formulário"
Em **Empréstimos**, escolha **Adicionar um empréstimo**.

::screenshot{label="A página Empréstimos do Anel de noivado, com o botão Adicionar um empréstimo e o empréstimo a Rachel Green listado como devolvido" src="1-possessions.loans.index.webp"}
:::

:::step title="Diga em que sentido ele vai"
Escolha **Emprestado** ou **Emprestado de** em **Sentido** e o **Status**. Um novo empréstimo começa como ativo.
:::

:::step title="Escolha a pessoa"
Digite um nome em **Contato** e escolha a pessoa entre os seus contatos deste cofre. Quando ninguém corresponde, escolha **Criar** para anotar um novo contato junto com o empréstimo. Só o primeiro nome é necessário; o resto da página dele pode ser preenchido depois.
:::

:::step title="Adicione os detalhes"
**Começou em** começa em hoje. Adicione o dia em que deve ser **A devolver até**, o estado em que ele saiu, uma caução e a moeda dela, e uma **Finalidade**, se valer a pena lembrá-las. Uma linha abaixo do formulário resume o que o empréstimo registra.

::screenshot{label="O formulário de empréstimo, preenchido com o empréstimo do anel de noivado a Rachel Green, com as datas, os estados e a finalidade" src="2-possessions.loans.edit.webp"}
:::

:::step title="Salve o empréstimo"
Escolha **Adicionar empréstimo**.
:::
::::

Um empréstimo é recusado quando outro empréstimo do mesmo bem já está ativo. Marque esse como devolvido primeiro.

## Marque-o como devolvido

Quando o bem volta, escolha **Marcar como devolvido** no painel ou no empréstimo. O formulário abre com o status em **Devolvido** e **Devolvido em** com a data de hoje. Adicione o estado em que ele voltou e escolha **Salvar as alterações**.

## Mantenha-o na procedência

Alguns empréstimos fazem parte da história de um bem: um quadro mostrado em uma exposição, um relógio fotografado para um livro. Marque **Adicionar à procedência** e o empréstimo registra uma mudança de custódia na @doc(customise.possession-provenance, "procedência") quando começa e outra quando termina. Editar o empréstimo mantém os dois em sincronia, e desmarcar a caixa os remove. Empréstimos pessoais podem ficar de fora.

## Edite ou exclua um empréstimo

Escolha **Editar** em um empréstimo para alterar qualquer parte dele. Escolha **Excluir** em um empréstimo registrado por engano.

:::warning
Excluir um empréstimo não pode ser desfeito. Os eventos de procedência dele são excluídos junto.
:::

Escolha **Excluir** de novo para confirmar, ou **Manter** para deixá-lo como estava. A pessoa continua nos seus contatos. Excluir um bem exclui os empréstimos dele junto.

## Na página da pessoa

Quem teve ou emprestou um dos seus bens mostra um painel **Empréstimos** na página dela, cada empréstimo levando ao bem. Excluir esse contato mantém o empréstimo, que então cita um contato excluído. Mesclar dois contatos reúne os empréstimos deles, e desfazer a mesclagem os devolve.

## Pela API ou por um assistente

Os empréstimos também podem ser listados, registrados, alterados e excluídos pela [referência da API](/docs/api) e por um assistente conectado, como explica o [guia do MCP](/docs/mcp).
