---
id: export.vcard
title: Bir kişiyi vCard olarak dışa aktarın
description: Tek bir kişiyi, herhangi bir adres defterinin içe aktarabileceği bir .vcf dosyası olarak indirin; bir kez teslim etmek için.
slug: bir-kisiyi-vcard-olarak-disa-aktarin
section: paylasma-disa-aktarma-ve-esitleme
last_updated: 2026-12-20
---

# Bir kişiyi vCard olarak dışa aktarın

vCard, `.vcf` ile biten ve her adres defterinin okuyabildiği küçük bir dosyadır: bir telefondaki kişiler uygulaması, bir e-posta programı ya da Monica’nın başka bir kopyası. Bir kişiyi bir kez teslim etmek ya da birini silmeden önce bir kopyasını saklamak istediğinizde dışa aktarın.

## Bir kişiyi dışa aktarın

::::steps
:::step title="Kişiyi açın"
Dışa aktarmak istediğiniz kişinin sayfasını açın, örneğin Joey Tribbiani.
:::

:::step title="Dışa aktarın"
**Kişiyi düzenle** düğmesinin yanındaki menüyü açın ve **vCard olarak dışa aktar**’ı seçin. Tarayıcınız, kişinin adını taşıyan bir dosya indirir, örneğin `joey-tribbiani.vcf`.

::screenshot{label="Joey Tribbiani’nin sayfasının üst kısmı: Kişiyi düzenle düğmesi ve yanındaki menü düğmesi" src="1-contacts.show.webp"}
:::

:::step title="Başka yerde açın"
Dosyayı kişiyi alacak cihazda ya da programda açın. Çoğu adres defteri onu hemen içe aktarır.
:::
::::

## Dosyada neler var

Dosya, bir adres defterinin anladıklarını içerir: ad, takma ad, doğum günü ve diğer yıllık tarihler, e-posta adresleri, telefon numaraları, posta adresleri, web sitesi, kategoriler ve fotoğraf. Monica’da yazdığınız diğer her şey, örneğin notlar, ilişkiler ve etkinlikler, Monica’da kalır.

:::warning
Dosya, hassas olarak işaretlediğiniz alanları içerir. Onu alan herkes bunları okuyabilir. Yalnızca bazı ayrıntıları paylaşmak için bunun yerine @doc(sharing.create-link, "bir paylaşım bağlantısı") kullanın.
:::

## Birden fazla kişi

- **Bir grup.** Bir grubun sayfasında **Birini ekle** seçeneğinin yanındaki menüyü açın ve **vCard olarak dışa aktar** seçeneğini seçin. Dosyada grubun kendi kartı, ardından içindeki her kişi için bir kart bulunur.
- **Bir kasanın tamamı ya da hesabınızın tamamı.** Ayarlarınızdaki **Dışa aktar** ya da kasanın ayarlarındaki **Bu kasayı dışa aktar**, bir vCard değil, bir `.json` dosyası olan bir Monica dışa aktarması hazırlar; onu yedi gün boyunca indirebilirsiniz.

Bir kişi dosyasını içeri almak için @doc(import.vcard) sayfasını izleyin. Bir telefondan kişi almak ya da bir telefonu ve bir kasayı sürekli eşitlenmiş tutmak için [CardDAV ve CalDAV](/docs/carddav)’ı kurun. İki yönde de çalışır.

## Sonraki adımlar

- Sürekli eşitleme için @doc(integrations.overview, "Monica’yı diğer araçlara bağlayın").
