---
id: reference.field-types
title: Tipos de campo
description: Veja todos os tipos de campo que um modelo pode ter, de texto curto a e-mails e números de telefone, e o que cada um guarda.
slug: tipos-de-campo
section: referencia
last_updated: 2026-12-05
---

# Tipos de campo

Todos os tipos de campo que pode adicionar a um modelo, com o nome que o construtor mostra. @doc(templates.change) explica como adicionar um.

## Campos que guardam uma resposta

| Tipo | O que guarda | Notas |
| --- | --- | --- |
| **Texto curto** | Uma linha de texto, até um comprimento que define | |
| **Texto longo** | Várias linhas, para tudo o que precise de um parágrafo | |
| **Número** | Um número, com o seu próprio mínimo, máximo e casas decimais | |
| **Duração** | Um período de tempo, escrito em minutos e mostrado em semanas, dias, horas e minutos | De um minuto a um ano. Algo que se repete, como uma visita de três em três meses, é um lembrete |
| **Sim ou não** | Uma única caixa de seleção | |
| **URL** | Um endereço web | Verificado antes de ser guardado |
| **E-mail** | Um endereço de e-mail e para que serve, como **Casa** ou **Trabalho** | Verificado antes de ser guardado. Pode identificar alguém, para detetar duplicados |
| **Telefone** | Um número de telefone, guardado como foi escrito, e para que serve | Pode identificar alguém, para detetar duplicados |
| **Morada** | Rua, cidade, código postal e país num só bloco, e para que serve | |
| **Lista pendente** | Uma opção de uma lista de valores, num menu fechado | Precisa de uma lista de valores |
| **Botões de opção** | Uma opção de uma lista de valores, todas visíveis ao mesmo tempo | Precisa de uma lista de valores. Melhor com menos de cinco opções |
| **Escolha múltipla** | Várias opções da mesma lista de valores | Precisa de uma lista de valores |
| **Data** | Um dia exato | Pode gerar um lembrete |
| **Data recorrente** | Um dia que volta todos os anos, como um aniversário | O ano pode ser desconhecido. Pode gerar um lembrete |
| **Relação com um registo** | Uma referência a outro registo, como o cuidador de um animal de estimação | Escolhe o tipo de registo para o qual pode apontar |
| **Ficheiro** | Qualquer carregamento, limitado aos tipos de ficheiro que aceita | Conta para o armazenamento |
| **Imagem** | Um carregamento mostrado como imagem no registo. É guardado tal como foi carregado, a menos que quem gere o seu Monica tenha definido um tamanho: uma fotografia JPEG, PNG ou WebP maior do que isso é então reduzida a esse tamanho e guardada como WebP, sem os seus dados EXIF | Conta para o armazenamento |
| **Fotografia de perfil** | A única fotografia mostrada no topo do registo | Conta para o armazenamento |

## Campos que agrupam ou organizam

| Tipo | O que faz |
| --- | --- |
| **Repetidor** | Um grupo de campos preenchido várias vezes, como vários e-mails ou vários cuidadores. Um repetidor não pode estar dentro de outro repetidor |
| **Título** | Um título dentro de uma secção |
| **Separador** | Uma linha entre dois grupos de campos |
| **Texto de ajuda** | Uma nota para quem preenche a secção |

## Opções que todos os campos têm

- **Obrigatório**: a secção não pode ser guardada sem ele.
- **Sensível**: oculto no ecrã até ser revelado e deixado de fora dos links de partilha, a menos que seja incluído. Consulte @doc(concepts.privacy).
- **Destacado**: mostrado no cabeçalho do registo, além de na sua secção.
- **Texto de ajuda** e **Texto indicativo**: orientações mostradas a quem o preenche.

O tipo de um campo fica fixo depois de adicionado. Para o mudar, remova o campo e adicione outro.

## Ainda não disponíveis

O construtor também lista tipos marcados com **Mais tarde**, que ainda não podem ser escolhidos: **Etiquetas livres**, **Relação qualificada**, **Dinheiro**, **Nome completo**, **Classificação**, **Texto formatado**, **Cor**, **Localização geográfica** e **Valor calculado**.
