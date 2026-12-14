---
id: admin.other-areas
title: Outras áreas do espaço de administração
description: Veja para que servem as áreas de suporte, relatórios dos agentes, comentários sobre o registo de alterações e faturação, o que liga cada uma e o que pode fazer lá.
slug: outras-areas-de-administracao
section: gerir-a-sua-propria-instancia
last_updated: 2026-12-06
---

# Outras áreas do espaço de administração

Quatro áreas do espaço de administração só importam em algumas instâncias. Para cada uma, esta página diz para que serve, o que a liga e o que pode fazer lá.

*Para administradores de uma instância.*

@doc(admin.overview) apresenta o espaço de administração no seu conjunto. Cada alteração que fizer nas áreas abaixo fica escrita no **Registo do administrador**.

## Pedidos de suporte

**Para quê:** ler e responder ao que as pessoas enviam a partir de **Ajuda e suporte**, no menu por baixo da sua fotografia. Útil em qualquer instância onde o administrador não é a única pessoa a usá-la.

**Ligada por:** `MONICA_SUPPORT_ENABLED=true` no ambiente. Está desligada por omissão e não pode ser alterada em **Definições da instância**. Enquanto está desligada, esta área e todos os ecrãs de suporte ficam ausentes, e os pedidos já escritos são mantidos. As pessoas só veem a entrada quando a instância tem pelo menos um administrador ativo, para que um pedido nunca espere por ninguém.

**O que pode fazer:**

- **Ler a fila.** As vistas são **Por tratar**, **A aguardar o utilizador**, **Resolvido** e **Todos**. Os pedidos novos, e as respostas de pessoas que estava a aguardar, caem em **Por tratar**. Pode pesquisar e filtrar por **Categoria**, **GitHub** e **Antiguidade**.
- **Responder.** Abra um pedido e escreva em **Responder**. A resposta é enviada por e-mail à pessoa e mostrada nos pedidos dela, assinada com o seu nome. **Depois mude-o para** escolhe o estado que o pedido assume quando escolhe **Enviar resposta**.
- **Deixar uma nota interna.** Escolha **Nota interna**, escreva e escolha **Adicionar nota**. Só os administradores a veem, e a pessoa nunca fica a saber que existe.
- **Alterar o estado.** Escolha um em **Estado** e escolha **Mudança de casa**. O **Histórico de estados** guarda quem o mudou e quando.
- **Associar uma issue do GitHub.** Em **Issues do GitHub associadas**, escreva a issue como `owner/repository#number` ou cole o seu endereço e escolha **Ligação**. Não precisa de conta nem de token do GitHub: o Monica guarda a referência e nunca contacta o GitHub. A pessoa vê as issues associadas no seu pedido. **Desassociar** retira uma.
- **Ler os anexos.** Os ficheiros que a pessoa enviou aparecem por baixo da mensagem, e pode descarregá-los. Uma resposta não pode levar um ficheiro.

**Sobre este pedido** mostra a conta, o seu acesso, o seu idioma, a versão do Monica, quanto a conta contém e quando se registou, com **Abrir esta conta**.

## Relatórios dos agentes

**Para quê:** ler os problemas que um assistente de IA encontrou ao trabalhar na conta de alguém. Quando uma ferramenta do Monica falha, está em falta ou está mal descrita, o assistente pode enviar um relatório com a ferramenta `submit-feedback`.

**Ligada por:** nada. A área está sempre lá e fica vazia até um assistente enviar um relatório. Os relatórios ficam na sua instância e não são enviados para mais lado nenhum, por isso a área é útil onde quer que as pessoas liguem um assistente.

**O que um relatório contém:** um tipo (**Erro**, **Ferramenta em falta**, **Descrição pouco clara** ou **Melhoria**), uma gravidade (**Bloqueia a tarefa**, **Precisa de uma solução alternativa** ou **Menor**), **O que a pessoa pediu** (parafraseado pelo assistente, sem nomes nem detalhes do cofre), **O que o agente tentou**, **O que correu mal** e uma **Correção proposta** que ninguém verificou. A pessoa para quem o assistente trabalhava vê uma linha sobre isso no seu próprio registo.

**O que pode fazer:** filtrar por estado, **Tipo** e **Gravidade**. Um relatório **Novo** pode ser movido com **Aceitar** ou **Fechar**, um aceite com **Marcar como corrigido** ou **Fechar**, e um corrigido ou fechado com **Reabrir**. **Adicionar nota** deixa uma nota para os outros administradores. **Copiar como Markdown** copia o relatório inteiro, por exemplo para o colar numa issue.

## Comentários sobre o registo de alterações

**Para quê:** ler os comentários e os votos que as pessoas deixam nas Novidades, a lista das alterações feitas ao Monica.

**Ligada por:** `MONICA_CHANGELOG_ENABLED=true`, desligada por omissão, ou a mesma definição em **Novidades**, em **Definições da instância** (veja @doc(admin.configuration)). Enquanto está desligada, as Novidades, o seu link e esta área ficam ausentes. Os comentários e os votos são mantidos. Ficam na sua instância, por isso ligá-la só faz sentido se quiser ouvir as pessoas que a usam.

**O que pode fazer:**

- **Rever.** Os comentários novos esperam em **Para rever** até escolher **Marcar como revisto**. As outras vistas são **Privado**, **Escondido** e **Todos os comentários**.
- **Responder.** Uma resposta a um comentário público é mostrada por baixo dele para toda a gente, assinada com o seu nome e um selo de **Administrador**. Uma resposta a um comentário privado é enviada por e-mail ao seu autor, e mais ninguém a vê. Responder marca também o comentário como revisto.
- **Esconder.** **Esconder de Novidades** retira um comentário público da página para todos, exceto o seu autor. **Mostrar novamente** repõe-no. Esconder um comentário marca-o também como revisto. Um comentário privado não pode ser escondido, pois mais ninguém o vê.
- **Ler os votos.** **Votos** lista as alterações publicadas nos últimos 30 dias com quantas pessoas gostam ou não gostam de cada uma.

## Facturação

**Para quê:** verificar que uma instância que vende acesso consegue receber um pagamento através da Stripe. Faz sentido no monicahq.com e em nenhuma instância alojada por si comum.

**Ligada por:** a área é sempre mostrada. Quando `MONICA_SELF_HOSTED` é verdadeira, que é o que o ficheiro de ambiente de exemplo define, o ecrã diz apenas **Esta instância não aceita pagamentos, por isso não há nada para mostrar sobre a Stripe.** Esse valor é definido no ambiente e é só de leitura em **Definições da instância**. Sem a variável, o Monica comporta-se como uma instância que vende acesso.

**O que mostra nos outros casos:**

- **O que está à venda.** Cada oferta e o seu valor em cada moeda, lido a partir da Stripe. A instância volta a ler este catálogo uma vez por hora. **Ler o catálogo novamente** lê-o de imediato, para que um preço alterado na Stripe chegue a todos os ecrãs de preços sem esperar.
- **Confirmações da Stripe.** Se a Stripe tem um endpoint ativo para esta instância, que confirmações não envia e quantas chegaram nos últimos 7 e 30 dias.
- **O que a faturação rende.** Quantas contas têm acesso completo e através de quê, o estado das subscrições, dos reembolsos e das disputas dos últimos 30 dias, e os pagamentos por mês.

**Verificar novamente** executa toda a verificação mais uma vez.

## Passos seguintes

- @doc(admin.moderation)
- @doc(admin.configuration)
- @doc(hosting.configuration)
