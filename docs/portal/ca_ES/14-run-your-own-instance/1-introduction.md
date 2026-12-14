---
id: hosting.introduction
title: Executa la teva pròpia instància
description: Descobreix de què es compon una instància de Monica, què canvia quan en gestiones una de pròpia i quina pàgina cal llegir per a cada tasca.
slug: executa-la-teva-propia-instancia
section: executa-la-teva-propia-instancia
last_updated: 2026-12-06
---

# Executa la teva pròpia instància

Monica és de codi obert, i en pots executar una còpia en un servidor propi. Aquesta còpia s’anomena instància. Aquestes pàgines són per a la persona que en gestiona una.

*Per a qui gestiona una instància pròpia.*

## El mateix producte, sense els límits

Una instància que gestiones tu és el mateix Monica que monicahq.com. Cap funcionalitat no es reserva per a la versió allotjada, i tota aquesta guia s’aplica a les persones que facin servir la teva instància.

El que canvia són els límits. Quan una instància es declara com a allotjada per un mateix, un compte d’aquesta instància no té cap límit de caixes fortes, de contactes ni d’emmagatzematge, no s’hi ofereix res a la venda, i els assistents d’IA no es frenen. @doc(reference.limits) enumera tots els números i diu quins pots canviar.

:::note
Una instància no és allotjada per un mateix fins que ho dius, establint `MONICA_SELF_HOSTED` a `true`. Sense això, els límits del pla gratuït de monicahq.com s’apliquen a tots els comptes. Consulta @doc(hosting.configuration).
:::

## Dos rols

Aquestes pàgines s’adrecen a dues persones, que sovint són la mateixa.

- **L’operador** gestiona el servidor: instal·la Monica, en defineix l’entorn, el manté en marxa i en fa còpies de seguretat.
- **L’administrador** té un compte a la instància i té accés d’administrador. Treballa a l’espai d’administració, dins de Monica, i no necessita mai un intèrpret d’ordres.

Cada pàgina diu, sota el primer paràgraf, per a quin dels dos està escrita.

## De què es compon una instància

- **L’aplicació web.** Monica mateixa, escrita en PHP, que respon al navegador, a l’API i als telèfons que s’hi sincronitzen.
- **Una base de dades.** SQLite, MySQL, MariaDB o PostgreSQL. Conté tot el que la gent registra.
- **Un treballador de cua.** Un procés que fa feina en segon pla, com enviar un correu, perquè ningú no hagi d’esperar-lo en una pantalla.
- **Un planificador.** Un procés que inicia feina a hores determinades. Lliura les notificacions pendents cada cinc minuts, i ho endreça tot cada nit.
- **Correu sortint.** Monica envia per correu enllaços d’inici de sessió, avisos de seguretat i recordatoris. Fins que no configures un servei de correu, Monica escriu cada correu al seu registre i no n’envia cap.
- **Emmagatzematge de fitxers.** Els fitxers i les fotos que la gent adjunta, al disc del servidor per defecte, o en un dipòsit compatible amb S3.
- **Un motor de cerca.** Opcional. Sense un, Monica cerca a la seva pròpia base de dades.

## La llicència

Monica es publica sota la Llicència Pública General Affero de GNU, versió 3 o posterior (`AGPL-3.0-or-later`). Pots executar-la, estudiar-la i canviar-la. Si deixes que altres persones facin servir una versió que has canviat, la llicència et demana que els ofereixis el codi font dels teus canvis. El text complet és al fitxer `LICENSE.md` del repositori.

## Configura la teva instància

1. @doc(hosting.configuration). Tots els paràmetres que dones a Monica a través del seu entorn.
2. @doc(hosting.install). Instal·la una instància amb Docker Compose o des de les fonts.

## Administra la teva instància

3. @doc(admin.first-administrator). Ningú és administrador fins que en nomenes un.
4. @doc(admin.overview). Què pot fer un administrador, i què no pot fer mai.
5. @doc(admin.configuration). Canvia un paràmetre sense tocar el servidor.
6. @doc(admin.accounts). Emmagatzematge, accés, desactivació i eliminació.
7. @doc(admin.moderation). Revisa el que la gent envia al mercat.
8. @doc(admin.flags). Decideix qui veu una funcionalitat que encara s’està construint.
9. @doc(admin.other-areas). Sol·licituds d’assistència, informes d’agents, comentaris sobre el registre de novetats i facturació.

:::note
Aquesta secció encara s’està escrivint. Encara no cobreix el correu electrònic, l’emmagatzematge de fitxers, les opcions d’inici de sessió, la cerca, les còpies de seguretat, les actualitzacions ni el seguiment.
:::
