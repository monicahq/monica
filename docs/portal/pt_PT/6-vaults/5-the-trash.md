---
id: vaults.trash
title: Restaurar algo que eliminou
description: Encontre na reciclagem de um cofre o que eliminou, recupere-o com tudo o que foi com ele, ou elimine-o definitivamente antes de terminarem os 30 dias.
slug: a-reciclagem
section: cofres
last_updated: 2026-11-25
---

# Restaurar algo que eliminou

Quando elimina algo de um cofre, não desaparece logo. Aguarda 30 dias na reciclagem do cofre, caso mude de ideias, e depois é eliminado definitivamente.

## O que vai para a reciclagem

Pessoas, animais e os outros registos que guarda, grupos, relações, atividades, lembretes, participações em grupos, notas sobre um grupo e ficheiros guardados com um grupo.

Eliminar algumas coisas leva outras com elas:

- **Eliminar uma pessoa** envia também as suas relações, as suas participações em grupos, os seus lembretes e as atividades em que mais ninguém participou.
- **Eliminar um grupo** envia também as suas participações, as suas notas, os seus ficheiros e os seus lembretes. As pessoas do grupo ficam.

O que vai com algo volta com ele.

## Abrir a reciclagem

::::steps
:::step title="Abrir as definições do cofre"
Na barra lateral do cofre, escolha **Definições do cofre**.
:::

:::step title="Escolher o separador Reciclagem"
O separador diz quantas coisas lá aguardam.
:::
::::

A eliminação mais recente vem primeiro. Cada linha diz o que foi eliminado, a que pertencia, quando foi eliminado e quantos dias ainda aguarda. Passe o rato ou o foco sobre o número de dias para ver a data em que é eliminado definitivamente. O número é desenhado como um aviso quando faltam três dias ou menos.

**Mostrar** permite ver um tipo de coisa de cada vez. Em **Tudo**, uma atividade eliminada com uma pessoa não aparece por si, porque volta com essa pessoa. Escolha **Atividades** para a ver.

## Restaurar algo

Escolha **Restaurar** na sua linha. Volta para onde estava, e o Monica diz o que voltou com ele. Uma pessoa que restaura recupera os lembretes que a sua eliminação parou. Uma ligação de partilha que foi revogada quando ela foi eliminada continua revogada.

### Quando Restaurar está a cinzento

Algumas coisas aguardam que outra volte primeiro, e a linha diz qual:

- Uma atividade ou um lembrete eliminado com uma pessoa aguarda por essa pessoa. Restaure antes a pessoa.
- Uma relação aguarda até as duas pessoas estarem de volta.
- Uma participação, uma nota ou um ficheiro aguarda até o seu grupo estar de volta.
- Um registo cujo tipo eliminou nas definições da conta não pode voltar.

## Eliminar algo definitivamente

Escolha **Eliminar definitivamente** na sua linha e confirme. Tudo o que foi eliminado com ele vai também. Isto não pode ser anulado.

Para limpar tudo de uma vez, escolha **Esvaziar a reciclagem**. A confirmação conta o que será eliminado.

:::warning
Algo eliminado definitivamente não pode ser restaurado, nem por si nem por nós. Um ficheiro eliminado definitivamente é removido do seu armazenamento quando mais nada o usar.
:::

## Através da API ou de um assistente

Tudo o que o separador Reciclagem faz pode ser feito através da API e por um assistente ligado ao Monica: listar a reciclagem, restaurar algo, eliminá-lo definitivamente e esvaziar a reciclagem.

## Passos seguintes

- @doc(vaults.settings, "Alterar as definições de um cofre").
- @doc(vaults.delete) para remover um cofre inteiro, que não vai para a reciclagem.
