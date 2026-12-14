---
id: templates.change
title: Alterar um modelo
description: Adicione, mova, renomeie ou retire páginas, seções e campos em um rascunho e publique o resultado como uma nova versão.
slug: alterar-um-modelo
section: modelos-e-personalizacao
last_updated: 2026-11-25
---

# Alterar um modelo

Adicione, mova, renomeie ou retire as páginas, as seções e os campos de um modelo e publique o resultado como uma nova versão. Os contatos que já estão no modelo mantêm o que mostram até que você os mova, como explica @doc(templates.versions).

Abra as suas configurações, escolha **Modelos** e depois **Abrir** no modelo, ou **Continuar o rascunho** se já houver um em andamento.

## Começar um rascunho

Uma versão publicada não pode ser alterada. O construtor diz **Esta versão está publicada, então não pode ser alterada**, e seus controles ficam indisponíveis.

::screenshot{label="O construtor do Contato básico, publicado como v1, com o aviso de que não pode ser alterado e o botão Criar uma nova versão" src="1-settings.templateBuilder.index.webp"}

Escolha **Criar uma nova versão**. O Monica diz **Foi começado um rascunho** e copia a versão publicada para ele. A versão publicada não muda, e todos os contatos que estão nela funcionam como antes. Um modelo tem no máximo um rascunho: se já existir um, **Continuar o rascunho** o abre.

Para abandonar um rascunho, escolha **Excluir o rascunho** e depois **Excluir**. O que foi publicado não muda.

## Páginas

Uma página é uma aba da página do contato.

- **Adicionar uma página** e dar a ela um nome de uma ou duas palavras, como `Trabalho`.
- Em **Esta página**, escolha **Renomear**, **Reordenar** para mover as abas para a esquerda e para a direita, ou **Retirar**.

Uma página só pode ser retirada quando não contém nenhuma seção, e um modelo sempre mantém pelo menos uma página.

## Seções

- **Adicionar uma seção a Geral**, com o nome da aba em que você está, adiciona uma seção. Escolha a marca dela, dê um nome e escolha **Adicionar**.
- **Renomear** muda o título dela neste modelo.
- **Mover para** a coloca em outra página.
- Arraste-a pela alça para mudar o lugar dela na página.
- **Retirar** a tira deste modelo. A seção em si não é tocada, e todos os outros modelos que a levam continuam como estão.

Uma seção pode ser levada por mais de um modelo. Quando você altera um campo em uma seção compartilhada ou publicada, o Monica dá uma nova versão à seção, e os outros modelos continuam exatamente como estão.

## Campos

- **Adicionar um campo** abre uma página que pergunta **Como se chama?** e **E que gênero de coisa é?** Digite um **Rótulo**, escolha um tipo e escolha **Adicionar o campo**. Um tipo que oferece escolhas também pergunta de qual lista de valores as escolhas vêm, como explica @doc(customise.value-lists).
- Escolha um campo para abrir as configurações dele: o **Rótulo**, o **Texto de ajuda** e o **Texto indicativo**, e se ele é **Obrigatório**, **Sensível** ou **Destacado**. Escolha **Salvar o campo**.
- Arraste um campo pela alça para movê-lo dentro da seção dele.
- Para excluir um campo, abra-o e escolha **Excluir o campo**, depois confirme. Ele é removido só do rascunho. A versão publicada o mantém.

O tipo de um campo fica fixo depois de adicionado. Para mudá-lo, retire o campo e adicione o que você quer.

### Campos dentro de um bloco repetido

Um **Repetidor** contém campos que são perguntados de novo para cada entrada, como a pessoa e a função de cada cuidador de um animal de estimação. Abra o repetidor e escolha **Adicionar um campo dentro**. Um repetidor não pode ficar dentro de outro repetidor.

### Campos sensíveis e destacados

- **Sensível** esconde o valor na tela até que você o revele, e o deixa fora de um link de compartilhamento, a menos que você inclua os campos sensíveis. Não é uma tranca: qualquer pessoa conectada à sua conta pode revelá-lo.
- **Destacado** mostra o valor no cabeçalho da página do contato, além de na seção dele.

O Monica também usa alguns campos para identificar duplicados, como os campos de e-mail e de telefone do **Contato básico**. Essa configuração não pode ser alterada pelo construtor hoje.

## Publicar o rascunho

Escolha **Publicar esta versão**. O Monica diz que a versão foi publicada, e ela não pode mais ser alterada a partir daí.

:::note
Quando um modelo tem várias páginas, cada página precisa conter pelo menos uma seção antes de você publicar. Retire uma página vazia, ou adicione uma seção a ela, primeiro.
:::

Publicar não altera nenhum contato. Para mover contatos para a nova versão, veja @doc(templates.apply-new-version). Para que os novos contatos partam dela, escolha-a como modelo padrão em @doc(vaults.settings, "as configurações do cofre").

## O que um modelo descreve

Quando você cria um modelo, **O que descreve** diz se ele é para contatos ou para um tipo de registro que você criou, como **Animais**. Isso decide onde o modelo é oferecido: um modelo para contatos aparece só quando alguém adiciona um contato, e um modelo para animais só quando alguém adiciona um animal.

Essa escolha não pode ser alterada depois, porque todos os registros feitos com o modelo passariam a mostrar campos pensados para outra coisa. Se você escolheu errado, crie outro modelo e exclua este enquanto nada o usa.

## Renomear um modelo ou excluí-lo

No modelo, escolha **Editar** para mudar o **Nome** e a **Descrição**. O slug dele, o nome curto no endereço, nunca muda, então os links antigos continuam funcionando.

Para excluir um modelo, escolha **Excluir o modelo** na mesma tela e confirme. O Monica recusa enquanto algum contato ainda usar uma das versões dele, e diz **O modelo ainda mostra registros e fica**. Mova primeiro esses contatos para outro modelo, um a um como explica @doc(contacts.change-template), ou todos de uma vez pelas estatísticas da lista, como explica @doc(templates.change-many). O slug de um modelo excluído continua ocupado, de modo que um link antigo nunca possa chegar a outra coisa.

Seu último modelo para contatos não pode ser excluído, porque um novo cofre começa o seu próprio contato a partir dele. A tela diz isso no lugar do botão. Quando você exclui um modelo a partir do qual um cofre começa seus novos registros, esse cofre passa para o **Contato básico**, ou para o próximo modelo fornecido pelo Monica quando o Contato básico não existe mais, e depois para um dos seus.

As telas falam em desativar um modelo em vez de excluí-lo. Ainda não há um controle para isso na web.

## Modelos fornecidos

Os modelos que o Monica fornece, como o **Contato básico**, o **Animal básico** e o **Animal**, estão listados em **Fornecido com o Monica**. Eles funcionam como estão, e a lista sugere copiar um antes de alterá-lo. Siga @doc(templates.build-your-own) para fazer uma cópia sua.

## Próximos passos

- @doc(templates.apply-new-version, "Mova os contatos para a nova versão").
- @doc(templates.import-export, "Compartilhe o modelo como arquivo").
