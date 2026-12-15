---
id: import.monica-classic
title: Migre do Monica Classic
description: Exporte seus dados do Monica Classic em um arquivo JSON, leia-o no Monica, escolha o cofre para onde ele vai e confira o que foi importado.
slug: migre-do-monica-classic
section: comece-aqui
last_updated: 2026-12-11
---

# Migre do Monica Classic

Traga para esta versão as pessoas que você registrou no Monica Classic, a versão anterior do Monica.

O Monica Classic também se chama Monica 4, e esse é o nome que as telas de importação usam. A migração tem dois passos: você exporta seus dados do Monica Classic em um único arquivo e depois importa esse arquivo aqui. Nada é escrito no Monica até você ver o que o arquivo contém e escolher para onde ele vai, então você pode ler o arquivo primeiro e decidir depois.

## Antes de começar

- **Uma conta do Monica.** Se você ainda não tem uma, siga primeiro @doc(start.create-account).
- **Acesso à sua conta do Monica Classic.** Você precisa entrar nela mais uma vez, para pedir a exportação.
- **Um cofre para os dados, ou espaço para um novo.** A importação grava tudo em um único @doc(concepts.model, "cofre"), seja um que você já tem, seja um novo que ela cria. O plano gratuito limita quantos contatos e cofres uma conta guarda, como @doc(reference.limits) lista. Se o arquivo tiver mais contatos do que o plano permite, ou se um novo cofre ultrapassar o limite, o Monica se recusa a começar e diz qual limite está no caminho.

## Exporte seus dados do Monica Classic

O Monica Classic oferece duas exportações. Escolha **Exportar para JSON**. A exportação em SQL é pensada para quem roda o Monica Classic no próprio servidor, e o Monica não consegue lê-la.

::::steps
:::step title="Abra a tela de exportação"
Entre no Monica Classic, abra **Configurações** e escolha **Exportar dados**.
:::

:::step title="Peça a exportação em JSON"
Em **Exportar para JSON**, escolha **Exportar para JSON**. O Monica Classic diz **Sua exportação foi enviada**, e a exportação aparece em **Últimas exportações** como **Enviada**.

::screenshot{label="A tela Exportar dados do Monica Classic, com os botões Exportar para SQL e Exportar para JSON, e uma exportação em JSON listada como Enviada em Últimas exportações" src="1-classic.settings.export.webp"}
:::

:::step title="Espere o e-mail"
Preparar o arquivo leva alguns minutos. O Monica Classic envia um e-mail quando ele estiver pronto.

::screenshot{label="O e-mail do Monica Classic informando que a exportação dos dados está pronta para baixar, com um botão Baixar exportação" src="2-classic.email--export-ready.webp"}
:::

:::step title="Baixe o arquivo"
Escolha **Baixar exportação** no e-mail, ou **Baixar** ao lado da exportação na tela **Exportar dados**. Você recebe um arquivo terminado em `.json`. Guarde-o em um lugar onde você o encontre.
:::
::::

:::warning
O arquivo não é criptografado. Ele contém tudo o que há na sua conta do Monica Classic, então qualquer pessoa que o obtenha pode ler tudo. Exclua-o quando a importação terminar.
:::

## Leia o arquivo no Monica

O Monica lê primeiro o arquivo inteiro e diz a você o que ele contém. Este passo não grava nada.

::::steps
:::step title="Abra Importar"
No Monica, abra suas configurações e escolha **Importar**.
:::

:::step title="Escolha o arquivo"
Escolha o arquivo `.json` que você baixou em **O arquivo a importar** e depois **Ler este arquivo**. O Monica pede antes a sua senha ou a sua chave de acesso, porque o arquivo contém uma conta inteira. O arquivo pode ter até 512 MB.
:::

:::step title="Confira o que o arquivo contém"
A tela **Importar do Monica 4** se abre. Em **O que o arquivo contém**, o Monica conta cada tipo de coisa do arquivo: contatos, lembretes, notas, atividades, relações e assim por diante. Quando algo não vai passar, a contagem diz isso ao lado.

::screenshot{label="A tela Importar do Monica 4, informando que o arquivo foi lido, com O que o arquivo contém listando a quantidade de contatos, lembretes, chamadas, atividades, endereços, notas e outros tipos" src="3-settings.accountImports.show--file-read.webp"}
:::
::::

