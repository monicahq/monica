---
id: customise.possession-maintenance
title: Bir eşya üzerinde yapılan işleri kaydedin
description: Bir eşya üzerinde yapılan işleri, iş başına bir kayıt olarak kaydedin ve bir sonrakinin ne zaman gerektiğini görün.
slug: bir-esya-uzerinde-yapilan-isleri-kaydedin
section: sablonlar-ve-ozellestirme
last_updated: 2026-11-20
---

# Bir eşya üzerinde yapılan işleri kaydedin

Bakım kaydı, @doc(customise.possessions, "eşyalarınızdan") biri üzerinde hangi işin kim tarafından yapıldığını ve ne zaman yeniden yapılması gerektiğini söyler. Her kayıt, tek bir eşya üzerindeki tek bir iştir: bir muayene, bir temizlik, bir onarım, bir restorasyon. Kayıtların listesi eşyaya nasıl bakıldığının geçmişidir.

Rachel Green, büyükannesinin saatini 12 Mart 2026’da bir saatçiye 40 dolara servise verir. Saat **Yıpranmış** olarak girdi, **Yeni gibi** olarak geri geldi ve saatçi onu bir yıl sonra yeniden görmek istiyor. Rachel bu iş için tek bir bakım kaydı ekler. Saat gelecek yıl yeniden gittiğinde bir tane daha ekler.

Bir eşyayı açın ve bölümlerinin listesinde, **Menşei** ile **Ödünç verilenler** arasındaki **Bakım** seçeneğini seçin. Yanındaki sayı kaç kayıt içerdiğini söyler.

## Bir kayıt neleri içerir

- **Tür**: işin ne tür bir iş olduğu. **Muayene**, **Temizlik**, **Servis**, **Onarım**, **Restorasyon**, **Parça değişimi**, **Koruma** veya **Diğer** seçeneklerinden birini seçin. Her türün listede kendi rengi vardır.
- **Başlık**: yapılan iş, birkaç kelimeyle; örneğin `Yıllık servis` veya `Yeni kayış`.
- **Yapan**: işi yapan kişi ya da atölye, metin olarak yazılır.
- **Yapılma tarihi**: işin yapıldığı gün. Gelecekte olamaz.
- **Maliyet** ve **Para birimi**: işin ne kadara mal olduğu. Bir maliyetin para birimi gerekir ve sıfırın altında olamaz.
- **Önceki durum** ve **Sonraki durum**: eşyanın işten önce ve sonra bulunduğu hal. Birlikte işin neyi değiştirdiğini gösterirler.
- **Sonraki tarih**: işin yeniden yapılması gereken gün. İşin yapıldığı günden önce olamaz.
- **Açıklama**: neyin bulunduğu ve neyin yapıldığı, istediğiniz kadar ayrıntıyla.

Durumlar hesabınıza aittir ve @doc(customise.possession-conditions, "Eşya durumları") içinde verdiğiniz sırayla listelenir. Orada bir durumu yeniden adlandırırsanız her kayıt yeni adı gösterir. Birini silerseniz, onu adıyla anan kayıtlar o tarafta **Kayda geçmemiş** yazar.

Maliyet yalnızca kayıtta tutulur. Eşyanın @doc(customise.possession-transactions, "işlemlerine") ya da beyan edilen değerine sayılmaz ve asla başka bir para birimine dönüştürülmez. Paranın işlemlerle birlikte görünmesini istiyorsanız bir işlem de kaydedin.

## Kayıt ekleyin

::::steps
:::step title="Formu açın"
**Bakım** içinde **Bakım kaydı** seçeneğini seçin. **Yeni bakım kaydı** formu listenin üstünde açılır.

::screenshot{label="Nişan yüzüğünün Bakım sayfası: Bakım kaydı düğmesi ve listelenmiş temizlik ve tırnak kontrolü" src="1-possessions.maintenanceRecords.index.webp"}
:::

:::step title="Ne yapıldığını söyleyin"
Bir **Tür** seçin, bir **Başlık** yazın ve **Yapılma tarihi** alanına işin yapıldığı günü girin.
:::

:::step title="Elinizdeki ayrıntıları ekleyin"
Biliyorsanız **Yapan**, **Maliyet** ve **Para birimi**, **Önceki durum** ve **Sonraki durum**, işin **Sonraki tarih** günü ve bir **Açıklama** alanlarını doldurun.

::screenshot{label="Bakım kaydı formu: nişan yüzüğünün temizlik ve tırnak kontrolüyle, maliyeti, durumları ve sonraki tarihiyle doldurulmuş" src="2-possessions.maintenanceRecords.edit.webp"}
:::

:::step title="Kaydedin"
**Kayıt ekle** seçeneğini seçin. Kayıt listeye katılır ve **Bakım**’ın yanındaki sayı da artar.
:::
::::

Tür, başlık ve işin yapıldığı gün zorunludur. Geri kalan her şey boş bırakılıp sonra eklenebilir.

## Listeyi okuyun

En son iş en başta gelir. İki iş aynı gün yapıldıysa, en son eklediğiniz önce gelir.

Her kayıt türünü, başlığını, maliyetini (ya da **Maliyet yok**), kimin yaptığını, yapıldığı günü, önceki ve sonraki durumu (örneğin **Yıpranmış → Yeni gibi**), sonraki tarihini (ya da **Planlanmadı**) ve açıklamasını verir.

## Bir iş geciktiğinde

En son kayıt, sonraki tarihi geçtiğinde bir **Gecikmiş** işareti taşır. Bugün olan bir sonraki tarih, yarına kadar gecikmiş sayılmaz.

Yalnızca en son kayıt gecikmiş olabilir. Daha sonraki bir iş, daha önceki bir işin takviminin yerini alır: saatin servisi şubatta gerekiyorsa ve Rachel onu martta servise verdiyse, şubat tarihi artık önemli değildir ve yalnızca martta belirlenen tarih sayılır.

## Birini düzeltin veya silin

Her iş kendi kaydıdır. İş yeniden yapıldığında, geçmiş bütün kalsın diye eskisini düzenlemek yerine yeni bir kayıt ekleyin.

Bir hatayı düzeltmek için kayıtta **Düzenle** seçeneğini seçin. **Bakım kaydını düzenle** formu dolu olarak açılır. İhtiyacınız olanı değiştirin ve **Değişiklikleri kaydet** seçeneğini seçin. Listenin sırası ve **Gecikmiş** işareti değişikliği izler.

:::warning
Bir kaydı silmek geri alınamaz ve bakım geçmişi o işi kaybeder.
:::

**Sil** seçeneğini seçin, uyarıyı okuyun, sonra yeniden **Sil** seçeneğini seçin ya da olduğu gibi bırakmak için **Kalsın** seçeneğini seçin. Bir eşyayı silmek bakım kayıtlarını da siler.

## Henüz olmayanlar

Atölyeden gelen bir fatura ya da sertifika gibi belgeler henüz bir bakım kaydına iliştirilemez. Şimdilik onlardaki önemli bilgileri açıklamaya yazın.

## API’den veya bir asistandan

Bakım kayıtları ayrıca [API başvurusu](/docs/api) üzerinden ve [MCP kılavuzu](/docs/mcp)nda anlatıldığı gibi bağlanan bir asistanla listelenebilir, eklenebilir, değiştirilebilir ve silinebilir.
