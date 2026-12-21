---
id: admin.configuration
title: Alterar as definições da instância a partir do espaço de administração
description: Altere uma definição da instância a partir do espaço de administração, reponha-a no valor da instalação, leia os avisos e registe o bot do Telegram.
slug: alterar-as-definicoes-da-instancia
section: gerir-a-sua-propria-instancia
last_updated: 2026-12-20
---

# Alterar as definições da instância a partir do espaço de administração

O ecrã **Definições da instância** permite-lhe alterar o comportamento da sua instância sem um terminal e sem reiniciar. Esta página mostra como alterar uma definição, como a repor e o que o ecrã lhe diz pelo caminho.

*Para administradores de uma instância.*

Todas as definições deste ecrã têm também uma variável de ambiente. @doc(hosting.configuration) lista-as todas, com os valores por omissão. Use o ecrã quando quiser uma alteração já, e o ambiente quando a quiser escrita junto com o resto da sua instalação.

## Abrir o ecrã

Escolha **Espaço de administração** na barra superior e depois **Definições da instância**, em **Instância**, na barra lateral. Se não vir **Espaço de administração**, ainda não é administrador: veja @doc(admin.first-administrator).

As definições estão ordenadas em grupos: **Esta instância**, **Contas**, **Acesso**, **Acesso através de um fornecedor externo**, **Lembretes e notificações**, **Ficheiros**, **API**, **Novidades** e **Serviços de saída**. Por baixo vêm o painel **Bot do Telegram** e, quando tiver algo dentro, **Já não é usado**.

## O que cada definição mostra

Cada definição é uma linha, com uma frase a dizer o que decide e um campo com o valor a que a sua instância obedece agora. Junto a eles:

- **Variável de ambiente**: o nome da variável que fornece o valor quando ninguém o alterou aqui, como `MONICA_MAGIC_LINK_DURATION_MINUTES`.
- **Repor**: este botão só existe quando o valor foi alterado neste ecrã. Uma definição sem ele continua a funcionar com o valor da instalação.
- Uma frase como «Esta instância foi instalada com 5. Esse valor já não é o que vigora.», quando o valor guardado aqui difere do que está no ambiente.

## Alterar uma definição

Imagine que os links de início de sessão expiram depressa demais para as pessoas da sua instância. Por omissão, um link funciona durante 5 minutos, e você quer 15.

::::steps
:::step title="Encontrar a definição"
Em **Acesso**, encontre «Durante quanto tempo uma ligação de acesso continua utilizável.»
:::

:::step title="Escrever o novo valor"
Substitua o valor por `15` e escolha depois **Guardar**. Uma definição que está ligada ou desligada oferece **Sim** e **Não** em vez de um campo.
:::

:::step title="Confirmar que é você"
Um cartão chamado **Confirme que é você** pede-lhe a palavra-passe. Pode também usar uma chave de acesso, se tiver uma, ou escolher **Enviar-me um link de confirmação** para receber um link por e-mail. Depois de confirmar, o Monica guarda a definição. Durante algum tempo, não volta a ser pedido.
:::
::::

A alteração aplica-se a todas as contas. Passa a valer a partir da página seguinte que alguém abrir, e o trabalho em segundo plano assimila-a em cerca de um minuto. O trabalho que já estava a decorrer termina com o valor antigo.

O Monica recusa um valor que não faz sentido e diz porquê por baixo do campo. Um número tem de ser um número inteiro de, pelo menos, 1. O tamanho de página por omissão da API não pode ser superior à sua maior página, e o limite de armazenamento gratuito não pode ser superior ao pago.

## Repor uma definição

Um valor guardado aqui prevalece sobre a variável de ambiente enquanto estiver guardado. Editar o ambiente não tem efeito nessa definição até remover o valor guardado.

Para o remover, escolha **Repor**, depois **Repor**, e confirme que é você. A instância volta ao valor que a sua instalação fornece, e o botão **Repor** desaparece.

## Segredos

Um segredo, como a palavra-passe do seu servidor de e-mail, nunca é mostrado de volta. O campo fica vazio, e o ecrã diz apenas «Está definido um segredo. Nunca é mostrado de novo.» ou «Não está definido nenhum segredo.»