Se o Monica não conseguir ler o arquivo, ele diz por quê, e nada é gravado. O motivo mais comum é um arquivo que não é uma exportação JSON do Monica Classic, como a exportação em SQL. Exporte de novo em JSON e envie o novo arquivo.

## Por que algumas coisas não vão passar

Em **Por que algumas coisas não vão passar**, o Monica dá o motivo e o número de coisas que cada motivo cobre. Os dois que você mais vai ver são estes:

- **A mesma relação, vista do outro lado, passou uma vez só.** O Monica Classic registrava cada relação duas vezes, uma de cada pessoa. Ross é pai de Emma, e Emma é filha de Ross: o Monica registra isso uma vez só, e aparece nas duas páginas.
- **Nada deste tipo é guardado em um cofre.** Algumas coisas pertenciam à conta do Monica Classic, e não às pessoas dentro dela, como seus outros usuários, seu histórico de alterações e suas regras de lembrete. O Monica não tem lugar para elas em um cofre.

Leia esta lista antes de começar. Se algo que importa para você estiver nela, você ainda pode guardar o arquivo e decidir mais tarde.

## Escolha para onde vai

::::steps
:::step title="Escolha um cofre"
Em **Para onde o arquivo vai**, em **Cofre**, mantenha **Um novo cofre** para colocar tudo em um cofre só dele e dê um nome a ele em **Nome do novo cofre**. Ou escolha um cofre que você já tem para adicionar as pessoas a ele.

::screenshot{label="O painel Para onde o arquivo vai, com Um novo cofre escolhido, o nome Monica 4 para o novo cofre, Nenhum deles sou eu escolhido em Qual destes contatos é você, o armazenamento restante e o botão Iniciar a importação" src="4-settings.accountImports.show--where-it-goes.webp"}
:::

:::step title="Diga qual contato é você"
Em **Qual destes contatos é você**, escolha o contato que representa você no Monica Classic, se houver um. Esse contato se junta a você no cofre, e nada do que você já registrou sobre si mesmo é sobrescrito. Caso contrário, escolha **Nenhum deles sou eu**.
:::

:::step title="Inicie a importação"
Escolha **Iniciar a importação**. O Monica mostra o andamento e grava o arquivo no cofre. Você pode sair da tela: o Monica envia um e-mail quando terminar.
:::
::::

Quando o seu plano permitir mais um cofre, um novo é a escolha mais segura na primeira vez. Tudo o que vem do Monica Classic fica junto e, se o resultado não for o que você queria, você pode excluir esse cofre sem tocar em mais nada, como @doc(vaults.delete) explica.

Se você não quiser continuar, escolha **Descartar esta importação** na parte de baixo da tela. O arquivo enviado é excluído, e nada foi gravado em nenhum cofre. Um arquivo que você nem inicia nem descarta é descartado depois de sete dias.

:::note
Se você importar o mesmo arquivo duas vezes, o Monica avisa que ele já foi importado antes. Importá-lo de novo adiciona uma segunda cópia de tudo o que ele contém.
:::

## Confira o que foi importado

Quando a importação termina, a tela diz **A importação terminou** e mostra **O que passou**, tipo por tipo, com o que foi importado e o que ficou de fora.

::screenshot{label="A tela Importar do Monica 4 concluída, com a tabela O que passou listando, para cada tipo, quantos foram importados e quantos ficaram de fora" src="5-settings.accountImports.show--finished.webp"}

Em **Deixado de fora, e por quê**, o Monica lista as coisas que não passaram, cada uma com o seu motivo. Por exemplo, um lembrete de uma data única que já passou fica de fora, e o mesmo acontece com fotos e documentos quando este Monica não guarda arquivos.

Escolha **Abrir o cofre** para ver suas pessoas. Você pode encontrar a importação de novo a qualquer momento em **Importações anteriores**, na tela **Importar**.

Se você interromper uma importação enquanto ela roda, com **Parar a importação**, o Monica remove tudo o que já tinha gravado, e sua conta fica como estava antes de ela começar.

## O que fazer em seguida

- Percorra suas pessoas no cofre, como @doc(contacts.list) mostra.
- Se a mesma pessoa já estava no Monica, @doc(duplicates.review) a encontra para você.
- Leia @doc(concepts.model) para ver como as pessoas que você trouxe estão organizadas.
