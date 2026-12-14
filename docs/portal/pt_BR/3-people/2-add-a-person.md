---
id: contacts.add
title: Adicione uma pessoa
description: Registre alguém em um cofre como contato completo ou parcial, para ter uma página onde guardar o que você sabe sobre essa pessoa.
slug: adicione-uma-pessoa
section: pessoas
last_updated: 2026-12-12
---

# Adicione uma pessoa

Registre alguém em um cofre, para ter uma página onde guardar o que você sabe sobre essa pessoa.

Digamos que Phoebe acabou de se casar com Mike Hannigan e você quer ter Mike no seu cofre **Pessoal**, ao lado dela. Você o adiciona uma vez, e a página dele fica pronta para o aniversário, o número de telefone e como ele conhece todos os outros.

## Antes de começar

Abra o cofre a que a pessoa pertence. Um contato fica no cofre em que você o adicionou, e o Monica não consegue movê-lo para outro cofre depois. @doc(concepts.model) explica para que serve um cofre.

## Adicione a pessoa

::::steps
:::step title="Abra o formulário"
Na barra lateral do cofre, escolha **Pessoas** e depois **Adicionar alguém**. O painel do cofre também tem **Adicionar alguém**, no alto.
:::

:::step title="Digite o nome"
Digite `Mike` em **Nome próprio** e `Hannigan` em **Apelido**. Apenas o nome próprio é obrigatório.

::screenshot{label="O formulário Novo contato, com a seção Nome, os interruptores Favorito e Contato parcial e o botão Criar o contato" src="1-contacts.new.webp"}
:::

:::step title="Adicione o resto do nome, se você souber"
Preencha **Tratamento**, **Nome do meio**, **Sufixo**, **Alcunha** ou **Nome de solteiro** quando se aplicarem. Deixe os outros vazios.
:::

:::step title="Crie o contato"
Escolha **Criar o contato**.
:::
::::

O Monica diz **Mike Hannigan foi registrado** e abre a página dele. A página está vazia, pronta para o que você sabe sobre ele. @doc(contacts.edit) mostra como preenchê-la.

## Escolha como o nome é lido

**Ordem do nome** decide se o Monica escreve primeiro o nome próprio ou o sobrenome, e é assim que ele ordena a pessoa nas suas listas. Com **Seguir a sua preferência**, o nome próprio vem primeiro. Escolha **Apelido primeiro** para alguém cujo nome se escreve assim, por exemplo em japonês ou em húngaro. Abaixo do campo, **Escrito como** mostra o nome exatamente como o Monica vai escrevê-lo.

## Marque um favorito

Ative **Favorito** para as pessoas que você mais procura. Os favoritos ficam no alto da lista de pessoas, sob um título próprio. Você pode mudar isso depois pela estrela na foto da pessoa.

## Adicione um contato parcial

Ative **Contato parcial** para alguém que você quer nomear sem guardar um registro completo, como o barista do Central Perk cujo sobrenome você nunca soube.

Um contato parcial:

- tem uma página, e você pode preenchê-la como qualquer outra;
- fica fora das listas **Todos** e **Favoritos** e aparece apenas em **Contatos parciais**;
- não conta para o plano gratuito do monicahq.com.

A maioria dos contatos parciais é criada para você quando você liga alguém a uma pessoa que ainda não está no Monica e deixa **Criar uma ficha de contato para esta pessoa** desmarcado. A página de um contato parcial diz isso em uma faixa no alto. Para torná-lo um contato completo mais tarde, escolha **Tornar contato completo** nessa faixa e confirme. No plano gratuito, isso exige que ainda haja uma vaga nele.

Você também pode tornar parcial de novo um contato completo. @doc(contacts.edit) explica como.

## Adicione várias pessoas em sequência

Marque **Criar outro a seguir a este** antes de escolher **Criar o contato**. O Monica salva a pessoa e abre de novo um formulário vazio, em vez da página dela. Isso é mais rápido quando você está registrando uma família inteira.

## Escolha um modelo

Um modelo decide quais abas e seções a página de um contato guarda. Todo cofre tem um modelo padrão para novos contatos, e o Monica o usa, a menos que você escolha outro. Quando a sua conta tem mais de um modelo de contato, o formulário mostra **De onde parte este contato**, com uma lista **Modelo** para você escolher. @doc(concepts.model) explica os modelos.

## Se o formulário recusar

- **O cofre não tem modelo.** O formulário diz **Este cofre não tem um modelo de onde os novos contatos possam partir**. Logo depois do cadastro, o Monica ainda está preparando seus modelos: espere um instante e abra o formulário de novo. Se não for isso, dê ao cofre um modelo padrão nas configurações dele.
- **Você atingiu o limite do plano gratuito.** No monicahq.com, o plano gratuito comporta um número definido de contatos em todos os seus cofres. Quando você o atinge, o formulário diz isso e **Criar o contato** fica indisponível. O acesso completo remove o limite. Os contatos parciais não contam para ele.

## Depois de salvar

O Monica procura possíveis duplicados em segundo plano, por exemplo um segundo Mike Hannigan que já esteja no cofre. Ele nunca une ninguém por conta própria. Para ver o que ele encontrou, abra **Pessoas**, depois o menu ao lado de **Adicionar alguém** e escolha **Gerenciar duplicados**. @doc(duplicates.review) explica a lista.

## Próximos passos

- @doc(contacts.edit, "Preencha o que você sabe") sobre a pessoa.
- @doc(contacts.photo, "Adicione uma foto") para reconhecê-la na lista.
