---
id: concepts.privacy
title: O que o Monica guarda e quem o pode ver
description: Veja o que o Monica armazena sobre si e os seus contactos, o que os administradores podem e não podem ver e o que sai da sua conta.
slug: privacidade
section: a-sua-conta-e-a-seguranca
last_updated: 2026-11-27
---

# O que o Monica guarda e quem o pode ver

O que é armazenado sobre si e sobre as pessoas que regista, e quem lhe pode aceder.

## A sua conta é só sua

Uma conta tem uma só pessoa. Mais ninguém inicia sessão nela e ninguém se junta aos seus cofres. As pessoas sobre quem escreve nunca são avisadas e não têm acesso ao que escreveu. @doc(concepts.model) explica a ideia.

## O que o administrador do seu Monica vê

Cada instância do Monica, monicahq.com incluído, tem administradores que cuidam dela: das contas, do armazenamento e das definições. Os ecrãs deles mostram o que é uma conta, nunca o que está dentro dos seus cofres:

- **Veem:** o seu nome e o seu endereço de e-mail, quando a conta foi criada e quando teve a última sessão iniciada, como inicia sessão e se a autenticação em dois passos está ativa, quantos cofres e contactos tem e quanto armazenamento usa.
- **Nunca veem através dos seus ecrãs:** os seus contactos, o que escreveu sobre eles, os seus lembretes ou os seus ficheiros.

Um assistente ligado à sua conta também pode enviar aos administradores um relatório sobre uma ferramenta que não funcionou. Pede-se-lhe que deixe de fora os detalhes dos seus cofres, mas o que escreve depende do assistente. Consulte @doc(security.assistants).

O que um administrador faz a uma conta, como desativá-la, fica registado em seu nome. Um administrador também pode eliminar uma conta e tudo o que há nela, normalmente porque o titular o pediu ao suporte. O registo disso guarda o número da conta e nada mais sobre si.

## O que sai da sua conta, e só quando escolhe

- **Um link de partilha** mostra um contacto, com o que escolheu, a quem o tiver. @doc(sharing.what-a-link-shows) lista exatamente o quê.
- **Um ficheiro vCard** contém um contacto, incluindo os campos marcados como sensíveis. Consulte @doc(export.vcard).
- **Uma chave API ou um assistente ligado** age em seu nome, com o seu acesso. Consulte @doc(integrations.overview).

## Campos marcados como sensíveis

Um campo marcado como sensível num modelo fica oculto no ecrã até o revelar. Fica de fora dos links de partilha, a menos que o inclua, fora da agenda do seu telemóvel, a menos que a chave o permita, e fora das colunas da lista de pessoas. Não é um cadeado: qualquer pessoa com sessão iniciada na sua conta o pode revelar.

## Como os segredos são guardados

- **A sua palavra-passe** é guardada baralhada, para não poder ser lida de volta, nem mesmo por um administrador.
- **O seu emparelhamento de dois passos e os códigos de recuperação** são guardados cifrados.
- **Os links de início de sessão, os links de partilha e as chaves API** são guardados baralhados. É por isso que o Monica mostra cada chave e cada link de partilha uma só vez.

## O que o Monica regista sobre si

Os seus @doc(account.logs, "registos") guardam todas as ações na sua conta, com a hora e o endereço de internet, e uma cópia de cada e-mail que lhe foi enviado, sem os links. Pode lê-los a qualquer momento. São eliminados com a sua conta.

## Quem é responsável

Em monicahq.com, somos nós que gerimos o serviço, e aplicam-se os nossos [termos](https://monicahq.com/terms) e a nossa [política de privacidade](https://monicahq.com/privacy). Numa instância gerida por alguém no seu próprio servidor, essa pessoa detém os seus dados e decide como são guardados e copiados.
