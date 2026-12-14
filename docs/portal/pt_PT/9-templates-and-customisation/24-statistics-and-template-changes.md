---
id: templates.change-many
title: Ver como os seus registos usam modelos e alterar muitos de uma vez
description: Conte as pessoas, os animais ou outros registos de um cofre por modelo e versão, veja que campos estão preenchidos e mude muitos registos para outro modelo de uma só vez.
slug: estatisticas-e-alteracoes-de-modelo
section: modelos-e-personalizacao
last_updated: 2026-11-25
---

# Ver como os seus registos usam modelos e alterar muitos de uma vez

Cada pessoa, animal ou outro registo de um cofre segue um modelo, e uma versão precisa dele. Com o tempo, um cofre acaba com registos repartidos por vários modelos e várias versões. A página **Estatísticas** mostra-lhe essa repartição de relance, diz-lhe que campos as pessoas realmente preenchem e permite-lhe mudar muitos registos para outro modelo numa só decisão.

Se ainda não conhece os modelos, @doc(templates.introduction) explica o que são, e @doc(templates.versions) explica porque é que um registo fica na versão com que foi criado.

## Abrir as estatísticas

Cada lista de registos tem um botão **Estatísticas** ao lado do seu botão de adicionar: **Adicionar alguém** na lista de pessoas, **Adicione Animal** na lista de animais, e assim por diante para cada tipo de registo que criou. Num ecrã estreito, o botão passa para o menu no topo da lista.

A página conta todos os registos desse tipo no cofre em que está. Uma pesquisa, um filtro ou uma página que tenha escolhido na lista não altera os números. A linha por baixo do título, como **Cofre Família · Não arquivados: Animais**, lembra-lhe o que está a ser contado.

## O que a página mostra

### Vista geral

Os números no topo:

- **O número de registos**, como **Animais 18**. Os registos arquivados não entram.
- **Modelos em uso**: quantos modelos são seguidos por pelo menos um desses registos.
- **Em versões antigas**: quantos registos seguem uma versão do seu modelo diferente da que ele publica agora. Este número fica escondido quando é zero.
- **Arquivados**, como **Arquivados: Animais 2**. Os registos arquivados são contados aqui e em mais lado nenhum.

Para as pessoas, aparece também um número de **Contactos parciais**. Os contactos parciais contam no total, são mostrados à parte e ficam fora do preenchimento de campos, já que ainda não estão preenchidos.

### Modelos

Uma linha por modelo desse tipo:

- o nome do modelo, marcado **Por omissão** quando os novos registos desse tipo começam por ele neste cofre, e **Inativo** quando está desligado mas ainda é seguido por alguns registos;
- quantos registos o seguem, e a sua parte do total, como **14 Animais · 78%**;
- as versões em que esses registos estão, como **v3 · 11 registos** e **v2 · 3 registos**.

Escolha uma versão para abrir a lista filtrada por esse modelo e essa versão. Escolha **Ver 14 Animais** para abrir a lista filtrada apenas pelo modelo. A lista mostra os filtros no topo, como **Modelo: Animal** e **Versão: v2**. Remova um escolhendo-o, ou escolha **Limpar filtros**.

Um modelo que ninguém segue continua a ter a sua linha, com **0**, para que veja que está disponível.

### Preenchimento de campos

Escolha um modelo e, se quiser, uma das suas versões. O Monica lista todos os campos desse modelo, agrupados por secção, com quantos registos os preenchem, como **Número do microchip: 5 de 11 · 45%**.

- O segundo número conta os registos a quem o campo é oferecido. Um campo acrescentado na versão 3 só é oferecido aos registos na versão 3, e o Monica diz **Disponível a partir da v3** por baixo dele.
- Um registo conta uma vez por campo, mesmo quando tem vários valores nele.
- Um valor posto de parte por uma alteração de modelo anterior não conta.
- Escolha **Menor preenchimento primeiro** para ver no topo os campos que as pessoas negligenciam, ou **Ordem do formulário** para os ler como o formulário os mostra.

Quando ninguém segue o modelo que escolheu, o Monica diz **Ainda nenhum registo usa este modelo.**

## Mover muitos registos para outro modelo

Alterar o modelo de uma só pessoa está explicado em @doc(contacts.change-template). Quando muitos registos precisam da mesma alteração, faça-a a partir das estatísticas.

::::steps
:::step title="Escolher o modelo a deixar"
Na linha de **Modelos** do modelo que os seus registos vão deixar, como **Cavalo**, abra o menu e escolha **Alterar modelo…**. O menu só o oferece quando a linha tem registos e outro modelo os pode receber.
:::

