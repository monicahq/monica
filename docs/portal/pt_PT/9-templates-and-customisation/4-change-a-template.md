---
id: templates.change
title: Alterar um modelo
description: Adicione, mova, renomeie ou retire páginas, secções e campos num rascunho e depois publique o resultado como uma nova versão.
slug: alterar-um-modelo
section: modelos-e-personalizacao
last_updated: 2026-11-25
---

# Alterar um modelo

Adicione, mova, renomeie ou retire as páginas, as secções e os campos de um modelo e depois publique o resultado como uma nova versão. Os contactos que já usam o modelo mantêm o que mostram até os mover, como explica @doc(templates.versions).

Abra as suas definições, escolha **Modelos** e depois **Abrir** no modelo, ou **Continuar o rascunho** se já houver um rascunho em curso.

## Começar um rascunho

Uma versão publicada não pode ser alterada. O construtor diz **Esta versão está publicada, pelo que não pode ser alterada**, e os seus controlos ficam indisponíveis.

::screenshot{label="O construtor do Contacto básico, publicado como v1, com o aviso de que não pode ser alterado e o botão Criar uma nova versão" src="1-settings.templateBuilder.index.webp"}

Escolha **Criar uma nova versão**. O Monica diz **Foi começado um rascunho** e copia para ele a versão publicada. A versão publicada não muda, e todos os contactos que a usam funcionam como antes. Um modelo tem no máximo um rascunho: se existir um, **Continuar o rascunho** abre-o.

Para abandonar um rascunho, escolha **Eliminar o rascunho** e depois **Eliminar**. O que estava publicado não muda.

## Páginas

Uma página é um separador da página do contacto.

- Escolha **Adicionar uma página** e dê-lhe um nome de uma ou duas palavras, como `Trabalho`.
- Em **Esta página**, escolha **Renomear**, **Reordenar** para mover os separadores para a esquerda e para a direita, ou **Retirar**.

Uma página só pode ser retirada quando não tem nenhuma secção, e um modelo mantém sempre pelo menos uma página.

## Secções

- **Adicionar uma secção a Geral**, com o nome do separador em que está, acrescenta uma secção. Escolha a sua marca, dê-lhe um nome e escolha **Adicionar**.
- **Renomear** altera o seu título neste modelo.
- **Mover para** coloca-a noutra página.
- Arraste-a pela pega para mudar o seu lugar na página.
- **Retirar** tira-a deste modelo. A própria secção não é tocada, e todos os outros modelos que a têm ficam como estão.

Uma secção pode ser usada por mais de um modelo. Quando altera um campo numa secção partilhada ou publicada, o Monica dá à secção uma nova versão, e os outros modelos ficam exatamente como estão.

## Campos

- **Adicionar um campo** abre uma página que pergunta **Como se chama?** e **E que género de coisa é?** Escreva um **Rótulo**, escolha um tipo e escolha **Adicionar o campo**. Um tipo que oferece escolhas pergunta também de que lista de valores vêm as escolhas, como explica @doc(customise.value-lists).
- Escolha um campo para abrir as suas definições: o seu **Rótulo**, o **Texto de ajuda** e o **Texto indicativo**, e se é **Obrigatório**, **Sensível** ou **Destacado**. Escolha **Guardar o campo**.
- Arraste um campo pela pega para o mover dentro da sua secção.
- Para eliminar um campo, abra-o, escolha **Eliminar o campo** e confirme. É retirado apenas do rascunho. A versão publicada mantém-no.

O tipo de um campo fica fixo depois de adicionado. Para o alterar, retire o campo e adicione o que quer.

### Campos dentro de um bloco repetido

Um **Repetidor** contém campos que são perguntados de novo a cada entrada, como a pessoa e o papel de cada responsável por um animal. Abra o repetidor e escolha **Adicionar um campo dentro**. Um repetidor não pode estar dentro de outro repetidor.

### Campos sensíveis e destacados

- **Sensível** esconde o valor no ecrã até o revelar, e deixa-o de fora de uma ligação de partilha, a menos que inclua os campos sensíveis. Não é um cadeado: qualquer pessoa com sessão iniciada na sua conta pode revelá-lo.
- **Destacado** mostra o valor no cabeçalho da página do contacto, e também na sua secção.

O Monica também usa alguns campos para detetar duplicados, como os campos de e-mail e de telefone do **Contacto básico**. Esta definição não pode ser alterada hoje a partir do construtor.

## Publicar o rascunho

Escolha **Publicar esta versão**. O Monica diz que a versão foi publicada, e a partir daí não pode ser alterada.

:::note
Quando um modelo tem várias páginas, cada página tem de conter pelo menos uma secção antes de publicar. Retire primeiro uma página vazia, ou adicione-lhe uma secção.
:::

Publicar não altera nenhum contacto. Para mover contactos para a nova versão, veja @doc(templates.apply-new-version). Para que os novos contactos partam dela, escolha-a como modelo predefinido em @doc(vaults.settings, "as definições do cofre").

## O que um modelo descreve

Quando cria um modelo, **O que descreve** diz se é para contactos ou para um tipo de registo que criou, como **Animais**. Decide onde o modelo é oferecido: um modelo para contactos só aparece quando alguém adiciona um contacto, e um modelo para animais só quando alguém adiciona um animal.

Esta escolha não pode ser alterada depois, porque todos os registos feitos com o modelo passariam a mostrar campos pensados para outra coisa. Se escolheu mal, crie outro modelo e elimine este enquanto nada o usar.

## Renomear um modelo ou eliminá-lo

No modelo, escolha **Editar** para alterar o seu **Nome** e a sua **Descrição**. O seu slug, o nome curto no seu endereço, nunca muda, para que as ligações antigas continuem a funcionar.

Para eliminar um modelo, escolha **Eliminar o modelo** no mesmo ecrã e confirme. O Monica recusa enquanto algum contacto ainda usar uma das suas versões, e diz **O modelo ainda mostra registos e fica**. Mova primeiro esses contactos para outro modelo, um a um como explica @doc(contacts.change-template), ou todos de uma vez a partir das estatísticas da lista, como explica @doc(templates.change-many). O slug de um modelo eliminado continua ocupado, para que uma ligação antiga nunca possa chegar a outra coisa.

O seu último modelo para contactos não pode ser eliminado, porque um novo cofre faz partir dele o seu próprio contacto. O ecrã di-lo no lugar do botão. Quando elimina um modelo de que um cofre parte para os seus novos registos, esse cofre passa para o **Contacto básico**, ou para o modelo seguinte fornecido pelo Monica quando o Contacto básico já não existe, e depois para um dos seus.

Os ecrãs mencionam desativar um modelo em vez de o eliminar. Ainda não há controlo para isso na web.

## Modelos fornecidos

Os modelos que o Monica fornece, como o **Contacto básico**, o **Animal básico** e o **Animal**, estão listados em **Fornecido com o Monica**. Funcionam tal como estão, e a lista sugere copiar um antes de o alterar. Siga @doc(templates.build-your-own) para fazer uma cópia sua.

## Passos seguintes

- @doc(templates.apply-new-version, "Mova os contactos para a nova versão").
- @doc(templates.import-export, "Partilhe o modelo como um ficheiro").