Para substituir um segredo, escreva o novo, como `o-meu-novo-segredo`, e guarde. Guardar um campo vazio mantém o segredo como está. Para retirar um segredo guardado aqui, escolha **Esvaziar** e depois **Apagar**. Se o ambiente fornecer um segredo, a instância volta a usar esse.

## Definições que não pode alterar aqui

Uma definição que não pode alterar fica no ecrã, com a razão por baixo:

- «Determinado pela instalação desta instância.» A definição descreve a própria instalação. Saber se a instância é alojada por si é a única definição deste tipo, e só o ambiente a decide.
- «Indisponível neste servidor, porque o seu pacote não está instalado.» A definição pertence a algo que precisa de um pacote opcional: o Telegram, as mensagens de texto ou um dos fornecedores externos de início de sessão. Instale primeiro o pacote.

## Avisos antes de uma alteração arriscada

Algumas alterações tiram alguma coisa. Para essas, o primeiro clique em **Guardar** mostra um aviso, e escolhe **Guardar** de novo para avançar.

| Alteração | O que acontece |
| --- | --- |
| Desligar os links de início de sessão | Os links já enviados por e-mail deixam de funcionar, e quem tem uma precisa de outra maneira de entrar. |
| Abrir o registo | Qualquer pessoa que chegue à instância pode criar uma conta até voltar a fechá-lo. |
| Desativar os depoimentos | Ninguém pode partilhar nem editar um depoimento. |
| Guardar as notificações durante menos meses | As notificações mais antigas são removidas na próxima limpeza, definitivamente. |
| Guardar os ficheiros não associados durante menos dias | Os ficheiros desassociados há mais tempo podem ser removidos, e restaurar um registo já não os traz de volta. |
| Substituir o token ou o segredo do bot do Telegram | O Telegram deixa de chegar à instância até registar o bot de novo. |

O aviso do Telegram só aparece enquanto o bot está registado e atualizado.

## O painel Bot do Telegram

As pessoas ligam o Telegram falando com um bot, e o Telegram só transmite o que dizem depois de saber o endereço da sua instância. O painel **Bot do Telegram** indica ao Telegram esse endereço.

O painel mostra se o bot está registado e desde quando, e o **Endereço indicado ao Telegram**. Se algo mudou desde o registo (o endereço da instância, o token do bot ou o segredo), diz que o registo está desatualizado e pede-lhe que registe de novo.

:::note
O Telegram precisa do pacote `laravel-notification-channels/telegram`, que a imagem Docker não inclui. Sem ele, as três definições do Telegram ficam só de leitura e os botões do painel não fazem nada.
:::

1. Em **Serviços de saída**, guarde o token do seu bot.
2. Escolha **Gerar um segredo**. O Monica guarda um novo segredo aleatório, que o Telegram usa para provar as suas chamadas. Nunca o vê. Se um registo depender do segredo atual, um aviso pede-lhe que escolha **Gerar um segredo** uma segunda vez.
3. Escolha **Registar no Telegram** e confirme que é você.

Quando **Registar no Telegram** não está disponível, o painel diz o que falta: «Defina primeiro o token do bot.», «Defina primeiro o segredo.», ou que o Telegram só chama um endereço HTTPS a que consiga chegar a partir da internet. Se o endereço do bot estiver vazio, o registo preenche-o com o que o Telegram indicar.

**Verificar com o Telegram** não altera nada e só precisa do token. Diz-lhe para onde o Telegram envia agora as mensagens (para esta instância, para outro sítio ou para lado nenhum) e se a última entrega falhou. Não consegue confirmar o segredo, porque o Telegram não diz qual tem.

## Valores que já não são usados

Quando uma versão mais recente do Monica deixa cair uma definição, um valor que guardou para ela continua guardado, e já nada o lê. O Monica mantém-no e lista-o em **Já não é usado** pelo nome, para que uma atualização nunca remova silenciosamente uma das suas decisões.

Para arrumar o ecrã, escolha **Retirar**, depois **Retirar**, e confirme que é você. Isto não altera nada no comportamento da instância.

## O que fica registado

Cada alteração, cada valor reposto, cada valor removido e cada registo do bot fica escrito no **Registo do administrador**. Para um segredo, o registo diz que mudou e nunca o que contém.

## Passos seguintes

- @doc(hosting.configuration) para todas as definições e o seu valor por omissão.
- @doc(admin.flags) para lançar uma capacidade que ainda está em construção.
- @doc(admin.overview) para o resto do espaço de administração.
