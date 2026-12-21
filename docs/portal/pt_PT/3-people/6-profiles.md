---
id: profiles.add
title: Guardar o registo de um animal de estimação ou de outra coisa
description: Registe um animal de estimação ou qualquer outra coisa que não seja uma pessoa como perfil, e veja em que difere de um contacto.
slug: guardar-o-registo-de-um-animal-de-estimacao
section: pessoas
last_updated: 2026-12-20
---

# Guardar o registo de um animal de estimação ou de outra coisa

Nem tudo o que quer recordar é uma pessoa. O Ross tinha um macaco chamado Marcel, e talvez queira anotar a espécie dele, o aniversário e quem cuida dele. O Monica guarda registos como este como perfis.

## Perfis e contactos

Um perfil é o registo de algo que não é uma pessoa. Cada perfil pertence a um tipo de perfil, e o Monica prepara um tipo para si: **Animais**. Pode criar outros tipos nas definições da sua conta, em **Contactos e mais**.

Um perfil difere de um contacto em dois aspetos:

- As relações ligam apenas contactos, por isso um perfil nunca aparece no separador **Relações** de um contacto. Um animal de estimação liga-se às suas pessoas através dos seus próprios campos, como **Cuidadores**. A página do contacto lista então o animal em **Perfis**, com o que a pessoa é para ele, como **Proprietário**.
- Os perfis não contam para o plano gratuito no monicahq.com, que conta contactos.

@doc(concepts.model) explica como os perfis se encaixam nos cofres e nos contactos.

## Adicionar um animal de estimação

Cada tipo de perfil tem a sua própria entrada no grupo **Pessoas** da barra lateral do cofre, a seguir a **Pessoas**. Um tipo aparece em todos os cofres depois de ativado e de um dos seus modelos estar publicado.

::::steps
:::step title="Abrir a lista de animais"
Na barra lateral do cofre, escolha **Animais** e depois **Adicionar Animal**.
:::

:::step title="Escolher o modelo"
Em **De onde parte este registo**, o Monica escolheu **Animal básico**, o modelo do cofre. Escolha antes **Animal** para guardar mais sobre o Marcel: o feitio, o que gosta e o que teme, a alimentação e a rotina, a saúde e os documentos. O formulário muda para mostrar o que o modelo escolhido pede. Este passo só existe quando há mais de um modelo para escolher.
:::

:::step title="Indicar o nome"
Escreva `Marcel` em **Nome**. É o único campo obrigatório.

::screenshot{label="O formulário Novo Animal, com o campo Nome, a secção Dados do animal e Cuidadores em Pessoas" src="1-entities.new.webp"}
:::

:::step title="Preencher os dados"
Em **Dados do animal**, preencha o que sabe: **Espécie**, **Raça**, **Sexo**, **Aniversário**, **Data de adoção** e **Número do microchip**. Se souber o dia de uma data mas não o ano, assinale **Não sei o ano** e escolha o mês e o dia.

Para ser avisado do aniversário do Marcel todos os anos, assinale **Lembrar-me desta data** em **Aniversário**, como faria num contacto. Todas as datas de um perfil oferecem essa caixa.
:::

:::step title="Indicar quem cuida dele"
Em **Cuidadores**, escolha **Adicionar outro**. Em **Pessoa**, escolha o Ross Geller entre os seus contactos e, em **Função**, escreva o que ele é para o Marcel, como `Proprietário`.
:::

:::step title="Guardar"
Escolha **Guardar**.
:::
::::

O Monica diz **Marcel está anotado** e lista-o em **Animais**. O formulário oferece também **Cuidados**, para notas sobre alimentação, rotina e saúde, e **Notas**. Estas secções vêm do modelo **Animal básico**. No modelo **Animal**, os mesmos dados ficam em **Identidade** e o formulário tem duas páginas, **Perfil** e **Vida diária e cuidados**.

## Abrir um perfil

Na lista de **Animais**, escolha **Marcel**. A página dele mostra tudo o que está anotado sobre ele, disposto da forma que o modelo dele organiza. Por baixo do nome, o Monica repete os poucos campos que o modelo destaca: no **Animal**, a espécie, a raça e a data de nascimento.

- À esquerda, **Páginas** lista as páginas do modelo, com quantos campos cada uma tem. Escolha uma para ver as suas secções. Por baixo da lista, o Monica indica o modelo e a versão com que o Marcel foi anotado.
- À direita, cada secção é uma caixa de linhas com etiqueta, como **Espécie** e **Aniversário** em **Dados do animal**. Um campo que ninguém preencheu fica na sua linha e lê-se **Sem registo**, para ver o que ainda falta.

Um cuidador que indicou é um link para a página de contacto dele, e o Marcel aparece em **Perfis** nessa página, para poder ir de um ao outro.

## Corrigir um perfil

::::steps
:::step title="Abrir o formulário"
Na página do Marcel, escolha **Editar**. O formulário mostra todos os campos do modelo dele, preenchidos com o que está anotado.
:::

:::step title="Alterar o que está errado"
Corrija o nome ou qualquer campo. Esvazie um campo para remover o que ele continha.
:::

:::step title="Guardar"
Escolha **Guardar**. O Monica diz **Marcel está guardado** e mostra de novo a página dele.
:::
::::

Corrigir um perfil nunca o passa para uma versão mais recente do modelo. Se o modelo **Animal básico** ganhou um campo desde que o Marcel foi anotado, o formulário dele continua a pedir o que a sua própria versão pede.

Para eliminar um perfil, abra o formulário **Editar** dele e escolha **Excluir Marcel** no fim, e depois confirme. Vai para a Reciclagem do cofre, de onde o pode restaurar nas definições do cofre durante 30 dias.

## Quando falta um tipo de perfil na barra lateral

O tipo está desativado nas definições da sua conta, ou nenhum dos seus modelos está publicado. Volte a ativá-lo em **Contactos e mais** e verifique se o respetivo modelo, **Animal básico** para os animais, está publicado e ativado. Os perfis já anotados são mantidos em qualquer dos casos, e a pesquisa continua a encontrá-los.

## Quando Adicionar está indisponível

A lista de um tipo de perfil diz porquê, quando não pode adicionar nada:

- **Este tipo está desativado.** O tipo de perfil está desligado nas definições da sua conta. Volte a ativá-lo em **Contactos e mais**.
- **Não é possível adicionar nada até ser publicado um modelo para Animais.** Nenhum modelo deste tipo de perfil está publicado e ativado. Nas definições da sua conta, verifique se o modelo, **Animal básico** para os animais, está publicado e ativado.

## Passos seguintes

- @doc(contacts.add, "Adicione as pessoas") que cuidam dos seus animais de estimação, para as poder indicar como cuidadores.
- Leia @doc(concepts.model) para ver onde os perfis ficam entre os cofres e os contactos.
