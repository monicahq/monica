---
id: templates.import-export
title: Compartilhar um modelo como arquivo
description: Exporte um modelo ou uma seção como arquivo e importe-o em outra conta ou instância.
slug: compartilhar-um-modelo-como-arquivo
section: modelos-e-personalizacao
last_updated: 2026-12-20
---

# Compartilhar um modelo como arquivo

Exporte um modelo ou uma única seção como arquivo e importe-o em outra conta, no monicahq.com ou em qualquer outra instância. Use isso para levar um modelo que você criou para uma nova conta, para entregá-lo a uma pessoa ou para guardar uma cópia de uma estrutura que deu trabalho para acertar.

## O que um arquivo contém

Um arquivo contém apenas a estrutura: cada página, seção e campo, na ordem em que você os arrumou, e as listas de valores de que os campos escolhem. Ele nunca contém contatos, notas, lembretes, arquivos ou fotos. Um campo chamado **Alcunha** é exportado; os apelidos que você escreveu nele não são.

:::note
Os rótulos viajam. Se você deu a um campo o nome de alguém, renomeie-o antes de o arquivo sair.
:::

## Exporte um modelo

Só um modelo com uma versão publicada pode ser exportado.

::::steps
:::step title="Abra a tela de compartilhamento"
Abra o modelo nas suas configurações, abra o menu de **Criar uma nova versão** e escolha **Compartilhar no mercado**, que diz **Exportar o modelo** quando o mercado não está aberto na sua conta. A tela **Compartilhar Amigos**, com o nome do seu modelo, oferece duas maneiras de compartilhar.
:::

:::step title="Abra o arquivo"
Em **Exportar um arquivo**, escolha **Ver o que está dentro** para ler o arquivo primeiro, ou **Exportar o modelo** para ir direto a ele.

::screenshot{label="A tela de compartilhamento do Contato básico, com Exportar um arquivo, Publicar no mercado e O que nunca sai, de qualquer forma" src="1-settings.templateShare.index.webp"}
:::

:::step title="Guarde-o"
Escolha **Baixar o arquivo** para salvá-lo, ou **Copiar para a área de transferência**.
:::
::::

O arquivo é um arquivo JSON com o nome do modelo e da versão dele, como `friends-v1.json`.

## Exporte uma seção

Uma seção publicada pode viajar sozinha, para ser adicionada a um modelo que outra pessoa já tem. Na seção, no construtor, escolha **Compartilhar esta seção** e exporte-a da mesma forma.

## Importe um modelo

::::steps
:::step title="Abra a tela de importação"
Em **Modelos**, escolha **Importar um arquivo**.
:::

:::step title="Cole o arquivo"
Abra o arquivo `.json` em um editor de texto, copie tudo e cole em **O arquivo**, com as chaves externas incluídas.

::screenshot{label="A tela Importar um modelo, com a caixa para colar o arquivo e o botão Verificar este arquivo" src="2-settings.templateImport.new.webp"}
:::

:::step title="Verifique-o"
Escolha **Verificar este arquivo**. O Monica o lê sem importar nada e diz **Este arquivo pode ser importado**, com o nome que ele vai ter, a estrutura e as listas de valores que traz, ou **Este arquivo não pode ser importado**, com o motivo.
:::

:::step title="Importe-o"
Escolha **Importá-lo como rascunho**.
:::
::::

O Monica diz **O modelo foi importado**. Ele chega como rascunho, e nada é oferecido a um contato até que você o publique, como mostra @doc(templates.change). Importar nunca toca em um contato que você já tem.

## Quando o arquivo encontra o que você já tem

- **O nome** é mantido como está, mesmo que você já tenha um modelo com esse nome. O slug ganha um número se já estiver ocupado, como `friends-2`.
- **Uma lista de valores** que você já tem, com a mesma chave, é reutilizada em vez de criada duas vezes.
- **Um tipo de perfil** que você já tem é reutilizado. Um que falta é criado.
- **Seções** são sempre criadas novas.

## Importe uma seção

Uma seção é importada na página de um rascunho. Abra o rascunho no construtor, vá até a página a que ela pertence e escolha **Importar uma seção**. O resto funciona como um modelo: cole, verifique e depois **Colocá-la nesta página**. Ela vai parar no fim da página.

## Próximos passos

- Leia @doc(marketplace.overview) sobre compartilhar com todo mundo.
