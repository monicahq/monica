---
id: admin.accounts
title: Hesapları yönetin
description: Yönetim alanından bir hesabı bulun, depolama sınırını veya yaşam boyu erişimini değiştirin, sahibinin oturum açmasını durdurun, onun için bir bayrağı değiştirin ya da kalıcı olarak silin.
slug: hesaplari-yonetin
section: kendi-orneginizi-calistirin
last_updated: 2026-12-05
---

# Hesapları yönetin

Yönetim alanından örneğinizdeki herhangi bir hesabı bulabilir ve onun üzerinde işlem yapabilirsiniz. Bu sayfa yapabileceğiniz her şeyi ve bunun hesabın sahibi için neyi değiştirdiğini anlatır.

*Bir örneğin yöneticileri için.*

Bir hesabın ne olduğunu görürsünüz, kasalarının içindekini asla. @doc(admin.overview) bu sınırı anlatır. Burada yaptığınız her şey yönetici günlüğüne adınızla yazılır.

## Bir hesap bulun

Yönetim alanında **Hesaplar** öğesini seçin. Liste her hesabı, en yenisi önce, varsayılan olarak sayfa başına 20 hesapla gösterir. Her satır kişinin adını ve adresini, katıldığı günü ve geçerliyse “devre dışı” veya “silindi” bilgisini verir.

**Adres veya ad** alanına bir adresin ya da adın bir kısmını yazın, ardından **Ara** öğesini seçin. Listeyi daha da daraltabilirsiniz:

- **Durum**: oturum açabilen hesaplar, devre dışı bırakılmış olanlar, kişisi silinmiş olanlar veya üzerinde kimse olmayanlar.
- **Katılma**: son 7 gün, 30 gün veya 12 ay.
- **Bayrak**: belirli bir bayrağın açık olduğu hesaplar.
- **Erişim**: hesabın ürünün tamamına nasıl sahip olduğu. Kimseyi faturalandırmayan, kendi sunucusunda barındırılan bir örnekte bu filtre bulunmaz.

**Temizle** tüm listeyi geri getirir. Bir hesabı açmak için bir ad seçin.

## Hesabın sayfasını okuyun

**Hesap**, ne zaman oluşturulduğunu, kaç kasa ve kişi tuttuğunu ve nerede çalıştığını gösterir. **Kişi**, adını, adresini ve doğrulanıp doğrulanmadığını, nasıl oturum açtığını, iki adımlı kimlik doğrulamanın açık olup olmadığını ve en son ne zaman oturum açtığını gösterir.

İnsanları faturalandıran bir örnekte bir **Faturalandırma** paneli hesabın ne için ödeme yaptığını ekler. Kendi sunucusunda barındırılan bir örnek bunu göstermez.

:::note
Bir örnek yalnızca `MONICA_SELF_HOSTED` açıkken kendi sunucusunda barındırılan sayılır ve varsayılan kapalıdır. Onu açana kadar örneğiniz depolamayı ölçer ve faturalandırma ekranlarını gösterir. Bkz. @doc(hosting.configuration).
:::

Hesap sizin kendi hesabınızsa bir bildirim bunu söyler. Kendi depolama sınırınızı ve yaşam boyu erişiminizi değiştirebilirsiniz, ancak buradan kendinizi devre dışı bırakamaz ya da silemezsiniz.

## Depolama sınırını değiştirin

**Sınırlar ve erişim** altında **Depolama** satırı hesabın ne kadar tuttuğunu ve varsa sınırını gösterir.

::::steps
:::step title="Formu açın"
**Sınırı değiştir** öğesini seçin.
:::

:::step title="Sınırı yazın"
Yeni sınırı **Bayt olarak sınır** alanına yazın. Hiç sınır istemiyorsanız boş bırakın.
:::

:::step title="Kaydedin"
**Sınırı kaydet** öğesini seçin.
:::
::::

Hesabın zaten tuttuğundan düşük bir sınır hiçbir şeyi silmez. Hesap yeniden sınırın altına inene kadar bir sonraki yüklemeyi reddeder. @doc(reference.limits) bir hesabın başladığı sınırları listeler.

Kendi sunucusunda barındırılan bir örnekte hiçbir hesap ölçülmez. Satırda “sınırsız” yazar ve düğme orada olsa da kaydettiğiniz bir rakam uygulanmaz.

## Yaşam boyu erişim verin veya geri alın

Yaşam boyu erişim bir hesaba, tek seferlik satın alma yapılmış gibi, ödeme ve fatura olmadan ürünün tamamını verir.

