---
id: customise.possession-transactions
title: El değiştirenleri kaydedin
description: Bir eşya için para ya da mülkiyetin el değiştirdiği her anı kaydedin ve edinme bilgisinin bunlardan nasıl okunduğunu görün.
slug: el-degistirenleri-kaydedin
section: sablonlar-ve-ozellestirme
last_updated: 2026-11-20
---

# El değiştirenleri kaydedin

İşlem, @doc(customise.possessions, "eşyalarınızdan") biri için para ya da mülkiyetin el değiştirdiği bir andır: satın aldığınız gün, ödediğiniz kargo, size gelmesini sağlayan miras, onu sizden alıp götüren satış.

Monica Geller, 299 dolara artı 24 dolar vergiyle bir stand mikser aldı, kargosu için 15 dolar ödedi ve daha sonra 40 dolarlık bir onarım ücreti ödedi. İşlem olarak kaydedildiğinde eşyanın sayfası ona onu ne zaman edindiğini, kendisine neye mal olduğunu ve o günden beri neye mal olduğunu söyler.

Bir eşyayı açın ve bölümlerinin listesinde **İşlemler** seçeneğini seçin. Yanındaki sayı kaç işlem içerdiğini söyler.

## Neden önemli

İlk satın alma, takas, alınan hediye veya miras eşyanın **edinme** işlemidir. Bölümün üst kısmı bunu yeniden gösterir:

- **Edinme**: gün, nasıl ve kimden.
- **Edinme fiyatı**: o işlemin toplamı, kendi para biriminde.
- **Edinmeden beri maliyetler**: o günden itibaren harcanan ücretler, vergiler, kargo ve diğer paralar, varsa iadeler düşülmüş olarak.

Eşyanın kendisine hiçbir şey kopyalanmaz; bu yüzden işlemi düzeltmek üçünü de düzeltir. Eşyanın **Genel bakış** bölümü **Edinme** ve **Kimden** satırlarını aynı işlemden okur.

Tutarlar asla dönüştürülmez. Edinmeden farklı bir para birimindeki maliyetler **Edinmeden beri maliyetler** dışında bırakılır ve altındaki satır kaç tanesinin dışarıda kaldığını söyler.

## İşlem kaydedin

::::steps
:::step title="Formu açın"
**İşlemler** içinde **İşlem ekle** seçeneğini seçin.

::screenshot{label="Nişan yüzüğünün İşlemler sayfası: İşlem ekle düğmesi ve listelenmiş Tiffany satın alması" src="1-possessions.transactions.index.webp"}
:::

:::step title="Ne olduğunu söyleyin"
Bir **Tür** seçin. Satın alma, satış, takas, alınan hediye, verilen hediye ve miras kimin sahip olduğunu değiştirir; iade, ücret, vergi, kargo ve diğerleri yalnızca parayı hareket ettirir. Sonraki alanın adı buna göre değişir; örneğin satın alma için **Satıcı**.
:::

:::step title="Rakamları girin"
Bildiğiniz **Tutar**, **Vergi**, **Ücretler** ve **Kargo** alanlarını doldurun ve içinde oldukları **Para birimi**’ni seçin. Aşağıdaki satır yazdıkça bunları toplar. **Toplam** alanını yalnızca gerçek toplam bu toplamdan farklıysa doldurun.
:::

:::step title="Kaydedin"
İsterseniz bir tarih, bir referans numarası, doğrulanabileceği bir bağlantı ya da bir not ekleyin, ardından **İşlem ekle** seçeneğini seçin.
:::
::::

Yalnızca tür zorunludur; bir rakam girdiğinizde bir para birimi de zorunlu olur. Tarihsiz ya da fiyatsız hatırlanan bir miras da kaydedilmeye değerdir: **Tarih bilinmiyor** olarak görünür ve en eski sayılır.

## Listeyi okuyun

Liste en yeni işlemi en başta gösterir. **Mülkiyet değişiklikleri** satın almaları, satışları, hediyeleri, takasları ve mirasları gösterir; **Tüm işlemler** ücretleri, vergileri, kargoyu ve iadeleri de ekler. Her işlem toplamını ve ona nasıl ulaşıldığını, dört rakamını, notunu, referansını ve bağlantısını, ne zaman eklendiğini ve en son ne zaman değiştirildiğini verir. Edinme işlemi bir **Edinme** işareti taşır.

## Faturayı veya makbuzu saklayın

Bir işlem eklerken **Fatura veya makbuz** altından ya da zaten kaydedilmiş bir işlemde **Bir fatura veya makbuz iliştir** altından bir dosya seçin, ardından **İliştir** seçeneğini seçin. Her belge adını, türünü ve boyutunu gösterir ve seçtiğinizde açılır. Bir belge hesabınızın depolama alanından sayılır.

Birini kaldırmak için yanındaki **Kaldır** seçeneğini seçin ve onaylayın. Bir işlemi silmek belgelerini de kaldırır.

## Birini düzeltin veya silin

Bir işlemi formda açmak için üzerindeki **Düzenle** seçeneğini seçin, ihtiyacınız olanı değiştirin ve **Değişiklikleri kaydet** seçeneğini seçin.

:::warning
Bir işlemi silmek geri alınamaz. Silinen işlem edinme işlemiyse, sonraki en eski satın alma, takas, alınan hediye veya miras onun yerini alır ve uyarı, siz onaylamadan önce onu adıyla belirtir.
:::

**Sil** seçeneğini seçin, uyarıyı okuyun, sonra yeniden **Sil** seçeneğini seçin ya da olduğu gibi bırakmak için **Kalsın** seçeneğini seçin. Bir eşyayı silmek işlemlerini de siler. Silinen bir işleme bağlı bir @doc(customise.possession-provenance, "menşei olayı") bağlantısız olarak kalır.

## İşlemlerden önce kaydedilen eşyalar

Daha önce satın alınmış, hediye, miras veya yapılmış olarak kaydedilen bir eşya, bunu söyleyen, taşıdığı tarihli ve kimden geldiğini belirten tek bir işlem içerir. Hiçbir rakam kaydedilmediği için rakamları yoktur: fiyatı eklemek için işlemi düzenleyin.

## API’den veya bir asistandan

İşlemler ayrıca [API başvurusu](/docs/api) üzerinden ve [MCP kılavuzu](/docs/mcp)nda anlatıldığı gibi bağlanan bir asistanla listelenebilir, kaydedilebilir, değiştirilebilir ve silinebilir; belgeleri de iliştirilip kaldırılabilir.
