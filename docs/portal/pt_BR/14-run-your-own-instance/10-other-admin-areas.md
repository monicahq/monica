---
id: admin.other-areas
title: Outras áreas do espaço de administração
description: Veja para que servem as áreas de suporte, relatórios dos agentes, feedback do registro de alterações e cobrança, o que ativa cada uma e o que você pode fazer ali.
slug: outras-areas-de-administracao
section: execute-sua-propria-instancia
last_updated: 2026-12-06
---

# Outras áreas do espaço de administração

Quatro áreas do espaço de administração só importam em algumas instâncias. Para cada uma, esta página diz para que ela serve, o que a ativa e o que você pode fazer ali.

*Para administradores de uma instância.*

@doc(admin.overview) apresenta o espaço de administração como um todo. Toda alteração que você faz nas áreas abaixo é escrita no **Registro do administrador**.

## Solicitações de suporte

**Para:** ler e responder ao que as pessoas enviam por **Ajuda e suporte**, no menu sob a foto delas. Útil em qualquer instância em que o administrador não seja a única pessoa a usá-la.

**Ativada por:** `MONICA_SUPPORT_ENABLED=true` no ambiente. Ela está desativada por padrão e não pode ser alterada em **Configurações da instância**. Enquanto está desativada, esta área e todas as telas de suporte ficam ausentes, e as solicitações já escritas são mantidas. As pessoas só veem a entrada quando a instância tem pelo menos um administrador ativo, para que uma solicitação nunca espere por ninguém.

**O que você pode fazer:**

- **Ler a fila.** As visualizações são **Por tratar**, **Aguardando o usuário**, **Resolvido** e **Todos**. Solicitações novas e respostas de pessoas que você aguardava chegam a **Por tratar**. Você pode buscar e filtrar por **Categoria**, **GitHub** e **Antiguidade**.
- **Responder.** Abra uma solicitação e escreva em **Responder**. A resposta é enviada por e-mail à pessoa e mostrada nas solicitações dela, assinada com o seu nome. **Depois mude-o para** escolhe o status que a solicitação assume quando você escolhe **Enviar resposta**.
- **Deixar uma nota interna.** Escolha **Nota interna**, escreva e depois **Adicionar nota**. Somente os administradores a veem, e a pessoa nunca é informada de que ela existe.
- **Alterar o status.** Escolha um em **Status** e depois **Mudança**. **Histórico de estados** guarda quem o mudou e quando.
- **Vincular uma issue do GitHub.** Em **Issues do GitHub vinculadas**, escreva a issue como `owner/repository#number` ou cole o endereço dela e depois escolha **Link**. Não precisa de conta nem de token do GitHub: o Monica guarda a referência e nunca contata o GitHub. A pessoa vê as issues vinculadas na solicitação dela. **Desvincular** retira uma.
- **Ler anexos.** Os arquivos que a pessoa enviou aparecem sob a mensagem dela, e você pode baixá-los. Uma resposta não pode levar um arquivo.

**Sobre este pedido** mostra a conta, seu acesso, seu idioma, a versão do Monica, quanto a conta guarda e quando ela se cadastrou, com **Abrir esta conta**.

## Relatórios dos agentes

**Para:** ler os problemas que um assistente de IA encontrou ao trabalhar na conta de alguém. Quando uma ferramenta do Monica falha, está ausente ou é mal descrita, o assistente pode enviar um relatório com a ferramenta `submit-feedback`.

**Ativada por:** nada. A área está sempre ali e continua vazia até um assistente enviar um relatório. Os relatórios ficam na sua instância e não são enviados a nenhum outro lugar, então a área é útil onde quer que as pessoas conectem um assistente.

**O que um relatório contém:** um tipo (**Bug**, **Ferramenta ausente**, **Descrição pouco clara** ou **Melhoria**), uma gravidade (**Bloqueia a tarefa**, **Precisa de uma solução alternativa** ou **Menor**), **O que a pessoa pediu** (parafraseado pelo assistente, sem nomes nem detalhes do cofre), **O que o agente tentou**, **O que deu errado** e uma **Correção proposta** que ninguém verificou. A pessoa para quem o assistente trabalhou vê uma linha sobre isso no seu próprio registro.

**O que você pode fazer:** filtrar por status, **Tipo** e **Gravidade**. Um relatório **Novo** pode ser movido com **Aceitar** ou **Fechar**, um aceito com **Marcar como corrigido** ou **Fechar**, e um corrigido ou fechado com **Reabrir**. **Adicionar nota** deixa uma nota para os outros administradores. **Copiar como Markdown** copia o relatório inteiro, por exemplo para colá-lo em uma issue.

## Feedback do registro de alterações

**Para:** ler os comentários e os votos que as pessoas deixam em Novidades, a lista de alterações feitas no Monica.

**Ativada por:** `MONICA_CHANGELOG_ENABLED=true`, desativada por padrão, ou a mesma configuração em **Novidades** nas **Configurações da instância** (veja @doc(admin.configuration)). Enquanto está desativada, Novidades, seu link e esta área ficam ausentes. Os comentários e os votos são mantidos. Eles ficam na sua instância, então ativá-la só faz sentido se você quer ouvir as pessoas que a usam.

**O que você pode fazer:**

- **Revisar.** Os comentários novos esperam em **Para revisar** até você escolher **Marcar como revisado**. As outras visualizações são **Privado**, **Oculto** e **Todos os comentários**.
- **Responder.** Uma resposta a um comentário público é mostrada sob ele para todas as pessoas, assinada com o seu nome e um selo **Administrador**. Uma resposta a um comentário privado é enviada por e-mail ao seu autor, e ninguém mais a vê. Responder também marca o comentário como revisado.
- **Esconder.** **Esconder de Novidades** tira um comentário público da página para todos, exceto o seu autor. **Exibir novamente** o recoloca. Esconder um comentário também o marca como revisado. Um comentário privado não pode ser escondido, já que ninguém mais o vê.
- **Ler os votos.** **Votos** lista as alterações publicadas nos últimos 30 dias, com quantas pessoas gostam ou não gostam de cada uma.

## Faturação

**Para:** verificar que uma instância que vende acesso consegue receber um pagamento pela Stripe. Isso faz sentido no monicahq.com e em nenhuma instância própria comum.

**Ativada por:** a área é sempre exibida. Quando `MONICA_SELF_HOSTED` é verdadeira, que é o que o arquivo de ambiente de exemplo define, a tela apenas diz **Esta instância não aceita pagamentos, então não há nada para mostrar sobre a Stripe.** Esse valor é definido no ambiente e é somente leitura em **Configurações da instância**. Sem a variável, o Monica se comporta como uma instância que vende acesso.

**O que ela mostra no caso contrário:**

- **O que está à venda.** Cada oferta e seu valor em cada moeda, lidos da Stripe. A instância lê esse catálogo de novo uma vez por hora. **Ler o catálogo novamente** o lê de imediato, para que um preço alterado na Stripe chegue a todas as telas de preços sem esperar.
- **Confirmações da Stripe.** Se a Stripe tem um endpoint ativado para esta instância, quais confirmações ela não envia e quantas chegaram nos últimos 7 e 30 dias.
- **O que a cobrança traz.** Quantas contas têm acesso completo e por qual meio, o estado das assinaturas, dos reembolsos e das contestações dos últimos 30 dias e os pagamentos por mês.

**Verificar novamente** executa toda a verificação mais uma vez.

## Próximos passos

- @doc(admin.moderation)
- @doc(admin.configuration)
- @doc(hosting.configuration)
