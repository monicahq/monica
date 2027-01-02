---
id: admin.configuration
title: Altere as configurações da instância pelo espaço de administração
description: Altere uma configuração da sua instância pelo espaço de administração, restaure o valor da implantação, leia os avisos e registre o bot do Telegram.
slug: altere-as-configuracoes-da-instancia
section: execute-sua-propria-instancia
last_updated: 2026-12-20
---

# Altere as configurações da instância pelo espaço de administração

A tela **Configurações da instância** permite alterar o funcionamento da sua instância sem terminal e sem reiniciar. Esta página mostra como alterar uma configuração, como restaurá-la e o que a tela informa pelo caminho.

*Para administradores de uma instância.*

Toda configuração desta tela também tem uma variável de ambiente. @doc(hosting.configuration) lista todas elas, com seus padrões. Use a tela quando quiser uma alteração agora e o ambiente quando quiser que ela fique registrada junto com o resto da sua implantação.

## Abra a tela

Escolha **Espaço de administração** na barra superior e depois **Configurações da instância**, em **Instância** na barra lateral. Se você não vê **Espaço de administração**, ainda não é administrador: veja @doc(admin.first-administrator).

As configurações são organizadas em grupos: **Esta instância**, **Contas**, **Acesso**, **Acesso por meio de um provedor externo**, **Lembretes e notificações**, **Arquivos**, **API**, **Novidades** e **Serviços de saída**. Abaixo deles vêm o painel **Bot do Telegram** e, quando há algo nele, **Já não é usado**.

## O que cada configuração mostra

Cada configuração ocupa uma linha, com uma frase que diz o que ela decide e um campo com o valor que a sua instância obedece agora. Ao lado:

- **Variável de ambiente**: o nome da variável que fornece o valor quando ninguém o alterou aqui, como `MONICA_MAGIC_LINK_DURATION_MINUTES`.
- **Restaurar**: este botão só existe quando o valor foi alterado nesta tela. Uma configuração sem ele continua funcionando com o valor da implantação.
- Uma frase como “Esta instância foi implantada com 5. Esse valor já não é o que vale.”, quando o valor salvo aqui difere do valor do ambiente.

## Altere uma configuração

Digamos que os links de acesso expiram rápido demais para as pessoas da sua instância. Por padrão, um link funciona por 5 minutos, e você quer 15.

::::steps
:::step title="Encontre a configuração"
Em **Acesso**, encontre “Durante quanto tempo um link de acesso continua utilizável.”
:::

:::step title="Digite o novo valor"
Substitua o valor por `15` e escolha **Salvar**. Uma configuração que está ativada ou desativada oferece **Sim** e **Não** em vez de um campo.
:::

:::step title="Confirme que é você"
Um cartão chamado **Confirme que é você** pede a sua senha. Você também pode usar uma chave de acesso, se tiver uma, ou escolher **Enviar um link de confirmação para mim** para receber um link por e-mail. Depois que você confirmar, o Monica salva a configuração. O Monica não pergunta de novo por um tempo.
:::
::::

A alteração vale para todas as contas. Ela passa a valer a partir da próxima página que qualquer pessoa abrir, e o trabalho em segundo plano a assume em cerca de um minuto. O trabalho que já estava em execução termina com o valor antigo.

O Monica recusa um valor que não faz sentido e diz o motivo sob o campo. Um número deve ser um número inteiro de pelo menos 1. O tamanho de página padrão da API não pode ser maior que a sua maior página, e o limite de armazenamento gratuito não pode ser maior que o do plano pago.

## Restaure uma configuração

Um valor salvo aqui prevalece sobre a variável de ambiente enquanto estiver guardado. Editar o ambiente não tem efeito sobre essa configuração até você remover o valor guardado.

Para removê-lo, escolha **Restaurar**, depois **Restaurar**, e confirme que é você. A instância volta ao valor que a sua implantação fornece, e o botão **Restaurar** desaparece.

## Segredos

Um segredo, como a senha do seu servidor de e-mail, nunca é mostrado de volta. O campo fica vazio, e a tela apenas diz “Está definido um segredo. Nunca é mostrado novamente.” ou “Não está definido nenhum segredo.”

Para substituir um segredo, digite o novo, como `your-new-secret`, e salve. Salvar um campo vazio mantém o segredo como está. Para descartar um segredo guardado aqui, escolha **Esvaziar** e depois **Apagar**. Se o ambiente fornece um segredo, a instância volta a usar esse.

