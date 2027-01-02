---
id: reminders.answer
title: Respon un recordatori
description: Digues a Monica si te’n vas recordar o te’n vas oblidar quan arriba el dia d’un recordatori, i troba què està vençut o ve a continuació.
slug: respon-un-recordatori
section: recordatoris-i-notificacions
last_updated: 2027-01-01
---

# Respon un recordatori

Quan arriba el dia d’un recordatori, digues a Monica si has fet allò de què tractava. La teva resposta tanca aquella data, atura tot el que encara esperava enviar-se per a ella, i es conserva perquè puguis veure amb el temps amb qui mantens el contacte.

## On esperen els recordatoris

Cada data en què cau un recordatori espera la teva resposta en tres llocs:

- **A la pàgina del contacte.** El plafó **Recordatoris** de la pestanya **Resum** llista les seves dates, sota **Tot**, **Vençut**, **Avui** i **Propers**.
- **A la pàgina de recordatoris del contacte.** Tria **Tots els recordatoris sobre Chandler** a la part baixa d’aquell plafó. Hi afegeix una **Història** de les dates ja respostes, i mostra quantes en vas recordar i quantes en vas oblidar durant els darrers 12 mesos.
- **A la caixa forta.** A la barra lateral de la caixa forta, tria **Recordatoris**. **Ve a continuació** llista totes les dates que encara han de venir a la caixa forta, amb les vençudes primer. A **Agrupat per**, tria **Quan s’envia** o **Contacte**.

::screenshot{label="La pantalla Recordatoris de la caixa forta a la pestanya Ve a continuació, amb un recordatori vençut sobre Chandler Bing que mostra Me’n vaig recordar i Me’n vaig oblidar, i després els recordatoris propers" src="1-reminders.index.webp"}

Els **Recordatoris** de la caixa forta també tenen dues pestanyes més. **Enviat** llista els recordatoris ja lliurats, i per quin canal. **Història** llista les respostes que has donat.

## Pregunta a un assistent què ve a continuació

Un assistent connectat a Monica pot respondre d’una vegada la mateixa pregunta que el tauler de la caixa forta: «Què he de recordar avui i aquesta setmana a la caixa forta Amics?» Llista què està vençut, què cau avui i què ve els set dies següents, per a cada contacte i grup de la caixa forta. Demana-li un període més llarg, fins a un any, i mira més endavant.

Per preguntar només pels aniversaris, digues-ho: «Qui fa anys avui, i a qui li toca aviat?» Llavors l’assistent també troba els aniversaris per als quals ningú ha demanat un recordatori, i et diu quants anys fa cada persona quan es coneix l’any de naixement. Un aniversari escrit en un camp marcat com a sensible es manté amagat per a un assistent.

Llegeix @doc(integrations.overview) per connectar un assistent. Un script pot fer la mateixa pregunta amb l’[API](/docs/api).

## Respon una data

A la data, tria una de les dues respostes:

- **Me’n vaig recordar**, si vas fer allò de què tractava el recordatori. La pots triar des del mateix dia.
- **Me’n vaig oblidar**, si el dia va passar. La pots triar des del dia següent.

Monica diu **Desat com a recordat.** o **Desat com a oblidat.**, i mou la data a la història.

Una resposta és definitiva. Quan has respost una data, no pots canviar la resposta, i no surt res del que encara esperava enviar-se per a aquella data. El recordatori mateix continua: un aniversari anual torna l’any vinent, amb una data nova per respondre.

Una data que deixes sense resposta es queda sota **Vençut**. No impedeix que arribin les dates següents.

Un recordatori també pot crear una tasca cada vegada que arriba, com explica @doc(tasks.overview). La data i la tasca es tanquen per separat: respondre la data no completa la tasca, i completar la tasca no respon la data.

## Quan un recordatori s’atura

Un recordatori es pot aturar sol, i la seva pàgina diu per què:

- **No s’envia res mentre el registre estigui esborrat** El contacte de què tracta s’ha esborrat.
- **Aquest recordatori no té cap data per seguir** Llegia una data d’un camp, i la data s’ha esborrat. Torna a escriure la data al contacte, amb **Recorda’m aquesta data** marcat, per construir un recordatori nou.
- **Aquest recordatori no té cap camp per llegir** El camp que llegia s’ha tret de la plantilla del contacte. Torna a posar el camp, i el recordatori torna a començar sol.
- **No s’envia res mentre la tasca estigui tancada.** Reobre la tasca, i tornen les dates que encara han de venir.

## Passos següents

- Llegeix @doc(reminders.how-they-work) per saber exactament quan t’arriba un recordatori.
- @doc(reminders.create, "Crea un altre recordatori").
