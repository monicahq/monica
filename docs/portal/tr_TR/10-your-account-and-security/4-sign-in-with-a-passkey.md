---
id: signin.passkey
title: Geçiş anahtarıyla oturum açın
description: Parola yerine parmak iziniz, yüzünüz ya da cihaz kilidinizle oturum açın ve geçiş anahtarı istemi başarısız olduğunda neler deneyeceğinizi görün.
slug: gecis-anahtariyla-oturum-acin
section: hesabiniz-ve-guvenliginiz
last_updated: 2026-09-29
---

# Geçiş anahtarıyla oturum açın

Geçiş anahtarı, telefonunuz, bilgisayarınız ya da bir güvenlik anahtarı üzerinden, parmak iziniz, yüzünüz veya cihazın kendi kilidiyle oturum açmanızı sağlar. Yazılacak ya da çalınacak bir parola yoktur. Önce bir tane eklemiş olmanız gerekir; bunu @doc(security.passkeys) sayfası gösterir.

::::steps
:::step title="Başlayın"
Oturum açma ekranında **Geçiş anahtarı ile giriş yap** seçeneğini seçin.
:::

:::step title="Cihazınızda onaylayın"
Tarayıcınız ya da cihazınız, parmak iziniz, yüzünüz veya kilidinizle onay vermenizi ister. Hangisinin kullanılacağını sorarsa Monica için olan geçiş anahtarını seçin.
:::
::::

Oturumunuz açıldı ve Monica size **Monica uygulamasına geçiş anahtarıyla girdiniz** konulu bir e-posta gönderir.

Monica, geçiş anahtarından sonra iki adımlı doğrulama kodu istemez. Geçiş anahtarı zaten iki şeyi birden kanıtlar: cihaza sahip olduğunuzu ve onu açabildiğinizi.

## Çalışmadığında

- **Geçiş anahtarı düğmesi yok ya da “Geçiş anahtarları güvenli bir bağlantı gerektirir”.** Geçiş anahtarları yalnızca güvenli bir bağlantı üzerinden, yani `https` ile başlayan bir adreste çalışır. Monica’nızı işleten kişiye sorun.
- **Hiçbir giriş yapılmadı. İstek reddedildi.** Cihazın istemini kapattınız. **Geçiş anahtarı ile giriş yap** seçeneğini yeniden seçin.
- **Bu geçiş anahtarı burada kullanılamaz.** Geçiş anahtarı başka bir siteye ya da başka bir hesaba aittir.
- **Bu işe yaramadı.** Yeniden deneyin ya da parolanızla veya bir bağlantıyla oturum açın.

Geçiş anahtarlarını desteklemeyen bir tarayıcı ya da cihaz düğmeyi göstermez. Başka bir yol kullanın.