## Configurações que você não pode alterar aqui

Uma configuração que você não pode alterar continua na tela, com o motivo embaixo:

- “Determinado pela implantação desta instância.” A configuração descreve a própria implantação. Se a instância é própria é a única configuração desse tipo, e só o ambiente a decide.
- “Indisponível neste servidor, porque o seu pacote não está instalado.” A configuração pertence a algo que precisa de um pacote opcional: o Telegram, as mensagens de texto ou um dos provedores externos de acesso. Instale primeiro o pacote.

## Avisos antes de uma alteração arriscada

Algumas alterações tiram algo. Para essas, o primeiro clique em **Salvar** mostra um aviso, e você escolhe **Salvar** de novo para prosseguir.

| Alteração | O que acontece |
| --- | --- |
| Desativar os links de acesso | Os links já enviados por e-mail deixam de funcionar, e quem tem um precisa de outro meio de entrar. |
| Abrir o registro | Qualquer pessoa que alcance a instância pode criar uma conta até você fechá-lo de novo. |
| Desativar os depoimentos | Ninguém mais pode compartilhar nem editar um depoimento. |
| Manter as notificações por menos meses | As notificações mais antigas são removidas na próxima limpeza, em definitivo. |
| Manter os arquivos sem vínculo por menos dias | Os arquivos desvinculados há mais tempo podem ser removidos, e restaurar um registro não os traz mais de volta. |
| Substituir o token ou o segredo do bot do Telegram | O Telegram deixa de alcançar a instância até você registrar o bot de novo. |

O aviso do Telegram só aparece enquanto o bot está registrado e atualizado.

## O painel do bot do Telegram

As pessoas conectam o Telegram conversando com um bot, e o Telegram só repassa o que elas dizem depois de conhecer o endereço da sua instância. O painel **Bot do Telegram** informa esse endereço ao Telegram.

O painel mostra se o bot está registrado e desde quando, e o **Endereço informado ao Telegram**. Se algo mudou desde o registro (o endereço da instância, o token do bot ou o segredo), ele diz que o registro está desatualizado e pede que você registre de novo.

:::note
O Telegram precisa do pacote `laravel-notification-channels/telegram`, que a imagem Docker não traz. Sem ele, as três configurações do Telegram são somente leitura e os botões do painel não fazem nada.
:::

1. Em **Serviços de saída**, salve o token do seu bot.
2. Escolha **Gerar um segredo**. O Monica guarda um novo segredo aleatório, que o Telegram usa para comprovar suas chamadas. Você nunca o vê. Se um registro depende do segredo atual, um aviso pede que você escolha **Gerar um segredo** uma segunda vez.
3. Escolha **Registrar no Telegram** e confirme que é você.

Quando **Registrar no Telegram** não está disponível, o painel diz o que falta: “Defina primeiro o token do bot.”, “Defina primeiro o segredo.”, ou que o Telegram só chama um endereço HTTPS que ele consiga alcançar pela internet. Se o endereço do bot está vazio, o registro o preenche com o que o Telegram informa.

**Verificar com o Telegram** não altera nada e precisa apenas do token. Ele diz para onde o Telegram envia as mensagens agora (para esta instância, para outro lugar ou para lugar nenhum) e se a última entrega falhou. Não consegue confirmar o segredo, porque o Telegram não diz qual ele guarda.

## Valores que já não são usados

Quando uma versão mais nova do Monica descarta uma configuração, um valor que você salvou para ela continua guardado, e nada mais o lê. O Monica o mantém e o lista em **Já não é usado**, pelo nome, para que uma atualização nunca remova em silêncio uma decisão sua.

Para arrumar a tela, escolha **Retirar**, depois **Retirar**, e confirme que é você. Isso não altera nada no funcionamento da instância.

## O que é registrado

Cada alteração, cada valor restaurado, cada valor removido e cada registro do bot é escrito no **Registro do administrador**. Para um segredo, o registro diz que ele mudou e nunca o que ele contém.

## Próximos passos

- @doc(hosting.configuration) para todas as configurações e seus padrões.
- @doc(admin.flags) para liberar uma funcionalidade que ainda está sendo construída.
- @doc(admin.overview) para o restante do espaço de administração.
