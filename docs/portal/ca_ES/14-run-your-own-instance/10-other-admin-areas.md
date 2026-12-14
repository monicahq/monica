---
id: admin.other-areas
title: Altres àrees de l’espai d’administració
description: Consulta per a què serveixen les àrees de suport, informes dels agents, comentaris del registre de canvis i facturació, què activa cadascuna i què hi pots fer.
slug: altres-arees-de-l-espai-d-administracio
section: executa-la-teva-propia-instancia
last_updated: 2026-12-06
---

# Altres àrees de l’espai d’administració

Quatre àrees de l’espai d’administració només importen en algunes instàncies. Per a cadascuna, aquesta pàgina diu per a què serveix, què l’activa i què hi pots fer.

*Per als administradors d’una instància.*

@doc(admin.overview) presenta l’espai d’administració en conjunt. Tot canvi que facis en les àrees següents s’escriu al **Registre d’administració**.

## Sol·licituds de suport

**Per a:** llegir i respondre el que la gent envia des d’**Ajuda i suport**, al menú sota la seva imatge. Útil en qualsevol instància on l’administrador no és l’única persona que la fa servir.

**Activat per:** `MONICA_SUPPORT_ENABLED=true` a l’entorn. Està desactivat per defecte i no es pot canviar des de **Configuració de la instància**. Mentre està desactivat, aquesta àrea i totes les pantalles de suport no hi són, i les sol·licituds ja escrites es conserven. La gent només veu l’entrada quan la instància té almenys un administrador actiu, perquè una sol·licitud mai no esperi per a ningú.

**Què hi pots fer:**

- **Llegeix la cua.** Les vistes són **Per atendre**, **Esperant l’usuari**, **Resolta** i **Tot**. Les sol·licituds noves, i les respostes de la gent que esperaves, arriben a **Per atendre**. Pots cercar, i filtrar per **Categoria**, **GitHub** i **Antiguitat**.
- **Respon.** Obre una sol·licitud i escriu sota **Respon**. La resposta s’envia per correu a la persona i es mostra a les seves sol·licituds, signada amb el teu nom. **Després mou-la a** tria l’estat que pren la sol·licitud quan tries **Envia la resposta**.
- **Deixa una nota interna.** Tria **Nota interna**, escriu, i després **Afegeix una nota**. Només la veuen els administradors, i la persona mai no sap que existeix.
- **Canvia l’estat.** Tria’n un sota **Estat** i tria **Mudança**. **Historial d’estats** conserva qui l’ha mogut i quan.
- **Vincula una issue de GitHub.** Sota **Issues de GitHub vinculades**, escriu la issue com `owner/repository#number` o enganxa’n l’adreça, i després tria **Enllaç**. No necessita cap compte ni testimoni de GitHub: Monica desa la referència i no contacta mai amb GitHub. La persona veu les issues vinculades a la seva sol·licitud. **Desvincula** en treu una.
- **Llegeix els adjunts.** Els fitxers que la persona ha enviat apareixen sota el seu missatge, i els pots baixar. Una resposta no pot portar cap fitxer.

**Sobre aquesta sol·licitud** mostra el compte, el seu accés, el seu idioma, la versió de Monica, quant conté el compte i quan es va registrar, amb **Obre aquest compte**.

## Informes dels agents

**Per a:** llegir els problemes que un assistent d’IA ha trobat mentre treballava al compte d’algú. Quan una eina de Monica falla, falta o està mal descrita, l’assistent pot enviar un informe amb l’eina `submit-feedback`.

**Activat per:** res. L’àrea sempre hi és, i es queda buida fins que un assistent envia un informe. Els informes es queden a la teva instància i no s’envien enlloc més, així que l’àrea és útil allà on la gent connecta un assistent.