:::step title="Verificar que registos se movem"
O Monica mostra o lote, como **Cavalo · 4 Animais · Cofre Família**. Leva todos os registos desse modelo neste cofre que não estejam arquivados. Para levar apenas os registos de uma versão, escolha essa versão por cima da contagem. Escolha **Ver estes 4 Animais** para os ver na lista.
:::

:::step title="Escolher para onde vão"
Em **Mover para**, escolha o modelo que os registos devem passar a seguir. Todos os outros modelos que estejam ativados e tenham uma versão publicada são oferecidos. Os registos vão para a versão que ele publica agora. Escolha depois **Pré-visualizar alterações**.
:::

:::step title="Ler a pré-visualização"
O Monica calcula o que a mudança faria, sem alterar ainda nada, como descrito abaixo. Escolha **Voltar** para alterar a sua escolha.
:::

:::step title="Confirmar"
Escolha **Mover 4 Animais**. O número é o número de registos que a pré-visualização diz que podem ser movidos.
:::
::::

O Monica mostra então o resultado. Um lote grande demora um momento: a página mostra em que ponto vai e atualiza-se sozinha. Pode sair e voltar.

### Atualizar os registos para a versão mais recente do seu modelo

Quando alguns registos de um modelo estão numa versão mais antiga, a sua linha oferece **Atualizar para a v3…**, nomeando a versão que o modelo publica agora. São os mesmos três passos, com o destino já definido e apenas os registos em versões mais antigas incluídos. Até um cofre com um único modelo o pode usar.

### O que a pré-visualização lhe diz

A pré-visualização nomeia a mudança, como **Cavalo → Animal v3**, diz quantos registos podem ser movidos e conta:

- **Registos prontos a mover**;
- **Registos sem valores de campos postos de parte ou restaurados**: a sua página limita-se a mudar de forma;
- **Registos com valores de campos postos de parte**: alguns dos seus valores não têm campo correspondente no novo modelo;
- **Registos com valores de campos restaurados**: os valores postos de parte por uma alteração anterior voltam, porque o novo modelo volta a ter um campo para eles;
- **Lembretes em pausa** e **Lembretes retomados**.

Escolha **Detalhe por campo** para ver cada campo tocado e quantos registos lhe dizem respeito, como **Nome da cavalariça · 2 Animais**.

**Posto de parte** significa que o Monica guarda o valor mas deixa de o mostrar, porque a página já não o pede. Nada é eliminado. Um valor posto de parte volta sozinho assim que o registo passa a seguir um modelo com um campo correspondente. Para uma pessoa, pode ler esses valores em **Respostas por usar**, como explica @doc(contacts.change-template).

Se outra alteração de modelo já está a mover alguns dos registos, a pré-visualização lista-os e diz quantos restam neste lote. Esses registos ficam de fora.

### O que acontece durante a mudança

Cada registo é movido exatamente como um único contacto: o Monica guarda primeiro o seu estado atual no seu histórico de versões, depois move cada valor para o campo correspondente, põe de parte o que não tem lugar e pausa os lembretes sobre o que pôs de parte. Pode reverter qualquer registo a partir do seu histórico de versões.

Um registo que mudou depois da pré-visualização, por exemplo porque alguém o moveu à mão, é ignorado em vez de movido para algo que ninguém pré-visualizou. O mesmo acontece com um registo arquivado ou eliminado entretanto. Os outros movem-se na mesma.

### O resultado

O resultado diz quantos registos foram movidos, ignorados ou falharam, como **3 Animais movidos · 1 ignorado**, e dá o motivo de cada registo que não foi movido, como **O modelo deste Animal mudou depois da pré-visualização.** As estatísticas contam apenas os registos que foram realmente movidos.

Escolha **Ver Animais afetados** para abrir a lista com apenas os registos que esta alteração moveu, ou **Voltar às estatísticas**. O filtro aparece por cima da lista, e pode removê-lo como qualquer outro.

## O que não pode fazer

- Mover registos de um cofre para outro, ou transformar uma pessoa num animal. Uma alteração de modelo mantém o registo onde está e do tipo que é.
- Escolher registos um a um. Um lote é um modelo, ou uma versão dele, num cofre. Um tipo de registo pode ter milhares de registos, e escolher entre eles é para isso que serve a lista filtrada.
- Mover registos para uma versão mais antiga de outro modelo. Um lote vai sempre para a versão que o modelo publica agora.
