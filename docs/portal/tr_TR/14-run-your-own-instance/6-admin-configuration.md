---
id: admin.configuration
title: Örnek ayarlarını yönetim alanından değiştirin
description: Örneğinizin bir ayarını yönetim alanından değiştirin, dağıtımın değerine geri alın, uyarıları okuyun ve Telegram botunu kaydedin.
slug: ornek-ayarlarini-degistirin
section: kendi-orneginizi-calistirin
last_updated: 2026-12-20
---

# Örnek ayarlarını yönetim alanından değiştirin

**Örnek ayarları** ekranı, örneğinizin nasıl davrandığını bir terminal olmadan ve yeniden başlatma yapmadan değiştirmenizi sağlar. Bu sayfa bir ayarı nasıl değiştireceğinizi, nasıl geri alacağınızı ve ekranın size yol boyunca neler söylediğini gösterir.

*Bir örneğin yöneticileri için.*

Bu ekrandaki her ayarın bir ortam değişkeni de vardır. @doc(hosting.configuration) hepsini varsayılan değerleriyle listeler. Bir değişikliğin hemen olmasını istediğinizde ekranı, dağıtımınızın geri kalanıyla birlikte yazılı kalmasını istediğinizde ortamı kullanın.

## Ekranı açın

Üst çubukta **Yönetim alanı** öğesini seçin, ardından kenar çubuğunda **Örnek** altındaki **Örnek ayarları** öğesini seçin. **Yönetim alanı** öğesini görmüyorsanız henüz yönetici değilsiniz: bkz. @doc(admin.first-administrator).

Ayarlar gruplara ayrılmıştır: **Bu sunucu**, **Hesaplar**, **Oturum açma**, **Dış sağlayıcı ile oturum açma**, **Hatırlatıcılar ve bildirimler**, **Dosyalar**, **API**, **Yenilikler** ve **Giden servisler**. Bunların altında **Telegram botu** paneli ve içinde bir şey olduğunda **Artık kullanılmıyor** gelir.

## Her ayar neyi gösterir

Her ayar tek bir satırdır; neyi belirlediğini söyleyen bir cümle ve örneğinizin şimdi uyduğu değeri tutan bir alan içerir. Yanlarında:

- **Ortam değişkeni**: burada kimse değiştirmediğinde değeri sağlayan değişkenin adı, örneğin `MONICA_MAGIC_LINK_DURATION_MINUTES`.
- **Geri al**: bu düğme yalnızca değer bu ekranda değiştirildiğinde bulunur. Düğmesi olmayan bir ayar hâlâ dağıtımın değeriyle çalışır.
- Burada kaydedilen değer ortamdakinden farklı olduğunda “Bu sunucu 5 ile dağıtıldı. Artık geçerli olan değer o değil.” gibi bir cümle.

## Bir ayarı değiştirin

Diyelim ki oturum açma bağlantıları örneğinizdeki insanlar için çok çabuk geçersiz oluyor. Varsayılan olarak bir bağlantı 5 dakika çalışır ve siz 15 istiyorsunuz.

::::steps
:::step title="Ayarı bulun"
**Oturum açma** altında “Bir oturum açma bağlantısının ne kadar süre kullanılabilir kalacağı.” ayarını bulun.
:::

:::step title="Yeni değeri yazın"
Değeri `15` ile değiştirin, ardından **Kaydet** öğesini seçin. Açık veya kapalı olan bir ayar, alan yerine **Evet** ve **Hayır** sunar.
:::

:::step title="Sizin olduğunuzu doğrulayın"
**Sizin olduğunuzu doğrulayın** adlı bir kart parolanızı ister. Bir geçiş anahtarınız varsa onu da kullanabilir ya da e-postayla bir bağlantı almak için **Doğrulama bağlantısı gönder** öğesini seçebilirsiniz. Doğruladığınızda Monica ayarı kaydeder. Kısa bir süre boyunca yeniden sorulmaz.
:::
::::

Değişiklik her hesap için geçerli olur. Herkesin açtığı bir sonraki sayfadan itibaren yönetir ve arka plan işleri onu yaklaşık bir dakika içinde alır. Zaten çalışmakta olan işler eski değerle biter.

Monica anlamsız bir değeri reddeder ve nedenini alanın altında söyler. Bir sayı en az 1 olan bir tam sayı olmalıdır. API’nin varsayılan sayfa boyutu en büyük sayfasından büyük olamaz ve ücretsiz depolama sınırı ücretli olandan büyük olamaz.

## Bir ayarı geri alın

Burada kaydedilen bir değer, saklandığı sürece ortam değişkeninin önüne geçer. Kayıtlı değeri kaldırana kadar ortamı düzenlemek o ayar üzerinde etkili olmaz.

Kaldırmak için **Geri al** öğesini, ardından **Geri al** düğmesini seçin ve sizin olduğunuzu doğrulayın. Örnek, dağıtımının sağladığı değere döner ve **Geri al** düğmesi kaybolur.

## Gizli değerler

Bir gizli değer, örneğin e-posta sunucunuzun parolası, asla geri gösterilmez. Alan boş kalır ve ekran yalnızca “Bir gizli değer ayarlı. Bir daha asla gösterilmez.” ya da “Hiçbir gizli değer ayarlı değil.” der.

Bir gizli değeri değiştirmek için yenisini, örneğin `your-new-secret` değerini yazın ve kaydedin. Boş bir alanı kaydetmek gizli değeri olduğu gibi bırakır. Burada saklanan bir gizli değeri silmek için **Temizle** öğesini, ardından **Temizle** düğmesini seçin. Ortam bir gizli değer sağlıyorsa örnek yeniden onu kullanır.

