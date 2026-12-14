---
id: hosting.introduction
title: Gerir a sua própria instância
description: Saiba de que é feita uma instância do Monica, o que muda quando gere a sua e que página ler para cada tarefa.
slug: gerir-a-sua-propria-instancia
section: gerir-a-sua-propria-instancia
last_updated: 2026-12-06
---

# Gerir a sua própria instância

O Monica é de código aberto e pode fazer funcionar uma cópia dele num servidor seu. Essa cópia chama-se instância. Estas páginas destinam-se a quem gere uma.

*Para operadores de uma instância autoalojada.*

## O mesmo produto, sem os limites

Uma instância que gere é o mesmo Monica que o monicahq.com. Nenhuma funcionalidade é reservada à versão alojada, e todo este guia se aplica às pessoas que utilizam a sua instância.

O que muda são os limites. Depois de uma instância ser declarada como autoalojada, uma conta nela não tem limite de cofres, contactos ou armazenamento, nada é posto à venda e os assistentes de IA não são abrandados. @doc(reference.limits) lista todos os números e diz quais pode alterar.

:::note
Uma instância só é autoalojada depois de o indicar, definindo `MONICA_SELF_HOSTED` como `true`. Sem isso, os limites do plano gratuito do monicahq.com aplicam-se a todas as contas. Consulte @doc(hosting.configuration).
:::

## Dois papéis

Estas páginas dirigem-se a duas pessoas, que muitas vezes são a mesma.

- **O operador** gere o servidor: instala o Monica, define o seu ambiente, mantém-no a funcionar e com cópias de segurança.
- **O administrador** tem uma conta na instância e possui acesso de administrador. Trabalha no espaço de administração, dentro do Monica, e nunca precisa de uma shell.

Cada página indica, logo abaixo do primeiro parágrafo, a qual dos dois se destina.

## De que é feita uma instância

- **A aplicação web.** O próprio Monica, escrito em PHP, que responde no navegador, à API e aos telemóveis que se sincronizam com ele.
- **Uma base de dados.** SQLite, MySQL, MariaDB ou PostgreSQL. Guarda tudo o que as pessoas registam.
- **Um processador de filas.** Um processo que faz trabalho em segundo plano, como enviar um e-mail, para que ninguém espere por ele num ecrã.
- **Um agendador.** Um processo que inicia tarefas a horas definidas. Entrega as notificações devidas de cinco em cinco minutos e faz a limpeza todas as noites.
- **E-mail de saída.** O Monica envia por e-mail links de início de sessão, avisos de segurança e lembretes. Enquanto não configurar um serviço de e-mail, escreve todos os e-mails no seu registo e não envia nenhum.
- **Armazenamento de ficheiros.** Os ficheiros e as fotografias que as pessoas anexam, por predefinição no disco do servidor, ou num bucket compatível com S3.
- **Um motor de pesquisa.** Opcional. Sem ele, o Monica pesquisa na sua própria base de dados.

## A licença

O Monica é publicado sob a GNU Affero General Public License, versão 3 ou posterior (`AGPL-3.0-or-later`). Pode executá-lo, estudá-lo e alterá-lo. Se permitir que outras pessoas utilizem uma versão que alterou, a licença pede-lhe que lhes ofereça o código-fonte das suas alterações. O texto completo está no ficheiro `LICENSE.md` do repositório.

## Configurar a sua instância

1. @doc(hosting.configuration). Todas as definições que dá ao Monica através do seu ambiente.
2. @doc(hosting.install). Instale uma instância com Docker Compose ou a partir do código-fonte.

## Administrar a sua instância

3. @doc(admin.first-administrator). Ninguém é administrador até que indique um.
4. @doc(admin.overview). O que um administrador pode fazer e o que nunca pode.
5. @doc(admin.configuration). Altere uma definição sem tocar no servidor.
6. @doc(admin.accounts). Armazenamento, acesso, desativação e eliminação.
7. @doc(admin.moderation). Reveja o que as pessoas submetem ao mercado.
8. @doc(admin.flags). Decida quem vê uma capacidade que ainda está a ser construída.
9. @doc(admin.other-areas). Pedidos de apoio, relatórios de agentes, opiniões sobre o registo de alterações e faturação.

:::note
Esta secção ainda está a ser escrita. Ainda não aborda o e-mail, o armazenamento de ficheiros, as opções de início de sessão, a pesquisa, as cópias de segurança, as atualizações e a monitorização.
:::
