---
id: admin.first-administrator
title: Torne-se o administrador
description: Designe o primeiro administrador da sua instância pela linha de comando e depois conceda e retire o acesso de administrador pelo espaço de administração.
slug: torne-se-o-administrador
section: execute-sua-propria-instancia
last_updated: 2026-12-05
---

# Torne-se o administrador

Uma instância nova não tem administrador. Esta página mostra como designar o primeiro pela linha de comando e como dar o mesmo acesso a outra pessoa, ou retirá-lo, depois.

*Para quem opera uma instância própria.*

## Por que você precisa de um comando

Ninguém se torna administrador ao criar uma conta, nem mesmo a primeira pessoa a criar uma. Enquanto você não executar o comando abaixo, o @doc(admin.overview, "espaço de administração") responde “não encontrado” a todos.

O comando só funciona em uma conta que já existe, então você cria a sua primeiro, do mesmo modo que qualquer outra pessoa.

:::note
A única exceção é a conta de exemplo. Popular o banco de dados em uma instância que não está em produção cria Monica Geller e a torna administradora.
:::

## Designe o primeiro administrador

::::steps
:::step title="Crie a sua conta"
Abra a sua instância em um navegador e crie uma conta. @doc(start.create-account) acompanha você nesse processo.
:::

:::step title="Execute o comando"
No servidor, a partir da pasta em que o Monica está instalado, execute o comando com o endereço com o qual você criou a conta:

```
php artisan monica:make-administrator --email=monica.geller@centralperk.example
```

`--email` é a única opção. Letras maiúsculas no endereço não importam.
:::

:::step title="Abra o espaço de administração"
Recarregue o Monica no navegador. Um botão **Espaço de administração** agora aparece na barra superior, ao lado de **Configurações da conta**. Escolha-o.
:::
::::

Quando funciona, o comando responde com o seu nome:

```
Monica Geller now administers this instance.
```

Ele recusa em dois casos e não altera nada em nenhum deles:

| O comando responde | O que significa |
| --- | --- |
| `Nobody on this instance uses the address rachel.green@fortunata.example.` | Nenhuma conta tem esse endereço. Confira a grafia ou crie a conta primeiro. |
| `Monica Geller already administers this instance.` | Essa pessoa já é administradora. |

## Dê acesso de administrador a outra pessoa

Depois que você entrou, não precisa mais da linha de comando. A pessoa já precisa ter uma conta na sua instância, pois ninguém é convidado de fora para o espaço de administração.

::::steps
:::step title="Abra a lista de administradores"
No espaço de administração, escolha **Administradores**.
:::

:::step title="Inicie a concessão"
Em **Adicionar um administrador**, escolha **Conceder acesso de administrador**.
:::

:::step title="Indique a pessoa"
Digite o endereço da conta dela em **O endereço** e depois escolha **Conceder**.
:::
::::

A pessoa vê o botão **Espaço de administração** a partir da página seguinte. A lista mostra quem concedeu o acesso e quando. Para o primeiro administrador, ela diz “designado pelo console”.

Antes de conceder, saiba o que você está dando. Um administrador pode consultar qualquer conta, desativá-la ou excluí-la e alterar o funcionamento de toda a instância. Ele não pode ver o que há dentro de um cofre. @doc(admin.overview) descreve os limites.

Se o endereço não pertence a ninguém, o formulário responde “Ninguém nesta instância usa esse endereço.”

## Retire o acesso de administrador

:::warning
Retirar o acesso vale de imediato. A pessoa perde todas as telas do espaço de administração, inclusive uma que já tenha aberta.
:::

Na tela **Administradores**, escolha **Retirar** ao lado da pessoa e depois **Retirar**. A conta dela e tudo o que há nela continuam como estavam. Você pode conceder o acesso de novo mais tarde.

Duas regras impedem que uma instância fique sem seu último administrador:

- Você não pode retirar o seu próprio acesso. A sua linha diz **É você** e não tem botão. Outro administrador precisa fazê-lo.
- Enquanto só houver um administrador na lista, ninguém mostra um botão **Retirar**, e a tela diz: “Existe apenas um administrador nesta instância, então o acesso não pode ser retirado de ninguém. Conceda a uma segunda pessoa primeiro.”

Se você um dia perder o acesso à única conta de administrador, execute o comando de novo para outra conta.

## Quando um administrador é desativado

Um administrador cuja conta foi desativada (veja @doc(admin.accounts)) não consegue entrar, então não alcança o espaço de administração. Ele continua na lista **Administradores**, marcado como **Não consegue entrar**. O acesso dele é mantido, não retirado: volta a funcionar assim que a conta for reativada.

Você também não pode desativar a sua própria conta, pelo mesmo motivo.

A seguir, leia @doc(admin.overview) para ver o que cada área faz e depois revise @doc(admin.configuration, "as configurações da instância").
