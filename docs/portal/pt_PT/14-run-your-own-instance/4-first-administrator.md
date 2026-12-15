---
id: admin.first-administrator
title: Designar-se administrador
description: Designe o primeiro administrador da sua instância a partir da linha de comandos e conceda e retire depois o acesso de administrador a partir do espaço de administração.
slug: designar-se-administrador
section: gerir-a-sua-propria-instancia
last_updated: 2026-12-05
---

# Designar-se administrador

Uma instância nova não tem administrador. Esta página mostra como designar o primeiro a partir da linha de comandos e como dar o mesmo acesso a outra pessoa, ou retirá-lo, depois disso.

*Para quem gere uma instância alojada por si.*

## Porque precisa de um comando

Ninguém se torna administrador ao registar-se, nem sequer a primeira pessoa a criar uma conta. Até executar o comando abaixo, o @doc(admin.overview, "espaço de administração") responde «não encontrado» a toda a gente.

O comando só funciona numa conta que já existe, por isso crie primeiro a sua, da mesma maneira que qualquer outra pessoa.

:::note
A única exceção é a conta de exemplo. Preencher a base de dados numa instância que não está em produção cria a Monica Geller e torna-a administradora.
:::

## Designar o primeiro administrador

::::steps
:::step title="Criar a sua conta"
Abra a sua instância num navegador e registe-se. @doc(start.create-account) acompanha-o nesse processo.
:::

:::step title="Executar o comando"
No servidor, a partir da pasta onde o Monica está instalado, execute o comando com o endereço com que se registou:

```
php artisan monica:make-administrator --email=monica.geller@centralperk.example
```

`--email` é a única opção. As maiúsculas no endereço não importam.
:::

:::step title="Abrir o espaço de administração"
Volte a carregar o Monica no navegador. Um botão **Espaço de administração** surge agora na barra superior, junto a **Definições da conta**. Escolha-o.
:::
::::

Quando funcionou, o comando responde com o seu nome:

```
Monica Geller now administers this instance.
```

Recusa em dois casos e, em ambos, não altera nada:

| O comando responde | O que significa |
| --- | --- |
| `Nobody on this instance uses the address rachel.green@fortunata.example.` | Nenhuma conta tem esse endereço. Verifique a escrita ou registe-se primeiro. |
| `Monica Geller already administers this instance.` | Essa pessoa já é administradora. |

## Dar acesso de administrador a outra pessoa

Depois de entrar, já não precisa da linha de comandos. A pessoa tem de ter já uma conta na sua instância, pois ninguém é convidado de fora para o espaço de administração.

::::steps
:::step title="Abrir a lista de administradores"
No espaço de administração, escolha **Administradores**.
:::

:::step title="Iniciar a concessão"
Em **Adicionar um administrador**, escolha **Conceder acesso de administrador**.
:::

:::step title="Indicar a pessoa"
Escreva o endereço da conta dela em **O endereço** e escolha **Conceder**.
:::
::::

A pessoa vê o botão **Espaço de administração** a partir da página seguinte. A lista mostra quem concedeu o acesso e quando. Para o primeiro administrador, lê-se «designado a partir da consola».

Antes de conceder, saiba o que está a dar. Um administrador pode procurar qualquer conta, desativá-la ou eliminá-la, e alterar o comportamento de toda a instância. Não pode ver o que está guardado dentro de um cofre. @doc(admin.overview) descreve os limites.

Se o endereço não pertencer a ninguém, o formulário responde «Ninguém nesta instância usa esse endereço.»

## Retirar o acesso de administrador

:::warning
Retirar o acesso tem efeito imediato. A pessoa perde todos os ecrãs do espaço de administração, incluindo um que já tenha aberto.
:::

No ecrã **Administradores**, escolha **Retirar** junto à pessoa e depois **Retirar**. A conta dela e tudo o que contém ficam como estavam. Pode voltar a conceder o acesso mais tarde.

Duas regras impedem que uma instância perca o último administrador:

- Não pode retirar o seu próprio acesso. A sua linha diz **É você** e não tem botão. Outro administrador tem de o fazer.
- Enquanto só houver um administrador na lista, ninguém mostra um botão **Retirar**, e o ecrã diz: «Há um único administrador nesta instância, portanto o acesso não pode ser retirado a ninguém. Conceda-o primeiro a uma segunda pessoa.»

Se alguma vez perder o acesso à única conta de administrador, execute o comando de novo para outra conta.

## Quando um administrador é desativado

Um administrador cuja conta foi desativada (veja @doc(admin.accounts)) não consegue iniciar sessão e, por isso, não chega ao espaço de administração. Permanece na lista **Administradores**, assinalado com **Não pode entrar**. O acesso dele é mantido, não retirado: volta a funcionar assim que a conta for reativada.

Também não pode desativar a sua própria conta, pela mesma razão.

A seguir, leia @doc(admin.overview) para ver o que faz cada área e reveja depois @doc(admin.configuration, "as definições da instância").
