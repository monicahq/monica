---
id: reference.limits
title: Limites e valores por omissão
description: Consulte todos os números com que o Monica trabalha, como o comprimento da palavra-passe, a duração dos links e o armazenamento, e quem pode alterar cada um.
slug: limites
section: referencia
last_updated: 2026-12-20
---

# Limites e valores por omissão

Todos os números com que o Monica trabalha. **Quem o pode alterar** indica se é igual em todo o lado ou definido por quem gere o seu Monica, no ecrã de configuração do administrador ou na configuração da instância. Quando um ecrã ou um e-mail indica um número, esse é o número que se aplica a si.

## Iniciar sessão

| O quê | Por omissão | Quem o pode alterar |
| --- | --- | --- |
| Palavra-passe | Pelo menos 12 carateres, com letras maiúsculas e minúsculas, um número e um símbolo, e não pode ser uma palavra-passe conhecida de uma fuga de dados. Pelo menos 8 carateres numa instância que não corre em produção | Fixo |
| Manter a sessão iniciada | 400 dias | Administrador |
| Link de início de sessão | Funciona uma vez, durante 5 minutos | Administrador, que também pode desativar os links |
| Link para escolher uma nova palavra-passe | Funciona durante 60 minutos, um novo link por minuto | Fixo |
| Link para confirmar o seu endereço de e-mail | Funciona durante 60 minutos | Fixo |
| Palavras-passe erradas antes de uma pausa | 5 para o mesmo endereço a partir do mesmo local | Fixo |
| Pedidos de um link, de uma nova palavra-passe, de uma confirmação ou de um código de dois passos | 6 por minuto | Fixo |
| Códigos de recuperação | 8 códigos de 10 caracteres, cada um uma só vez | Fixo |
| Confirmar que é você, antes de uma alteração sensível | Dura 3 horas | Configuração da instância |

## O plano gratuito em monicahq.com

| O quê | Por omissão | Quem o pode alterar |
| --- | --- | --- |
| Cofres | 1 | Administrador |
| Contactos, em todos os cofres | 30, sem contar os contactos parciais nem o contacto que o representa | Administrador |
| Armazenamento | 100 MB | Administrador |
| Armazenamento com acesso completo | 10 GB | Administrador |

Uma instância gerida por alguém no seu próprio servidor não tem nenhum destes limites.

## Ficheiros e fotografias

| O quê | Por omissão | Quem o pode alterar |
| --- | --- | --- |
| Um ficheiro | Até 10 MB | Administrador |
| Uma fotografia de uma pessoa, ou sua | JPEG, PNG ou WebP, até 5 MB | Fixo |
| Uma fotografia adicionada a um campo de imagem | Guardada tal como foi carregada. Pode ser reduzida a um tamanho definido e guardada como WebP | Configuração da instância |
| Um ficheiro desassociado do seu registo | Guardado durante 30 dias antes de ser removido | Administrador |

## Lembretes e notificações

| O quê | Por omissão | Quem o pode alterar |
| --- | --- | --- |
| Datas planeadas com antecedência | 90 dias | Administrador |
| Verificação do que está por cumprir | A cada 5 minutos | Fixo |
| Tentativas de entrega de uma notificação | 3 | Administrador |
| Falhas antes de um canal ser desligado | 5 seguidas | Administrador |
| Código para provar um número de telefone | 6 dígitos, dura 10 minutos, 5 tentativas, 3 envios | Configuração da instância |
| Notificações guardadas na aplicação | 12 meses | Administrador |
| Intervalo de um lembrete que se repete | Até 99 semanas, meses ou anos | Fixo |

## Partilha

| O quê | Por omissão | Quem o pode alterar |
| --- | --- | --- |
| Quando um link de partilha deixa de funcionar | Em 7 dias, em 30 dias, em 3 meses ou nunca | Fixo |
| Visitas de um link de partilha | Guardadas para sempre | Configuração da instância |

## Scripts, telemóveis e assistentes

| O quê | Por omissão | Quem o pode alterar |
| --- | --- | --- |
| Pedidos de API e de sincronização do telemóvel | 60 por minuto por pessoa, partilhados | Fixo |
| Pedidos de assistentes de IA | 60 por minuto por cada chave API ou assistente ligado em monicahq.com, nenhum numa instância gerida por outra pessoa | Configuração da instância |
| Itens por página na API | 25, e no máximo 100 | Administrador |
| Chaves API | Nunca expiram | Fixo |

## Idiomas

O Monica está disponível em 33 idiomas. Consulte @doc(account.preferences).