**Què conté un informe:** un tipus (**Error**, **Eina que falta**, **Descripció poc clara** o **Millora**), una gravetat (**Bloqueja la tasca**, **Necessita una solució alternativa** o **Menor**), **El que la persona ha demanat** (reformulat per l’assistent, sense noms ni detalls de la caixa forta), **El que l’agent ha provat**, **El que ha anat malament** i una **Correcció proposada** que ningú no ha comprovat. La persona per a qui ha treballat l’assistent hi veu una línia al seu propi registre.

**Què hi pots fer:** filtrar per estat, **Tipus** i **Gravetat**. Un informe **Nou** es pot moure amb **Acceptar** o **Descarta**, un d’acceptat amb **Marca com a corregit** o **Descarta**, i un de corregit o descartat amb **Reobre**. **Afegeix una nota** deixa una nota per als altres administradors. **Copia com a Markdown** copia l’informe sencer, per exemple per enganxar-lo en una issue.

## Comentaris del registre de canvis

**Per a:** llegir els comentaris i els vots que la gent deixa a Novetats, la llista dels canvis fets a Monica.

**Activat per:** `MONICA_CHANGELOG_ENABLED=true`, desactivat per defecte, o el mateix paràmetre sota **Novetats** a **Configuració de la instància** (mira @doc(admin.configuration)). Mentre està desactivat, Novetats, el seu enllaç i aquesta àrea no hi són. Els comentaris i els vots es conserven. Es queden a la teva instància, així que activar-ho només té sentit si vols saber l’opinió de qui la fa servir.

**Què hi pots fer:**

- **Revisa.** Els comentaris nous esperen sota **Per revisar** fins que tries **Marca com a revisat**. Les altres vistes són **Privat**, **Amagat** i **Tots els comentaris**.
- **Respon.** Una resposta a un comentari públic es mostra sota seu per a tothom, signada amb el teu nom i una insígnia d’**Administrador**. Una resposta a un comentari privat s’envia per correu al seu autor, i ningú més no la veu. Respondre també marca el comentari com a revisat.
- **Amaga.** **Amaga de Novetats** treu un comentari públic de la pàgina per a tothom llevat del seu autor. **Mostra’l de nou** el torna a posar. Amagar un comentari també el marca com a revisat. Un comentari privat no es pot amagar, perquè ningú més no el veu.
- **Llegeix els vots.** **Vots** llista els canvis publicats en els últims 30 dies amb quantes persones n’han valorat bé o malament cadascun.

## Facturació

**Per a:** comprovar que una instància que ven accés pot cobrar un pagament a través de Stripe. Això té sentit a monicahq.com i en cap instància ordinària allotjada per un mateix.

**Activat per:** l’àrea sempre es mostra. Quan `MONICA_SELF_HOSTED` és true, que és el que estableix el fitxer d’entorn d’exemple, la pantalla només diu **Aquesta instància no accepta pagaments, així que no hi ha res a mostrar sobre Stripe.** Aquest valor s’estableix a l’entorn i és només de lectura a **Configuració de la instància**. Sense la variable, Monica es comporta com una instància que ven accés.

**Què mostra en cas contrari:**

- **Què hi ha a la venda.** Cada oferta i el seu import en cada moneda, llegits de Stripe. La instància torna a llegir aquest catàleg cada hora. **Torna a llegir el catàleg** el llegeix a l’instant, així un preu canviat a Stripe arriba a totes les pantalles de preus sense esperar.
- **Confirmacions de Stripe.** Si Stripe té un punt d’accés activat per a aquesta instància, quines confirmacions no envia, i quantes n’han arribat els últims 7 i 30 dies.
- **Què aporta la facturació.** Quants comptes tenen accés complet i per quina via, l’estat de les subscripcions, els reemborsaments i les disputes dels últims 30 dies, i els pagaments per mes.

**Torna-ho a comprovar** torna a executar tota la comprovació.

## Passos següents

- @doc(admin.moderation)
- @doc(admin.configuration)
- @doc(hosting.configuration)
