---
id: hosting.monitoring
title: Monitorizar a sua instância com o Sentry
description: Ligue o seu próprio Monica ao Sentry para ver os seus erros, contar o que ele faz e descobrir onde uma página lenta gasta o tempo.
slug: monitorizacao
section: referencia
last_updated: 2026-12-04
---

# Monitorizar a sua instância com o Sentry

Esta página é para quem gere o seu próprio Monica. Se usa o Monica em monicahq.com, não há nada para configurar aqui.

O [Sentry](https://sentry.io) é um serviço de monitorização. Quando o seu Monica conhece o endereço de um projeto do Sentry, envia para lá três tipos de informação:

- **Erros**, cada um com o que levou a ele, para que saiba de um problema antes de as pessoas que usam a sua instância lho dizerem.
- **Medições**, contagens do que a instância faz: quantas pessoas iniciaram sessão esta semana, quantos e-mails saíram, quantas vezes um assistente chamou uma ferramenta.
- **Perfis**, que mostram onde uma página lenta ou uma tarefa lenta em segundo plano gasta o tempo, função a função.

Não precisa de nada disto para gerir o Monica. Use-o quando quiser saber que a sua instância está saudável sem ler os registos, ou quando algo está lento e quer saber porquê.

## Ligar a sua instância

Crie um projeto no Sentry, do tipo Laravel, e copie o endereço que o Sentry lhe dá (começa por `https://` e termina com um número). Depois defina-o na configuração da sua instância:

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

A partir daí, os erros e as medições chegam ao Sentry. Deixe o endereço vazio e nada sai da sua instância.

## As definições

| Definição | O que faz | Por omissão |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | O endereço do seu projeto do Sentry. Nada é enviado enquanto estiver vazio. | Vazio |
| `SENTRY_ENABLE_METRICS` | Envia as medições abaixo. Defina-o como `false` para manter os erros e parar as contagens. | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | A parte dos pedidos e das tarefas que o Sentry segue do princípio ao fim, de `0` a `1`. | Desligado |
| `SENTRY_PROFILES_SAMPLE_RATE` | A parte desses pedidos e tarefas seguidos que também são perfilados, de `0` a `1`. | Desligado |

`0.1` significa um em cada dez. `1` significa todos, o que é adequado enquanto experimenta e caro numa instância movimentada.

## O que é medido

Cada medição é uma contagem. O Sentry mostra quantas vezes aconteceu no período que escolher e permite dividir a contagem pelos seus atributos.

| Medição | Contada quando | Atributos |
| --- | --- | --- |
| `account.created` | Alguém cria uma conta | `method`: `password`, `passkey` ou `provider` |
| `account.deleted` | Uma conta é eliminada | `requested_by`: `owner` ou `administrator` |
| `sign_in` | Uma pessoa inicia sessão ou é recusada | `method`: `password`, `email_link`, `passkey` ou `provider`. `outcome`: `accepted` ou `refused` |
| `email.sent` | Um e-mail sai | `type`: o tipo de e-mail, como `login_failed` ou `new_login`, ou `other` para um e-mail que o Monica não guarda no diário da conta |
| `mcp.tool_called` | Um assistente ligado por MCP chama uma ferramenta | `tool`: o nome da ferramenta, ou `unknown`. `outcome`: `succeeded`, `refused`, `invalid_parameters` ou `error` |
| `data.transferred` | Uma exportação de conta, uma importação de conta ou uma exportação vCard termina | `kind`: `account_export`, `account_import` ou `vcard_export`. `outcome`: `succeeded`, `failed` ou `refused` |

Alguns pormenores tornam as contagens mais fáceis de ler:

- Um início de sessão com autenticação em dois passos conta uma vez, quando o segundo passo termina.
- Uma aplicação ou um assistente que usa a sua chave ou a sua ligação não é um início de sessão, por isso não é contado.
- Exportar um grupo como vCards conta um por cada cartão do ficheiro.
- Algo que foi desfeito antes de terminar, por causa de um erro, não é contado como feito.

Os pedidos, as consultas à base de dados e as tarefas não são medidos aqui: as suas durações já chegam ao Sentry quando define uma parte de rastreio.

## Descobrir onde uma página lenta gasta o tempo

A criação de perfis precisa de duas coisas.

Primeiro, o rastreio tem de estar ligado, porque o Monica só perfila um pedido ou uma tarefa que o Sentry já esteja a seguir. Defina as duas partes:

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

Com estes valores, o Sentry segue um pedido em cada dez e perfila todos os que segue. Uma parte de perfis sem uma parte de rastreio não perfila nada.

Segundo, o PHP precisa da extensão Excimer, que regista o que o código está a fazer enquanto corre. A imagem Docker do Monica já a inclui. Se instalar o Monica no seu próprio servidor, instale-a com `pecl install excimer`, ative-a e reinicie o PHP. Sem ela, todas as páginas continuam a funcionar e o Sentry simplesmente não recebe nenhum perfil.

No Sentry, abra um pedido lento em **Traces**. O seu perfil está anexado e mostra que funções levaram o tempo.

:::note
A verificação de estado em `/up` nunca é seguida nem perfilada, por isso um serviço de monitorização que a consulte todos os minutos não enche o seu projeto do Sentry.
:::

## O que sai da sua instância

O Monica nunca envia o conteúdo de uma agenda de contactos para o Sentry. Uma medição leva apenas os valores listados acima, todos escolhidos de uma lista fixa: nunca uma conta, uma pessoa, um cofre, um endereço de e-mail ou algo que alguém tenha escrito. O Monica também mantém desligada a recolha de informações pessoais do Sentry, como os endereços das pessoas que fazem pedidos.

Um relatório de erro inclui o local no código onde aconteceu, e um perfil inclui os nomes das funções que correram.

## Passos seguintes

- Consulte os números com que o Monica trabalha em @doc(reference.limits).
- Veja que e-mails a sua instância envia em @doc(reference.emails).
