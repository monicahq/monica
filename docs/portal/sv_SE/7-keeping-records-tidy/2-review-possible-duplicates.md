---
id: duplicates.review
title: Granska möjliga dubbletter
description: Se vilka kontakter Monica föreslår kan vara samma person, varför de föreslogs och markera de par som inte är det.
slug: granska-mojliga-dubbletter
section: halla-ordning-pa-uppgifterna
last_updated: 2026-12-20
---

# Granska möjliga dubbletter

Monica letar efter personer i ett valv som kan vara samma person och listar dem så att du kan avgöra. Den föreslår bara: ingenting slås samman förrän du väljer det.

## Så hittar Monica dem

Monica föreslår ett par när:

- **Deras namn liknar varandra.** Två kontakter vars namn nästan läses likadant, till exempel ”Phoebe Buffay” och ”Phoebe Bufay”.
- **De delar en uppgift som identifierar någon.** Två kontakter med samma e-postadress eller samma telefonnummer, oavsett namn.

Varje par anger varför det föreslogs, till exempel **deras namn liknar varandra** eller **de delar phoebe.buffay@smellycat.example**.

Kontakten som står för dig föreslås aldrig.

Monica letar i bakgrunden, vid tre tillfällen: kort efter att du lägger till en kontakt eller ändrar en kontakts namn, varje natt i hela valvet och när du ber om det. Nattens sökning är också den som märker att en mall precis har fått ett fält som identifierar någon. Medan en import skriver in i ett valv väntar Monica och söker i valvet en gång när importen är klar.

## Öppna listan

::::steps
:::step title="Öppna valvets personer"
Välj **Personer** i valvets sidofält.
:::

:::step title="Öppna dubbletterna"
Öppna menyn bredvid **Lägg till någon** och välj sedan **Hantera dubbletter**. Skärmen **Personer som kan vara samma person** listar alla par under **Möjliga dubbletter**.

::screenshot{label="Skärmen Personer som kan vara samma person, med Joey Tribbiani och Joseph Tribbiani som en möjlig dubblett och en knapp Jämför dem" src="1-vaults.duplicates.index.webp"}
:::
::::

När det inte finns något par att granska står det **Ingenting ser dubbelt ut** på skärmen.

## Sök igen nu

För att söka utan att vänta till natten väljer du **Sök efter dubbletter**. Monica säger **Söker efter dubbletter.** Sökningen körs i bakgrunden, så kom tillbaka till skärmen om en stund för att se vad den hittade. Under en import till valvet säger Monica i stället **Sökningen väntar på importen.** och söker av sig själv när importen är klar.

## Avgör ett par

För varje par väljer du en av två åtgärder:

- **Jämför dem** om de kan vara samma person. Monica öppnar de två posterna sida vid sida, redo att slås samman. @doc(duplicates.merge) förklarar resten.
- **Två olika personer** om de inte är det. Phoebe och hennes tvillingsyster Ursula har samma efternamn och samma ansikte, men de är två personer.

:::note
**Två olika personer** är slutgiltigt. Monica säger **Det här paret nämns inte igen.** och föreslår aldrig de två personerna för varandra igen.
:::

## Nästa steg

- @doc(duplicates.merge, "Slå samman två kontakter") som är samma person.
