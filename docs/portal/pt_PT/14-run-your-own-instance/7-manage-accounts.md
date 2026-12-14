---
id: admin.accounts
title: Gerir contas
description: Encontre uma conta no espaço de administração, altere o seu limite de armazenamento ou o acesso vitalício, impeça o titular de iniciar sessão, ligue um sinalizador para ela ou elimine-a definitivamente.
slug: gerir-contas
section: gerir-a-sua-propria-instancia
last_updated: 2026-12-05
---

# Gerir contas

A partir do espaço de administração, pode encontrar qualquer conta da sua instância e agir sobre ela. Esta página percorre cada coisa que pode fazer e o que muda para a pessoa a quem a conta pertence.

*Para administradores de uma instância.*

Vê o que uma conta é, nunca o que está dentro dos seus cofres. @doc(admin.overview) explica esse limite. Tudo o que fizer aqui fica escrito no registo do administrador, em seu nome.

## Encontrar uma conta

No espaço de administração, escolha **Contas**. A lista mostra todas as contas, a mais recente primeiro, 20 por página por omissão. Cada linha indica o nome e o endereço da pessoa, o dia em que entrou e «desativada» ou «eliminada» quando for o caso.

Escreva parte de um endereço ou de um nome em **Endereço ou nome** e escolha **Procurar**. Pode restringir ainda mais a lista:

- **Estado**: contas que podem iniciar sessão, desativadas, aquelas cuja pessoa foi eliminada ou aquelas sem ninguém.
- **Entrada**: os últimos 7 dias, 30 dias ou 12 meses.
- **Sinalizador**: contas para as quais um dado sinalizador está ligado.
- **Acesso**: como a conta possui o produto completo. Este filtro está ausente numa instância alojada por si, que não cobra a ninguém.

**Esvaziar** traz de volta a lista completa. Escolha um nome para abrir a conta.

## Ler a página da conta

**A conta** mostra quando foi criada, quantos cofres e contactos contém e onde funciona. **A pessoa** mostra o nome, o endereço e se está confirmado, como inicia sessão, se a autenticação em dois passos está ativa e quando iniciou sessão pela última vez.

Numa instância que cobra às pessoas, um painel **Facturação** acrescenta o que a conta paga. Uma instância alojada por si não o mostra.

:::note
Uma instância só conta como alojada por si quando `MONICA_SELF_HOSTED` está ativa, e por omissão está desligada. Até a ligar, a sua instância mede o armazenamento e mostra os ecrãs de faturação. Veja @doc(hosting.configuration).
:::

Quando a conta é a sua, um aviso di-lo. Pode alterar o seu próprio limite de armazenamento e acesso vitalício, mas não pode desativar-se nem eliminar-se a partir daqui.

## Alterar o limite de armazenamento

Em **Limites e acesso**, a linha **Armazenamento** mostra quanto a conta contém e o seu limite, se tiver um.

::::steps
:::step title="Abrir o formulário"
Escolha **Alterar o limite**.
:::

:::step title="Escrever o limite"
Escreva o novo limite em **Limite em bytes**. Deixe-o vazio para não ter limite algum.
:::

:::step title="Guardar"
Escolha **Guardar o limite**.
:::
::::

Um limite abaixo do que a conta já contém não elimina nada. Recusa o carregamento seguinte até a conta voltar a ficar abaixo do limite. @doc(reference.limits) lista os limites com que uma conta começa.

Numa instância alojada por si, nenhuma conta é medida. A linha diz «sem limite» e, embora o botão exista, um valor que guarde não é aplicado.

## Conceder ou retirar o acesso vitalício

O acesso vitalício dá a uma conta o produto completo, sem pagamento nem fatura, como se a compra única tivesse sido feita.

Na linha **Acesso vitalício**, escolha **Conceder acesso vitalício** e depois **Conceder**. Tem efeito imediato.

Para o retirar, escolha **Retirar o acesso vitalício** e depois **Retirar**. A conta volta ao plano gratuito. Se o acesso tinha sido comprado, a encomenda permanece no registo, assinalada como reembolsada. Nada é eliminado.

Numa instância alojada por si, os limites do plano gratuito não se aplicam a ninguém, por isso os botões existem mas conceder não muda nada para a pessoa.

## Desativar uma conta

Desativar impede uma pessoa de usar o Monica sem eliminar nada. Use-o quando precisar de excluir alguém e puder querer deixá-lo voltar a entrar.

:::warning
Desativar exclui a pessoa de imediato, em todos os dispositivos e através de todas as chaves. Nada é eliminado e pode desfazê-lo a qualquer momento.
:::

Em **Desativar esta conta**, escolha **Desativar a conta** e depois **Desactivar**. A partir desse momento:

- A pessoa não consegue iniciar sessão, seja com palavra-passe, com um link enviado por e-mail, com uma chave de acesso ou com um fornecedor como o Google.
- Uma sessão que tenha aberta para no clique seguinte e leva-a à página de início de sessão.
- As suas @doc(security.api-keys, "chaves API") são recusadas. Isto inclui os dispositivos que sincronizam contactos por CardDAV, pois usam uma chave API.
- Os seus @doc(security.assistants, "assistentes ligados") e @doc(security.mobile-app, "a aplicação móvel") são recusados.

Os seus cofres, contactos, chaves API e ligações ficam todos onde estão. Nenhum é revogado.

Para desfazer, abra a conta, escolha **Reativar a conta** e depois **Reactivar**. A pessoa pode voltar a iniciar sessão, e as suas chaves e ligações funcionam como antes.

## Ligar um sinalizador para uma conta

A secção **Sinalizadores de funcionalidade** da página da conta lista todos os sinalizadores com **Ativar** ou **Desativar**. Um sinalizador alterado aqui aplica-se apenas a esta conta, até alguém o ligar para todas as contas. @doc(admin.flags) explica para que servem os sinalizadores.

## Eliminar uma conta

Eliminar remove a conta e tudo o que há nela: todos os cofres, todos os contactos, todos os ficheiros que guardou, todas as chaves API e todas as sessões. Numa instância que cobra às pessoas, uma subscrição em curso é interrompida primeiro, e os dias já pagos não são reembolsados.

Pode eliminar qualquer conta, exceto a sua. Para eliminar a sua, veja @doc(account.delete).

:::warning
Eliminar uma conta não pode ser desfeito. Nada pode ser recuperado depois, nem por si nem pela pessoa. Se só precisa de excluir alguém, desative antes a conta.
:::

::::steps
:::step title="Abrir a confirmação"
No fundo da página da conta, em **Eliminar esta conta**, escolha **Eliminar conta**.
:::

:::step title="Escrever o endereço"
Em **Endereço de e-mail**, escreva o endereço da conta exatamente como a janela o mostra, por exemplo `rachel.green@fortunata.example`. As maiúsculas não importam. Quando ninguém está na conta, a janela pede antes o **Número da conta**.
:::

:::step title="Confirmar"
Escolha **Eliminar a conta**. Regressa à lista, com a mensagem «A conta foi eliminada.»
:::
::::

O registo do administrador guarda o número da conta e nada mais sobre a quem pertencia. Se algo correr mal, por exemplo se a Stripe não puder ser contactada para interromper a subscrição, nada é eliminado e a janela diz-lhe para tentar de novo.
