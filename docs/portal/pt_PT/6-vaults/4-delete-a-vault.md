---
id: vaults.delete
title: Eliminar um cofre
description: Perceba o que eliminar um cofre remove com ele, o que verificar primeiro e os passos para o eliminar definitivamente.
slug: eliminar-um-cofre
section: cofres
last_updated: 2027-01-01
---

# Eliminar um cofre

Remova um cofre de que já não precisa, com tudo o que tem dentro.

:::warning
Eliminar um cofre elimina todos os contactos e todos os perfis que nele estão, com tudo o que foi escrito sobre eles. Nada no Monica restaura um cofre, por isso isto não pode ser anulado.
:::

## O que vai com o cofre

- **Todos os contactos que nele estão**, com as suas secções, relações, atividades e lembretes. Os lembretes deles param.
- **Todos os perfis que nele estão**, como os seus animais.
- **Todas as ligações de partilha para os seus contactos.** Quem tiver uma dessas ligações já não a consegue abrir.

Os seus outros cofres não são afetados, nem os seus modelos, os seus tipos de relação e de atividade, nem as definições da sua conta.

## Antes de o eliminar

Se quiser guardar alguém, pode guardá-lo primeiro. Na página da pessoa, abra o menu junto a **Editar contacto** e escolha **Exportar como vCard**. Isto guarda um contacto de cada vez como um ficheiro que o seu telemóvel ou agenda de contactos sabe ler.

## Eliminar o cofre

::::steps
:::step title="Abrir as definições do cofre"
Na barra lateral do cofre, escolha **Definições do cofre**.
:::

:::step title="Iniciar a eliminação"
Em **Eliminar este cofre**, escolha **Eliminar este cofre**.

::screenshot{label="O painel Eliminar este cofre, a dizer que tudo o que está arquivado no cofre é eliminado com ele e que nada restaura um cofre" src="1-vaults.settings.index.webp"}
:::

:::step title="Ler a confirmação"
O Monica pergunta **Eliminar «Trabalho»?**, com o nome do seu cofre, e diz quantos contactos são eliminados com ele.
:::

:::step title="Confirmar"
Escolha **Eliminar o cofre**. Para desistir, escolha **Manter**.
:::
::::

O Monica diz **O cofre está eliminado** e leva-o ao seu cofre predefinido, ou de volta a **Os seus cofres** se ligou a lista de cofres.

## Se era o seu cofre predefinido

Quando o cofre que elimina é o predefinido, outro dos seus cofres passa a ser o predefinido, e os novos registos vão para lá. A confirmação di-lo antes de escolher.

## Se o botão estiver a cinzento

Enquanto a lista de cofres estiver desligada, como acontece numa conta nova, o seu cofre predefinido não pode ser eliminado, porque é para onde o Monica o leva quando inicia sessão. **Eliminar este cofre** está a cinzento e di-lo. Ligue **Mostrar a lista de cofres** em **Preferências** e depois elimine o cofre. @doc(account.preferences) explica a definição.

## Se era o seu único cofre

Depois de ligada a lista de cofres, pode eliminar o seu último cofre. A confirmação avisa que a sua conta ficará então sem nada. **Os seus cofres** diz **Ainda não há cofres**, e **Criar o primeiro** começa um novo cofre, que passa a ser o predefinido.

## Passos seguintes

- @doc(vaults.create, "Criar um cofre") para recomeçar.
- Leia @doc(concepts.model) para saber como os cofres se encaixam no resto do Monica.
