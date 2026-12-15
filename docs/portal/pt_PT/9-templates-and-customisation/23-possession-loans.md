---
id: customise.possession-loans
title: Registar quem tem um bem
description: Registe um bem emprestado a alguém ou pedido emprestado, veja quem o tem agora e marque-o como devolvido.
slug: emprestimos-de-bem
section: modelos-e-personalizacao
last_updated: 2026-11-20
---

# Registar quem tem um bem

As coisas saem das suas mãos sem mudar de dono. Uma máquina fotográfica vai para um amigo nas férias, um quadro vai para um museu para uma exposição, um berbequim vem do vizinho para um fim de semana. A secção **Empréstimos** de um dos seus @doc(customise.possessions, "bens") responde a duas perguntas: quem o tem agora e quando deve ser devolvido?

Ross emprestou o seu teclado a Phoebe a 2 de maio, para um concerto, e ela prometeu devolvê-lo até dia 10. É um empréstimo: emprestado a Phoebe, ativo, a devolver a 10 de maio.

Abra um bem e escolha **Empréstimos** na lista das suas secções. O número ao lado indica quantos empréstimos tem.

## Empréstimos e propriedade

Um empréstimo nunca muda quem é o dono do bem, por isso não acrescenta nada às suas @doc(customise.possession-transactions, "transações"). Regista uma pessoa, um sentido e alguns dias.

- **Emprestado** significa que o bem saiu das suas mãos. **Emprestado de** significa que veio para elas de outra pessoa.
- Um empréstimo está **Planeado**, **Ativa** ou **Devolvido**. Um bem tem no máximo um empréstimo ativo, já que não pode estar em dois sítios ao mesmo tempo.
- A pessoa é um dos seus contactos do mesmo cofre, por isso o empréstimo aparece também na página dela.

## Ver quem o tem

Quando um empréstimo está ativo, um painel no topo da secção diz quem tem o bem, desde quando, e quando deve ser devolvido. Passado o dia de devolução, diz há quantos dias foi. Sem empréstimo ativo, a secção diz que não está emprestado a ninguém neste momento.

**Todos os empréstimos** seguem-se, o mais recente primeiro, com quantos empréstimos há e quantos foram emprestados. Cada empréstimo indica a pessoa, um estado, o seu período, a sua finalidade e o estado em que saiu, o estado em que voltou ou o seu dia de devolução, e qualquer caução. O estado lê-se **Consigo neste momento** para um empréstimo ativo, **Em atraso** quando o dia de devolução passou, **Planeado** ou **Devolvido**.

## Emprestá-lo a alguém

::::steps
:::step title="Abrir o formulário"
Em **Empréstimos**, escolha **Adicionar um empréstimo**.

::screenshot{label="A página Empréstimos do anel de noivado, com o botão Adicionar um empréstimo e o empréstimo a Rachel Green listado como devolvido" src="1-possessions.loans.index.webp"}
:::

:::step title="Dizer em que sentido vai"
Escolha **Emprestado** ou **Emprestado de** em **Sentido** e o **Estado**. Um novo empréstimo começa como ativo.
:::

:::step title="Escolher a pessoa"
Escreva um nome em **Contacto** e escolha a pessoa entre os seus contactos neste cofre. Quando ninguém corresponde, escolha **Criar** para anotar um novo contacto com o empréstimo. Só é preciso um nome próprio; o resto da página da pessoa pode ser preenchido mais tarde.
:::

:::step title="Acrescentar os pormenores"
**Começou em** começa com a data de hoje. Acrescente o dia em que deve ser **A devolver até**, o estado em que saiu, uma caução e a sua moeda, e uma **Finalidade** se valer a pena recordá-los. Uma linha por baixo do formulário resume o que o empréstimo regista.

::screenshot{label="O formulário do empréstimo, preenchido com o empréstimo do anel de noivado a Rachel Green, com as suas datas, estados e finalidade" src="2-possessions.loans.edit.webp"}
:::

:::step title="Guardar o empréstimo"
Escolha **Adicionar empréstimo**.
:::
::::

Um empréstimo é recusado quando outro empréstimo do mesmo bem já está ativo. Marque primeiro esse como devolvido.

## Marcá-lo como devolvido

Quando o bem volta, escolha **Marcar como devolvido** no painel ou no empréstimo. O formulário abre com o estado definido como **Devolvido** e **Devolvido em** definido como a data de hoje. Acrescente o estado em que voltou e escolha **Guardar as alterações**.

## Guardá-lo na proveniência

Alguns empréstimos fazem parte da história de um bem: um quadro mostrado numa exposição, um relógio fotografado para um livro. Assinale **Adicionar à proveniência** e o empréstimo regista uma mudança de custódia na @doc(customise.possession-provenance, "proveniência") quando começa e outra quando termina. Editar o empréstimo mantém ambas em sintonia, e desassinalar a caixa remove-as. Os empréstimos pessoais podem ficar de fora.

## Editar ou eliminar um empréstimo

Escolha **Editar** num empréstimo para alterar qualquer parte dele. Escolha **Eliminar** num empréstimo registado por engano.

:::warning
Eliminar um empréstimo não pode ser anulado. Os seus eventos de proveniência são eliminados com ele.
:::

Escolha **Eliminar** de novo para confirmar, ou **Manter** para o deixar como estava. A pessoa continua nos seus contactos. Eliminar um bem elimina com ele os seus empréstimos.

## Na página da pessoa

Alguém que teve ou emprestou um dos seus bens mostra um painel **Empréstimos** na sua página, cada empréstimo com uma ligação ao bem. Eliminar esse contacto mantém o empréstimo, que passa a nomear um contacto eliminado. Fundir dois contactos junta os seus empréstimos, e anular a fusão devolve-os.

## Pela API ou por um assistente

Os empréstimos também se podem listar, registar, alterar e eliminar através da [referência da API](/docs/api) e por um assistente ligado, como explica o [guia do MCP](/docs/mcp).
