---
id: customise.possession-conditions
title: Eşyalarınızın hangi durumda olduğunu belirtin
description: Bir eşyanın bulunabileceği durumları, en iyiden en kötüye, her biri kendi rengiyle belirleyin.
slug: esyalarinizin-hangi-durumda-oldugunu-belirtin
section: sablonlar-ve-ozellestirme
last_updated: 2026-12-20
---

# Eşyalarınızın hangi durumda olduğunu belirtin

Eşya durumu, bir şeyin hangi halde olduğunu söyler: **Yeni**, **Kullanılmış**, **Bozuk**. Bir @doc(customise.possession-types, "tür") bir şeyin ne olduğunu, bir @doc(customise.locations, "konum") nerede olduğunu, bir @doc(customise.possession-tags, "anahtar kelime") onunla ilgili hatırlamak istediğinizi söyler; durum ise zamana ne kadar dayandığını söyler. Durumlar hesabınıza aittir, bu yüzden her kasa aynı listeyi kullanır.

Ayarlarınızı açın ve **Eşyalar** altında **Eşya durumları** seçeneğini seçin.

Hesabınız en iyiden en kötüye doğru altı durumla başlar: **Yeni**, **Yeni gibi**, **Kullanılmış**, **Yıpranmış**, **Hasarlı** ve **Bozuk**. Bunlar hesabınızı oluştururken kullandığınız dilde yazılmıştır ve hepsini değiştirebilir, taşıyabilir veya silebilirsiniz.

Bir eşyanın henüz kendi durumu yoktur. Liste, bir @doc(customise.possession-maintenance, "bakım işinden") önceki ve sonraki durumu, ayrıca bir @doc(customise.possession-loans, "ödünç verme") sırasında eşyanın hangi durumda çıkıp hangi durumda döndüğünü kaydederken sunulur.

## Durum ekleyin

::::steps
:::step title="Ona ad verin"
**Durum ekle** altında, **Ad** alanına `Kusursuz` yazın. Bir durum en fazla 50 karakter olabilir.

::screenshot{label="Eşya durumları ekranı: Yeni’den Bozuk’a kadar durumların listesinin üstünde Durum ekle formu" src="1-settings.possessionConditions.index.webp"}
:::

:::step title="Simgesini ve rengini seçin"
Bir şekil seçmek için **Simge** seçeneğini, simgesiz bırakmak için **Simge yok** seçeneğini seçin. Sekiz renkten birini seçmek için **Renk** seçeneğini seçin. Aşağıdaki önizleme durumun nasıl görüneceğini gösterir.
:::

:::step title="Ekleyin"
**Durumu ekle** seçeneğini seçin ya da Enter tuşuna basın. Durum, **Durumlarınız** altındaki listenin sonuna katılır.
:::
::::

İki durum, büyük harfleri farklı yazılsa bile aynı adı taşıyamaz: listede **Kullanılmış** varken `kullanılmış` reddedilir.

## Onları sıraya koyun

Liste en iyiden en kötüye doğru okunur ve sıra sizindir. Bir durumu tutamacından sürükleyerek başka bir yere bırakın ya da klavyeyle de çalışan **Yukarı taşı** ve **Aşağı taşı** düğmelerini kullanın. Taşımadan sonra odak, taşıdığınız durumda kalır.

## Durumu değiştirin veya silin

Bir durumu yeniden adlandırmak ya da simgesini veya rengini değiştirmek için üzerindeki **Düzenle** seçeneğini seçin, ardından **Değişiklikleri kaydet** seçeneğini seçin. **İptal et** ya da Escape tuşu onu olduğu gibi bırakır. Durum listedeki yerini korur.

Bir durumda **Sil** seçeneğini seçin ve onaylayın. Silme geri alınamaz ve ondan sonraki durumlar boşluğu kapatmak için yukarı kayar. Altısını da silerseniz, geri eklenmezler.

## API’den veya bir asistandan

Bu ekrandaki her şey, [API başvurusu](/docs/api) üzerinden ve [MCP kılavuzu](/docs/mcp)nda anlatıldığı gibi bağlanan bir asistanla da yapılabilir.
