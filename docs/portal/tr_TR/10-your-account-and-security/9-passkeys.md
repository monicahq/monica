---
id: security.passkeys
title: Geçiş anahtarı ekleyin ve kaldırın
description: Hesabınıza bir geçiş anahtarı ekleyin, ona tanıyacağınız bir ad verin ve o cihazı artık kullanmadığınızda kaldırın.
slug: gecis-anahtarlari
section: hesabiniz-ve-guvenliginiz
last_updated: 2026-11-01
---

# Geçiş anahtarı ekleyin ve kaldırın

Geçiş anahtarı telefonunuzda, bilgisayarınızda ya da bir güvenlik anahtarında saklanır ve parmak iziniz, yüzünüz ya da cihazın PIN’iyle açılır. Yazılacak bir şey yoktur, bu yüzden oltalanamaz. Bir tane ekledikten sonra @doc(signin.passkey, "onunla oturum açabilirsiniz").

Geçiş anahtarları güvenli bir bağlantı, yani `https` ile başlayan bir adres gerektirir. Güvenli bir bağlantı olmadan, güvenlik ayarlarınızdaki **Geçiş anahtarları** satırı **Kullanılamıyor** der; açıldığında nedenini söyler ve başka bir şey sunmaz.

## Geçiş anahtarı ekleyin

::::steps
:::step title="Güvenlik ayarlarınızı açın"
Ayarlarınızı açın ve **Güvenlik ve erişim** seçeneğini seçin.
:::

:::step title="Ekleyin"
**Oturum açma** altında **Geçiş anahtarları** bölümünü açın ve **Geçiş anahtarı ekle** düğmesini seçin. Monica önce sizin olduğunuzu doğrulamanızı ister.
:::

:::step title="Cihazınızda onaylayın"
Tarayıcınız ya da cihazınız, parmak iziniz, yüzünüz veya kilidinizle geçiş anahtarını oluşturmanızı ister.
:::
::::

Geçiş anahtarı, üzerinde bulunduğu cihazın adıyla, ne zaman eklendiği ve en son ne zaman kullanıldığıyla listelenir. Monica size **Monica hesabınıza bir geçiş anahtarı eklendi** konulu bir e-posta gönderir.

Cihazın istemini kapatırsanız Monica şunu söyler: **Hiçbir geçiş anahtarı eklenmedi. İstek reddedildi.** Bu cihazda zaten bir tane varsa şunu söyler: **Bu cihazın burada zaten bir geçiş anahtarı var.**

## Geçiş anahtarını yeniden adlandırın

Geçiş anahtarında **Yeniden adlandır** düğmesini seçin, tanıyacağınız bir ad yazın, örneğin `İş dizüstü bilgisayarı`, ve **Kaydet** düğmesini seçin.

## Geçiş anahtarını kaldırın

Geçiş anahtarında **Kaldır** düğmesini, onaylamak için yeniden **Kaldır** düğmesini seçin. O cihaz artık oturumunuzu açmaz. Monica size **Monica hesabınızdan bir geçiş anahtarı kaldırıldı** konulu bir e-posta gönderir.

:::warning
Bu son geçiş anahtarınızsa ve hesabınızın parolası yoksa, e-posta adresinize gönderilen bir bağlantı oturum açmanın tek yolu olur. Monica onu kaldırmadan önce sizi uyarır. Başka bir oturum açma yolu istiyorsanız önce, @doc(security.password) sayfasında gösterildiği gibi bir parola belirleyin.
:::

## Yalnızca geçiş anahtarlarıyla oturum açın

Elinizdeki bir cihazda bir geçiş anahtarınız varsa parolanızı tamamen kaldırabilirsiniz; böylece oltalanacak bir şey kalmaz. Bkz. @doc(security.password).
