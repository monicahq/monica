---
id: admin.other-areas
title: Yönetim alanının diğer alanları
description: Destek, ajan raporları, değişiklik günlüğü geri bildirimi ve faturalandırma alanlarının ne işe yaradığını, her birini neyin açtığını ve orada neler yapabileceğinizi öğrenin.
slug: yonetim-alaninin-diger-alanlari
section: kendi-orneginizi-calistirin
last_updated: 2026-12-06
---

# Yönetim alanının diğer alanları

Yönetim alanının dört alanı yalnızca bazı örneklerde önem taşır. Her biri için bu sayfa ne işe yaradığını, neyin onu açtığını ve orada neler yapabileceğinizi söyler.

*Bir örneğin yöneticileri için.*

@doc(admin.overview) yönetim alanını bir bütün olarak tanıtır. Aşağıdaki alanlarda yaptığınız her değişiklik **Yönetici günlüğü**’ne yazılır.

## Destek talepleri

**Ne için:** insanların, resimlerinin altındaki menüde bulunan **Yardım ve destek** üzerinden gönderdiklerini okumak ve yanıtlamak. Yönetici onu kullanan tek kişi olmadığında her örnekte yararlıdır.

**Neyle açılır:** ortamdaki `MONICA_SUPPORT_ENABLED=true`. Varsayılan olarak kapalıdır ve **Örnek ayarları** üzerinden değiştirilemez. Kapalıyken bu alan ve her destek ekranı bulunmaz; daha önce yazılmış talepler saklanır. İnsanlar girdiyi yalnızca örnekte en az bir etkin yönetici olduğunda görür; böylece bir talep kimseyi beklemez.

**Neler yapabilirsiniz:**

- **Kuyruğu okuyun.** Görünümler **İşlenecek**, **Kullanıcı bekleniyor**, **Çözüldü** ve **Tümü**’dür. Yeni talepler ve beklediğiniz kişilerden gelen yanıtlar **İşlenecek** içine düşer. Arama yapabilir ve **Kategori**, **GitHub** ve **Yaş** ile filtreleyebilirsiniz.
- **Yanıtlayın.** Bir talebi açın ve **Yanıtla** altına yazın. Yanıt kişiye e-postayla gönderilir ve kendi taleplerinde adınızla imzalı olarak gösterilir. **Ardından şuraya taşıyın**, **Yanıt gönder** öğesini seçtiğinizde talebin alacağı durumu seçer.
- **Dahili bir not bırakın.** **Dahili not** öğesini seçin, yazın, ardından **Not ekle** öğesini seçin. Yalnızca yöneticiler görür ve kişiye var olduğu asla söylenmez.
- **Durumu değiştirin.** **Durum** altında birini seçin ve **Taşınma** öğesini seçin. **Durum geçmişi** onu kimin ve ne zaman taşıdığını tutar.
- **Bir GitHub issue’su bağlayın.** **Bağlı GitHub issue’ları** altında issue’yu `owner/repository#number` olarak yazın ya da adresini yapıştırın, ardından **Bağlantı** öğesini seçin. Bir GitHub hesabı ya da belirteci gerekmez: Monica başvuruyu saklar ve GitHub ile asla iletişim kurmaz. Kişi bağlı issue’ları talebinde görür. **Bağlantıyı kaldır** birini çıkarır.
- **Ekleri okuyun.** Kişinin gönderdiği dosyalar mesajının altında görünür ve onları indirebilirsiniz. Bir yanıt dosya taşıyamaz.

**Bu talep hakkında** hesabı, erişimini, dilini, Monica sürümünü, hesabın ne kadar tuttuğunu ve ne zaman kaydolduğunu **Bu hesabı aç** ile birlikte gösterir.

## Ajan raporları

**Ne için:** bir yapay zekâ asistanının birinin hesabında çalışırken karşılaştığı sorunları okumak. Monica’nın bir aracı başarısız olduğunda, eksik olduğunda ya da kötü tanımlandığında asistan `submit-feedback` aracıyla bir rapor gönderebilir.

**Neyle açılır:** hiçbir şeyle. Alan her zaman oradadır ve bir asistan rapor gönderene kadar boş kalır. Raporlar örneğinizde kalır ve başka hiçbir yere gönderilmez; bu yüzden alan, insanların bir asistan bağladığı her yerde yararlıdır.

