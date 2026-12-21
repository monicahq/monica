---
id: admin.configuration
title: Canvia la configuració de la instància des de l’espai d’administració
description: Canvia un paràmetre de la teva instància des de l’espai d’administració, torna’l al valor del desplegament, llegeix els avisos i registra el bot de Telegram.
slug: canvia-la-configuracio-de-la-instancia
section: executa-la-teva-propia-instancia
last_updated: 2026-12-20
---

# Canvia la configuració de la instància des de l’espai d’administració

La pantalla **Configuració de la instància** et deixa canviar com es comporta la teva instància sense terminal i sense reiniciar. Aquesta pàgina mostra com canviar un paràmetre, com restaurar-lo i què et diu la pantalla pel camí.

*Per als administradors d’una instància.*

Cada paràmetre d’aquesta pantalla té també una variable d’entorn. @doc(hosting.configuration) les llista totes, amb els valors per defecte. Fes servir la pantalla quan vulguis un canvi ara, i l’entorn quan vulguis que quedi escrit amb la resta del teu desplegament.

## Obre la pantalla

Tria **Espai d’administració** a la barra superior, i després **Configuració de la instància**, sota **Instància** a la barra lateral. Si no veus **Espai d’administració**, encara no ets administrador: mira @doc(admin.first-administrator).

Els paràmetres s’ordenen en grups: **Aquesta instància**, **Comptes**, **Accés**, **Accés amb un proveïdor extern**, **Recordatoris i notificacions**, **Fitxers**, **API**, **Novetats** i **Serveis de sortida**. Sota ells hi ha el tauler **Bot de Telegram** i, quan hi ha res, **Ja no s’utilitza**.

## Què mostra cada paràmetre

Cada paràmetre és una línia, amb una frase que diu què decideix i un camp amb el valor que la teva instància obeeix ara. Al costat:

- **Variable d’entorn**: el nom de la variable que dona el valor quan ningú l’ha canviat aquí, com `MONICA_MAGIC_LINK_DURATION_MINUTES`.
- **Restaura**: aquest botó només hi és quan el valor s’ha canviat en aquesta pantalla. Un paràmetre sense ell continua funcionant amb el valor del desplegament.
- Una frase com «Aquesta instància es va desplegar amb 5. Aquell valor ja no és el que regeix.», quan el valor desat aquí difereix del de l’entorn.

## Canvia un paràmetre

Imagina que els enllaços d’inici de sessió caduquen massa de pressa per a les persones de la teva instància. Per defecte un enllaç funciona 5 minuts, i en vols 15.

::::steps
:::step title="Troba el paràmetre"
Sota **Accés**, troba «Quant de temps un enllaç d’accés continua sent utilitzable.»
:::

:::step title="Escriu el valor nou"
Substitueix el valor per `15`, i després tria **Desar**. Un paràmetre que s’activa o es desactiva ofereix **Sí** i **No** en lloc d’un camp.
:::

:::step title="Confirma que ets tu"
Una targeta anomenada **Confirma que ets tu** et demana la contrasenya. També pots fer servir una clau d’accés si en tens una, o triar **Envia’m un enllaç per confirmar** per rebre un enllaç per correu. Quan ho has confirmat, Monica desa el paràmetre. Durant una estona no se’t torna a demanar.
:::
::::

El canvi s’aplica a tots els comptes. Regeix a partir de la pàgina següent que algú obri, i la feina en segon pla el recull en aproximadament un minut. La feina que ja s’executava acaba amb el valor antic.

Monica rebutja un valor sense sentit, i diu per què sota el camp. Un número ha de ser un nombre enter d’almenys 1. La mida de pàgina per defecte de l’API no pot ser superior a la seva pàgina més gran, i el límit d’emmagatzematge gratuït no pot ser superior al de pagament.

## Restaura un paràmetre

Un valor desat aquí preval sobre la variable d’entorn mentre està desat. Editar l’entorn no té cap efecte sobre aquest paràmetre fins que eliminis el valor desat.

Per eliminar-lo, tria **Restaura**, després **Restaura’l**, i confirma que ets tu. La instància torna al valor que dona el seu desplegament, i el botó **Restaura** desapareix.

## Secrets

Un secret, com la contrasenya del teu servidor de correu, no es torna a mostrar mai. El camp queda buit, i la pantalla només diu «Hi ha un secret desat. No es torna a mostrar mai.» o «No hi ha cap secret desat.»

