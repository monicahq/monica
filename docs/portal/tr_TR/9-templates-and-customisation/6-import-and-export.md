---
id: templates.import-export
title: Bir şablonu dosya olarak paylaşın
description: Bir şablonu ya da tek bir bölümü dosya olarak dışa aktarın ve başka bir hesaba ya da örneğe içe aktarın.
slug: sablonu-dosya-olarak-paylasin
section: sablonlar-ve-ozellestirme
last_updated: 2026-12-20
---

# Bir şablonu dosya olarak paylaşın

Bir şablonu ya da tek bir bölümü dosya olarak dışa aktarın ve başka bir hesaba, monicahq.com’a ya da başka herhangi bir örneğe içe aktarın. Bunu, oluşturduğunuz bir şablonu yeni bir hesaba taşımak, tek bir kişiye vermek ya da doğrusunu bulmanızın uzun sürdüğü bir yapının kopyasını saklamak için kullanın.

## Bir dosya neyi içerir

Dosya yalnızca yapıyı içerir: her sayfa, bölüm ve alan, düzenlediğiniz sırayla, ve alanların seçeneklerini aldığı değer listeleri. Kişileri, notları, hatırlatıcıları, dosyaları ya da fotoğrafları asla içermez. **Takma ad** adlı bir alan dışa aktarılır; içine yazdığınız takma adlar aktarılmaz.

:::note
Etiketler dosyayla birlikte gider. Bir alana birinin adını verdiyseniz, dosya elinizden çıkmadan önce yeniden adlandırın.
:::

## Bir şablonu dışa aktarın

Yalnızca yayımlanmış bir sürümü olan bir şablon dışa aktarılabilir.

::::steps
:::step title="Paylaşma ekranını açın"
Şablonu ayarlarınızda açın, **Yeni bir sürüm oluştur**’un menüsünü açın ve **Pazar yerinde paylaş**’ı seçin; pazar hesabınızda açık değilse bu **Şablonu dışa aktar** olarak görünür. Şablonunuzun adını taşıyan **Arkadaşlar paylaş** ekranı, paylaşmanın iki yolunu sunar.
:::

:::step title="Dosyayı açın"
**Bir dosya dışa aktar** içinde, önce dosyayı okumak için **İçinde ne olduğunu gör**’ü ya da doğrudan ona gitmek için **Şablonu dışa aktar**’ı seçin.

::screenshot{label="Temel kişi’nin Paylaş ekranı; Bir dosya dışa aktar, Pazar yerinde yayımla ve Her iki durumda da ayrılmayanlar bölümleriyle" src="1-settings.templateShare.index.webp"}
:::

:::step title="Saklayın"
Kaydetmek için **Dosyayı indir**’i ya da **Panoya kopyala**’yı seçin.
:::
::::

Dosya, şablonun adını ve sürümünü taşıyan bir JSON dosyasıdır; örneğin `arkadaslar-v1.json`.

## Tek bir bölümü dışa aktarın

Yayımlanmış bir bölüm, birinin zaten sahip olduğu bir şablona eklenmek üzere tek başına yola çıkabilir. Oluşturucuda bölüm üzerinde **Bu bölümü paylaş**’ı seçin, ardından aynı şekilde dışa aktarın.

## Bir şablonu içe aktarın

::::steps
:::step title="İçe aktarma ekranını açın"
**Şablonlar** içinde **Bir dosya içe aktar**’ı seçin.
:::

:::step title="Dosyayı yapıştırın"
`.json` dosyasını bir metin düzenleyicide açın, tamamını kopyalayın ve dıştaki küme parantezleri dahil **Dosya** alanına yapıştırın.

::screenshot{label="Dosyayı yapıştırmak için kutu ve Bu dosyayı denetle düğmesiyle Şablon içe aktar ekranı" src="2-settings.templateImport.new.webp"}
:::

:::step title="Denetleyin"
**Bu dosyayı denetle**’yi seçin. Monica dosyayı hiçbir şeyi içe aktarmadan okur ve ya alacağı adı, yapısını ve getirdiği değer listelerini gösteren **Bu dosya içe aktarılabilir** der, ya da nedenini veren **Bu dosya içe aktarılamaz** der.
:::

:::step title="İçe aktarın"
**Taslak olarak içe aktar**’ı seçin.
:::
::::

Monica **Şablon içe aktarıldı** der. Taslak olarak gelir ve siz @doc(templates.change) sayfasında gösterildiği gibi yayımlayana kadar hiçbir kişiye sunulmaz. İçe aktarmak, zaten sahip olduğunuz hiçbir kişiye asla dokunmaz.

## Dosya, sahip olduklarınızla karşılaştığında

- **Ad**, aynı adda bir şablonunuz olsa bile olduğu gibi korunur. Slug alınmışsa sonuna bir sayı eklenir; örneğin `arkadaslar-2`.
- Aynı anahtarla zaten sahip olduğunuz bir **değer listesi**, iki kez oluşturulmak yerine yeniden kullanılır.
- Zaten sahip olduğunuz bir **profil türü** yeniden kullanılır. Eksik olan oluşturulur.
- **Bölümler** her zaman yeni oluşturulur.

## Tek bir bölümü içe aktarın

Bir bölüm, bir taslağın sayfasına içe aktarılır. Taslağı oluşturucuda açın, ait olduğu sayfaya gidin ve **Bir bölüm içe aktar**’ı seçin. Gerisi bir şablonla aynı çalışır: yapıştırın, denetleyin, sonra **Bu sayfaya koy**. Sayfanın sonuna yerleşir.

## Sonraki adımlar

- Herkesle paylaşım hakkında @doc(marketplace.overview) sayfasını okuyun.
