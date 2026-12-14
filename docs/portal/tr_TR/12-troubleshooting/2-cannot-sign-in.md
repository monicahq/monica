---
id: troubleshoot.cannot-sign-in
title: Oturum açamıyorum
description: Oturum açma başarısız olduğunda Monica’nın gösterdiği iletiyi nedeniyle eşleştirin ve hesabınıza yeniden girmek için adımları izleyin.
slug: oturum-acamiyorum
section: sorun-giderme
last_updated: 2026-09-29
---

# Oturum açamıyorum

Monica’nın gösterdiği iletiyi ya da gördüğünüz şeyi aşağıda bulun.

## Bu kimlik bilgileri kayıtlarımızla eşleşmiyor.

Monica bunu yanlış bir parola, tanımadığı bir adres ve kullanılamayan bir hesap için gösterir. Hangi adreslerin hesabı olduğunu kimse öğrenemesin diye her durumda aynı şeyi söyler.

1. Adreste yazım hatası olup olmadığını ve kaydolduğunuz adres olup olmadığını kontrol edin.
2. Parolayı yeniden yazın, caps lock’a dikkat edin.
3. Hâlâ giremiyorsanız @doc(signin.magic-link, "bir oturum açma bağlantısı isteyin") ya da @doc(signin.forgot-password, "yeni bir parola seçin").
4. İkisinin e-postası da gelmezse hesabınız Monica’yı çalıştıran kişi tarafından kapatılmış olabilir. Ona sorun. monicahq.com’da bizimle iletişime geçin.

## Çok fazla giriş denemesi. Lütfen … saniye sonra yeniden deneyin.

Aynı yerden aynı adres için beş yanlış denemeden sonra Monica duraklar. Gösterilen süreyi bekleyin, ardından yeniden deneyin ya da bunun yerine bir oturum açma bağlantısı isteyin.

## O bağlantı artık çalışmıyor. Yenisini isteyin.

Bir oturum açma bağlantısı yalnızca bir kez ve birkaç dakika boyunca, bir parola bağlantısı ise bir saat boyunca çalışır. Yenisini isteyin ve en yeni e-postayı açın. Yeniden istedikten sonra eskisini açmak işe yaramaz.

## O kod doğru değil.

**Bir adım kaldı** ekranında:

- Kimlik doğrulama uygulamanızda Monica için kodu okuduğunuzu ve kodun az önce değişmediğini kontrol edin.
- Telefonunuzun saatinin kendiliğinden ayarlandığını kontrol edin. Bir dakika sapan bir saat yanlış kod üretir.
- Telefonu kaybettiyseniz bunun yerine kurtarma kodlarınızdan birini yazın. @doc(security.recovery-codes) sayfasına bakın.

Ne telefonunuz ne de bir kurtarma kodunuz varsa Monica’yı çalıştıran kişiden yardım isteyin. monicahq.com’da bizimle iletişime geçin.

## Bu çok uzun sürdü. Lütfen yeniden girin.

Kod adımı çok uzun süre bekledi. Oturum açma ekranından yeniden başlayın.

## Geçiş anahtarı düğmesi yok ya da geçiş anahtarlarının güvenli bir bağlantı gerektirdiğini söylüyor

Geçiş anahtarları yalnızca güvenli bir bağlantı üzerinden, yani `https` ile başlayan bir adreste ve bunları destekleyen bir tarayıcıda çalışır. Başka bir yolla oturum açın ve güvenli bağlantı konusunu Monica’yı çalıştıran kişiye sorun.

## Google ile devam et düğmesi eksik

Yalnızca Monica’nızın sunduğu hizmetler görünür. Birine kaydolduysanız ve artık görünmüyorsa, Monica’yı çalıştıran kişi onu sunmayı bırakmıştır. Hesabınızın e-posta adresiyle @doc(signin.forgot-password, "bir parola seçin") ya da bir oturum açma bağlantısı isteyin.

## Bu e-posta adresini kullanan bir hesap zaten var.

E-posta adresi zaten bir hesapta kayıtlı olan bir hizmetle oturum açmayı denediniz. Her zamanki yolunuzla oturum açın, ardından hizmeti güvenlik ayarlarınızdan bağlayın; @doc(signin.provider) bunu gösterir.

## Hemen oturumdan çıkıyorum

Oturum açıp kendinizi yeniden oturum açma ekranında buluyorsanız hesabınız kapatılmış olabilir. Monica’yı çalıştıran kişiye sorun. monicahq.com’da bizimle iletişime geçin.
