---
id: admin.moderation
title: Pazar gönderimlerini denetleyin
description: Birinin pazara gönderdiğini okuyun, kataloğa kabul edin ya da bir gerekçeyle reddedin ve yazara neyin söylendiğini öğrenin.
slug: pazar-gonderimlerini-denetleyin
section: kendi-orneginizi-calistirin
last_updated: 2026-12-05
---

# Pazar gönderimlerini denetleyin

Örneğinizin pazarına hiçbir şey, bir yönetici onu okumadan ulaşmaz. Bu sayfa gönderimlerin nerede beklediğini, birini nasıl kabul edeceğinizi ya da reddedeceğinizi ve yazarın ne aldığını gösterir.

*Bir örneğin yöneticileri için.*

@doc(marketplace.overview, "Pazar"), insanların oluşturduğu ve örnekteki herkese sunduğu şablonların ve bölümlerin herkese açık kataloğudur.

## Kuyruk şimdilik boş

İnsanlar henüz hiçbir şey gönderemez. Birinin şablonunu paylaştığı ekranda **İlan yazmak henüz açık değil** yazar ve bu örneğin hiçbir ayarı bunu daha erken açmaz. Yayımlama geliştirilene kadar **Pazar incelemesi** **Bekleyen bir şey yok** gösterir ve aşağıdaki her şey, gönderimler gelmeye başladığında yapacaklarınızı anlatır.

Kataloğun kendisi `marketplace` bayrağıyla geri tutulur. @doc(admin.flags) bir bayrağın nasıl açıldığını anlatır.

## Gönderimlerin beklediği yer

Yönetim alanında **İşlenecek** altında **Pazar incelemesi** öğesini seçin. **Genel bakış** ayrıca kaç gönderimin beklediğini, **Denetimi aç** adlı bir bağlantıyla söyler.

Liste, bir karar bekleyen her sürümü, en eskisi önce olacak şekilde tutar. Her yazar bir ilanın bir sürümünü gönderir; bu yüzden kataloğda zaten bulunan bir ilan, yazarı yeni bir sürüm gönderdiğinde buraya geri gelir. Bir satır ilanın adını, yazarını, kategorisini, sürüm numarasını, gönderildiği günü ve ne kadar süredir beklediğini verir.

## Bir gönderimi okuyun

::::steps
:::step title="Gönderimi açın"
Satırındaki **Oku** öğesini seçin. Ekranın üstü yazarı, kategoriyi, sürümü ve gönderildiği günü yineler.
:::

:::step title="Yazarın söylediğini okuyun"
**Yazarın söylediği**, insanların katalogda okuyacağı **Özet** ve **Açıklama**’yı tutar. Yazar bir güncellemeyi açıkladıysa **Bu sürümde ne değişti** bunu gösterir.
:::

:::step title="İnsanların kuracağı şeyi okuyun"
**İnsanların kuracağı şey**, bu sürümün bir hesaba kopyaladığı yapıyı, gönderildiği şekliyle gösterir. Şablonun bir önizlemesi olarak değil, yapılandırılmış metin (JSON) olarak gösterilir. Açıklamayla eşleştiğini ve hiçbir alanın herkese açık olmaması gereken bir şey tutmadığını denetleyin.
:::

:::step title="Karar verin"
**Kararınız**, aşağıda anlatılan iki seçeneği tutar.
:::
::::

:::warning
Karar kesindir. Bir sürüm kabul edildiğinde ya da reddedildiğinde ekran yalnızca kimin karar verdiğini söyler ve yönetim alanında bunu geri almanın bir yolu yoktur.
:::

## Kataloğa kabul edin

**Kataloğa kabul et** öğesini seçin. Monica **Katalogda.** iletisiyle onaylar.

- Sürüm, o andan itibaren insanların katalogdan kurduğu sürüm olur.
- Daha önceki bir sürüme sahip kimse taşınmaz. Birinin zaten kurduğu bir kopya olduğu gibi kalır.
- Yazar, ilanın adı ve ardından **pazar yerinde** ifadesiyle başlıklı bir e-posta alır. E-posta onaylanan sürümü belirtir ve **Pazar yerinde gör** adlı bir düğme taşır.

## Reddedin

Gerekçeyi **Neden reddediliyor** alanına yazın, ardından **Bu sürümü reddet** öğesini seçin. Gerekçe zorunludur ve yazar onu kelimesi kelimesine okur; bu yüzden düzeltmesi gerekenleri yazın.

Diyelim ki Ross Geller Müze çalışma arkadaşları adlı bir şablonun 2. sürümünü gönderdi ve bir alan, açıklamada hiç geçmeyen bir ev adresi istiyor. Şöyle yazabilirsiniz: “Ev adresi alanı açıklamada geçmiyor. Onu kaldırın ya da ne işe yaradığını açıklayın, ardından yeni bir sürüm gönderin.”

- Sürüm kataloğun dışında kalır.
- Aynı ilanın daha önceki bir sürümü zaten katalogdaysa o önceki sürüm orada kalır ve insanlar onu kurmaya devam eder.
- Yazar, sürümün kabul edilmediğini söyleyen ve gerekçenizi gösteren bir e-posta alır. E-posta ayrıca oluşturduğu hiçbir şeye dokunulmadığını ve hesabından hiçbir şey kaldırılmadığını söyler.

Yazar bir reddi, bu kuyruğa geri gelen yeni bir sürüm göndererek yanıtlar.

## Nelerin saklandığı

İki karar da adınızla, sürüm numarasıyla ve ilanın adıyla **Yönetici günlüğü**’ne yazılır. İlan ayrıca karar veren yöneticinin adını tutar; bu, başka bir yönetici karara bağlanmış bir sürümü açtığında gördüğü şeydir.

## Sonraki adımlar

- @doc(admin.overview)
- @doc(admin.flags)
- @doc(admin.other-areas)
