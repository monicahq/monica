---
id: admin.flags
title: Ligar e desligar sinalizadores
description: Saiba o que é um sinalizador e ligue ou desligue um para todas as contas ou para uma só, a partir do espaço de administração ou da linha de comandos.
slug: sinalizadores
section: gerir-a-sua-propria-instancia
last_updated: 2026-12-05
---

# Ligar e desligar sinalizadores

Um sinalizador mantém fora de vista uma capacidade que ainda está em construção até a ligar. Esta página explica o que são os sinalizadores e como ligar um para toda a gente ou para uma só conta.

*Para administradores de uma instância.*

## O que é um sinalizador

Algumas partes do Monica são lançadas antes de estarem terminadas. Cada uma fica atrás de um sinalizador, e um sinalizador está desligado até um administrador o ligar. Pode experimentar uma capacidade primeiro na sua própria conta e dá-la depois a toda a gente, quando confiar nela.

:::note
Numa instância nova, todos os sinalizadores exceto `mcp-server` estão desligados para todas as contas. As capacidades por trás dos outros ficam ausentes para toda a gente na sua instância até as ligar.
:::

Um sinalizador diz respeito à prontidão e a nada mais. Nunca depende de um plano e funciona da mesma maneira numa instância alojada por si e em qualquer outro sítio.

Os sinalizadores são temporários. Quando uma capacidade está terminada, uma nova versão do Monica dá-a a toda a gente e o seu sinalizador desaparece. A lista muda, por isso, de versão para versão e pode estar vazia. No momento em que isto foi escrito, tem nomes como `groups`, `carddav` e `vcard-export`. Tome-os apenas como exemplos.

## O que as pessoas veem quando um sinalizador está desligado

Quem tem o sinalizador desligado não vê nada da capacidade: nenhuma entrada de menu, nenhum botão, nenhuma página. O Monica não a mostra a cinzento.

Desligar um sinalizador não elimina nada. Tudo o que as pessoas fizeram com a capacidade é mantido e volta quando o sinalizador é ligado de novo.

## Abrir o ecrã Sinalizadores de funcionalidade

Escolha **Espaço de administração** na barra superior e depois **Sinalizadores de funcionalidade**, em **Instância**, na barra lateral.

O ecrã lista cada sinalizador pelo seu nome. Por baixo do nome, uma linha como «Ativado para 3 de 12 contas» indica quantas contas o têm. Um selo diz **Ativado para todas as contas** ou **Desativado para todas as contas**. Se o ecrã disser **Nenhum sinalizador declarado**, todas as capacidades da sua instância já estão disponíveis para toda a gente.

## Ligar um sinalizador para todas as contas

::::steps
:::step title="Escolher o sinalizador"
Junto ao sinalizador, escolha **Ativar para todas as contas**.
:::

:::step title="Ler o que faz"
Um cartão diz o que está prestes a acontecer. Escolha **Ativar**.
:::

:::step title="Confirmar que é você"
Indique a sua palavra-passe, use uma chave de acesso se tiver uma, ou escolha **Enviar-me um link de confirmação**. Durante algum tempo, não volta a ser pedido.
:::
::::

A capacidade aparece em todas as contas a partir da página seguinte que cada pessoa abrir. As contas criadas mais tarde também a têm.

Para a retirar, escolha **Desativar para todas as contas** e depois **Desativar**.

:::warning
Desativar um sinalizador para todas as contas retira a capacidade a toda a gente de uma só vez, a partir da página seguinte que abrirem. Os dados delas são mantidos, mas não lhes podem aceder até o sinalizador voltar a estar ligado.
:::

## Ligar um sinalizador para uma conta

Imagine que a Rachel Green pediu para experimentar uma capacidade antes de toda a gente.

Abra **Contas** na barra lateral e escolha a conta dela (veja @doc(admin.accounts)). Na secção **Sinalizadores de funcionalidade**, cada sinalizador mostra **Ativa** ou **Desligada** para esta conta. Escolha **Ativar** ou **Desativar**. A alteração é imediata, e esta não pede palavra-passe.

O link **Sinalizadores de todas as contas**, nessa secção, leva-o de volta ao ecrã principal.

## A última alteração prevalece

Um sinalizador alterado para uma conta aplica-se apenas a essa conta, até alguém o alterar para todas as contas. Alterar para todas as contas substitui todas as escolhas feitas para uma só conta, em qualquer dos sentidos.

Por exemplo, liga `groups` para a Rachel e depois desliga-o para todas as contas. A Rachel perde-o também. Ligue-o de novo para ela e só ela o tem.

## A partir da linha de comandos

Dois comandos fazem o mesmo a partir de um terminal no servidor. Não pedem palavra-passe.

`monica:list-flags` mostra cada sinalizador, se está ligado para todas as contas e quantas contas o têm:

```
$ php artisan monica:list-flags
groups: off for every account, on for 1 of 12 accounts
mcp-server: on for every account, on for 12 of 12 accounts
Flags declared: 2.
```

Uma instância real lista mais sinalizadores do que este exemplo abreviado. Sem nenhum sinalizador, o comando responde `No flag is declared.`

`monica:switch-flag` recebe o nome do sinalizador, depois `on` ou `off`, e depois exatamente uma de duas opções: `--email=` com o endereço da pessoa cuja conta pretende, ou `--every-account`.

```
$ php artisan monica:switch-flag groups on --email=rachel.green@fortunata.example
groups is now on for Rachel Green.

$ php artisan monica:switch-flag groups off --every-account
groups is now off for every account.
```

O comando recusa um sinalizador que não existe, um endereço que ninguém usa na instância, um estado diferente de `on` ou `off`, e uma chamada com as duas opções ou com nenhuma. O endereço é comparado sem distinguir maiúsculas.

## O interruptor do servidor MCP

Um sinalizador é diferente: `mcp-server`. Não está à espera de ser terminado. Está ligado desde o início e fica na lista para sempre. É a sua maneira de retirar o servidor MCP, que permite aos assistentes de IA chegar a uma conta (veja @doc(security.assistants)), a uma conta ou a toda a gente.

Quando está desligado para uma conta, os assistentes deixam de poder chegar a essa conta, nenhum assistente novo pode ser ligado e as páginas sobre o servidor MCP desaparecem. Os assistentes já ligados são mantidos, e a pessoa lê nas suas definições de segurança que o servidor MCP está indisponível por agora.

## O que fica registado

Cada alteração fica escrita no **Registo do administrador**, com o nome do sinalizador e, para uma só conta, o nome da pessoa. Uma alteração feita a partir da linha de comandos também lá fica escrita.

## Passos seguintes

- @doc(admin.accounts) para abrir uma conta e ver os seus sinalizadores.
- @doc(admin.configuration) para as definições que não são sinalizadores.
- @doc(admin.overview) para o resto do espaço de administração.
