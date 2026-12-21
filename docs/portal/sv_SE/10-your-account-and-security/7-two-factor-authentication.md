---
id: security.two-factor
title: Slå på tvåfaktorsautentisering
description: Lägg till en sexsiffrig kod från en autentiseringsapp i inloggningen, så att enbart ett stulet lösenord inte kan öppna ditt konto.
slug: tvafaktorsautentisering
section: ditt-konto-och-din-sakerhet
last_updated: 2026-12-20
---

# Slå på tvåfaktorsautentisering

Ett lösenord kan gissas, återanvändas eller stjälas. Med tvåfaktorsautentisering på frågar Monica också efter en sexsiffrig kod från en app i din mobil, en kod som byts var trettionde sekund och inte kan tas på distans. Den som får veta ditt lösenord kan ändå inte logga in utan din mobil.

Du behöver en autentiseringsapp i mobilen, och vilken app som helst fungerar. En säkerhetsnyckel gör samma jobb utan kod, som förklaras nedan.

## Slå på den

::::steps
:::step title="Öppna dina säkerhetsinställningar"
Öppna dina inställningar och välj **Säkerhet och åtkomst**. Under **Inloggning**, öppna **Tvåfaktorsautentisering** och välj **Slå på den** bredvid **Autentiseringsapp**. Monica ber dig först bekräfta att det är du.

::screenshot{label="Avsnittet Tvåfaktorsautentisering i säkerhetsinställningarna, med raden Autentiseringsapp och dess knapp Slå på den" src="1-settings.security.index.webp"}
:::

:::step title="Para ihop din app"
I din autentiseringsapp, lägg till ett konto och rikta kameran mot rutan som Monica visar. Utan kamera skriver du in nyckeln som visas under **Ingen kamera? Skriv in det här i appen i stället.**
:::

:::step title="Bevisa att det fungerade"
Skriv de sex siffror din app visar i **Sexsiffrig kod** och välj sedan **Slå på den**.
:::

:::step title="Spara dina återställningskoder"
Monica visar åtta återställningskoder. Spara dem nu: de visas bara en gång. @doc(security.recovery-codes) förklarar dem.
:::
::::

Ingenting ändras på ditt konto förrän koden har godtagits, så du kan inte låsa ute dig själv medan du ställer in det. Om Monica säger **Koden stämmer inte.**, kontrollera att appen visar den aktuella koden och försök igen.

## Logga in med den påslagen

Efter ditt lösenord, en inloggningslänk eller en extern tjänst visar Monica **Ett steg till**. Skriv koden som din app visar i **Sexsiffrig kod** och välj **Bekräfta**.

Monica frågar inte efter någon kod efter en passnyckel, eftersom en passnyckel redan bevisar både att du har enheten och att du kan låsa upp den.

Om du har förlorat din mobil, skriv en av dina återställningskoder i samma fält i stället. Var och en fungerar en gång.

## Använd en säkerhetsnyckel i stället för en kod

En säkerhetsnyckel är något du rör vid i stället för en kod du skriver: en liten USB- eller NFC-nyckel, eller fingeravtrycksläsaren eller skärmlåset på din dator eller mobil. Den är ett andra steg efter ditt lösenord, precis som appen, och du kan använda den ena, den andra eller båda.

På **Säkerhet och åtkomst**, öppna **Tvåfaktorsautentisering** och välj **Lägg till en säkerhetsnyckel** bredvid **Säkerhetsnycklar**, och följ sedan det din webbläsare ber om. Den första nyckeln du lägger till slår på tvåfaktorsautentisering och ger dig återställningskoder, på samma sätt som appen.

När du loggar in erbjuder **Ett steg till** alternativet **Använd en säkerhetsnyckel eller passnyckel**. Rör vid din nyckel, eller lås upp din enhet, när webbläsaren ber om det.

Om du tar bort din sista nyckel och ingen app är ihopparad stängs tvåfaktorsautentiseringen av och dina återställningskoder slutar fungera.

En säkerhetsnyckel lägger bara till ett steg efter ditt lösenord. En passnyckel ersätter lösenordet och loggar in dig på egen hand: @doc(security.passkeys) förklarar den.

## Stäng av den

På **Säkerhet och åtkomst**, öppna **Tvåfaktorsautentisering**, välj **Stäng av den** och bekräfta sedan.

:::warning
Att stänga av den glömmer ihopparningen med din app och dina återställningskoder. Enbart ditt lösenord loggar in dig igen, om du inte har lagt till en säkerhetsnyckel: då frågar Monica fortfarande efter den nyckeln, och dina återställningskoder fungerar fortfarande. För att slå på den igen parar du ihop din app på nytt från början.
:::

Monica skickar ingen e-post när du slår på eller stänger av tvåfaktorsautentisering.