**Bir raporun tuttukları:** bir tür (**Hata**, **Eksik araç**, **Belirsiz açıklama** veya **İyileştirme**), bir önem derecesi (**Görevi engelliyor**, **Geçici çözüm gerekiyor** veya **Küçük**), **Kişinin istediği** (asistan tarafından, kasadan ad ya da ayrıntı olmadan başka sözcüklerle ifade edilir), **Ajanın denedikleri**, **Neyin ters gittiği** ve kimsenin denetlemediği bir **Önerilen düzeltme**. Asistanın adına çalıştığı kişi, kendi günlüğünde bununla ilgili bir satır görür.

**Neler yapabilirsiniz:** duruma, **Tür**’e ve **Önem derecesi**’ne göre filtreleyin. **Yeni** bir rapor **Kabul etmek** veya **Kapat** ile, kabul edilmiş olan **Düzeltildi olarak işaretle** veya **Kapat** ile, düzeltilmiş ya da kapatılmış olan ise **Yeniden aç** ile taşınabilir. **Not ekle**, diğer yöneticiler için bir not bırakır. **Markdown olarak kopyala**, raporun tamamını mesela bir issue’ya yapıştırmak için kopyalar.

## Değişiklik günlüğü geri bildirimi

**Ne için:** insanların Yenilikler’de, yani Monica’da yapılan değişikliklerin listesinde bıraktığı yorumları ve oyları okumak.

**Neyle açılır:** varsayılan olarak kapalı olan `MONICA_CHANGELOG_ENABLED=true` ya da **Örnek ayarları** içinde **Yenilikler** altındaki aynı ayar (bkz. @doc(admin.configuration)). Kapalıyken Yenilikler, bağlantısı ve bu alan bulunmaz. Yorumlar ve oylar saklanır. Örneğinizde kalırlar; bu yüzden onu açmak, yalnızca onu kullanan insanlardan haber almak istiyorsanız anlamlıdır.

**Neler yapabilirsiniz:**

- **İnceleyin.** Yeni yorumlar, **İncelendi olarak işaretle** öğesini seçene kadar **İncelenecek** altında bekler. Diğer görünümler **Özel**, **Gizli** ve **Tüm yorumlar**’dır.
- **Yanıtlayın.** Herkese açık bir yoruma verilen yanıt, onun altında herkes için, adınızla ve bir **Yönetici** rozetiyle imzalı olarak gösterilir. Özel bir yoruma verilen yanıt yazarına e-postayla gönderilir ve başka kimse görmez. Yanıtlamak yorumu aynı zamanda incelendi olarak işaretler.
- **Gizleyin.** **Yenilikler’den gizle**, herkese açık bir yorumu yazarı dışındaki herkes için sayfadan kaldırır. **Yeniden göster** onu geri koyar. Bir yorumu gizlemek onu aynı zamanda incelendi olarak işaretler. Özel bir yorum gizlenemez, çünkü başka kimse onu görmez.
- **Oyları okuyun.** **Oylar**, son 30 günde yayımlanan değişiklikleri, her birini kaç kişinin beğendiği veya beğenmediğiyle birlikte listeler.

## Faturalandırma

**Ne için:** erişim satan bir örneğin Stripe üzerinden ödeme alabildiğini denetlemek. Bu, monicahq.com’da anlamlıdır ve sıradan bir kendi sunucusunda barındırılan örnekte anlamsızdır.

**Neyle açılır:** alan her zaman gösterilir. `MONICA_SELF_HOSTED` açık olduğunda (örnek ortam dosyasının ayarladığı durum budur) ekran yalnızca **Bu örnek ödeme almıyor, bu yüzden Stripe hakkında gösterilecek bir şey yok.** der. Bu değer ortamda ayarlanır ve **Örnek ayarları** içinde salt okunurdur. Değişken olmadan Monica, erişim satan bir örnek gibi davranır.

**Aksi halde neyi gösterir:**

- **Satıştakiler.** Stripe’tan okunan her teklif ve her para birimindeki tutarı. Örnek bu kataloğu saatte bir yeniden okur. **Kataloğu yeniden oku** onu hemen okur; böylece Stripe’ta değiştirilen bir fiyat beklemeden her fiyatlandırma ekranına ulaşır.
- **Stripe’tan onaylar.** Stripe’ın bu örnek için etkin bir uç noktası tutup tutmadığı, hangi onayları göndermediği ve son 7 ve 30 günde kaçının geldiği.
- **Faturalandırmanın getirdikleri.** Kaç hesabın tam erişimi olduğu ve bunu neyle elde ettikleri, son 30 günün abonelik, iade ve itiraz durumları ve aylara göre ödemeler.

**Yeniden denetle**, denetimin tamamını bir kez daha çalıştırır.

## Sonraki adımlar

- @doc(admin.moderation)
- @doc(admin.configuration)
- @doc(hosting.configuration)
