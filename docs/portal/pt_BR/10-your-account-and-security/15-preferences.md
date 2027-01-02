---
id: account.preferences
title: Escolher seu idioma, seus formatos e seu fuso horário
description: Defina o idioma, os formatos de hora e data, os separadores de números, o fuso horário, a lista de cofres e o guia de primeiros passos que o Monica usa para você em todos os dispositivos.
slug: preferencias
section: sua-conta-e-seguranca
last_updated: 2027-01-01
---

# Escolher seu idioma, seus formatos e seu fuso horário

Abra suas configurações e escolha **Preferências**. Cada opção é salva assim que você a escolhe e acompanha você em todos os dispositivos em que entra.

::screenshot{label="A tela Preferências, com Idioma, Formato da hora, Formato da data, Formato dos números, Links e o seletor de fuso horário" src="1-settings.preferences.index.webp"}

## Idioma e formatos

- **Idioma** é o idioma em que o Monica é exibido. O Monica fala 33 idiomas. Os nomes dos seus contatos também são ordenados do jeito que esse idioma ordena.
- **Formato da hora** é **24 horas**, como em 14:00, ou **12 horas**, como em 2:00 PM.
- **Formato da data** decide a ordem do dia, do mês e do ano. A lista mostra cada opção como uma data de exemplo, como 21/09/2026. A primeira segue a ordem usual do seu idioma.
- **Formato dos números** decide os separadores de um número. A lista mostra cada opção como um exemplo, como 1.234,56. A primeira segue o seu idioma.
- **Links** decide com o que se escreve o endereço de um cofre ou de uma pessoa: **Nomes legíveis**, como `/vaults/personal/contacts/rachel-green`, ou **Identificadores**, uma sequência de letras e dígitos que nunca muda com um nome. Os endereços que você já salvou continuam funcionando nos dois casos.

A linha no fim da seção mostra a hora e a data como o Monica vai escrevê-las.

## Gravatar

O Gravatar, em gravatar.com, é um serviço gratuito em que as pessoas associam uma imagem ao seu endereço de e-mail. Muitos sites o usam para mostrar um rosto ao lado de um nome. Se Rachel Green tiver um Gravatar para `rachel@friends.example`, qualquer site que conheça esse endereço pode mostrar a imagem dela.

Ative **Usar o Gravatar para contatos sem foto** para que o Monica faça o mesmo. Uma pessoa para quem você não deu uma foto aparece então com a imagem que escolheu no Gravatar, em vez das iniciais, em todos os lugares onde o Monica a mostra: nas listas, na página dela, na busca e no painel. O Monica tenta os endereços de e-mail dela na ordem em que a página os mostra e usa o primeiro que tem uma imagem. Uma pessoa sem Gravatar mantém as iniciais.

A configuração fica desativada até você ativá-la. Uma foto que você envia sempre vem primeiro, então ativar a configuração nunca substitui uma imagem que você escolheu.

### O que o Gravatar fica sabendo

O Monica consulta o Gravatar em seu nome, a partir do próprio servidor, nunca do seu navegador. O Gravatar recebe uma forma irreconhecível do endereço de e-mail, que ele não consegue transformar de volta no endereço. Ele nunca recebe o próprio endereço, o nome da pessoa, o seu nome ou o seu endereço IP, e nunca fica sabendo que o pedido veio de você.

O Monica guarda a imagem que recebe por até uma semana, então o Gravatar é consultado raramente. A imagem é apenas exibida: ela não é salva como foto da pessoa e não faz parte de uma exportação nem do que o seu celular sincroniza.

:::note
Um endereço de e-mail marcado como sensível nunca é enviado ao Gravatar.
:::

## Fuso horário

Procure a cidade em que você está, ou o país dela, e escolha-a na lista. Você também pode clicar no mapa ou escolher **Usar o meu aparelho** para adotar o fuso horário que o seu navegador informa.

Seu fuso horário decide como as datas e as horas são escritas para você. Ele não move os lembretes que você já definiu: cada um mantém o fuso horário com que foi criado, como explica @doc(reminders.how-they-work).

## A lista de cofres

Entrar, clicar no logotipo e sair das configurações levam você direto ao seu cofre padrão. Para abrir outro cofre, use o seletor de cofres no alto da tela, que também oferece **Novo cofre**.

Se você mantém vários cofres e prefere escolher um a cada vez, vá em **Cofres** e ative **Mostrar a lista de cofres**. O Monica passa então a mostrar **Os seus cofres** nesses momentos, com um cartão para cada cofre.

A lista fica desativada em uma conta nova. Se você criou sua conta antes de janeiro de 2027, ela continua ativada até que você a desative.

Enquanto a lista está desativada, seu cofre padrão não pode ser excluído, já que é para onde o Monica leva você. O botão **Excluir este cofre** dele fica esmaecido e diz por quê. Para excluí-lo, reative antes **Mostrar a lista de cofres**. Seus outros cofres ainda podem ser excluídos. @doc(vaults.delete) explica o que excluir um cofre remove.

Se você não tem nenhum cofre, o Monica mostra **Os seus cofres** de qualquer forma, para que você possa criar o primeiro.

## O guia de primeiros passos

O guia é um pequeno painel no canto de todas as telas. Ele lista oito passos, desde adicionar seu primeiro contato até personalizar um modelo de contato. Cada passo leva à tela onde você o faz e é marcado assim que você o conclui, em qualquer ordem e a partir de qualquer tela.

Escolha **Minimizar o guia** para reduzi-lo ao título e ao seu progresso, ou **Ocultar o guia** para removê-lo. Para trazê-lo de volta, ative **Mostrar o guia de primeiros passos** em **Guia de primeiros passos**.

Seu progresso é mantido enquanto o guia está oculto, e o que você fizer nesse meio-tempo continua contando. Excluir um registro depois não desfaz o passo dele.

O guia fica ativado em uma conta nova. Se você criou sua conta antes de janeiro de 2027, ele fica desativado até que você o ative. O Monica então marca os passos que consegue identificar como já feitos.

## O idioma na tela de entrada

O idioma que você escolhe na tela de entrada vale para essa tela e para o restante daquela visita, mesmo sobre o que foi salvo aqui. Para alterá-lo de vez, altere-o aqui.
