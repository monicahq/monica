---
id: concepts.privacy
title: O que o Monica guarda e quem pode ver
description: Veja o que o Monica armazena sobre você e seus contatos, o que os administradores podem e não podem ver e o que sai da sua conta.
slug: privacidade
section: sua-conta-e-seguranca
last_updated: 2026-11-27
---

# O que o Monica guarda e quem pode ver

O que fica armazenado sobre você e sobre as pessoas que você registra, e quem pode acessar.

## Sua conta é só sua

Uma conta pertence a uma pessoa. Ninguém mais entra nela, e ninguém participa dos seus cofres. As pessoas sobre as quais você escreve nunca são avisadas e não têm acesso ao que você escreveu. @doc(concepts.model) explica a ideia.

## O que o administrador do seu Monica vê

Toda instância do Monica, inclusive o monicahq.com, tem administradores que cuidam dela: suas contas, seu armazenamento e seus ajustes. As telas deles mostram o que uma conta é, nunca o que há dentro dos cofres dela:

- **Eles veem:** seu nome e seu endereço de e-mail, quando a conta foi criada e quando teve a última entrada, como você entra e se a autenticação em dois passos está ativada, quantos cofres e contatos você tem e quanto armazenamento usa.
- **Eles nunca veem pelas telas deles:** seus contatos, o que você escreveu sobre eles, seus lembretes ou seus arquivos.

Um assistente conectado à sua conta também pode enviar aos administradores um relatório sobre uma ferramenta que não funcionou. Pede-se a ele que deixe de fora os detalhes dos seus cofres, mas o que ele escreve fica a critério do assistente. Veja @doc(security.assistants).

O que um administrador faz em uma conta, como desativá-la, fica registrado com o nome dele. Um administrador também pode excluir uma conta e tudo o que há nela, em geral porque o titular pediu isso ao suporte. O registro disso guarda o número da conta e nada mais sobre você.

## O que sai da sua conta, e só quando você escolhe

- **Um link de compartilhamento** mostra um contato, com o que você escolheu, a quem o tiver. @doc(sharing.what-a-link-shows) lista exatamente o quê.
- **Um arquivo vCard** contém um contato, inclusive os campos marcados como sensíveis. Veja @doc(export.vcard).
- **Uma chave de API ou um assistente conectado** age em seu nome, com o seu acesso. Veja @doc(integrations.overview).

## Campos marcados como sensíveis

Um campo marcado como sensível em um modelo fica oculto na tela até você revelá-lo. Ele fica de fora dos links de compartilhamento, a menos que você o inclua, fora da agenda do seu celular, a menos que a chave permita, e fora das colunas da lista de pessoas. Não é um cadeado: qualquer pessoa conectada à sua conta pode revelá-lo.

## Como os segredos são guardados

- **Sua senha** é armazenada embaralhada, de modo que não pode ser lida de volta, nem por um administrador.
- **Seu pareamento de dois passos e seus códigos de recuperação** são armazenados criptografados.
- **Links de entrada, links de compartilhamento e chaves de API** são armazenados embaralhados. Por isso o Monica mostra cada chave e cada link de compartilhamento uma só vez.

## O que o Monica registra sobre você

Seus @doc(account.logs, "registros") guardam cada ação na sua conta, com a hora e o endereço de internet, e uma cópia de cada e-mail enviado a você, sem os links. Você pode lê-los a qualquer momento. Eles são excluídos junto com a sua conta.

## Quem é responsável

No monicahq.com, nós operamos o serviço, e valem os nossos [termos](https://monicahq.com/terms) e a nossa [política de privacidade](https://monicahq.com/privacy). Em uma instância que alguém roda no próprio servidor, essa pessoa guarda seus dados e decide como são mantidos e copiados.
