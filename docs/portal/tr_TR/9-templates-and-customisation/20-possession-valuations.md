---
id: customise.possession-valuations
title: Bir eşyanın değerini kaydedin
description: Bir eşyanın değerine ilişkin tahminleri, her birini kendi tarihiyle kaydedin ve değerinin yıllar içinde nasıl değiştiğini okuyun.
slug: bir-esyanin-degerini-kaydedin
section: sablonlar-ve-ozellestirme
last_updated: 2026-11-20
---

# Bir eşyanın değerini kaydedin

Değerleme, @doc(customise.possessions, "eşyalarınızdan") birinin belirli bir günde ne kadar değerli olduğunu ve bu rakamın nereden geldiğini söyler: kendi tahmininiz, bir ekspertiz, bir sigorta beyanı, bir müzayede sonucu, benzer bir ilan ya da aldığınız bir teklif. Tarihe göre en son değerleme, eşyanın şimdiki değeridir.

Monica Geller, büyükannesinin yüzüğünü 2019’da benzer yüzüklerin ilanlarına bakarak 1.500 dolar olarak tahmin etti. Mart 2026’da bir kuyumcu onu 2.100 dolar olarak değerlendirdi. İkisini de kaydeder ve ekspertiz yüzüğün güncel değeri olur.

Bir eşyayı açın ve bölümlerinin listesinde **Değerlemeler** seçeneğini seçin. Yanındaki sayı kaç değerleme içerdiğini söyler.

## Değerlemeler neden hiç düzenlenmez

Her değerleme kaydettiğiniz haliyle saklanır; böylece liste değerin yıllar içinde nasıl değiştiğini gösterir. Bir rakamı düzeltmek için eskisini değiştirmek yerine yeni bir değerleme kaydedin. Güncel olandan önceki bir tarihli değerleme geçmişe girer ve güncel değer olduğu yerde kalır.

Biri eşyaya bir rakam biçtiğinde her seferinde bir değerleme kullanın. Bir eşya eklerken verdiğiniz **Beyan edilen değer**, onu yenisiyle değiştirmenin maliyetidir; eşya bir değerleme içerdiğinde, güncel değerin gösterildiği her yerde değerleme onun yerini alır.

## Değerinin ne kadar olduğunu okuyun

Bölümün üst kısmı değeri yeniden gösterir:

- **Güncel değer**: en son değerlemenin tutarı, türü ve tarihiyle.
- **Önceki değerlemeye göre değişim**: kendisinden önceki değerlemeden bu yana ne kadar arttığı ya da azaldığı.
- **Sigortalanan tutar**: etkin @doc(customise.possession-insurance, "sigorta kaydının") neyi kapsadığı. Bu, güncel değerden azsa, ne kadar eksik olduğunu söyler.

İki tutar yalnızca aynı para biriminde olduklarında karşılaştırılır. Hiçbir şey dönüştürülmez.

Eşyanın **Genel bakış** bölümü aynı güncel değeri, nereden geldiğini ve nasıl değiştiğini, yeni bir tane kaydetmek için bir bağlantıyla birlikte gösterir. **Sigorta** bölümü de sigorta bedelini onunla karşılaştırır.

## Değerleme kaydedin

::::steps
:::step title="Formu açın"
**Değerlemeler** içinde **Değerleme kaydet** seçeneğini seçin. Eşyanın en üstünde **Düzenle**’nin yanındaki menüde de **Değerleme kaydet** seçeneğini seçebilirsiniz.

::screenshot{label="Nişan yüzüğünün Değerlemeler sayfası: Değerleme kaydet düğmesi ve üç değerlemelik geçmişi" src="1-possessions.valuations.index.webp"}
:::

:::step title="Rakamın nereden geldiğini söyleyin"
Bir **Tür**, rakamın geçerli olduğu **Tarih** ve ne kadar emin olduğunuzu biliyorsanız bir **Güven düzeyi** seçin: kesin, olası ya da belirsiz.
:::

:::step title="Tutarı girin"
**Tutar** ve **Para birimi** alanlarını doldurun. Altındaki bir satır değerlemenin neyi değiştirdiğini söyler: güncel değer olup olmadığını ve onu ne kadar kaydırdığını.
:::

:::step title="Kaydedin"
İsterseniz rakamı kimin verdiğini, nasıl verdiğini, bir referans numarası, doğrulanabileceği bir bağlantı, bir not ya da bir sertifika veya ilan ekleyin, ardından **Değerleme ekle** seçeneğini seçin.
:::
::::

Tür, tarih, tutar ve para birimi zorunludur.

## Geçmişi okuyun

Değerlemeler en yeni en başta olacak şekilde listelenir ve güncel değeri veren **Güncel değer** olarak işaretlenir. Her biri türünü, tarihini, kimin verdiğini, tutarını ve bir öncekine göre nasıl değiştiğini, ardından güven düzeyini, yöntemini, referansını, kaynak bağlantısını, notunu ve kendisine iliştirilen belgeleri verir.

## Birini silin

Bir değerlemeyi yalnızca yanlışlıkla kaydedildiyse, örneğin iki kez girildiyse silin. **Sil** seçeneğini seçin; uyarı, o gittiğinde güncel değerin ne olacağını söyler.

:::warning
Bir değerlemeyi silmek geri alınamaz ve ona iliştirilen belgeler de onunla birlikte gider.
:::

Onaylamak için yeniden **Sil** seçeneğini seçin ya da olduğu gibi bırakmak için **Kalsın** seçeneğini seçin. Bir eşyayı silmek değerlemelerini de siler.

## API’den veya bir asistandan

Değerlemeler ayrıca [API başvurusu](/docs/api) üzerinden ve [MCP kılavuzu](/docs/mcp)nda anlatıldığı gibi bağlanan bir asistanla listelenebilir, kaydedilebilir ve silinebilir.
