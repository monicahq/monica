---
id: templates.change-many
title: Veja como seus registros usam os modelos e altere vários de uma vez
description: Conte as pessoas, os animais ou outros registros de um cofre por modelo e versão, veja quais campos estão preenchidos e passe muitos registros para outro modelo de uma só vez.
slug: estatisticas-e-mudancas-de-modelo
section: modelos-e-personalizacao
last_updated: 2026-11-25
---

# Veja como seus registros usam os modelos e altere vários de uma vez

Toda pessoa, animal ou outro registro de um cofre segue um modelo, e uma versão precisa dele. Com o tempo, um cofre acaba com registros espalhados por vários modelos e várias versões. A página **Estatísticas** mostra essa distribuição de relance, diz quais campos as pessoas realmente preenchem e permite passar muitos registros para outro modelo em uma só decisão.

Se você ainda não conhece os modelos, @doc(templates.introduction) explica o que são, e @doc(templates.versions) explica por que um registro permanece na versão com a qual foi criado.

## Abra as estatísticas

Toda lista de registros tem um botão **Estatísticas** ao lado do botão de adicionar: **Adicionar alguém** na lista de pessoas, **Adicione Animal** na lista de animais, e assim por diante para cada tipo de registro que você criou. Em uma tela estreita, o botão passa para o menu no alto da lista.

A página conta todos os registros desse tipo no cofre em que você está. Uma busca, um filtro ou uma página que você escolheu na lista não altera os números. A linha sob o título, como **Cofre Family · Não arquivados: Animais**, lembra o que está sendo contado.

## O que a página mostra

### Resumo

Os números no alto:

- **O número de registros**, como **Animais 18**. Os registros arquivados não entram nele.
- **Modelos em uso**: quantos modelos pelo menos um desses registros segue.
- **Em versões antigas**: quantos registros seguem uma versão do modelo diferente da que ele publica agora. Este número fica oculto quando é zero.
- **Arquivados**, como **Arquivados: Animais 2**. Os registros arquivados são contados aqui e em nenhum outro lugar.

Para as pessoas, também aparece um número de **Contatos parciais**. Os contatos parciais contam no total, são mostrados à parte e ficam fora do preenchimento de campos, já que ainda não estão preenchidos.

### Modelos

Uma linha por modelo desse tipo:

- o nome do modelo, marcado como **Por omissão** quando os novos registros desse tipo partem dele neste cofre, e como **Inativo** quando está desativado mas ainda é seguido por alguns registros;
- quantos registros o seguem e a parte deles no total, como **14 Animais · 78%**;
- as versões em que esses registros estão, como **v3 · 11 registros** e **v2 · 3 registros**.

Escolha uma versão para abrir a lista filtrada por esse modelo e essa versão. Escolha **Ver 14 Animais** para abrir a lista filtrada só pelo modelo. A lista mostra os filtros no alto, como **Modelo: Pet** e **Versão: v2**. Remova um escolhendo-o, ou escolha **Limpar filtros**.

Um modelo que ninguém segue ainda tem a sua linha, com **0**, para que você veja que ele está disponível.

### Preenchimento dos campos

Escolha um modelo e, se quiser, uma das versões dele. O Monica lista todos os campos desse modelo, agrupados por seção, com quantos registros os preenchem, como **Microchip number: 5 de 11 · 45%**.

- O segundo número conta os registros aos quais o campo é oferecido. Um campo adicionado na versão 3 é oferecido só aos registros da versão 3, e o Monica diz **Disponível a partir da v3** abaixo dele.
- Um registro conta uma vez por campo, mesmo quando guarda vários valores nele.
- Um valor posto de lado por uma mudança de modelo anterior não conta.
- Escolha **Menor preenchimento primeiro** para ver no alto os campos que as pessoas negligenciam, ou **Ordem do formulário** para lê-los como o formulário os mostra.

Quando ninguém segue o modelo que você escolheu, o Monica diz **Ainda nenhum registro usa este modelo.**

## Passe muitos registros para outro modelo

A mudança do modelo de uma só pessoa é explicada em @doc(contacts.change-template). Quando muitos registros precisam da mesma mudança, faça-a pelas estatísticas.

::::steps
:::step title="Escolha o modelo a deixar"
Na linha de **Modelos** do modelo que seus registros deixam, como **Cavalo**, abra o menu e escolha **Alterar modelo…**. O menu só o oferece quando a linha tem registros e outro modelo pode recebê-los.
:::

