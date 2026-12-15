---
id: reference.field-types
title: Tipos de campo
description: Veja todos os tipos de campo que um modelo pode conter, de texto curto a e-mails e números de telefone, e o que cada um guarda.
slug: tipos-de-campo
section: referencia
last_updated: 2026-12-05
---

# Tipos de campo

Todos os tipos de campo que você pode adicionar a um modelo, com o nome que o construtor mostra. @doc(templates.change) explica como adicionar um.

## Campos que guardam uma resposta

| Tipo | O que guarda | Observações |
| --- | --- | --- |
| **Texto curto** | Uma linha de texto, até um tamanho que você define | |
| **Texto longo** | Várias linhas, para tudo o que precisa de um parágrafo | |
| **Número** | Um número, com mínimo, máximo e casas decimais próprios | |
| **Duração** | Um intervalo de tempo, digitado em minutos e mostrado em semanas, dias, horas e minutos | De um minuto a um ano. Algo que se repete, como uma visita a cada três meses, é um lembrete |
| **Sim ou não** | Uma única caixa de seleção | |
| **URL** | Um endereço da web | Verificado antes de ser salvo |
| **E-mail** | Um endereço de e-mail e para que serve, como **Casa** ou **Trabalho** | Verificado antes de ser salvo. Pode identificar alguém, para detectar duplicados |
| **Telefone** | Um número de telefone, guardado como foi escrito, e para que serve | Pode identificar alguém, para detectar duplicados |
| **Morada** | Rua, cidade, código postal e país em um só bloco, e para que serve | |
| **Lista pendente** | Uma opção de uma lista de valores, em um menu fechado | Precisa de uma lista de valores |
| **Botões de opção** | Uma opção de uma lista de valores, todas visíveis ao mesmo tempo | Precisa de uma lista de valores. Melhor com menos de cinco opções |
| **Escolha múltipla** | Várias opções da mesma lista de valores | Precisa de uma lista de valores |
| **Data** | Um dia preciso | Pode gerar um lembrete |
| **Data recorrente** | Um dia que volta todo ano, como um aniversário | O ano pode ser desconhecido. Pode gerar um lembrete |
| **Relação com um registro** | Uma referência a outro registro, como o cuidador de um animal de estimação | Você escolhe a que tipo de registro ela pode apontar |
| **Arquivo** | Qualquer envio, limitado aos tipos de arquivo que você aceita | Conta para o armazenamento |
| **Imagem** | Um envio exibido como imagem no registro. É mantido como foi enviado, a menos que quem administra o seu Monica tenha definido um tamanho: uma foto JPEG, PNG ou WebP maior que isso é então reduzida a esse tamanho e salva como WebP, sem os dados EXIF | Conta para o armazenamento |
| **Foto de perfil** | A foto única mostrada no alto do registro | Conta para o armazenamento |

## Campos que agrupam ou organizam

| Tipo | O que faz |
| --- | --- |
| **Repetidor** | Um grupo de campos preenchido várias vezes, como vários e-mails ou vários cuidadores. Um repetidor não pode ficar dentro de outro repetidor |
| **Título** | Um título dentro de uma seção |
| **Separador** | Uma linha entre dois grupos de campos |
| **Texto de ajuda** | Uma nota para quem preenche a seção |

## Opções que todo campo tem

- **Obrigatório**: a seção não pode ser salva sem ele.
- **Sensível**: oculto na tela até ser revelado e deixado de fora dos links de compartilhamento, a menos que seja incluído. Veja @doc(concepts.privacy).
- **Destacado**: mostrado no cabeçalho do registro, além da seção dele.
- **Texto de ajuda** e **Texto indicativo**: orientação mostrada a quem o preenche.

O tipo de um campo é fixo depois de adicionado. Para mudá-lo, remova o campo e adicione outro.

## Ainda não disponíveis

O construtor também lista tipos marcados como **Mais tarde**, que ainda não podem ser escolhidos: **Etiquetas livres**, **Relação qualificada**, **Dinheiro**, **Nome completo**, **Classificação**, **Texto formatado**, **Cor**, **Localização geográfica** e **Valor calculado**.
