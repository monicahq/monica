---
id: admin.flags
title: Ative e desative sinalizadores
description: Saiba o que é um sinalizador e ative ou desative um para todas as contas ou para uma única conta, pelo espaço de administração ou pela linha de comando.
slug: sinalizadores
section: execute-sua-propria-instancia
last_updated: 2026-12-05
---

# Ative e desative sinalizadores

Um sinalizador mantém uma funcionalidade que ainda está sendo construída fora de vista até você ativá-la. Esta página explica o que são os sinalizadores e como ativar um para todas as pessoas ou para uma conta.

*Para administradores de uma instância.*

## O que é um sinalizador

Algumas partes do Monica são lançadas antes de ficarem prontas. Cada uma delas fica atrás de um sinalizador, e um sinalizador está desativado até um administrador o ativar. Você pode experimentar uma funcionalidade primeiro na sua própria conta e depois liberá-la para todas as pessoas quando confiar nela.

:::note
Em uma instância nova, todos os sinalizadores, exceto `mcp-server`, estão desativados para todas as contas. As funcionalidades por trás dos outros ficam ausentes para todas as pessoas da sua instância até você ativá-los.
:::

Um sinalizador diz respeito à prontidão e a nada mais. Ele nunca depende de um plano e funciona do mesmo modo em uma instância própria e em qualquer outro lugar.

Os sinalizadores são temporários. Quando uma funcionalidade fica pronta, uma nova versão do Monica a dá a todas as pessoas e o sinalizador dela desaparece. A lista, portanto, muda de uma versão para outra e pode estar vazia. Na data desta escrita, ela contém nomes como `groups`, `carddav` e `vcard-export`. Tome-os apenas como exemplos.

## O que as pessoas veem quando um sinalizador está desativado

Quem tem o sinalizador desativado não vê nada da funcionalidade: nenhuma entrada de menu, nenhum botão, nenhuma página. O Monica não a mostra esmaecida.

Desativar um sinalizador não exclui nada. Tudo o que as pessoas fizeram com a funcionalidade é mantido e volta quando o sinalizador é ativado de novo.

## Abra a tela Sinalizadores de funcionalidade

Escolha **Espaço de administração** na barra superior e depois **Sinalizadores de funcionalidade**, em **Instância** na barra lateral.

A tela lista todos os sinalizadores pelo nome. Sob o nome, uma linha como “Ativado para 3 de 12 contas” diz quantas contas o têm. Um selo diz **Ativado para todas as contas** ou **Desativado para todas as contas**. Se a tela diz **Nenhum sinalizador declarado**, todas as funcionalidades da sua instância já estão disponíveis para todas as pessoas.

## Ative um sinalizador para todas as contas

::::steps
:::step title="Escolha o sinalizador"
Ao lado do sinalizador, escolha **Ativar para todas as contas**.
:::

:::step title="Leia o que ele faz"
Um cartão diz o que está prestes a acontecer. Escolha **Ativar**.
:::

:::step title="Confirme que é você"
Informe a sua senha, use uma chave de acesso se tiver uma ou escolha **Enviar um link de confirmação para mim**. O Monica não pergunta de novo por um tempo.
:::
::::

A funcionalidade aparece para todas as contas a partir da próxima página que cada pessoa abrir. As contas criadas depois também a têm.

Para voltar atrás, escolha **Desativar para todas as contas** e depois **Desativar**.

:::warning
Desativar um sinalizador para todas as contas remove a funcionalidade de todas as pessoas de uma só vez, a partir da próxima página que abrirem. Os dados delas são mantidos, mas elas não conseguem alcançá-los até o sinalizador ser ativado de novo.
:::

## Ative um sinalizador para uma conta

Digamos que Rachel Green pediu para experimentar uma funcionalidade antes de todas as outras pessoas.

Abra **Contas** na barra lateral e escolha a conta dela (veja @doc(admin.accounts)). Na seção **Sinalizadores de funcionalidade**, cada sinalizador mostra **Ativa** ou **Desligada** para esta conta. Escolha **Ativar** ou **Desativar**. A alteração é imediata, e esta não pede senha.

O link **Sinalizadores de todas as contas** nessa seção leva você de volta à tela principal.

## A última alteração prevalece

Um sinalizador ativado para uma conta vale somente para essa conta, até alguém ativar o sinalizador para todas as contas. Ativar para todas as contas substitui todas as escolhas feitas para uma única conta, nas duas direções.

Por exemplo, você ativa `groups` para Rachel e depois o desativa para todas as contas. Rachel o perde também. Ative-o para ela de novo e só ela o terá.

## Pela linha de comando

Dois comandos fazem o mesmo em um terminal no servidor. Eles não pedem senha.

`monica:list-flags` mostra todos os sinalizadores, se cada um está ativado para todas as contas e quantas contas o têm:

```
$ php artisan monica:list-flags
groups: off for every account, on for 1 of 12 accounts
mcp-server: on for every account, on for 12 of 12 accounts
Flags declared: 2.
```

Uma instância real lista mais sinalizadores que este exemplo abreviado. Sem nenhum sinalizador, o comando responde `No flag is declared.`

`monica:switch-flag` recebe o nome do sinalizador, depois `on` ou `off`, e depois exatamente uma de duas opções: `--email=` com o endereço da pessoa cuja conta você quer, ou `--every-account`.

```
$ php artisan monica:switch-flag groups on --email=rachel.green@fortunata.example
groups is now on for Rachel Green.

$ php artisan monica:switch-flag groups off --every-account
groups is now off for every account.
```

O comando recusa um sinalizador que não existe, um endereço que ninguém usa na instância, um estado diferente de `on` ou `off` e uma chamada com as duas opções ou com nenhuma. O endereço é comparado sem distinção de maiúsculas e minúsculas.

## O interruptor do servidor MCP

Um sinalizador é diferente: `mcp-server`. Ele não está esperando para ser concluído. Está ativado desde o início e permanece na lista para sempre. É o seu meio de retirar o servidor MCP, que permite a assistentes de IA alcançar uma conta (veja @doc(security.assistants)), de uma conta ou de todas as pessoas.

Quando ele está desativado para uma conta, os assistentes não conseguem mais alcançar essa conta, nenhum novo assistente pode ser conectado e as páginas sobre o servidor MCP desaparecem. Os assistentes já conectados são mantidos, e a pessoa lê nas suas configurações de segurança que o servidor MCP está indisponível por enquanto.

## O que é registrado

Cada alteração é escrita no **Registro do administrador**, com o nome do sinalizador e, para uma única conta, o nome da pessoa. Uma alteração feita pela linha de comando também é escrita ali.

## Próximos passos

- @doc(admin.accounts) para abrir uma conta e ver seus sinalizadores.
- @doc(admin.configuration) para as configurações que não são sinalizadores.
- @doc(admin.overview) para o restante do espaço de administração.
