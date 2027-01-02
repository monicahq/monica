---
id: vaults.delete
title: Excluir um cofre
description: Saiba o que a exclusão de um cofre remove junto com ele, o que conferir antes e os passos para excluí-lo definitivamente.
slug: excluir-um-cofre
section: cofres
last_updated: 2027-01-01
---

# Excluir um cofre

Remova um cofre de que você não precisa mais, com tudo o que há nele.

:::warning
Excluir um cofre exclui todos os contatos e todos os perfis dele, com tudo o que foi escrito sobre eles. Nada no Monica restaura um cofre, então isso não pode ser desfeito.
:::

## O que vai junto com o cofre

- **Todos os contatos dele**, com as seções, relações, atividades e lembretes. Os lembretes deles param.
- **Todos os perfis dele**, como seus animais de estimação.
- **Todos os links de compartilhamento para os contatos dele.** Quem tiver um desses links não consegue mais abri-lo.

Seus outros cofres não são afetados, nem seus modelos, seus tipos de relação e de atividade ou as configurações da sua conta.

## Antes de excluir

Se você quiser guardar alguém, pode salvá-lo antes. Na página da pessoa, abra o menu ao lado de **Editar contato** e escolha **Exportar como vCard**. Isso salva um contato por vez como um arquivo que seu telefone ou sua agenda conseguem ler.

## Exclua o cofre

::::steps
:::step title="Abra as configurações do cofre"
Na barra lateral do cofre, escolha **Definições do cofre**.
:::

:::step title="Inicie a exclusão"
Em **Excluir este cofre**, escolha **Excluir este cofre**.

::screenshot{label="O painel Excluir este cofre, dizendo que tudo o que está arquivado no cofre é excluído com ele e que nada restaura um cofre" src="1-vaults.settings.index.webp"}
:::

:::step title="Leia a confirmação"
O Monica pergunta **Excluir “Trabalho”?**, com o nome do seu cofre, e diz quantos contatos são excluídos com ele.
:::

:::step title="Confirme"
Escolha **Excluir o cofre**. Para desistir, escolha **Manter**.
:::
::::

O Monica diz **O cofre está excluído** e leva você ao seu cofre padrão, ou de volta a **Os seus cofres** se você ativou a lista de cofres.

## Se era o seu cofre padrão

Quando o cofre que você exclui é o padrão, outro dos seus cofres passa a ser o padrão, e os novos registros vão para ele. A confirmação avisa isso antes de você escolher.

## Se o botão está esmaecido

Enquanto a lista de cofres está desativada, como acontece em uma conta nova, seu cofre padrão não pode ser excluído, porque é para onde o Monica leva você quando você entra. **Excluir este cofre** fica esmaecido e diz isso. Ative **Mostrar a lista de cofres** em **Preferências** e depois exclua o cofre. @doc(account.preferences) explica a configuração.

## Se era o seu único cofre

Com a lista de cofres ativada, você pode excluir seu último cofre. A confirmação avisa que sua conta ficará então sem nada. **Os seus cofres** diz **Ainda não há cofres**, e **Criar o primeiro** começa um novo cofre, que passa a ser o padrão.

## Próximos passos

- @doc(vaults.create, "Criar um cofre") para recomeçar.
- Leia @doc(concepts.model) para ver como os cofres se encaixam no resto do Monica.
