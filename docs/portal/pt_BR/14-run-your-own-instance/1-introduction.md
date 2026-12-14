---
id: hosting.introduction
title: Execute sua própria instância
description: Saiba do que uma instância do Monica é feita, o que muda quando você executa a sua e qual página ler para cada tarefa.
slug: execute-sua-propria-instancia
section: execute-sua-propria-instancia
last_updated: 2026-12-06
---

# Execute sua própria instância

O Monica é de código aberto, e você pode executar uma cópia dele em um servidor seu. Essa cópia se chama instância. Estas páginas são para quem executa uma.

*Para operadores de uma instância auto-hospedada.*

## O mesmo produto, sem os limites

Uma instância que você executa é o mesmo Monica do monicahq.com. Nenhum recurso é reservado à versão hospedada, e todo este guia vale para as pessoas que usam a sua instância.

O que muda são os limites. Depois que uma instância é declarada como auto-hospedada, uma conta nela não tem limite de cofres, contatos nem armazenamento, nada é oferecido à venda e os assistentes de IA não são desacelerados. @doc(reference.limits) lista todos os números e diz quais deles você pode alterar.

:::note
Uma instância não é auto-hospedada até que você diga que é, definindo `MONICA_SELF_HOSTED` como `true`. Sem isso, os limites do plano gratuito do monicahq.com valem para todas as contas. Veja @doc(hosting.configuration).
:::

## Dois papéis

Estas páginas falam com duas pessoas, que muitas vezes são a mesma.

- **O operador** executa o servidor: instala o Monica, define o ambiente dele, mantém-no funcionando e com cópias de segurança.
- **O administrador** tem uma conta na instância e detém o acesso de administrador. Ele trabalha na área de administração, dentro do Monica, e nunca precisa de um terminal.

Toda página diz, abaixo do primeiro parágrafo, para qual dos dois ela foi escrita.

## Do que uma instância é feita

- **O aplicativo web.** O próprio Monica, escrito em PHP, que responde no navegador, na API e nos celulares que sincronizam com ele.
- **Um banco de dados.** SQLite, MySQL, MariaDB ou PostgreSQL. Ele guarda tudo o que as pessoas registram.
- **Um worker de fila.** Um processo que faz trabalho em segundo plano, como enviar um e-mail, para que ninguém espere por isso em uma tela.
- **Um agendador.** Um processo que inicia tarefas em horários definidos. Ele entrega as notificações devidas a cada cinco minutos e faz a limpeza toda noite.
- **E-mail de saída.** O Monica envia por e-mail links de acesso, avisos de segurança e lembretes. Enquanto você não configurar um serviço de e-mail, ele grava todo e-mail no seu log e não envia nada.
- **Armazenamento de arquivos.** Os arquivos e as fotos que as pessoas anexam, por padrão no disco do servidor, ou em um bucket compatível com S3.
- **Um mecanismo de pesquisa.** Opcional. Sem ele, o Monica pesquisa no próprio banco de dados.

## A licença

O Monica é publicado sob a GNU Affero General Public License, versão 3 ou posterior (`AGPL-3.0-or-later`). Você pode executá-lo, estudá-lo e alterá-lo. Se você deixa outras pessoas usarem uma versão que você alterou, a licença pede que você ofereça a elas o código-fonte das suas alterações. O texto completo está no arquivo `LICENSE.md` do repositório.

## Configure sua instância

1. @doc(hosting.configuration). Todas as configurações que você dá ao Monica pelo ambiente dele.
2. @doc(hosting.install). Instale uma instância com Docker Compose ou a partir do código-fonte.

## Administre sua instância

3. @doc(admin.first-administrator). Ninguém é administrador até que você nomeie alguém.
4. @doc(admin.overview). O que um administrador pode fazer e o que ele nunca pode.
5. @doc(admin.configuration). Altere uma configuração sem tocar no servidor.
6. @doc(admin.accounts). Armazenamento, acesso, desativação e exclusão.
7. @doc(admin.moderation). Revise o que as pessoas enviam ao mercado.
8. @doc(admin.flags). Decida quem vê um recurso que ainda está sendo construído.
9. @doc(admin.other-areas). Pedidos de suporte, relatórios de agentes, comentários sobre o histórico de novidades e cobrança.

:::note
Esta seção ainda está sendo escrita. Ela ainda não cobre e-mail, armazenamento de arquivos, opções de acesso, pesquisa, cópias de segurança, atualizações e monitoramento.
:::
