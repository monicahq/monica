---
id: import.monica-classic
title: Passar do Monica Classic
description: Exporte os seus dados do Monica Classic para um ficheiro JSON, leia-o no Monica, escolha o cofre onde vai ficar e verifique o que foi importado.
slug: passar-do-monica-classic
section: comece-aqui
last_updated: 2026-12-11
---

# Passar do Monica Classic

Traga para esta versão as pessoas que registou no Monica Classic, a versão anterior do Monica.

O Monica Classic também se chama Monica 4, e é esse o nome que os ecrãs de importação usam. A passagem faz-se em dois passos: exporta os seus dados do Monica Classic para um único ficheiro e depois importa esse ficheiro aqui. Nada é escrito no Monica até ter visto o que o ficheiro contém e escolhido para onde vai, por isso pode ler o ficheiro primeiro e decidir depois.

## Antes de começar

- **Uma conta Monica.** Se ainda não tem uma, siga primeiro @doc(start.create-account).
- **Acesso à sua conta do Monica Classic.** Precisa de iniciar sessão nela mais uma vez, para pedir a exportação.
- **Um cofre para os dados, ou espaço para um novo.** A importação escreve tudo num único @doc(concepts.model, "cofre"), seja um que já tenha ou um novo que ela cria. O plano gratuito limita quantos contactos e cofres uma conta pode ter, como @doc(reference.limits) indica. Se o ficheiro tiver mais contactos do que o plano permite, ou se um novo cofre ultrapassar o limite, o Monica recusa-se a começar e diz qual é o limite que o impede.

## Exportar os seus dados do Monica Classic

O Monica Classic oferece duas exportações. Escolha **Exportar para JSON**. A exportação SQL destina-se a quem gere o Monica Classic no seu próprio servidor, e o Monica não consegue lê-la.

::::steps
:::step title="Abrir o ecrã de exportação"
Inicie sessão no Monica Classic, abra **Configurações** e escolha **Exportar dados**.
:::

:::step title="Pedir a exportação JSON"
Em **Exportar para JSON**, escolha **Exportar para JSON**. O Monica Classic diz **A sua exportação foi submetida** e a exportação aparece em **Últimas exportações** como **Enviado**.

::screenshot{label="O ecrã Exportar dados do Monica Classic, com os botões Exportar para SQL e Exportar para JSON, e uma exportação JSON listada como Enviado em Últimas exportações" src="1-classic.settings.export.webp"}
:::

:::step title="Esperar pelo e-mail"
A preparação do ficheiro demora alguns minutos. O Monica Classic envia-lhe um e-mail quando estiver pronto.

::screenshot{label="O e-mail do Monica Classic a dizer que a exportação dos dados está pronta para descarregar, com um botão Descarregar a exportação" src="2-classic.email--export-ready.webp"}
:::

:::step title="Descarregar o ficheiro"
Escolha **Descarregar a exportação** no e-mail, ou **Descarregar** ao lado da exportação no ecrã **Exportar dados**. Recebe um ficheiro terminado em `.json`. Guarde-o num sítio onde o encontre.
:::
::::

:::warning
O ficheiro não está encriptado. Contém tudo o que há na sua conta do Monica Classic, por isso quem o obtiver pode lê-lo todo. Elimine-o assim que a importação terminar.
:::

## Ler o ficheiro no Monica

O Monica lê primeiro o ficheiro todo e diz-lhe o que ele contém. Este passo não escreve nada.

::::steps
:::step title="Abrir a Importação"
No Monica, abra as suas definições e escolha **Importar**.
:::

:::step title="Escolher o ficheiro"
Escolha o ficheiro `.json` que descarregou em **O ficheiro a importar** e depois escolha **Ler este ficheiro**. O Monica pede primeiro a sua palavra-passe ou a sua chave de acesso, porque o ficheiro contém uma conta inteira. O ficheiro pode ter até 512 MB.
:::

:::step title="Verificar o que o ficheiro contém"
Abre-se o ecrã **Importar do Monica 4**. Em **O que o ficheiro contém**, o Monica conta cada tipo de elemento do ficheiro: contactos, lembretes, notas, atividades, relações e assim por diante. Quando algo não vai ser importado, a contagem di-lo ao lado.

::screenshot{label="O ecrã Importar do Monica 4, a indicar que o ficheiro foi lido, com O que o ficheiro contém a listar a contagem de contactos, lembretes, chamadas, atividades, moradas, notas e outros tipos" src="3-settings.accountImports.show--file-read.webp"}
:::
::::

