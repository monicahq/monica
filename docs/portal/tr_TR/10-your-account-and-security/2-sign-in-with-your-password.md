---
id: signin.password
title: Parolanızla oturum açın
description: E-posta adresiniz ve parolanızla oturum açın, oturumun açık kalıp kalmayacağını seçin ve Monica’nın reddettiği durumları anlayın.
slug: parolanizla-oturum-acin
section: hesabiniz-ve-guvenliginiz
last_updated: 2026-12-20
---

# Parolanızla oturum açın

Hesabınızı oluştururken seçtiğiniz e-posta adresi ve parolayla oturum açın.

::::steps
:::step title="Oturum açma ekranını açın"
Monica’nıza gidin, örneğin monicahq.com. **Yeniden hoş geldiniz** ekranı açılır.

::screenshot{label="Oturum açma formu: E-posta adresi, Parola, 30 gün boyunca beni hatırla, Parolanızı mı unuttunuz? ve Devam Et" src="1-auth.login.new.webp"}
:::

:::step title="Bilgilerinizi girin"
**E-posta adresi** ve **Parola** alanlarını doldurun.
:::

:::step title="Oturumun açık kalıp kalmayacağını seçin"
**… gün boyunca beni hatırla** kutusu başlangıçta işaretlidir. Monica’nızın oturumunuzu kaç gün açık tutacağını gösterir: onu yöneten kişi başka bir sayı seçmediyse 400 gün. Yalnızca sizin kullandığınız bir bilgisayarda kutuyu işaretli bırakın, ortak ya da herkese açık bir bilgisayarda işareti kaldırın.
:::

:::step title="Devam edin"
**Devam Et** düğmesini seçin. İki adımlı doğrulamayı açtıysanız Monica bundan sonra, @doc(security.two-factor) sayfasında anlatıldığı gibi bir kod ister.
:::
::::

## Monica reddettiğinde

Monica şunu söyler: **Bu kimlik bilgileri kayıtlarımızla eşleşmiyor.** Adres bilinmiyorsa, parola yanlışsa ya da hesap kullanılamıyorsa aynı şeyi söyler. Bu bilerek böyledir: farklı bir ileti, yabancı birine hangi adreslerin bir hesabı olduğunu söylerdi.

Biri var olan bir hesapta parolayı her yanlış girdiğinde Monica, hesabın sahibine **Monica hesabınızda başarısız giriş denemesi** konulu bir e-posta gönderir. Bu sizdiyseniz görmezden gelebilirsiniz. Değilse @doc(security.suspicious-activity) sayfasına bakın.

Aynı yerden aynı adres için beş başarısız denemeden sonra Monica bir süre yeni denemeleri kabul etmez ve şunu söyler: **Çok fazla giriş denemesi. Lütfen … saniye sonra yeniden deneyin.** Bekleyin, sonra yeniden deneyin.

## Girmenin diğer yolları

- Parola yazmak istemiyorsanız @doc(signin.magic-link).
- Bir tane eklediyseniz @doc(signin.passkey).
- Parolanızı artık hatırlamıyorsanız @doc(signin.forgot-password).
