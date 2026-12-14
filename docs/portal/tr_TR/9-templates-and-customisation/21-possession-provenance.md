---
id: customise.possession-provenance
title: Bir eşyanın nereden geldiğini kaydedin
description: Bir eşyanın nerede yapıldığını, kimlerin sahip olduğunu ya da elinde tuttuğunu ve neyin bunu kanıtladığını, gerçekleştikleri sırayla kaydedin.
slug: bir-esyanin-nereden-geldigini-kaydedin
section: sablonlar-ve-ozellestirme
last_updated: 2026-11-20
---

# Bir eşyanın nereden geldiğini kaydedin

@doc(customise.possessions, "Eşyalarınızdan") birinin menşei onun hikâyesidir: nerede yapıldığı, kimlerin sahip olduğu, kimlerin bir süre elinde tuttuğu ve neyin bunu kanıtladığı. Bu hikâyenin her anı bir olaydır ve olaylar gerçekleştikleri sırayla okunur.

Monica Geller büyükannesinin yüzüğünü saklıyor. Yüzük 1940 civarında New York’ta yapıldı, büyükannesi onu 1985’te annesine bıraktı ve annesi onu 2001’de düğünü için ona verdi. Bir kuyumcu 2026’da özgünlüğünü onayladı. Bu dört olaydır: bir menşe, bir miras, bir hediye ve bir özgünlük doğrulaması.

Bir eşyayı açın ve bölümlerinin listesinde **Menşei** seçeneğini seçin. Yanındaki sayı kaç olay içerdiğini söyler.

## Buraya ne girer, ne girmez

Menşei, eşyanın kimlerin elinde olduğunu ve bunun nasıl bilindiğini kaydeder. Para içermez. Bir an bir şeye mal olduysa, örneğin bir satın almaysa, fiyatı bir @doc(customise.possession-transactions, "işlem") olarak kaydedin ve olayı ona bağlayın. Olay o zaman işlemin toplamını gösterir ve bir fiyat asla iki kez yazılmaz.

Hikâyeyi anlatan her şey için bir olay kullanın: menşe, bir satın alma, bir hediye, bir miras, bir satış, başkasının yanında geçirilen bir süre, bir kayıp ve bir geri bulunma, bir sertifika, bir sergi, bir katalogda anılma.

## Hikâyeyi okuyun

Bölümün üst kısmı olayları özetler:

- **Menşe**: eşyanın nerede yapıldığı, menşe olayından okunur; tarihi ve doğrulanıp doğrulanmadığıyla birlikte.
- **Sahiplik zinciri**: kaç sahibin bilindiği, sırayla adlarıyla. Bunlar sahiplik olaylarının **Kime** alanından gelir.
- **Doğrulandı**: kaç olayın bir kayıtla desteklendiği ve kaçının yalnızca hafızaya dayandığı.

Olaylar, en eskisi önce olmak üzere izler. Tarihi bilinmeyen bir olay en sona gelir. Her biri tarihini, türünü, doğrulanıp doğrulanmadığını, başlığını, kimden kime ve nerede geçtiğini ve varsa açıklamasını, referansını ve kaynak bağlantısını verir. Bağlı bir olay ayrıca işlemini ve neye mal olduğunu gösterir; **İşlemler** bölümünü açmak için onu seçin.

Listenin üstündeki **Tüm olaylar**, **Sahiplik**, **Zilyetlik** veya **Özgünlük** seçeneğini seçerek bir seferde bir türü görün.

## Olay ekleyin

::::steps
:::step title="Formu açın"
**Menşei** içinde **Olay ekle** seçeneğini seçin.

::screenshot{label="Nişan yüzüğünün Menşei sayfası: Olay ekle düğmesi ve listelenmiş üç olay" src="1-possessions.provenance.index.webp"}
:::

:::step title="Ne olduğunu söyleyin"
Bir **Tür** seçin, isterseniz ona bir **Başlık** verin. Boş bırakılırsa olay, türünün adını alır.
:::

:::step title="Ne zaman olduğunu bildiğiniz kadar kesin söyleyin"
Bir **Tarih kesinliği** seçin: kesin bir tarih, ay ve yıl, bir yıl, yaklaşık bir yıl ya da bilinmiyor. Tarih alanı buna göre değişir ve yaklaşık bir yıl olan olay “Yaklaşık 1940” olarak okunur.

::screenshot{label="Menşei olayı formu: nişan yüzüğünün menşei ile doldurulmuş; New York’ta elle yapıldığı, yaklaşık 2000 yılı olarak girilmiş" src="2-possessions.provenance.edit.webp"}
:::

:::step title="Kimin elinde ve nerede olduğunu söyleyin"
**Kimden**, **Kime** ve **Konum** alanlarını, ne olduğunu ve nasıl bilindiğini anlatan bir açıklamayı, bir referans numarasını ve bir kaynak bağlantısını doldurun.
:::

:::step title="Bağlayın ve kaydedin"
An bir şeye mal olduysa bir **Bağlı işlem** seçin, bir belge, bir kayıt ya da bir uzman onu doğruluyorsa **Bu olay doğrulandı** seçeneğini işaretleyin, ardından **Olay ekle** seçeneğini seçin.
:::
::::

Yalnızca tür ve tarih kesinliği zorunludur. Yalnızca aile hafızası doğrulanmamış kalır: bir kayıt onu destekledikten sonra kutuyu işaretleyin.

## Bir olayı değiştirin veya silin

Bir olayı düzeltmek için üzerindeki **Düzenle** seçeneğini seçin. Tarihi değiştiğinde listede yeni yerine geçer.

Yanlışlıkla kaydedilen bir olayı kaldırmak için **Sil** seçeneğini seçin. Bağlı olduğu işlem **İşlemler** içinde kalır.

:::warning
Bir olayı silmek geri alınamaz.
:::

Onaylamak için yeniden **Sil** seçeneğini seçin ya da olduğu gibi bırakmak için **Kalsın** seçeneğini seçin. Bir işlemi silmek, ona bağlı olayları bağlantısız olarak tutar. Bir eşyayı silmek olaylarını da siler.

## API’den veya bir asistandan

Olaylar ayrıca [API başvurusu](/docs/api) üzerinden ve [MCP kılavuzu](/docs/mcp)nda anlatıldığı gibi bağlanan bir asistanla listelenebilir, kaydedilebilir, değiştirilebilir ve silinebilir.
