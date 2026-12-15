---
id: admin.accounts
title: Gerencie contas
description: Encontre uma conta pelo espaço de administração, altere seu limite de armazenamento ou seu acesso vitalício, impeça a pessoa de entrar, ative um sinalizador para ela ou exclua a conta em definitivo.
slug: gerencie-contas
section: execute-sua-propria-instancia
last_updated: 2026-12-05
---

# Gerencie contas

Pelo espaço de administração você pode encontrar qualquer conta da sua instância e agir sobre ela. Esta página percorre cada coisa que você pode fazer e o que ela muda para a pessoa a quem a conta pertence.

*Para administradores de uma instância.*

Você vê o que uma conta é, nunca o que há dentro dos seus cofres. @doc(admin.overview) explica esse limite. Tudo o que você faz aqui é escrito no registro do administrador, em seu nome.

## Encontre uma conta

No espaço de administração, escolha **Contas**. A lista mostra todas as contas, da mais recente para a mais antiga, 20 por página por padrão. Cada linha traz o nome e o endereço da pessoa, o dia em que ela entrou e “desativado” ou “excluído” quando for o caso.

Digite parte de um endereço ou de um nome em **Endereço ou nome** e escolha **Buscar**. Você pode restringir ainda mais a lista:

- **Estado**: contas que podem entrar, desativadas, aquelas cuja pessoa foi excluída ou aquelas sem ninguém.
- **Entrada**: os últimos 7 dias, 30 dias ou 12 meses.
- **Sinalizador**: contas para as quais um determinado sinalizador está ativado.
- **Acesso**: como a conta detém o produto completo. Esse filtro não existe em uma instância própria, que não cobra ninguém.

**Esvaziar** traz de volta a lista inteira. Escolha um nome para abrir a conta.

## Leia a página da conta

**A conta** mostra quando ela foi criada, quantos cofres e contatos ela contém e onde funciona. **A pessoa** mostra o nome, o endereço e se ele está confirmado, como ela entra, se a autenticação em dois passos está ativada e quando entrou pela última vez.

Em uma instância que cobra das pessoas, um painel **Faturação** acrescenta o que a conta paga. Uma instância própria não o mostra.

:::note
Uma instância só conta como própria quando `MONICA_SELF_HOSTED` está ativada, e o padrão é desativada. Até você ativá-la, a sua instância mede o armazenamento e mostra as telas de cobrança. Veja @doc(hosting.configuration).
:::

Quando a conta é a sua, um aviso diz isso. Você pode alterar o seu próprio limite de armazenamento e o seu acesso vitalício, mas não pode desativar nem excluir a si mesmo por aqui.

## Altere o limite de armazenamento

Em **Limites e acesso**, a linha **Armazenamento** mostra quanto a conta guarda e o seu limite, se tiver um.

::::steps
:::step title="Abra o formulário"
Escolha **Alterar o limite**.
:::

:::step title="Digite o limite"
Digite o novo limite em **Limite em bytes**. Deixe vazio para não haver limite nenhum.
:::

:::step title="Salve"
Escolha **Guardar o limite**.
:::
::::

Um limite abaixo do que a conta já guarda não exclui nada. Ele recusa o próximo envio até a conta voltar a ficar abaixo do limite. @doc(reference.limits) lista os limites com que uma conta começa.

Em uma instância própria nenhuma conta é medida. A linha diz “sem limite” e, embora o botão esteja ali, um valor que você salvar não é aplicado.

## Conceda ou retire o acesso vitalício

O acesso vitalício dá a uma conta o produto completo, sem pagamento e sem fatura, como se a compra única tivesse sido feita.

Na linha **Acesso vitalício**, escolha **Conceder acesso vitalício** e depois **Conceder**. Ele vale de imediato.

Para retirá-lo, escolha **Retirar o acesso vitalício** e depois **Retirar**. A conta volta ao plano gratuito. Se o acesso tinha sido comprado, o pedido permanece no registro, marcado como reembolsado. Nada é excluído.

Em uma instância própria, os limites do plano gratuito não valem para ninguém, então os botões estão ali, mas conceder não muda nada para a pessoa.

## Desative uma conta

Desativar impede uma pessoa de usar o Monica sem excluir nada. Use quando precisar deixar alguém de fora e talvez queira readmiti-lo.

:::warning
Desativar deixa a pessoa de fora de imediato, em todos os dispositivos e por todas as chaves. Nada é excluído, e você pode desfazer a qualquer momento.
:::

Em **Desativar esta conta**, escolha **Desativar a conta** e depois **Desativar**. A partir desse momento:

- Ela não consegue entrar, seja com uma senha, um link enviado por e-mail, uma chave de acesso ou um provedor como o Google.
- Uma sessão que ela tenha aberta termina no próximo clique e a envia à página de entrada.
- As suas @doc(security.api-keys, "chaves de API") são recusadas. Isso inclui os dispositivos que sincronizam contatos por CardDAV, já que usam uma chave de API.
- Os seus @doc(security.assistants, "assistentes conectados") e o @doc(security.mobile-app, "app para celular") são recusados.

Os cofres, os contatos, as chaves de API e as conexões dela continuam onde estão. Nenhum deles é revogado.

Para desfazer, abra a conta e escolha **Reativar a conta** e depois **Reativar**. A pessoa volta a poder entrar, e as chaves e conexões dela funcionam como antes.

## Ative um sinalizador para uma conta

A seção **Sinalizadores de funcionalidade** da página da conta lista todos os sinalizadores com **Ativar** ou **Desativar**. Um sinalizador alterado aqui vale somente para esta conta, até alguém o alterar para todas as contas. @doc(admin.flags) explica para que servem os sinalizadores.

## Exclua uma conta

Excluir remove a conta e tudo o que há nela: todos os cofres, todos os contatos, todos os arquivos que ela guardou, todas as chaves de API e todas as sessões. Em uma instância que cobra das pessoas, uma assinatura em andamento é encerrada primeiro, e os dias já pagos não são reembolsados.

Você pode excluir qualquer conta, menos a sua. Para excluir a sua, veja @doc(account.delete).

:::warning
Excluir uma conta não pode ser desfeito. Nada pode ser recuperado depois, nem por você nem pela pessoa. Se você só precisa deixar alguém de fora, desative a conta.
:::

::::steps
:::step title="Abra a confirmação"
No fim da página da conta, em **Excluir esta conta**, escolha **Excluir conta**.
:::

:::step title="Digite o endereço"
Em **Endereço de e-mail**, digite o endereço da conta exatamente como a janela o mostra, por exemplo `rachel.green@fortunata.example`. Letras maiúsculas não importam. Quando não há ninguém na conta, a janela pede o **Número da conta**.
:::

:::step title="Confirme"
Escolha **Excluir a conta**. Você volta à lista, com a mensagem “A conta foi excluída.”
:::
::::

O registro do administrador guarda o número da conta e nada mais sobre de quem era. Se algo der errado, por exemplo se a Stripe não puder ser alcançada para encerrar a assinatura, nada é excluído e a janela pede que você tente de novo.