**Yaşam boyu erişim** satırında **Yaşam boyu erişim ver** öğesini, ardından **Yetkiyi ver** düğmesini seçin. Hemen etkili olur.

Geri almak için **Yaşam boyu erişimi geri al** öğesini, ardından **Geri al** düğmesini seçin. Hesap ücretsiz plana döner. Erişim satın alınmışsa sipariş kayıtta, iade edildi olarak işaretlenmiş şekilde kalır. Hiçbir şey silinmez.

Kendi sunucusunda barındırılan bir örnekte ücretsiz planın sınırları hiç kimse için geçerli değildir; bu yüzden düğmeler oradadır ama vermek kişi için hiçbir şeyi değiştirmez.

## Bir hesabı devre dışı bırakın

Devre dışı bırakmak, hiçbir şeyi silmeden bir kişinin Monica’yı kullanmasını durdurur. Birini dışarıda bırakmanız gerektiğinde ve onu yeniden içeri almak isteyebileceğinizde kullanın.

:::warning
Devre dışı bırakmak kişiyi hemen, her cihazda ve her anahtarla dışarıda bırakır. Hiçbir şey silinmez ve istediğiniz zaman geri alabilirsiniz.
:::

**Bu hesabı devre dışı bırak** altında **Hesabı devre dışı bırak** öğesini, ardından **Kişiyi devre dışı bırak** düğmesini seçin. O andan itibaren:

- Parola, e-postayla gönderilen bir bağlantı, bir geçiş anahtarı veya Google gibi bir sağlayıcıyla olsun, oturum açamaz.
- Açık olan bir oturum bir sonraki tıklamada durur ve kişiyi oturum açma sayfasına gönderir.
- @doc(security.api-keys, "API anahtarları") reddedilir. Bu, kişileri CardDAV üzerinden eşitleyen cihazları da kapsar, çünkü onlar bir API anahtarı kullanır.
- @doc(security.assistants, "Bağlı asistanları") ve @doc(security.mobile-app, "mobil uygulaması") reddedilir.

Kasaları, kişileri, API anahtarları ve bağlantıları olduğu yerde kalır. Hiçbiri iptal edilmez.

Geri almak için hesabı açın, **Hesabı yeniden etkinleştir** öğesini, ardından **Kişiyi yeniden etkinleştir** düğmesini seçin. Kişi yeniden oturum açabilir ve anahtarları ile bağlantıları eskisi gibi çalışır.

## Bir hesap için bir bayrağı değiştirin

Hesabın sayfasındaki **Özellik bayrakları** bölümü, her bayrağı **Aç** veya **Kapat** ile listeler. Burada değiştirilen bir bayrak, biri onu her hesap için değiştirene kadar yalnızca bu hesap için geçerlidir. @doc(admin.flags) bayrakların ne işe yaradığını anlatır.

## Bir hesabı silin

Silmek hesabı ve içindeki her şeyi kaldırır: her kasayı, her kişiyi, sakladığı her dosyayı, her API anahtarını ve her oturumu. İnsanları faturalandıran bir örnekte çalışan bir abonelik önce durdurulur ve zaten ödenmiş günler iade edilmez.

Kendi hesabınız dışında herhangi bir hesabı silebilirsiniz. Kendi hesabınızı silmek için bkz. @doc(account.delete).

:::warning
Bir hesabı silmek geri alınamaz. Sonrasında ne siz ne de kişi hiçbir şeyi kurtaramaz. Yalnızca birini dışarıda bırakmanız gerekiyorsa hesabı devre dışı bırakın.
:::

::::steps
:::step title="Onayı açın"
Hesabın sayfasının altında, **Bu hesabı sil** altında **Hesabı sil** öğesini seçin.
:::

:::step title="Adresi yazın"
**E-posta adresi** alanına hesabın adresini, iletişim kutusunun gösterdiği şekilde tam olarak yazın, örneğin `rachel.green@fortunata.example`. Büyük harfler önemli değildir. Hesapta kimse yoksa iletişim kutusu bunun yerine **Hesap numarası**’nı ister.
:::

:::step title="Onaylayın"
**Hesabı sil** öğesini seçin. “Hesap silindi.” iletisiyle listeye geri götürülürsünüz.
:::
::::

Yönetici günlüğü hesabın numarasını tutar, kime ait olduğuna dair başka bir şey tutmaz. Bir şeyler ters giderse, örneğin aboneliği durdurmak için Stripe’a ulaşılamazsa hiçbir şey silinmez ve iletişim kutusu yeniden denemenizi söyler.