Se o Monica não conseguir ler o ficheiro, diz porquê, e nada é escrito. O motivo mais comum é um ficheiro que não é uma exportação JSON do Monica Classic, como a exportação SQL. Exporte de novo em JSON e carregue o novo ficheiro.

## Porque é que alguns elementos não serão importados

Em **Porque é que alguns elementos não serão importados**, o Monica indica o motivo e o número de elementos que cada motivo abrange. Os dois que verá com mais frequência são estes:

- **A mesma relação, vista do outro lado, foi importada uma vez.** O Monica Classic registava cada relação duas vezes, uma de cada pessoa. O Ross é pai da Emma, e a Emma é filha do Ross: o Monica regista isso uma só vez, e aparece nas duas páginas.
- **Nada deste tipo é guardado num cofre.** Algumas coisas pertenciam à conta do Monica Classic e não às pessoas que lá estavam, como os seus outros utilizadores, o seu histórico de alterações e as suas regras de lembretes. O Monica não tem lugar para elas num cofre.

Leia esta lista antes de começar. Se algo que lhe interessa constar dela, pode ainda assim guardar o ficheiro e decidir mais tarde.

## Escolher para onde vai

::::steps
:::step title="Escolher um cofre"
Em **Para onde vai o ficheiro**, em **Cofre**, mantenha **Um novo cofre** para pôr tudo num cofre próprio e dê-lhe um nome em **Nome do novo cofre**. Ou escolha um cofre que já tenha, para lhe acrescentar as pessoas.

::screenshot{label="O painel Para onde vai o ficheiro, com Um novo cofre escolhido, o nome Monica 4 para o novo cofre, Não sou nenhum deles escolhido em Qual destes contactos é você, o armazenamento que resta e o botão Iniciar a importação" src="4-settings.accountImports.show--where-it-goes.webp"}
:::

:::step title="Indicar qual destes contactos o representa"
Em **Qual destes contactos é você**, escolha o contacto que o representa no Monica Classic, se houver um. Esse contacto junta-se a si no cofre, e nada do que já registou sobre si é substituído. Caso contrário, escolha **Não sou nenhum deles**.
:::

:::step title="Iniciar a importação"
Escolha **Iniciar a importação**. O Monica mostra o progresso e escreve o ficheiro no cofre. Pode sair do ecrã: o Monica envia-lhe um e-mail quando terminar.
:::
::::

Quando o seu plano permitir mais um cofre, um novo é a escolha mais segura da primeira vez. Tudo o que vem do Monica Classic fica junto e, se o resultado não for o que queria, pode eliminar esse cofre sem tocar em mais nada, como @doc(vaults.delete) explica.

Se não quiser continuar, escolha **Descartar esta importação** no fundo do ecrã. O ficheiro carregado é eliminado, e nada foi escrito em nenhum cofre. Um ficheiro que não inicie nem descarte é descartado ao fim de sete dias.

:::note
Se importar o mesmo ficheiro duas vezes, o Monica avisa-o de que já foi importado antes. Importá-lo de novo acrescenta uma segunda cópia de tudo o que ele contém.
:::

## Verificar o que foi importado

Quando a importação terminar, o ecrã diz **A importação terminou** e mostra **O que foi importado**, tipo a tipo, com o que foi importado e o que ficou de fora.

::screenshot{label="O ecrã Importar do Monica 4 concluído, com a tabela O que foi importado a listar, para cada tipo, quantos foram importados e quantos ficaram de fora" src="5-settings.accountImports.show--finished.webp"}

Em **Deixados de fora, e porquê**, o Monica lista o que não foi importado, cada elemento com o seu motivo. Por exemplo, um lembrete de uma data única que já passou fica de fora, tal como as fotografias e os documentos quando este Monica não guarda ficheiros.

Escolha **Abrir o cofre** para ver as suas pessoas. Pode encontrar a importação outra vez em qualquer altura em **Importações anteriores**, no ecrã **Importar**.

Se parar uma importação enquanto decorre, com **Parar a importação**, o Monica remove tudo o que tinha escrito até ali, e a sua conta fica como estava antes de começar.

## O que fazer a seguir

- Percorra as suas pessoas no cofre, como @doc(contacts.list) mostra.
- Se a mesma pessoa já estava no Monica, @doc(duplicates.review) encontra-a por si.
- Leia @doc(concepts.model) para ver como estão organizadas as pessoas que trouxe.
