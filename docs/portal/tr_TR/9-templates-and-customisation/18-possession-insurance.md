---
id: customise.possession-insurance
title: Bir eşyanın nasıl sigortalandığını kaydedin
description: Bir eşyayı kimin, ne kadar bedelle ve ne zamana kadar sigortaladığını, poliçe dönemi başına bir kayıt olarak kaydedin.
slug: bir-esyanin-nasil-sigortalandigini-kaydedin
section: sablonlar-ve-ozellestirme
last_updated: 2026-11-20
---

# Bir eşyanın nasıl sigortalandığını kaydedin

Sigorta kaydı, @doc(customise.possessions, "eşyalarınızdan") birini kimin sigortaladığını, ne kadar bedelle ve ne zamana kadar sigortaladığını söyler. Her kayıt tek bir poliçe dönemini kapsar; bu yüzden kayıtların listesi eşyanın nasıl teminat altına alındığının geçmişidir.

Monica Geller, büyükannesinin yüzüğünü ev sigortasıyla, tek tek listelenmiş olarak, 1 Ocak 2027’ye kadar 1.900 dolar bedelle sigortalıyor. Poliçe yeni bir değerle yenilendiğinde yeni bir kayıt ekler ve eskisini süresi dolmuş olarak işaretler.

Bir eşyayı açın ve bölümlerinin listesinde, **İşlemler**’in hemen altındaki **Sigorta** seçeneğini seçin. Yanındaki sayı kaç kayıt içerdiğini söyler.

## Neden önemli

Bölümün üst kısmı teminatı yeniden gösterir:

- **Şu an sigortalı**: etkin kaydın sigorta bedeli, sigortacı ve eşyanın tek tek mi yoksa evin genel eşyaları kapsamında mı listelendiği.
- **Güncel tahmini değer**: eşyanın en son @doc(customise.possession-valuations, "değerlemesi") ya da hiç değerleme yoksa beyan edilen değeri ve bunun sigorta bedeliyle nasıl karşılaştığı.
- **Sonraki yenileme**: etkin kaydın bittiği ya da yenilendiği gün ve ona ne kadar kaldığı.

Eşya bu değerden daha düşük bir bedelle sigortalıysa bir uyarı, farkın ne kadar olduğunu söyler ve yenilemeden önce sigortacıdan sigorta bedelini güncellemesini istemeyi önerir. İki değer yalnızca aynı para biriminde olduklarında karşılaştırılır. Hiçbir şey dönüştürülmez.

Eşyanın **Genel bakış** bölümü **Sigortalı** satırını aynı kayıttan okur.

## Kayıt ekleyin

::::steps
:::step title="Formu açın"
**Sigorta** içinde **Sigorta kaydı ekle** seçeneğini seçin.

::screenshot{label="Nişan yüzüğünün Sigorta sayfası: Sigorta kaydı ekle düğmesi ve listelenmiş Chubb poliçesi" src="1-possessions.insuranceRecords.index.webp"}
:::

:::step title="Sigortacıyı ve durumu belirtin"
**Sigortacı**’yı yazın ve bir **Durum** seçin: etkin, beklemede, süresi dolmuş veya iptal edilmiş. Durumu siz seçersiniz; bitiş tarihi geçtiğinde kendiliğinden değişmez.
:::

:::step title="Bedeli ve tarihleri girin"
**Sigorta bedeli**’ni ve **Para birimi**’ni, varsa **Muafiyet**’i doldurun. Dönemin **Başlangıç** gününü ve **Bitiş veya yenileme** gününü ekleyin ya da bitiş tarihi olmayan bir poliçe için bitişi boş bırakın.

::screenshot{label="Sigorta kaydı formu: nişan yüzüğünün Chubb poliçesi, sigorta bedeli, para birimi, muafiyet ve başlangıç tarihiyle doldurulmuş" src="2-possessions.insuranceRecords.edit.webp"}
:::

:::step title="Kaydedin"
Poliçe bu eşyayı adıyla anıyorsa **Poliçede ayrı olarak listelenmiş** seçeneğini işaretleyin. İsterseniz bir poliçe numarası, neyi kapsadığı, sigortacıda kimi arayacağınız ya da bir not ekleyin, ardından **Kayıt ekle** seçeneğini seçin.
:::
::::

Sigortacı, durum ve para birimiyle birlikte sigorta bedeli zorunludur.

## Listeyi okuyun

Önce etkin kayıtlar, ardından bekleyen, süresi dolmuş ve iptal edilmiş olanlar gelir; her grubun içinde en son başlayan önce gelir. Her kayıt sigortacısını ve durumunu, neyi kapsadığını, sigorta bedelini, poliçe numarasını, dönemini, muafiyetini, tek tek listelenip listelenmediğini, kimin aranacağını, notunu ve ne zaman eklendiğini ve en son ne zaman değiştirildiğini verir.

## Birini düzeltin veya silin

Bir poliçe yeni bir sigorta bedeliyle yenilendiğinde ya da sigortacı değiştirdiğinizde, eskisini düzenlemek yerine yeni bir kayıt ekleyin. Bir kayıttaki hatayı düzeltmek için **Düzenle** seçeneğini seçin, ihtiyacınız olanı değiştirin ve **Değişiklikleri kaydet** seçeneğini seçin. Diğer kayıtlara dokunulmaz.

:::warning
Bir kaydı silmek geri alınamaz ve teminat geçmişi o poliçe dönemini kaybeder.
:::

**Sil** seçeneğini seçin, uyarıyı okuyun, sonra yeniden **Sil** seçeneğini seçin ya da olduğu gibi bırakmak için **Kalsın** seçeneğini seçin. Bir eşyayı silmek sigorta kayıtlarını da siler.

## API’den veya bir asistandan

Sigorta kayıtları ayrıca [API başvurusu](/docs/api) üzerinden ve [MCP kılavuzu](/docs/mcp)nda anlatıldığı gibi bağlanan bir asistanla listelenebilir, eklenebilir, değiştirilebilir ve silinebilir.
