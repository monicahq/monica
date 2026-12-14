---
id: vaults.settings
title: Bir kasanın adını, rengini, varsayılan şablonunu ve bölümlerini değiştirin
description: Bir kasayı yeniden adlandırın, rengini ve açıklamasını değiştirin, içindeki yeni kişilerin hangi şablonla başlayacağını seçin ve hangi bölümleri göstereceğini seçin.
slug: bir-kasanin-adini-rengini-varsayilan-sablonunu-ve-bolumlerini-degistirin
section: kasalar
last_updated: 2026-11-25
---

# Bir kasanın adını, rengini, varsayılan şablonunu ve bölümlerini değiştirin

Her kasanın kendi ayarları vardır: adı, rengi, içindeki yeni kişilerin hangi şablonla başladığı ve hangi bölümleri gösterdiği.

Bu ayarlar **Genel** sekmesi altındadır. Yanındaki **Çöp kutusu** sekmesi, kasadan sildiklerinizi tutar: onu @doc(vaults.trash) açıklar.

Onları açmak için kasaya gidin ve kenar çubuğundaki **Kasa ayarları** seçeneğini seçin.

::screenshot{label="Kişisel kasanın Kasa ayarları ekranı: Bu kasanın adı, Yeni bir kişinin neyle başladığı, Bu kasa neyi gösteriyor ve Bu kasayı sil" src="1-vaults.settings.index.webp"}

## Yeniden adlandırın ya da rengini değiştirin

::::steps
:::step title="Ayrıntıları değiştirin"
**Bu kasanın adı** içinde **Ad**, **Açıklama** ya da **Renk** alanını değiştirin.
:::

:::step title="Kaydedin"
O panelin altındaki **Değişiklikleri kaydet** seçeneğini seçin.
:::
::::

Monica **Kasa kaydedildi** der. Yeni ad ve renk, kasa değiştiricide ve **Kasalarınız** üzerinde hemen görünür. Kasanın içindeki hiçbir şey değişmez.

## Yeni bir kişinin neyle başlayacağını seçin

Bir şablon, bir kişinin sayfasının hangi sekmeleri, bölümleri ve alanları içereceğine karar verir. Her kasanın yeni kişiler için bir varsayılan şablonu vardır ve **Birini ekle**, formda başka birini seçmediğiniz sürece onu kullanır. Şablonları @doc(concepts.model) açıklar.

::::steps
:::step title="Şablonu seçin"
**Yeni bir kişinin neyle başladığı** altında **Varsayılan şablon** listesini açın. Liste, kişi şablonlarınızın her birinin yayımlanmış sürümlerini gruplar ve en yenisini **(en son)** ile işaretler.
:::

:::step title="Kaydedin"
O panelin altındaki **Değişiklikleri kaydet** seçeneğini seçin.
:::
::::

Monica **Şablon kaydedildi** der. Yalnızca bundan sonra eklediğiniz kişiler onunla başlar: kasada zaten bulunan kişiler yazıldıkları şablonu korur. Onlardan birini başka bir sürüme taşımak için @doc(contacts.edit) sayfasına bakın.

Listede yalnızca yayımlanmış sürümler görünür. Üzerinde çalışmaya devam ettiğiniz bir taslak, yayımlayana kadar sunulmaz.

Bir kasanın varsayılan olarak kullandığı bir şablonu silerseniz kasa şablonsuz kalır. Yeni bir kişi formu bu durumda, burada başka bir varsayılan seçene kadar **Bu kasanın, yeni kişilerin başlayacağı bir şablonu yok** der.

## Kasanın hangi bölümleri göstereceğini seçin

Bir kasanın kenar çubuğunda **Panel**, **Hatırlatıcılar** ve **Kasa ayarları**’nın altında üç bölüm vardır:

| Bölüm | Neyi içerir |
| --- | --- |
| **Kişiler** | Kasanın kişileri, icat ettiğiniz kayıt türleri ve grupları |
| **Eşyalar** | Kasanın eşyaları. Yalnızca hesabınızda bir eşya türü olduğunda görünür |
| **Bilgi** | Kasanın notları ve listeleri |

Bu kasada bunlardan birini hiç kullanmıyorsanız gizleyebilirsiniz.

::::steps
:::step title="Anahtarları çevirin"
**Bu kasa neyi gösteriyor** altında kullanmadığınız her bölümü kapatın. Her anahtarın yanındaki sözcük **Gösteriliyor** ya da **Gizli** der.
:::

:::step title="Kaydedin"
O panelin altındaki **Değişiklikleri kaydet** seçeneğini seçin.
:::
::::

Monica **Kasa kaydedildi** der. Gizlenen bölümler bu kasanın kenar çubuğundan çıkar ve gizlenen bir **Kişiler** bölümü aramadan da çıkar: bu kasanın kişileri ne kasanın aramasında ne de tüm kasalarda arama yaptığınızda bulunur. Diğer kasalarınızın kenar çubukları etkilenmez.

Bir bölümü gizlemek hiçbir şeyi silmez ve bir şeyi gizli tutmanın yolu hiçbir zaman değildir:

- Bir kişi, bir eşya ya da bir not hâlâ bir bağlantıdan, bir hatırlatıcıdan ya da bir yer imi üzerinden açılır.
- API ve bağladığınız asistanlar, bölümdeki her şeyi hâlâ okur ve değiştirir.
- Anahtarı yeniden açıp kaydetmek, bölümü olduğu gibi geri getirir.

## Sonraki adımlar

- Artık ihtiyacınız olmayan bir @doc(vaults.delete, "kasayı silin").
- Yeni varsayılanla @doc(contacts.add, "bir kişi ekleyin").