Per substituir un secret, escriu-ne el nou, com `your-new-secret`, i desa. Desar un camp buit conserva el secret tal com és. Per eliminar un secret desat aquí, tria **Neteja**, i després **Esborra’l**. Si l’entorn dona un secret, la instància torna a fer servir aquell.

## Paràmetres que no pots canviar aquí

Un paràmetre que no pots canviar es queda a la pantalla, amb el motiu a sota:

- «Fixat pel desplegament d’aquesta instància.» El paràmetre descriu el mateix desplegament. Si la instància és allotjada per un mateix és l’únic paràmetre d’aquest tipus, i només ho decideix l’entorn.
- «No disponible en aquest servidor, perquè el seu paquet no està instal·lat.» El paràmetre pertany a alguna cosa que necessita un paquet opcional: Telegram, els missatges de text o un dels proveïdors d’accés externs. Instal·la primer el paquet.

## Avisos abans d’un canvi arriscat

Alguns canvis treuen alguna cosa. Per a aquests, el primer clic a **Desar** mostra un avís, i tries **Desar** una altra vegada per continuar.

| Canvi | Què passa |
| --- | --- |
| Desactivar els enllaços d’inici de sessió | Els enllaços ja enviats per correu deixen de funcionar, i qui en tingui un necessita una altra manera d’entrar. |
| Obrir el registre | Qualsevol persona que arribi a la instància pot crear un compte fins que el tanquis un altre cop. |
| Desactivar els testimonis | Ningú no pot compartir ni editar un testimoni. |
| Conservar les notificacions durant menys mesos | Les notificacions més antigues s’eliminen a la propera neteja, definitivament. |
| Conservar els fitxers sense adjuntar durant menys dies | Els fitxers deslligats fa més temps es poden eliminar, i restaurar un registre ja no els recupera. |
| Substituir el testimoni o el secret del bot de Telegram | Telegram deixa d’arribar a la instància fins que tornis a registrar el bot. |

L’avís de Telegram només es mostra mentre el bot està registrat i al dia.

## El tauler del bot de Telegram

La gent connecta Telegram parlant amb un bot, i Telegram només passa el que diuen quan coneix l’adreça de la teva instància. El tauler **Bot de Telegram** diu a Telegram aquesta adreça.

El tauler mostra si el bot està registrat i des de quan, i l’**Adreça donada a Telegram**. Si alguna cosa ha canviat des del registre (l’adreça de la instància, el testimoni del bot o el secret), diu que el registre ha caducat i et demana que el tornis a fer.

:::note
Telegram necessita el paquet `laravel-notification-channels/telegram`, que la imatge de Docker no inclou. Sense ell, els tres paràmetres de Telegram són només de lectura i els botons del tauler no fan res.
:::

1. Sota **Serveis de sortida**, desa el testimoni del teu bot.
2. Tria **Genera un secret**. Monica desa un secret aleatori nou, que Telegram fa servir per provar les seves crides. No el veus mai. Si un registre es basa en el secret actual, un avís et demana que triïs **Genera un secret** una segona vegada.
3. Tria **Registra a Telegram** i confirma que ets tu.

Quan **Registra a Telegram** no està disponible, el tauler diu què falta: «Primer desa el testimoni del bot.», «Primer desa el secret.», o que Telegram només crida una adreça HTTPS que pugui arribar des d’internet. Si l’adreça del bot està buida, registrar-lo l’omple amb el que informa Telegram.

**Comprova-ho amb Telegram** no canvia res i només necessita el testimoni. Et diu on envia ara Telegram els missatges (a aquesta instància, a un altre lloc o enlloc) i si l’últim lliurament ha fallat. No pot confirmar el secret, perquè Telegram no diu quin té.

## Valors que ja no s’utilitzen

Quan una versió més nova de Monica elimina un paràmetre, un valor que hi havies desat continua desat, i ja no el llegeix res. Monica el conserva i el llista sota **Ja no s’utilitza** pel seu nom, perquè una actualització mai no elimini en silenci cap decisió teva.

Per endreçar la pantalla, tria **Treu**, després **Treu-ho**, i confirma que ets tu. Això no canvia res en el comportament de la instància.

## Què es registra

Cada canvi, cada valor restaurat, cada valor tret i cada registre del bot s’escriu al **Registre d’administració**. Per a un secret, el registre diu que ha canviat i mai què conté.

## Passos següents

- @doc(hosting.configuration) per a tots els paràmetres i el seu valor per defecte.
- @doc(admin.flags) per publicar una funcionalitat que encara s’està construint.
- @doc(admin.overview) per a la resta de l’espai d’administració.
