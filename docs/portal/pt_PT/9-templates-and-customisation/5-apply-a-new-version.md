---
id: templates.apply-new-version
title: Mover um contacto para uma nova versão do modelo
description: Mova um contacto para uma versão mais recente do modelo quando quiser que a sua página mostre as novas secções e campos.
slug: mover-um-contacto-para-uma-nova-versao-do-modelo
section: modelos-e-personalizacao
last_updated: 2026-12-20
---

# Mover um contacto para uma nova versão do modelo

Quando um modelo tem uma versão mais recente, os contactos que já o usam ficam onde estão até os mover. Mova um contacto quando quiser que a sua página mostre as novas secções e campos, e deixe-o quando não quiser. @doc(templates.versions) explica porquê.

## Aplicar a nova versão

Quando é publicada uma versão mais recente do modelo de um contacto, a sua página diz **A versão 2 do modelo Amigos está pronta**, com o número e o nome do seu modelo, e a nota escrita quando foi publicada.

::::steps
:::step title="Ler o aviso"
Abra a página do contacto. O aviso explica que nada muda até aplicar a nova versão, e que tudo o que já está escrito se mantém.

::screenshot{label="A página da Rachel Green com um aviso a dizer que a versão 2 do modelo Contacto básico está pronta, e um botão Aplicar a versão 2" src="1-contacts.show.webp"}
:::

:::step title="Aplicá-la"
Escolha **Aplicar a versão 2**.
:::
::::

O Monica diz **Rachel Green está agora na versão 2** e que nada do que estava escrito foi tocado. A página passa a mostrar as secções e os campos da versão 2.

Para deixar um contacto na sua versão, não faça nada. O aviso fica até aplicar a nova versão.

Cada contacto muda por si, a partir da sua página. Para mover de uma só vez todos os contactos que ainda estão numa versão mais antiga, use **Atualizar para a v2…** nas estatísticas da lista, como @doc(templates.change-many) explica.

## O que acontece ao que escreveu

- **Antes da mudança**, o Monica tira uma cópia do contacto, para que possa voltar atrás.
- **As respostas a campos que a versão 2 ainda tem** ficam exatamente onde estão.
- **As respostas a campos que a versão 2 já não tem** são postas de lado, não eliminadas. Ficam à espera em **Respostas a perguntas que já não são feitas** e voltam por si se uma versão posterior tiver de novo o campo. Os lembretes criados a partir de uma data assim param, e recomeçam quando o campo regressar.

## Voltar a uma versão anterior

::::steps
:::step title="Abrir o histórico de versões do contacto"
Na página do contacto, abra o menu ao lado de **Editar contacto** e escolha **Histórico de versões**. Lista cada versão que o contacto usou, marca a que está em uso como **Em curso** e diz durante quanto tempo cada uma esteve em uso.
:::

:::step title="Reverter"
Na versão anterior, escolha **Reverter**. O Monica pergunta **Reverter para a versão 1?** e explica que as respostas em campos que essa versão não tem ficam escondidas, não eliminadas.
:::

:::step title="Confirmar"
Escolha **Reverter** para voltar atrás, ou **Ficar na versão 2** para manter a atual.
:::
::::

Só pode reverter para uma versão publicada, deste modelo ou de outro modelo que o contacto usou antes e que ainda está ativado. A mudança fica registada no histórico de versões, como qualquer outra.

Por baixo do histórico, uma linha diz quantos valores escritos noutras versões estão escondidos, com uma ligação para **Respostas por usar**.

## Passos seguintes

- @doc(templates.change, "Altere o modelo") de novo.
- @doc(contacts.edit, "Altere o que sabe") sobre o contacto na sua nova versão.
