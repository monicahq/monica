---
id: hosting.monitoring
title: Monitorar sua instância com o Sentry
description: Conecte o seu próprio Monica ao Sentry para ver seus erros, contar o que ele faz e descobrir onde uma página lenta gasta seu tempo.
slug: monitorar-sua-instancia-com-o-sentry
section: referencia
last_updated: 2026-12-04
---

# Monitorar sua instância com o Sentry

Esta página é para quem roda o próprio Monica. Se você usa o Monica no monicahq.com, não há nada para configurar aqui.

O [Sentry](https://sentry.io) é um serviço de monitoramento. Quando o seu Monica conhece o endereço de um projeto do Sentry, ele envia para lá três tipos de informação:

- **Erros**, cada um com o que levou a ele, para que você saiba de um problema antes de as pessoas que usam a sua instância avisarem.
- **Medições**, contagens do que a instância faz: quantas pessoas entraram nesta semana, quantos e-mails saíram, quantas vezes um assistente chamou uma ferramenta.
- **Perfis**, que mostram onde uma página lenta ou uma tarefa lenta em segundo plano gasta seu tempo, função por função.

Você não precisa de nada disso para rodar o Monica. Use quando quiser saber se a sua instância está saudável sem ler os registros dela, ou quando algo está lento e você quer saber por quê.

## Conecte sua instância

Crie um projeto no Sentry, do tipo Laravel, e copie o endereço que o Sentry dá a ele (começa com `https://` e termina com um número). Depois defina-o na configuração da sua instância:

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

A partir daí, erros e medições chegam ao Sentry. Deixe o endereço vazio e nada sai da sua instância.

## Os ajustes

| Ajuste | O que faz | Padrão |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | O endereço do seu projeto do Sentry. Nada é enviado enquanto estiver vazio. | Vazio |
| `SENTRY_ENABLE_METRICS` | Envia as medições abaixo. Defina como `false` para manter os erros e parar as contagens. | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | A parcela de solicitações e tarefas que o Sentry acompanha do começo ao fim, de `0` a `1`. | Desligado |
| `SENTRY_PROFILES_SAMPLE_RATE` | A parcela dessas solicitações e tarefas acompanhadas que também são perfiladas, de `0` a `1`. | Desligado |

`0.1` significa uma em dez. `1` significa todas, o que serve enquanto você experimenta, mas custa caro em uma instância movimentada.

## O que é medido

Cada medição é uma contagem. O Sentry mostra quantas vezes aconteceu no período que você escolher e permite dividir a contagem pelos atributos dela.

| Medição | Contada quando | Atributos |
| --- | --- | --- |
| `account.created` | Alguém cria uma conta | `method`: `password`, `passkey` ou `provider` |
| `account.deleted` | Uma conta é excluída | `requested_by`: `owner` ou `administrator` |
| `sign_in` | Uma pessoa entra ou é recusada | `method`: `password`, `email_link`, `passkey` ou `provider`. `outcome`: `accepted` ou `refused` |
| `email.sent` | Um e-mail sai | `type`: o tipo de e-mail, como `login_failed` ou `new_login`, ou `other` para um e-mail que o Monica não guarda no diário da conta |
| `mcp.tool_called` | Um assistente conectado por MCP chama uma ferramenta | `tool`: o nome da ferramenta, ou `unknown`. `outcome`: `succeeded`, `refused`, `invalid_parameters` ou `error` |
| `data.transferred` | Uma exportação de conta, uma importação de conta ou uma exportação vCard termina | `kind`: `account_export`, `account_import` ou `vcard_export`. `outcome`: `succeeded`, `failed` ou `refused` |

Alguns detalhes facilitam a leitura das contagens:

- Uma entrada com autenticação em dois passos conta uma vez, quando o segundo passo termina.
- Um app ou um assistente que usa sua chave ou sua conexão não é uma entrada, então não é contado.
- Exportar um grupo como vCards conta um para cada cartão do arquivo.
- Algo que foi desfeito antes de terminar, por causa de um erro, não é contado como feito.

Solicitações, consultas ao banco de dados e tarefas não são medidas aqui: as durações delas já chegam ao Sentry quando você define uma parcela de rastreamento.

## Descubra onde uma página lenta gasta seu tempo

O perfilamento precisa de duas coisas.

Primeiro, o rastreamento precisa estar ativado, porque o Monica só perfila uma solicitação ou uma tarefa que o Sentry já está acompanhando. Defina as duas parcelas:

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

Com esses valores, o Sentry acompanha uma solicitação em dez e perfila todas as que acompanha. Uma parcela de perfilamento sem uma parcela de rastreamento não perfila nada.

Segundo, o PHP precisa da extensão Excimer, que registra o que o código está fazendo enquanto roda. A imagem Docker do Monica já a inclui. Se você instala o Monica no seu próprio servidor, instale-a com `pecl install excimer` e ative-a, depois reinicie o PHP. Sem ela, todas as páginas continuam funcionando, e o Sentry simplesmente não recebe nenhum perfil.

No Sentry, abra uma solicitação lenta em **Traces**. O perfil dela está anexado e mostra quais funções levaram o tempo.

:::note
A verificação de saúde em `/up` nunca é acompanhada nem perfilada, então um serviço de monitoramento que a consulta a cada minuto não enche o seu projeto do Sentry.
:::

## O que sai da sua instância

O Monica nunca envia ao Sentry o conteúdo de uma agenda de contatos. Uma medição carrega apenas os valores listados acima, todos escolhidos de uma lista fixa: nunca uma conta, uma pessoa, um cofre, um endereço de e-mail ou qualquer coisa que alguém tenha escrito. O Monica também mantém desativada a coleta de informações pessoais do Sentry, como os endereços das pessoas que fazem solicitações.

Um relatório de erro inclui o ponto do código em que ele ocorreu, e um perfil inclui os nomes das funções que rodaram.

## Próximos passos

- Confira os números com que o Monica trabalha em @doc(reference.limits).
- Veja quais e-mails a sua instância envia em @doc(reference.emails).
