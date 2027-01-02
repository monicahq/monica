---
id: admin.overview
title: Per a què serveix l’espai d’administració
description: Entén què pot fer un administrador a l’espai d’administració, què conté cada àrea, què queda fora del seu abast i com es registra cada acció.
slug: espai-d-administracio
section: executa-la-teva-propia-instancia
last_updated: 2026-12-20
---

# Per a què serveix l’espai d’administració

L’espai d’administració és on tens cura de la instància en conjunt: els comptes que conté, el que la gent envia, la seva configuració i el registre de decisions. Aquesta pàgina explica què fa cada àrea, i què no pot fer mai un administrador.

*Per als administradors d’una instància.*

## La instància, no les caixes fortes

Tothom a Monica té un compte propi, i el que hi guarda és només seu. Un administrador té una capacitat addicional a sobre del seu propi compte: governar la instància. És l’única capacitat elevada que té Monica.

Hi entres amb el botó **Espai d’administració** de la barra superior, i tornes al teu propi compte amb **Surt de l’espai d’administració**. Mentre ets a dins, un bàner t’ho recorda: «Estàs mirant la instància, no el teu propi compte. Qualsevol cosa que canviïs aquí s’aplica a tots els comptes d’aquesta instància.»

Per entrar-hi per primera vegada, mira @doc(admin.first-administrator).

## Les àrees

L’espai d’administració s’obre a **Resum**. Compta el que la instància conté des que es va instal·lar (comptes, persones, caixes fortes, contactes, emmagatzematge i correus enviats), quantes aportacions al mercat esperen una decisió, quantes persones han iniciat sessió o s’han registrat darrerament, i què ha estat dels correus que la instància ha enviat: lliurats, rebotats, marcats com a brossa o encara de camí. **Torna a comptar** actualitza les xifres.

Les altres àrees s’agrupen segons el que hi fas.

**Per atendre** conté el que espera una decisió:

- **Revisió del mercat**: les plantilles que la gent ha enviat al @doc(marketplace.overview, "mercat"), que aproves o rebutges. Mira @doc(admin.moderation).
- **Informes dels agents**: problemes que els agents d’IA han trobat mentre treballaven al compte d’algú, cadascun amb el que es va demanar i la correcció que suggereix l’agent.
- **Llista d’espera**: les adreces que els visitants han deixat per esperar un compte mentre el registre és tancat. Admetre’n una envia a aquesta persona un enllaç per correu per crear el compte.

**Persones** conté qui hi ha a la instància:

- **Comptes**: cerca un compte, canvia’n els límits, desactiva’l o esborra’l. Mira @doc(admin.accounts).
- **Administradors**: tothom qui pot arribar a l’espai d’administració, i el lloc on concedir o retirar aquest accés.

**Instància** conté com funciona la instància:

- **Configuració de la instància**: el que governa la instància, canviat sense tocar el servidor. Mira @doc(admin.configuration).
- **Motor de cerca**: quin motor de cerca fa servir la instància, si respon i què conté cada índex.
- **Facturació**: si la instància pot cobrar un pagament a través de Stripe, i què ha aportat la facturació. Una instància allotjada per un mateix no cobra cap pagament, així que la pantalla no hi té res a mostrar.
- **Indicadors de funcionalitat**: funcionalitats que encara s’estan construint, activades per a tots els comptes o per a un. Mira @doc(admin.flags).
- **Registre d’administració**: el registre de tot el que es fa a l’espai d’administració.

@doc(admin.other-areas) tracta les àrees que no tenen pàgina pròpia.

## Àrees que només apareixen quan s’activen

Dues àrees no hi són fins que la funcionalitat que hi ha al darrere s’activa. Totes dues estan desactivades per defecte.

- **Sol·licituds de suport** apareix sota **Per atendre** quan la gent pot escriure als administradors des de dins de Monica. Hi llegeixes cada sol·licitud i la respons. S’activa amb `MONICA_SUPPORT_ENABLED`.
- **Comentaris del registre de canvis** apareix quan la instància mostra Novetats. Conté els comentaris i els vots que la gent hi ha deixat. S’activa amb `MONICA_CHANGELOG_ENABLED`, o des de **Configuració de la instància**.

Mentre una d’elles està desactivada, les seves pantalles responen «no trobat», fins i tot a un administrador. @doc(hosting.configuration) llista tots dos paràmetres.

## Què no pot fer mai un administrador

Monica promet a la gent que el que registra sobre la seva vida continua sent seu. L’espai d’administració està construït al voltant d’aquesta promesa.

- Llegir el que hi ha dins d’una caixa forta. Veus què és un compte: qui hi és, com inicia la sessió, quantes caixes fortes i contactes conté, quin emmagatzematge fa servir. Mai no veus un contacte, una nota, un camp ni un fitxer guardat en una caixa forta, i cap pantalla no n’enllaça cap. El que sí que t’arriba és el que una persona ha triat enviar: el text i els fitxers d’una sol·licitud de suport, i un informe d’agent, que l’agent redacta sense noms ni detalls de la caixa forta.
- Iniciar la sessió com una altra persona. L’espai d’administració no té cap manera d’actuar com una altra persona ni d’obrir-ne el compte.
- Donar-te accés, o treure-te’l. L’accés ve d’un altre administrador o de la línia d’ordres, i només un altre administrador el pot retirar.
- Desactivar o esborrar el teu propi compte des d’aquí. Això evita que un administrador es quedi fora per accident.
- Canviar el registre. Res del registre d’administració es pot editar ni eliminar.

@doc(concepts.privacy) explica aquest mateix límit des del costat de les persones que fan servir la teva instància.

## Qui hi pot arribar

Només un administrador que pugui iniciar la sessió. Per a tots els altres, cada adreça de l’espai d’administració respon «no trobat», com si no existís: una persona visitant, una persona amb un compte ordinari, i un administrador el compte del qual s’ha desactivat.

Alguns canvis et demanen primer que confirmis que ets tu, amb la contrasenya, una clau d’accés o un enllaç enviat per correu, perquè arriben a tots els comptes: canviar un paràmetre de la instància, activar un indicador per a tots els comptes i reconstruir un índex de cerca.

## El registre d’administració

Cada acció feta a l’espai d’administració s’escriu al **Registre d’administració**, de més nova a més antiga, amb qui l’ha feta i quan. Les entrades s’agrupen per dia. Pots reduir el registre a un administrador, i la pàgina d’un compte té un botó, **Mira el registre d’aquest compte**, que el redueix a aquell compte.

El registre anota:

- aprovar o rebutjar una aportació al mercat;
- desactivar, reactivar o esborrar un compte, i canviar-ne el límit d’emmagatzematge o l’accés per sempre;
- concedir o retirar l’accés d’administrador, també des de la línia d’ordres;
- canviar un paràmetre de la instància o restaurar-lo, i registrar el bot de Telegram;
- activar o desactivar un indicador, per a un compte o per a tots els comptes;
- iniciar la reconstrucció d’un índex de cerca, i tornar a llegir el catàleg de Stripe;
- respondre una sol·licitud de suport, canviar-ne l’estat o deixar-hi una nota;
- revisar, amagar o respondre un comentari a Novetats;
- canviar l’estat d’un informe d’agent, o deixar-hi una nota.

Quan s’esborra un compte, el registre en conserva el número de compte i res més sobre de qui era.

:::note
Les entrades les escriu en segon pla el treballador de cua. Si una acció nova no apareix al registre, comprova que el treballador s’executa.
:::
