---
id: customise.profile-types
title: Bir profil türü oluşturun
description: Yerleşik Hayvanlar’ın yanında, bitkiler ya da şirketler gibi kişi olmayan şeyler için bir profil türü oluşturun.
slug: profil-turleri
section: sablonlar-ve-ozellestirme
last_updated: 2026-12-20
---

# Bir profil türü oluşturun

Profil, bir kişi olmayan bir şeyin kaydını tutar. Monica size tek bir türle başlar: **Hayvanlar**. **Bitkiler** ya da **Şirketler** gibi başkalarını oluşturabilirsiniz. @doc(profiles.add) profilleri, @doc(concepts.model) ise kişilerle nasıl bir araya geldiklerini açıklar.

Ayarlarınızı açın ve **Kişiler ve türler** altından **Kişiler ve daha fazlası**’nı seçin. **Kişiler** ilk sırada listelenir ve **Yerleşik** olarak işaretlidir: her kasanın tuttuğu türdür ve silinemez.

## Bir profil türü oluşturun

::::steps
:::step title="Formu açın"
**Profil türü oluştur**’u seçin.
:::

:::step title="Adlandırın"
**Ad, tekil** alanına `Bitki`, **Ad, çoğul** alanına `Bitkiler` yazın. Boş bırakırsanız **Slug** addan üretilir.

::screenshot{label="Tekil ve çoğul adlar, slug, simge ve renk seçicileri ile kullanılabilirlik onay kutusu içeren Kayıt türü oluştur formu" src="1-settings.entityTypes.new.webp"}
:::

:::step title="Görünümünü seçin"
Bir **Simge** ve bir **Renk** seçin. Bunlar bu profil türünü kasanın kenar çubuğunda işaretler.
:::

:::step title="Oluşturun"
**Bu türde yeni kayıtlar oluşturulabilir**’i açık bırakın ve **Türü oluştur**’u seçin.
:::
::::

Monica **Tür oluşturuldu** der.

:::note
Yeni bir profil türü, şablonlarından biri yayımlandığında her kasanın kenar çubuğunda görünür. O zamana kadar yeni bir profilin temel alacağı hiçbir şey yoktur, bu yüzden tür görünmez kalır.
:::

Kaydedildikten sonra bir profil kendi listesinde görünür ve kendi sayfasında açılır; orada onu okuyabilir ve düzeltebilirsiniz. @doc(profiles.add) bunun nasıl yapıldığını gösterir.

## Sıralayın, kapatın ya da silin

- **Sıralayın.** Türlerin kasanın kenar çubuğunda görünme sırasını değiştirmek için bir satırı sürükleyin.
- **Kapatın.** Türün üzerinde **Bu türde yeni kayıtlar oluşturulabilir**’i kapatın. Kimse yenisini ekleyemez ve mevcut profiller kalır.
- **Silin.** **Bu türü sil**’i, ardından **Türü sil**’i seçin. Bu yalnızca o türden hiçbir profil yokken çalışır. Aksi halde Monica **Tür hâlâ kayıtlar içeriyor ve kalıyor** der ve onun yerine kapatmayı önerir.

## Sonraki adımlar

- @doc(profiles.add, "Bir evcil hayvanın kaydını tutun").
