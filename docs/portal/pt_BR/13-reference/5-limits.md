---
id: reference.limits
title: Limites e padrões
description: Consulte todos os números com que o Monica trabalha, como tamanho da senha, validade dos links e armazenamento, e quem pode alterar cada um.
slug: limites-e-padroes
section: referencia
last_updated: 2026-12-20
---

# Limites e padrões

Todos os números com que o Monica trabalha. **Quem pode alterar** diz se é o mesmo em todo lugar ou definido por quem administra o seu Monica, na tela de configuração do administrador ou na configuração da instância. Quando uma tela ou um e-mail informa um número, esse é o número que vale para você.

## Entrada

| O quê | Padrão | Quem pode alterar |
| --- | --- | --- |
| Senha | Pelo menos 12 caracteres, com letras maiúsculas e minúsculas, um número e um símbolo, e não pode ser uma senha conhecida por um vazamento de dados. Pelo menos 8 caracteres em uma instância que não roda em produção | Fixo |
| Continuar conectado | 400 dias | Administrador |
| Link de entrada | Funciona uma vez, por 5 minutos | Administrador, que também pode desativar os links |
| Link para escolher uma nova senha | Funciona por 60 minutos, um novo link por minuto | Fixo |
| Link para confirmar seu endereço de e-mail | Funciona por 60 minutos | Fixo |
| Senhas erradas antes de uma pausa | 5 para o mesmo endereço a partir do mesmo lugar | Fixo |
| Pedidos de um link, de uma nova senha, de uma confirmação ou de um código de dois passos | 6 por minuto | Fixo |
| Códigos de recuperação | 8 códigos de 10 caracteres, cada um uma vez | Fixo |
| Confirmar que é você, antes de uma alteração sensível | Vale por 3 horas | Configuração da instância |

## O plano gratuito no monicahq.com

| O quê | Padrão | Quem pode alterar |
| --- | --- | --- |
| Cofres | 1 | Administrador |
| Contatos, em todos os cofres | 30, sem contar os contatos parciais e o contato que representa você | Administrador |
| Armazenamento | 100 MB | Administrador |
| Armazenamento com acesso completo | 10 GB | Administrador |

Uma instância que alguém roda no próprio servidor não tem nenhum desses limites.

## Arquivos e fotos

| O quê | Padrão | Quem pode alterar |
| --- | --- | --- |
| Um arquivo | Até 10 MB | Administrador |
| Uma foto de uma pessoa, ou a sua | JPEG, PNG ou WebP, até 5 MB | Fixo |
| Uma foto adicionada a um campo de imagem | Mantida como foi enviada. Ela pode ser reduzida a um tamanho definido e salva como WebP | Configuração da instância |
| Um arquivo desvinculado do seu registro | Mantido por 30 dias antes de ser removido | Administrador |

## Lembretes e notificações

| O quê | Padrão | Quem pode alterar |
| --- | --- | --- |
| Datas planejadas com antecedência | 90 dias | Administrador |
| Verificação do que está vencido | A cada 5 minutos | Fixo |
| Tentativas de entregar uma notificação | 3 | Administrador |
| Falhas antes de um canal ser desativado | 5 seguidas | Administrador |
| Código para comprovar um número de telefone | 6 dígitos, vale por 10 minutos, 5 tentativas, 3 envios | Configuração da instância |
| Notificações mantidas no app | 12 meses | Administrador |
| O intervalo de um lembrete repetido | Até 99 semanas, meses ou anos | Fixo |

## Compartilhamento

| O quê | Padrão | Quem pode alterar |
| --- | --- | --- |
| Quando um link de compartilhamento deixa de funcionar | Em 7 dias, em 30 dias, em 3 meses ou nunca | Fixo |
| Visitas a um link de compartilhamento | Mantidas para sempre | Configuração da instância |

## Scripts, celulares e assistentes

| O quê | Padrão | Quem pode alterar |
| --- | --- | --- |
| Solicitações da API e da sincronização do celular | 60 por minuto por pessoa, compartilhadas | Fixo |
| Solicitações do assistente de IA | 60 por minuto para cada chave de API ou assistente conectado no monicahq.com, nenhum limite em uma instância administrada por outra pessoa | Configuração da instância |
| Itens por página na API | 25, e no máximo 100 | Administrador |
| Chaves de API | Nunca expiram | Fixo |

## Idiomas

O Monica está disponível em 33 idiomas. Veja @doc(account.preferences).
