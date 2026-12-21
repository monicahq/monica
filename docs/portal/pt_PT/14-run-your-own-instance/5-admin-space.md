---
id: admin.overview
title: Para que serve o espaço de administração
description: Perceba o que um administrador pode fazer no espaço de administração, o que cada área contém, o que fica fora do alcance e como cada ação é registada.
slug: espaco-de-administracao
section: gerir-a-sua-propria-instancia
last_updated: 2026-12-20
---

# Para que serve o espaço de administração

O espaço de administração é onde cuida da instância no seu conjunto: as contas que tem, o que as pessoas submetem, as suas definições e o registo das decisões. Esta página explica o que faz cada área e o que um administrador nunca pode fazer.

*Para administradores de uma instância.*

## A instância, não os cofres

Toda a gente no Monica tem uma conta própria, e o que guarda nela é só seu. Um administrador tem uma capacidade extra, além da sua própria conta: governar a instância. É a única capacidade elevada que o Monica tem.

Entra com o botão **Espaço de administração** na barra superior e volta à sua própria conta com **Sair do espaço de administração**. Enquanto estiver lá dentro, um aviso lembra-o: «Está a ver a instância, não a sua própria conta. Tudo o que alterar aqui aplica-se a todas as contas.»

Para entrar pela primeira vez, veja @doc(admin.first-administrator).

## As áreas

O espaço de administração abre na **Vista geral**. Conta o que a instância contém desde que foi instalada (contas, pessoas, cofres, contactos, armazenamento e e-mails enviados), quantas submissões do mercado esperam uma decisão, quantas pessoas iniciaram sessão ou se registaram recentemente e o que aconteceu aos e-mails que a instância enviou: entregues, devolvidos, marcados como spam ou ainda a caminho. **Contar de novo** atualiza os números.

As outras áreas estão agrupadas pelo que faz em cada uma.

**Por tratar** contém o que espera uma decisão:

- **Revisão do mercado**: os modelos que as pessoas submeteram ao @doc(marketplace.overview, "mercado"), que aprova ou rejeita. Veja @doc(admin.moderation).
- **Relatórios dos agentes**: problemas que os agentes de IA encontraram ao trabalhar na conta de alguém, cada um com o que foi pedido e a correção que o agente sugere.
- **Lista de espera**: os endereços que os visitantes deixaram para aguardar por uma conta enquanto o registo está fechado. Admitir um envia a essa pessoa um link por e-mail para criar a conta.

**Pessoas** contém quem está na instância:

- **Contas**: procure uma conta, altere os seus limites, desative-a ou elimine-a. Veja @doc(admin.accounts).
- **Administradores**: todos os que podem chegar ao espaço de administração, e o local para conceder ou retirar esse acesso.

**Instância** contém o funcionamento da instância:

- **Definições da instância**: o que governa a instância, alterado sem tocar no servidor. Veja @doc(admin.configuration).
- **Motor de pesquisa**: que motor de pesquisa a instância usa, se responde e o que cada índice contém.
- **Facturação**: se a instância consegue receber um pagamento através da Stripe e o que a faturação rendeu. Uma instância alojada por si não recebe pagamentos, por isso o ecrã não tem nada para mostrar.
- **Sinalizadores de funcionalidade**: capacidades ainda em construção, ligadas para todas as contas ou para uma. Veja @doc(admin.flags).
- **Registo do administrador**: o registo de tudo o que é feito no espaço de administração.

@doc(admin.other-areas) trata das áreas que não têm página própria.

## Áreas que só aparecem quando ligadas

Duas áreas estão ausentes até a capacidade que as sustenta estar ligada. Ambas estão desligadas por omissão.

- **Pedidos de suporte** aparece em **Por tratar** quando as pessoas podem escrever aos administradores a partir do Monica. Lê cada pedido aí e responde-lhe. É ligada com `MONICA_SUPPORT_ENABLED`.
- **Comentários sobre o registo de alterações** aparece quando a instância mostra as Novidades. Contém os comentários e os votos que as pessoas lá deixaram. É ligada com `MONICA_CHANGELOG_ENABLED`, ou a partir de **Definições da instância**.

Enquanto uma delas está desligada, os seus ecrãs respondem «não encontrado», mesmo a um administrador. @doc(hosting.configuration) lista as duas definições.

## O que um administrador nunca pode fazer

O Monica promete às pessoas que o que registam sobre a sua vida continua a ser delas. O espaço de administração foi construído em torno dessa promessa.

- Ler o que está dentro de um cofre. Vê o que uma conta é: quem está nela, como inicia sessão, quantos cofres e contactos tem, quanto armazenamento usa. Nunca vê um contacto, uma nota, um campo nem um ficheiro guardado num cofre, e nenhum ecrã aponta para um. O que lhe chega é o que uma pessoa escolheu enviar: o texto e os ficheiros de um pedido de suporte, e um relatório de agente, que o agente redige sem nomes nem detalhes do cofre.
- Iniciar sessão como outra pessoa. O espaço de administração não tem maneira de agir como outra pessoa nem de abrir a conta dela.
- Dar-se acesso ou retirá-lo a si próprio. O acesso vem de outro administrador ou da linha de comandos, e só outro administrador o pode retirar.
- Desativar ou eliminar a sua própria conta a partir daqui. Isto impede que um administrador se bloqueie por acidente.
- Alterar o registo. Nada no registo do administrador pode ser editado nem removido.

@doc(concepts.privacy) explica o mesmo limite do ponto de vista das pessoas que usam a sua instância.

## Quem lá pode chegar

Apenas um administrador que consiga iniciar sessão. Para todos os outros, todos os endereços do espaço de administração respondem «não encontrado», como se não existissem: um visitante, uma pessoa com uma conta normal e um administrador cuja conta foi desativada.

Algumas alterações pedem-lhe que confirme primeiro que é você, com a palavra-passe, uma chave de acesso ou um link enviado por e-mail, porque afetam todas as contas: alterar uma definição da instância, ligar um sinalizador para todas as contas e reconstruir um índice de pesquisa.

## O registo do administrador

Cada ação realizada no espaço de administração fica escrita no **Registo do administrador**, a mais recente primeiro, com quem a fez e quando. As entradas estão agrupadas por dia. Pode restringir o registo a um administrador, e a página de uma conta tem um botão, **Ver o registo desta conta**, que o restringe a essa conta.

O registo regista:

- aprovar ou rejeitar uma submissão do mercado;
- desativar, reativar ou eliminar uma conta e alterar o seu limite de armazenamento ou o acesso vitalício;
- conceder ou retirar o acesso de administrador, incluindo a partir da linha de comandos;
- alterar uma definição da instância ou repô-la, e registar o bot do Telegram;
- ligar ou desligar um sinalizador, para uma conta ou para todas;
- iniciar a reconstrução de um índice de pesquisa e voltar a ler o catálogo da Stripe;
- responder a um pedido de suporte, alterar o seu estado ou deixar-lhe uma nota;
- rever, esconder ou responder a um comentário das Novidades;
- alterar o estado de um relatório de agente ou deixar-lhe uma nota.

Quando uma conta é eliminada, o registo guarda o número da conta e nada mais sobre a quem pertencia.

:::note
As entradas são escritas em segundo plano, pelo worker da fila. Se uma ação nova não aparece no registo, verifique se o worker está a funcionar.
:::
