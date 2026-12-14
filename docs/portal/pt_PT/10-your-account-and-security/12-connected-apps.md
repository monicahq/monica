---
id: security.assistants
title: Gerir as suas aplicações ligadas
description: Veja todas as aplicações a que permitiu aceder à sua conta, a aplicação Monica num telemóvel ou um assistente de IA, e desligue as que já não utiliza.
slug: aplicacoes-ligadas
section: a-sua-conta-e-a-seguranca
last_updated: 2026-12-10
---

# Gerir as suas aplicações ligadas

Algumas aplicações acedem à sua conta pedindo-lhe que inicie sessão e as aprove, em vez de usarem uma chave API: a aplicação Monica no telemóvel ou um assistente de IA como o Claude ou o ChatGPT. Cada aprovação é uma ligação. A aplicação age em seu nome até terminar a sessão, ficar 30 dias sem ser usada ou você a desligar.

Todas as aplicações iniciam sessão da mesma maneira. O Monica abre a sua página de início de sessão, você inicia sessão como sempre, e depois o Monica pergunta **Ligar** seguido do nome da aplicação, com o endereço para onde a vai devolver. Escolha **Permitir** apenas se foi você que iniciou a ligação, porque uma aplicação dá-se o nome que quiser. O Monica pergunta-o sempre que uma aplicação se liga, mesmo uma que já tenha permitido antes.

Para ligar a aplicação do telemóvel, consulte @doc(security.mobile-app). O [guia MCP](/docs/mcp) explica como ligar um assistente.

## Ver as suas aplicações ligadas

Abra as suas definições e escolha **Segurança e acessos**. Em **O que age em seu nome**, abra **Aplicações ligadas**. Lista cada ligação, da mais recente para a mais antiga. O telemóvel, por exemplo, aparece como **Pixel 9**, seguido de **Monica for mobile**, do que lhe é permitido fazer, de quando se ligou e de quando foi usado pela última vez. Um assistente aparece com o seu próprio nome. Quando não há nada ligado, diz **Nenhuma aplicação ligada**.

Cada início de sessão é uma ligação própria. Dois telemóveis são duas linhas, e um assistente que ligou duas vezes também são duas linhas. Uma aplicação que use antes uma chave API aparece em **Chaves API**. Consulte @doc(security.api-keys).

:::note
Um assistente que ligou antes de as ligações serem listadas aparece como uma só linha para todo o seu acesso. Continua a funcionar, e desligá-lo corta todo o acesso.
:::

## Desligar uma aplicação

Faça-o quando perder um telemóvel, o vender ou deixar de usar um assistente.

:::warning
A aplicação perde o acesso de imediato e tem de lhe pedir de novo autorização antes de poder voltar.
:::

::::steps
:::step title="Começar"
Escolha **Desligar** na aplicação.
:::

:::step title="Confirmar"
O Monica diz que a aplicação perde o acesso de imediato e que as suas outras ligações ficam como estão. Escolha **Desligar**. O Monica pede-lhe primeiro que confirme que é você.
:::
::::

O Monica diz que a aplicação foi desligada. Os seus outros telemóveis, os seus assistentes e as suas chaves API continuam a funcionar. Terminar a sessão na própria aplicação tem o mesmo efeito para essa ligação.

## Quando um assistente comunica um problema

Quando uma ferramenta do Monica falha, está em falta ou induz um assistente em erro, o assistente pode enviar um relatório aos administradores do seu Monica, para que possam corrigir a ferramenta. Pede-se-lhe que descreva o seu pedido por palavras suas e que deixe de fora nomes, datas e outros detalhes dos seus cofres. O relatório indica de que conta veio.

Cada relatório aparece no registo da sua conta, e a chamada aparece na atividade das suas integrações.

## Ver o que fez uma aplicação ou uma chave

Abra as suas definições, escolha **Segurança e acessos**, abra **Aplicações ligadas** e depois escolha **Ver atividade das integrações**. Lista todos os pedidos que uma chave API, uma aplicação ligada ou um assistente fez à sua conta, do mais recente para o mais antigo, incluindo o que apenas leu e o que o Monica recusou. Escolha **Atividade** junto a uma chave ou a uma aplicação para ver só os pedidos dela.

Cada pedido indica que chave ou aplicação o fez, o que pediu, como terminou e quanto tempo demorou. Desdobre-o para ver o endereço de internet de onde veio e as alterações que fez, que aparecem também em @doc(account.logs). Uma aplicação ou uma chave que removeu mantém aqui o seu nome, assinalada com **Já não está ligada**.

O Monica guarda apenas os identificadores dos registos que um pedido nomeou, nunca o que enviou ou recebeu. Os pedidos são removidos ao fim de 90 dias, ou do período que a sua instância definir.
