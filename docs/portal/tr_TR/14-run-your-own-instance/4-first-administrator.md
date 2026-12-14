---
id: admin.first-administrator
title: Kendinizi yönetici yapın
description: Örneğinizin ilk yöneticisini komut satırından belirleyin, ardından yönetim alanından yönetici erişimi verin ve geri alın.
slug: kendinizi-yonetici-yapin
section: kendi-orneginizi-calistirin
last_updated: 2026-12-05
---

# Kendinizi yönetici yapın

Yeni bir örneğin yöneticisi yoktur. Bu sayfa ilk yöneticiyi komut satırından nasıl belirleyeceğinizi, sonrasında aynı erişimi başka birine nasıl vereceğinizi ya da geri alacağınızı gösterir.

*Kendi sunucusunda barındırılan bir örneği işletenler için.*

## Neden bir komut gerekir

Kimse kaydolarak yönetici olmaz; bir hesap oluşturan ilk kişi bile. Aşağıdaki komutu çalıştırana kadar @doc(admin.overview, "yönetim alanı") herkese “bulunamadı” yanıtı verir.

Komut yalnızca zaten var olan bir hesapta çalışır; bu yüzden önce kendi hesabınızı, başkalarının yaptığı gibi oluşturursunuz.

:::note
Tek istisna örnek hesaptır. Üretimde olmayan bir örnekte veritabanını örnek verilerle doldurmak Monica Geller’ı oluşturur ve onu yönetici yapar.
:::

## İlk yöneticiyi belirleyin

::::steps
:::step title="Hesabınızı oluşturun"
Örneğinizi bir tarayıcıda açın ve kaydolun. @doc(start.create-account) size bunu adım adım gösterir.
:::

:::step title="Komutu çalıştırın"
Sunucuda, Monica’nın kurulu olduğu klasörden, komutu kaydolduğunuz adresle çalıştırın:

```
php artisan monica:make-administrator --email=monica.geller@centralperk.example
```

Tek seçenek `--email` seçeneğidir. Adresteki büyük harfler önemli değildir.
:::

:::step title="Yönetim alanını açın"
Monica’yı tarayıcınızda yeniden yükleyin. Üst çubukta, **Hesap ayarları** düğmesinin yanında artık bir **Yönetim alanı** düğmesi durur. Onu seçin.
:::
::::

İşe yaradığında komut size adınızla yanıt verir:

```
Monica Geller now administers this instance.
```

İki durumda reddeder ve ikisinde de hiçbir şeyi değiştirmez:

| Komutun yanıtı | Anlamı |
| --- | --- |
| `Nobody on this instance uses the address rachel.green@fortunata.example.` | Hiçbir hesapta bu adres yok. Yazımı denetleyin ya da önce kaydolun. |
| `Monica Geller already administers this instance.` | O kişi zaten yönetici. |

## Başka birine yönetici erişimi verin

İçeri girdikten sonra komut satırına artık ihtiyacınız yok. Kişinin örneğinizde zaten bir hesabı olmalıdır, çünkü yönetim alanına dışarıdan kimse davet edilmez.

::::steps
:::step title="Yöneticiler listesini açın"
Yönetim alanında **Yöneticiler** öğesini seçin.
:::

:::step title="Erişimi vermeye başlayın"
**Yönetici ekle** altında **Yönetici erişimi ver** öğesini seçin.
:::

:::step title="Kişiyi belirtin"
**Adresi** alanına hesabının adresini yazın, ardından **Yetkiyi ver** öğesini seçin.
:::
::::

Kişi, bir sonraki sayfasından itibaren **Yönetim alanı** düğmesini görür. Liste, erişimi kimin ve ne zaman verdiğini gösterir. İlk yönetici için “konsoldan atandı” yazar.

Vermeden önce neyi verdiğinizi bilin. Bir yönetici herhangi bir hesabı arayabilir, devre dışı bırakabilir veya silebilir ve tüm örneğin nasıl davrandığını değiştirebilir. Bir kasanın içinde tutulanları göremez. @doc(admin.overview) sınırları anlatır.

Adres kimseye ait değilse form “Bu örnekte o adresi kullanan kimse yok.” yanıtını verir.

## Yönetici erişimini geri alın

:::warning
Erişimi geri almak hemen etkili olur. Kişi, zaten açık olan bir ekran da dahil, yönetim alanının her ekranını kaybeder.
:::

**Yöneticiler** ekranında kişinin yanındaki **Geri al** öğesini, ardından **Geri al** düğmesini seçin. Kişinin kendi hesabı ve içindeki her şey olduğu gibi kalır. Erişimi daha sonra yeniden verebilirsiniz.

İki kural, bir örneğin son yöneticisini kaybetmesini önler:

- Kendi erişiminizi geri alamazsınız. Satırınızda **Bu sizsiniz** yazar ve düğme bulunmaz. Bunu başka bir yönetici yapmalıdır.
- Listede yalnızca bir yönetici varken kimsenin yanında **Geri al** düğmesi görünmez ve ekran şunu söyler: “Bu sunucuda tek bir yönetici var, bu yüzden erişim kimseden geri alınamaz. Önce ikinci bir kişiye verin.”

Tek yönetici hesabına erişimi kaybederseniz komutu başka bir hesap için yeniden çalıştırın.

## Bir yönetici devre dışı bırakıldığında

Hesabı devre dışı bırakılmış bir yönetici (bkz. @doc(admin.accounts)) oturum açamaz, dolayısıyla yönetim alanına ulaşamaz. **Yöneticiler** listesinde **Giriş yapamaz** işaretiyle kalır. Erişimi geri alınmaz, korunur: hesabı yeniden etkinleştirilir etkinleştirilmez yeniden çalışır.

Aynı nedenle kendi hesabınızı da devre dışı bırakamazsınız.

Sonra, her alanın ne yaptığını görmek için @doc(admin.overview) sayfasını okuyun, ardından @doc(admin.configuration, "örnek ayarlarını") gözden geçirin.
