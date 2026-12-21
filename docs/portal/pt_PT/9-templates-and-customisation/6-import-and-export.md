---
id: templates.import-export
title: Partilhar um modelo como um ficheiro
description: Exporte um modelo ou uma secção como um ficheiro e importe-o para outra conta ou instância.
slug: partilhar-um-modelo-como-um-ficheiro
section: modelos-e-personalizacao
last_updated: 2026-12-20
---

# Partilhar um modelo como um ficheiro

Exporte um modelo ou uma única secção como um ficheiro e importe-o para outra conta, em monicahq.com ou em qualquer outra instância. Use isto para levar um modelo que construiu para uma nova conta, para o dar a uma pessoa, ou para guardar uma cópia de uma estrutura que levou algum tempo a acertar.

## O que um ficheiro contém

Um ficheiro contém apenas a estrutura: todas as páginas, secções e campos, pela ordem em que os dispôs, e as listas de valores de onde os campos escolhem. Nunca contém contactos, notas, lembretes, ficheiros nem fotografias. Um campo chamado **Alcunha** é exportado; as alcunhas que escreveu nele não.

:::note
Os rótulos viajam. Se deu a um campo o nome de alguém, renomeie-o antes de o ficheiro sair.
:::

## Exportar um modelo

Só um modelo com uma versão publicada pode ser exportado.

::::steps
:::step title="Abrir o ecrã de partilha"
Abra o modelo nas suas definições, abra o menu de **Criar uma nova versão** e escolha **Partilhar no mercado**, que diz **Exportar o modelo** quando o mercado não está aberto na sua conta. O ecrã **Partilhar Amigos**, com o nome do seu modelo, oferece duas formas de partilhar.
:::

:::step title="Abrir o ficheiro"
Em **Exportar um ficheiro**, escolha **Ver o que está lá dentro** para ler primeiro o ficheiro, ou **Exportar o modelo** para ir direto a ele.

::screenshot{label="O ecrã Partilhar do Contacto básico, com Exportar um ficheiro, Publicar no mercado e O que nunca sai, seja qual for a opção" src="1-settings.templateShare.index.webp"}
:::

:::step title="Guardá-lo"
Escolha **Descarregar o ficheiro** para o guardar, ou **Copiar para a área de transferência**.
:::
::::

O ficheiro é um ficheiro JSON com o nome do modelo e da sua versão, como `amigos-v1.json`.

## Exportar uma secção

Uma secção publicada pode viajar sozinha, para ser acrescentada a um modelo que outra pessoa já tem. Na secção, no construtor, escolha **Partilhar esta secção** e exporte-a da mesma forma.

## Importar um modelo

::::steps
:::step title="Abrir o ecrã de importação"
Em **Modelos**, escolha **Importar um ficheiro**.
:::

:::step title="Colar o ficheiro"
Abra o ficheiro `.json` num editor de texto, copie-o todo e cole-o em **O ficheiro**, incluindo as chavetas exteriores.

::screenshot{label="O ecrã Importar um modelo, com a caixa para colar o ficheiro e o botão Verificar este ficheiro" src="2-settings.templateImport.new.webp"}
:::

:::step title="Verificá-lo"
Escolha **Verificar este ficheiro**. O Monica lê-o sem importar nada e diz **Este ficheiro pode ser importado**, com o nome que vai ter, a sua estrutura e as listas de valores que traz, ou **Este ficheiro não pode ser importado**, com o motivo.
:::

:::step title="Importá-lo"
Escolha **Importá-lo como rascunho**.
:::
::::

O Monica diz **O modelo foi importado**. Chega como rascunho, e nada é oferecido a um contacto até o publicar, como mostra @doc(templates.change). Importar nunca toca num contacto que já tenha.

## Quando o ficheiro encontra o que já tem

- **O nome** é mantido tal como está, mesmo que já tenha um modelo com esse nome. Ao slug é acrescentado um número se já estiver ocupado, como `amigos-2`.
- **Uma lista de valores** que já tenha, com a mesma chave, é reutilizada em vez de criada duas vezes.
- **Um tipo de perfil** que já tenha é reutilizado. Um que falte é criado.
- **Secções** são sempre criadas de novo.

## Importar uma secção

Uma secção é importada para a página de um rascunho. Abra o rascunho no construtor, vá à página a que ela pertence e escolha **Importar uma secção**. O resto funciona como um modelo: cole, verifique e depois **Pô-la nesta página**. Fica no fim da página.

## Passos seguintes

- Leia @doc(marketplace.overview) sobre a partilha com toda a gente.
