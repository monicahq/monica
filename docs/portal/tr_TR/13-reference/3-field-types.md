---
id: reference.field-types
title: Alan türleri
description: Bir şablonun tutabileceği her alan türünü, kısa metinden e-postalara ve telefon numaralarına kadar, ve her birinin ne sakladığını görün.
slug: alan-turleri
section: basvuru-kaynagi
last_updated: 2026-12-05
---

# Alan türleri

Bir şablona ekleyebileceğiniz her alan türü, oluşturucunun gösterdiği adla. Birinin nasıl ekleneceğini @doc(templates.change) sayfası anlatır.

## Yanıt tutan alanlar

| Tür | Ne tutar | Notlar |
| --- | --- | --- |
| **Kısa metin** | Belirlediğiniz bir uzunluğa kadar tek satır metin | |
| **Uzun metin** | Bir paragrafa ihtiyaç duyan her şey için birkaç satır | |
| **Sayı** | Kendi en küçük, en büyük değeri ve ondalıklarıyla bir sayı | |
| **Süre** | Dakika olarak yazılan ve hafta, gün, saat ve dakika olarak gösterilen bir zaman uzunluğu | Bir dakikadan bir yıla kadar. Üç ayda bir ziyaret gibi geri gelen bir şey, bir hatırlatıcıdır |
| **Evet ya da hayır** | Tek bir onay kutusu | |
| **URL** | Bir web adresi | Kaydedilmeden önce denetlenir |
| **E-posta** | Bir e-posta adresi ve ne için olduğu, örneğin **Ev** ya da **İş** | Kaydedilmeden önce denetlenir. Yinelenenleri fark etmek için birini tanımlayabilir |
| **Telefon** | Yazıldığı gibi saklanan bir telefon numarası ve ne için olduğu | Yinelenenleri fark etmek için birini tanımlayabilir |
| **Adres** | Sokak, şehir, posta kodu ve ülke tek bir blokta ve ne için olduğu | |
| **Açılır liste** | Bir değer listesinden, kapalı bir menüde tek seçenek | Bir değer listesi gerekir |
| **Seçim düğmeleri** | Bir değer listesinden tek seçenek, hepsi aynı anda görünür | Bir değer listesi gerekir. Beşten az seçenekte en iyi sonucu verir |
| **Çoktan seçmeli** | Aynı değer listesinden birkaç seçenek | Bir değer listesi gerekir |
| **Tarih** | Kesin bir gün | Bir hatırlatıcıyı yönlendirebilir |
| **Yinelenen tarih** | Her yıl geri gelen bir gün, örneğin bir doğum günü | Yıl bilinmeyebilir. Bir hatırlatıcıyı yönlendirebilir |
| **Kayıt ilişkisi** | Başka bir kayda işaretçi, örneğin bir evcil hayvanın bakıcısı | Hangi tür kayda işaret edebileceğini siz seçersiniz |
| **Dosya** | Kabul ettiğiniz dosya türleriyle sınırlı her yükleme | Depolamadan sayılır |
| **Resim** | Kayıtta bir resim olarak gösterilen bir yükleme. Monica’nızı işleten kişi bir boyut belirlemediyse yüklendiği gibi saklanır: bundan büyük bir JPEG, PNG ya da WebP fotoğrafı o zaman o boyuta küçültülür ve EXIF verisi olmadan WebP olarak kaydedilir | Depolamadan sayılır |
| **Profil fotoğrafı** | Kaydın üstünde gösterilen tek fotoğraf | Depolamadan sayılır |

## Gruplayan ya da yerleşim yapan alanlar

| Tür | Ne yapar |
| --- | --- |
| **Tekrarlayıcı** | Defalarca doldurulan bir alan grubu, örneğin birkaç e-posta ya da birkaç bakıcı. Bir tekrarlayıcı başka bir tekrarlayıcının içinde olamaz |
| **Başlık** | Bir bölümün içinde bir başlık |
| **Ayırıcı** | İki alan grubu arasında bir çizgi |
| **Yardım metni** | Bölümü dolduran kişi için bir not |

## Her alanın sahip olduğu seçenekler

- **Zorunlu**: bölüm onsuz kaydedilemez.
- **Hassas**: gösterilene kadar ekranda gizlidir ve dahil edilmedikçe paylaşım bağlantılarının dışında bırakılır. Bkz. @doc(concepts.privacy).
- **Öne çıkarılmış**: bölümünde olduğu gibi, kaydın üst kısmında da gösterilir.
- **Yardım metni** ve **Yer tutucu**: onu dolduran kişiye gösterilen yönlendirme.

Bir alanın türü eklendikten sonra sabittir. Değiştirmek için alanı kaldırın ve başkasını ekleyin.

## Henüz kullanılamayanlar

Oluşturucu ayrıca **Sonra** işaretli, henüz seçilemeyen türleri de listeler: **Serbest etiketler**, **Nitelikli ilişki**, **Para**, **Tam ad**, **Puan**, **Zengin metin**, **Renk**, **Coğrafi konum** ve **Hesaplanan değer**.
