---
id: customise.possession-types
title: Sahip olduğunuz şeyleri tanımlayın
description: Sahip olduğunuz şeylerin türlerini ve her türün taşıdığı ayrıntıları ayarlayın; hesabınızın her kasası tarafından paylaşılır.
slug: esya-turleri
section: sablonlar-ve-ozellestirme
last_updated: 2026-12-20
---

# Sahip olduğunuz şeyleri tanımlayın

Eşya türü, sahip olduğunuz bir şeyin türüdür; örneğin **Kitaplar**, **Arabalar** ya da **Müzik aletleri**. O türden bir şeyin hangi ayrıntıları taşıdığını söyler: bir yazar, bir plaka numarası, bir akort. Türler hesabınıza aittir, bu yüzden her kasa aynılarını görür.

Ayarlarınızı açın ve **Eşyalar** altından **Eşya türleri**’ni seçin.

## Başlangıçta sahip olduğunuz türler

Hesabınız, her biri kendine uygun alanlar ve türüne ait bir simgeyle, 25 hazır tür ile gelir: **Kitaplar**, **Çizgi romanlar**, **Vinil plaklar**, **Madeni paralar**, **Şarap**, **Arabalar**, **Bisikletler**, **Beyaz eşya**, **Elektronik ve bilgisayar**, **Mobilya**, **Takı**, **Müzik aletleri**, **Konutlar** ve daha fazlası. **Diğer**’in hiç alanı yoktur; başka hiçbir yere uymayan her şey içindir.

Kaydolurken seçtiğiniz dilde yazılmışlardır. Oluşturduğunuz her tür gibi sizindirler: yeniden adlandırın, alanlarını değiştirin ya da ihtiyacınız olmayanları silin. Sildiğiniz bir tür geri gelmez.

Bir tür, bir şeyin türünü anlatır. Şeylerin nerede tutulduğu ise ayrı @doc(customise.locations, "konumlar") listesidir; şeylerin kendileri ise @doc(customise.possessions, "eşyalarınız") olur.

## Bir tür ekleyin

::::steps
:::step title="Oluşturun"
**Yeni tür**’ü seçin. **Adsız tür** adlı bir tür açılır.
:::

:::step title="Adlandırın"
**Ad** alanına `Ofis ekipmanı` yazın, ardından alandan çıkın. **Renk** altından bir renk ve **Simge** altından bir simge seçin. Simgesi olmayan bir tür boş bir sayfa gösterir.
:::

:::step title="Alanlarını ekleyin"
**Alan ekle**’yi seçin. Bir metin alanı görünür; ona `Seri numarası` adını verin. `Durum` için yeniden **Alan ekle**’yi seçin, **Tür**’ünü **Listeden seçim** yapın ve `Yeni`, `Kullanılmış` ve `Bozuk` seçeneklerini ekleyin.

::screenshot{label="Elektronik ve bilgisayar eşya türü; adı, rengi ve simgesi ile alan grupları, alanları ve türleri görünüyor" src="1-settings.possessionTypes.edit.webp"}
:::
::::

Her değişiklik, bir alandan çıkar çıkmaz kaydedilir. Basılacak bir düğme yoktur.

## Alanları gruplayın

Bir türün çok alanı olduğunda onları bir ad altında toplayın. **Grup ekle**’yi seçin, ona `Satın alma` adını verin, ardından içine `Fiyat` ve `Mağaza` eklemek için grubun üzerindeki artı düğmesini kullanın.

Bir grubu ya da alanı yukarı ve aşağı düğmeleriyle taşıyın. Bir alan kendi grubunun alanları arasında ya da tek başına duran alanlar arasında taşınır.

Bir grubu kaldırmak alanlarını korur. Zaten orada olanların ardından, tek başına duran alanlar olurlar.

## Alan türleri

| Tür | Ne tutar |
| --- | --- |
| Metin | Bir seri numarası gibi birkaç sözcük |
| Sayı | Bir güç değeri gibi bir miktar |
| Yıl | Bir üretim yılı gibi bir yıl |
| Tarih | Bir garantinin bitişi gibi bir gün |
| Evet ya da hayır | İki yanıttan biri |
| Listeden seçim | Yazdığınız seçeneklerden biri |
| Birden beşe puan | Bir puan |

## Bir türü paylaşın ya da yedekleyin

Dosyasını görmek için bir tür üzerinde **JSON olarak dışa aktar**’ı seçin. Kopyalayın ya da indirin. Dosya, türün adını, rengini, simgesini, gruplarını ve alanlarını içerir; sahip olduğunuz bir şey hakkında yazdığınız hiçbir şeyi içermez.

Bir dosya içe aktarmak için tür listesinde **JSON içe aktar**’ı seçin, dosyayı yapıştırın ve **Bu dosyayı denetle**’yi seçin. Monica, herhangi bir şey oluşturulmadan önce bulduğu her sorunu listeler. İçe aktarılabilen bir dosya yeni bir tür olarak gelir ve zaten sahip olduğunuz türler olduğu gibi kalır.

## Bir türü silin

Bir türün altında **Bu türü sil**’i seçin. Grupları ve alanları onunla birlikte gider; o türden her eşya da, tuttuğu ayrıntılarla birlikte. Bu geri alınamaz.
