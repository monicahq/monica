---
id: admin.overview
title: Para que serve o espaço de administração
description: Entenda o que um administrador pode fazer no espaço de administração, o que cada área contém, o que fica fora de alcance e como cada ação é registrada.
slug: espaco-de-administracao
section: execute-sua-propria-instancia
last_updated: 2026-12-20
---

# Para que serve o espaço de administração

O espaço de administração é onde você cuida da instância como um todo: as contas que há nela, o que as pessoas enviam, suas configurações e seu registro de decisões. Esta página explica o que cada área faz e o que um administrador nunca pode fazer.

*Para administradores de uma instância.*

## A instância, não os cofres

Todas as pessoas no Monica têm uma conta própria, e o que guardam nela é só delas. Um administrador tem uma capacidade a mais, além da sua própria conta: governar a instância. É a única capacidade elevada que o Monica tem.

Você entra pelo botão **Espaço de administração** na barra superior e volta à sua própria conta com **Sair do espaço de administração**. Enquanto está dentro, um aviso lembra: “Você está vendo a instância, não a sua própria conta. Tudo o que você alterar aqui vale para todas as contas da instância.”

Para entrar pela primeira vez, veja @doc(admin.first-administrator).

## As áreas

O espaço de administração abre em **Vista geral**. Ela conta o que a instância guarda desde que foi instalada (contas, pessoas, cofres, contatos, armazenamento e e-mails enviados), quantos envios ao mercado esperam uma decisão, quantas pessoas entraram ou se cadastraram recentemente e o que aconteceu com os e-mails que a instância enviou: entregues, devolvidos, marcados como spam ou ainda a caminho. **Contar de novo** atualiza os números.

As demais áreas são agrupadas pelo que você faz nelas.

**Por tratar** contém o que espera uma decisão:

- **Revisão do mercado**: os modelos que as pessoas enviaram ao @doc(marketplace.overview, "mercado"), que você aprova ou rejeita. Veja @doc(admin.moderation).
- **Relatórios dos agentes**: problemas que agentes de IA encontraram ao trabalhar na conta de alguém, cada um com o que foi pedido e a correção que o agente sugere.
- **Lista de espera**: os endereços que visitantes deixaram para esperar por uma conta enquanto o registro está fechado. Admitir um envia à pessoa um link por e-mail para criar a conta.

**Pessoas** contém quem está na instância:

- **Contas**: consulte uma conta, altere seus limites, desative-a ou exclua-a. Veja @doc(admin.accounts).
- **Administradores**: todas as pessoas que podem alcançar o espaço de administração, e o lugar para conceder ou retirar esse acesso.

**Instância** contém como a instância funciona:

- **Configurações da instância**: o que governa a instância, alterado sem tocar no servidor. Veja @doc(admin.configuration).
- **Mecanismo de busca**: qual mecanismo de busca a instância usa, se ele responde e o que cada índice contém.
- **Faturação**: se a instância pode receber um pagamento pela Stripe e o que a cobrança já trouxe. Uma instância própria não recebe pagamentos, então a tela não tem nada a mostrar ali.
- **Sinalizadores de funcionalidade**: funcionalidades ainda em construção, ativadas para todas as contas ou para uma. Veja @doc(admin.flags).
- **Registro do administrador**: o registro de tudo o que é feito no espaço de administração.

@doc(admin.other-areas) trata das áreas que não têm página própria.

## Áreas que aparecem apenas quando ativadas

Duas áreas ficam ausentes até que a funcionalidade por trás delas seja ativada. As duas estão desativadas por padrão.

- **Solicitações de suporte** aparece em **Por tratar** quando as pessoas podem escrever aos administradores de dentro do Monica. Você lê cada solicitação ali e responde a ela. É ativada com `MONICA_SUPPORT_ENABLED`.
- **Feedback do registro de alterações** aparece quando a instância exibe Novidades. Ela contém os comentários e os votos que as pessoas deixaram ali. É ativada com `MONICA_CHANGELOG_ENABLED`, ou em **Configurações da instância**.

Enquanto uma delas está desativada, suas telas respondem “não encontrado”, até a um administrador. @doc(hosting.configuration) lista as duas configurações.

## O que um administrador nunca pode fazer

O Monica promete às pessoas que o que elas registram sobre a vida delas continua sendo delas. O espaço de administração é construído em torno dessa promessa.

- Ler o que está dentro de um cofre. Você vê o que uma conta é: quem está nela, como as pessoas entram, quantos cofres e contatos ela contém, quanto armazenamento usa. Você nunca vê um contato, uma nota, um campo ou um arquivo guardado em um cofre, e nenhuma tela leva a um deles. O que chega até você é o que uma pessoa escolheu enviar: o texto e os arquivos de uma solicitação de suporte e um relatório de agente, que o agente redige sem nomes nem detalhes do cofre.
- Entrar como outra pessoa. O espaço de administração não tem como agir como outra pessoa nem abrir a conta dela.
- Dar acesso a si mesmo ou retirá-lo de si mesmo. O acesso vem de outro administrador ou da linha de comando, e só outro administrador pode retirá-lo.
- Desativar ou excluir a própria conta a partir daqui. Isso impede que um administrador se tranque para fora por engano.
- Alterar o registro. Nada no registro do administrador pode ser editado ou removido.

@doc(concepts.privacy) explica esse mesmo limite do ponto de vista das pessoas que usam a sua instância.

## Quem pode alcançá-lo

Somente um administrador que consiga entrar. Para todas as outras pessoas, todo endereço do espaço de administração responde “não encontrado”, como se não existisse: um visitante, uma pessoa com uma conta comum e um administrador cuja conta foi desativada.

Algumas alterações pedem que você confirme que é você primeiro, com a sua senha, uma chave de acesso ou um link enviado por e-mail, porque afetam todas as contas: alterar uma configuração da instância, ativar um sinalizador para todas as contas e reconstruir um índice de busca.

## O registro do administrador

Toda ação feita no espaço de administração é escrita no **Registro do administrador**, da mais recente para a mais antiga, com quem a fez e quando. As entradas são agrupadas por dia. Você pode restringir o registro a um administrador, e a página de uma conta tem um botão, **Ver o registro desta conta**, que o restringe a essa conta.

O registro guarda:

- aprovar ou rejeitar um envio ao mercado;
- desativar, reativar ou excluir uma conta, e alterar seu limite de armazenamento ou seu acesso vitalício;
- conceder ou retirar acesso de administrador, inclusive pela linha de comando;
- alterar uma configuração da instância ou restaurá-la, e registrar o bot do Telegram;
- ativar ou desativar um sinalizador, para uma conta ou para todas as contas;
- iniciar a reconstrução de um índice de busca e ler de novo o catálogo da Stripe;
- responder a uma solicitação de suporte, alterar seu status ou deixar uma nota nela;
- revisar, esconder ou responder a um comentário em Novidades;
- alterar o status de um relatório de agente ou deixar uma nota nele.

Quando uma conta é excluída, o registro guarda o número dela e nada mais sobre de quem era.

:::note
As entradas são escritas em segundo plano, pelo worker da fila. Se uma ação nova não aparece no registro, confira se o worker está em execução.
:::