:::step title="Confira quais registros mudam"
O Monica mostra o lote, como **Cavalo · 4 Animais · cofre Family**. Ele pega todos os registros desse modelo neste cofre que não estão arquivados. Para pegar só os registros de uma versão, escolha essa versão acima da contagem. Escolha **Ver estes 4 Animais** para vê-los na lista.
:::

:::step title="Escolha para onde eles vão"
Em **Mover para**, escolha o modelo que os registros devem seguir. Todos os outros modelos que estão ativados e têm uma versão publicada são oferecidos. Os registros vão para a versão que ele publica agora. Depois escolha **Pré-visualizar alterações**.
:::

:::step title="Leia a pré-visualização"
O Monica calcula o que a mudança faria, sem alterar nada ainda, como descrito abaixo. Escolha **Voltar** para mudar sua escolha.
:::

:::step title="Confirme"
Escolha **Mover 4 Animais**. O número é o de registros que a pré-visualização diz que podem mudar.
:::
::::

O Monica então mostra o resultado. Um lote grande leva um momento: a página mostra o andamento e se atualiza sozinha. Você pode sair e voltar depois.

### Atualize os registros para a versão mais recente do modelo

Quando alguns registros de um modelo estão em uma versão mais antiga, a linha dele oferece **Atualizar para a v3…**, nomeando a versão que o modelo publica agora. São os mesmos três passos, com o destino já definido e só os registros de versões mais antigas incluídos. Até um cofre com um único modelo pode usá-lo.

### O que a pré-visualização diz

A pré-visualização nomeia a mudança, como **Cavalo → Pet v3**, diz quantos registros podem mudar e conta:

- **Registros prontos para mover**;
- **Registros sem valores de campos separados ou restaurados**: a página deles simplesmente muda de forma;
- **Registros com valores de campos separados**: alguns dos valores deles não têm campo correspondente no novo modelo;
- **Registros com valores de campos restaurados**: valores postos de lado por uma mudança anterior voltam, porque o novo modelo tem de novo um campo para eles;
- **Lembretes em pausa** e **Lembretes retomados**.

Escolha **Detalhe por campo** para ver cada campo afetado e quantos registros ele envolve, como **Stable name · 2 Animais**.

**Separado** significa que o Monica guarda o valor mas não o mostra mais, porque a página não o pede mais. Nada é excluído. Um valor separado volta sozinho assim que o registro segue de novo um modelo com um campo correspondente. Para uma pessoa, você pode ler esses valores em **Respostas sem uso**, como @doc(contacts.change-template) explica.

Se outra mudança de modelo já está movendo alguns dos registros, a pré-visualização os lista e diz quantos restam neste lote. Esses registros ficam de fora.

### O que acontece durante a mudança

Cada registro é movido exatamente como um único contato: o Monica guarda primeiro o estado atual dele no histórico de versões, depois move cada valor para o campo correspondente, separa o que não tem lugar e pausa os lembretes do que separou. Você pode reverter qualquer registro pelo histórico de versões dele.

Um registro que mudou depois da pré-visualização, por exemplo porque alguém o moveu à mão, é ignorado em vez de movido para algo que ninguém pré-visualizou. O mesmo vale para um registro arquivado ou excluído nesse meio-tempo. Os outros são movidos mesmo assim.

### O resultado

O resultado diz quantos registros foram movidos, ignorados ou falharam, como **Movimento concluído para 3 Animais · 1 ignorado**, e dá o motivo de cada registro que não foi movido, como **O modelo deste Animal mudou depois da pré-visualização.** As estatísticas contam apenas os registros que realmente foram movidos.

Escolha **Ver Animais afetados** para abrir a lista mostrando só os registros que esta mudança moveu, ou **Voltar às estatísticas**. O filtro aparece acima da lista, e você pode removê-lo como qualquer outro.

## O que você não pode fazer

- Mover registros de um cofre para outro, ou transformar uma pessoa em um animal. Uma mudança de modelo mantém o registro onde está e do tipo que é.
- Escolher registros um por um. Um lote é um modelo, ou uma versão dele, em um cofre. Um tipo de registro pode ter milhares de registros, e escolher entre eles é para o que serve a lista filtrada.
- Mover registros para uma versão mais antiga de outro modelo. Um lote sempre vai para a versão que o modelo publica agora.