## Burada değiştiremeyeceğiniz ayarlar

Değiştiremeyeceğiniz bir ayar ekranda kalır ve altında nedeni yazar:

- “Bu sunucunun dağıtımıyla belirlenmiştir.” Ayar dağıtımın kendisini anlatır. Bir örneğin kendi sunucusunda barındırılıp barındırılmadığı bu türden tek ayardır ve onu yalnızca ortam belirler.
- “Bu sunucuda kullanılamıyor, çünkü paketi kurulu değil.” Ayar isteğe bağlı bir paket gerektiren bir şeye aittir: Telegram, kısa mesajlar veya dış oturum açma sağlayıcılarından biri. Önce paketi kurun.

## Riskli bir değişiklikten önceki uyarılar

Birkaç değişiklik bir şeyi ortadan kaldırır. Bunlar için **Kaydet** öğesine ilk tıklama bir uyarı gösterir ve devam etmek için yeniden **Kaydet** öğesini seçersiniz.

| Değişiklik | Ne olur |
| --- | --- |
| Oturum açma bağlantılarını kapatmak | Daha önce e-postayla gönderilen bağlantılar çalışmaz olur ve birine sahip olanların içeri girmek için başka bir yola ihtiyacı olur. |
| Kaydı açmak | Örneğe ulaşan herkes, siz yeniden kapatana kadar hesap oluşturabilir. |
| Yorumları kapatmak | Artık kimse bir yorumu paylaşamaz ya da düzenleyemez. |
| Bildirimleri daha az ay saklamak | Daha eski bildirimler bir sonraki temizlikte kalıcı olarak kaldırılır. |
| Bağlı olmayan dosyaları daha az gün saklamak | Daha önce ayrılmış dosyalar kaldırılabilir ve bir kaydı geri yüklemek artık onları geri getirmez. |
| Telegram botu belirtecini veya gizli değerini değiştirmek | Botu yeniden kaydedene kadar Telegram örneğe ulaşmayı bırakır. |

Telegram uyarısı yalnızca bot kayıtlıyken ve güncelken gösterilir.

## Telegram botu paneli

İnsanlar Telegram’ı bir botla konuşarak bağlar ve Telegram yalnızca örneğinizin adresini öğrendikten sonra onların söylediklerini iletir. **Telegram botu** paneli Telegram’a bu adresi bildirir.

Panel botun kayıtlı olup olmadığını ve ne zamandan beri kayıtlı olduğunu, bir de **Telegram’a verilen adres**’i gösterir. Kayıttan bu yana bir şey değiştiyse (örnek adresi, bot belirteci veya gizli değer) kaydın güncel olmadığını söyler ve yeniden kaydetmenizi ister.

:::note
Telegram için Docker imajının taşımadığı `laravel-notification-channels/telegram` paketi gerekir. Bu olmadan üç Telegram ayarı salt okunurdur ve panelin düğmeleri hiçbir şey yapmaz.
:::

1. **Giden servisler** altında botunuzun belirtecini kaydedin.
2. **Bir gizli değer oluştur** öğesini seçin. Monica yeni, rastgele bir gizli değer saklar; Telegram çağrılarını kanıtlamak için onu kullanır. Onu asla görmezsiniz. Bir kayıt mevcut gizli değere dayanıyorsa bir uyarı sizden **Bir gizli değer oluştur** öğesini ikinci kez seçmenizi ister.
3. **Telegram’a kaydet** öğesini seçin ve sizin olduğunuzu doğrulayın.

**Telegram’a kaydet** kullanılamadığında panel neyin eksik olduğunu söyler: “Önce bot belirtecini ayarlayın.”, “Önce gizli değeri ayarlayın.” ya da Telegram’ın yalnızca internetten ulaşabildiği bir HTTPS adresini çağırdığı. Botun adresi boşsa kaydetmek onu Telegram’ın bildirdiğinden doldurur.

**Telegram ile kontrol et** hiçbir şeyi değiştirmez ve yalnızca belirtece ihtiyaç duyar. Telegram’ın mesajları şimdi nereye gönderdiğini (bu örneğe, başka bir yere ya da hiçbir yere) ve son teslimatın başarısız olup olmadığını söyler. Gizli değeri doğrulayamaz, çünkü Telegram hangisini tuttuğunu söylemez.

## Artık kullanılmayan değerler

Monica’nın daha yeni bir sürümü bir ayarı kaldırdığında onun için kaydettiğiniz bir değer saklı kalır ve artık hiçbir şey onu okumaz. Monica onu tutar ve adıyla **Artık kullanılmıyor** altında listeler; böylece bir yükseltme kararlarınızdan birini sessizce kaldırmaz.

Ekranı toparlamak için **Kaldır** öğesini, ardından **Çıkar** düğmesini seçin ve sizin olduğunuzu doğrulayın. Bu, örneğin davranışında hiçbir şeyi değiştirmez.

## Nelerin kaydedildiği

Her değişiklik, geri alınan her değer, kaldırılan her değer ve botun her kaydı **Yönetici günlüğü**’ne yazılır. Bir gizli değer için günlük onun değiştiğini söyler, neyi içerdiğini asla söylemez.

## Sonraki adımlar

- Her ayar ve varsayılan değeri için @doc(hosting.configuration).
- Hâlâ geliştirilmekte olan bir özelliği yayımlamak için @doc(admin.flags).
- Yönetim alanının geri kalanı için @doc(admin.overview).
