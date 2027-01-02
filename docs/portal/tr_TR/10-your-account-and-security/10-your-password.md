---
id: security.password
title: Parolanızı değiştirin, belirleyin veya kaldırın
description: Parolanızı biliyorsanız değiştirin, hesabınızın parolası yoksa bir tane belirleyin ya da kaldırıp diğer oturum açma yollarına güvenin.
slug: parolaniz
section: hesabiniz-ve-guvenliginiz
last_updated: 2026-12-20
---

# Parolanızı değiştirin, belirleyin veya kaldırın

Ayarlarınızı açın ve **Güvenlik ve erişim** seçeneğini seçin. **Oturum açma** altında **Parola** bölümünü açın. Hesabınız için geçerli olanı gösterir: değiştirmek için bir form, belirlemek için bir form ya da kaldırmanın bir yolu. Her değişiklik, önce sizin olduğunuzu parolanızla, bir geçiş anahtarıyla ya da Monica’nın e-postayla gönderdiği bir bağlantıyla doğrulamanızı ister; bundan sonra Monica varsayılan olarak üç saat sizi rahat bırakır.

Başka hiçbir yerde kullanmadığınız bir parola seçin. Uzun bir parola, karmaşık bir paroladan iyidir.

## Parolanızı değiştirin

::::steps
:::step title="Geçerli olanı girin"
Onu **Geçerli parola** alanına yazın.

::screenshot{label="Güvenlik ayarlarının Parola bölümü: geçerli, yeni ve doğrulanan parola için alanlar ve bir Kaydet düğmesi" src="1-settings.security.index.webp"}
:::

:::step title="Yenisini girin"
Onu **Yeni parola** alanına, sonra **Yeni parolayı doğrulayın** alanına yazın. En az 12 karakter olmalı; büyük ve küçük harf, bir rakam ve bir sembol içermeli ve bir veri sızıntısından bilinen bir parola olmamalıdır.
:::

:::step title="Kaydedin"
**Kaydet** düğmesini seçin.
:::
::::

Monica şunu söyler: **Parolanız değiştirildi.** Oturumunuz açık kalır ve bir dahaki sefere yazacağınız parola yenisidir. Monica size **Monica parolanız değiştirildi** konulu bir e-posta gönderir. Formun altındaki **Son değişiklik** bilgisi parolanızı en son ne zaman değiştirdiğinizi söyler.

Parolanızı değiştirmek, oturum açtığınız diğer tüm tarayıcılardaki oturumlarınızı kapatır. Bağlı uygulamalar ve API anahtarları çalışmaya devam eder.

Geçerli parolayı unuttuysanız bunun yerine @doc(signin.forgot-password) sayfasını izleyin.

## Parola belirleyin

Bir dış hizmetle ya da bir geçiş anahtarıyla oluşturulan hesabın parolası yoktur. **Parola** satırı o zaman **Ayarlanmadı** der, açıldığında ise **Bu hesabın parolası yok.** der. Bir tane eklemek için onu **Yeni parola** ve **Yeni parolayı doğrulayın** alanlarına, aynı kurallara uyarak yazın ve **Bir parola belirledi** düğmesini seçin.

Monica şunu söyler: **Parolanız belirlendi.** ve size **Monica hesabınızda bir parola belirlendi** konulu bir e-posta gönderir.

## Parolanızı kaldırın

Parola, birinin sizden oltalayabileceği tek şeydir. Bir geçiş anahtarıyla ya da bir dış hizmetle oturum açıyorsanız onsuz da idare edebilirsiniz.

::::steps
:::step title="Başlayın"
**Parolayı kaldır** düğmesini seçin.
:::

:::step title="Onaylayın"
Uyarıyı okuyun, sonra **Parolayı kaldır** düğmesini yeniden seçin. Vazgeçmek için **Parolamı koru** düğmesini seçin.
:::
::::

Monica şunu söyler: **Parolanız kaldırıldı.** ve size **Monica parolanız kaldırıldı** konulu bir e-posta gönderir. Geçiş anahtarlarınız, bağlı bir hizmet ve e-posta adresinize gönderilen bir bağlantı yine de oturumunuzu açar. İstediğiniz zaman yeniden bir parola belirleyebilirsiniz.

Seçenek yalnızca hesabınızın başka bir oturum açma yolu varsa görünür. Aksi hâlde Monica reddeder, örneğin: **Önce bir geçiş anahtarı ekleyin. Geçiş anahtarı olmadan parolanızı kaldırmak, yalnızca e-posta ile gönderilen bir bağlantı bırakır.**
