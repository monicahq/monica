---
id: reference.limits
title: Sınırlar ve varsayılanlar
description: Monica’nın çalıştığı her sayıyı, örneğin parola uzunluğunu, bağlantı sürelerini ve depolamayı, ve her birini kimin değiştirebileceğini arayın.
slug: sinirlar-ve-varsayilanlar
section: basvuru-kaynagi
last_updated: 2026-12-20
---

# Sınırlar ve varsayılanlar

Monica’nın kullandığı her sayı. **Kim değiştirebilir** sütunu, sayının her yerde aynı olup olmadığını ya da Monica’nızı işleten kişi tarafından, yöneticinin yapılandırma ekranında ya da örneğin yapılandırmasında belirlenip belirlenmediğini söyler. Bir ekran ya da bir e-posta bir sayı belirttiğinde, sizin için geçerli olan o sayıdır.

## Oturum açma

| Ne | Varsayılan | Kim değiştirebilir |
| --- | --- | --- |
| Parola | En az 12 karakter; büyük ve küçük harf, bir rakam ve bir sembol içermeli ve bir veri sızıntısından bilinen bir parola olmamalı. Üretim modunda çalışmayan bir örnekte en az 8 karakter | Sabit |
| Beni hatırla | 400 gün | Yönetici |
| Oturum açma bağlantısı | Bir kez, 5 dakika çalışır | Yönetici, bağlantıları ayrıca kapatabilir |
| Yeni parola seçmek için bağlantı | 60 dakika çalışır, dakikada bir yeni bağlantı | Sabit |
| E-posta adresinizi doğrulamak için bağlantı | 60 dakika çalışır | Sabit |
| Bir duraklamadan önceki yanlış parolalar | Aynı yerden aynı adres için 5 | Sabit |
| Bir bağlantı, yeni bir parola, bir doğrulama ya da iki adımlı doğrulama kodu istekleri | Dakikada 6 | Sabit |
| Kurtarma kodları | 10 karakterlik 8 kod, her biri bir kez | Sabit |
| Hassas bir değişiklikten önce sizin olduğunuzu doğrulamak | 3 saat sürer | Örnek yapılandırması |

## monicahq.com’da ücretsiz plan

| Ne | Varsayılan | Kim değiştirebilir |
| --- | --- | --- |
| Kasalar | 1 | Yönetici |
| Kişiler, her kasa boyunca | 30, kısmi kayıtlar ve sizi temsil eden kişi sayılmaz | Yönetici |
| Depolama | 100 MB | Yönetici |
| Tam erişimle depolama | 10 GB | Yönetici |

Birinin kendi sunucusunda işlettiği bir örnekte bu sınırların hiçbiri yoktur.

## Dosyalar ve fotoğraflar

| Ne | Varsayılan | Kim değiştirebilir |
| --- | --- | --- |
| Tek bir dosya | 10 MB’a kadar | Yönetici |
| Bir kişinin ya da kendi fotoğrafınız | JPEG, PNG ya da WebP, 5 MB’a kadar | Sabit |
| Bir resim alanına eklenen fotoğraf | Yüklendiği gibi saklanır. Belirli bir boyuta küçültülüp WebP olarak kaydedilebilir | Örnek yapılandırması |
| Kaydından ayrılmış bir dosya | Kaldırılmadan önce 30 gün saklanır | Yönetici |

## Hatırlatıcılar ve bildirimler

| Ne | Varsayılan | Kim değiştirebilir |
| --- | --- | --- |
| Önceden planlanan tarihler | 90 gün | Yönetici |
| Vakti gelenlerin denetimi | Her 5 dakikada | Sabit |
| Bir bildirimi iletme denemeleri | 3 | Yönetici |
| Bir kanal kapatılmadan önceki başarısızlıklar | Art arda 5 | Yönetici |
| Bir telefon numarasını kanıtlamak için kod | 6 hane, 10 dakika sürer, 5 deneme, 3 gönderim | Örnek yapılandırması |
| Uygulamada saklanan bildirimler | 12 ay | Yönetici |
| Yinelenen bir hatırlatıcının aralığı | 99 haftaya, aya ya da yıla kadar | Sabit |

## Paylaşım

| Ne | Varsayılan | Kim değiştirebilir |
| --- | --- | --- |
| Bir paylaşım bağlantısının çalışmayı bıraktığı zaman | 7 günde, 30 günde, 3 ayda ya da hiç | Sabit |
| Bir paylaşım bağlantısının ziyaretleri | Kalıcı olarak saklanır | Örnek yapılandırması |

## Betikler, telefonlar ve asistanlar

| Ne | Varsayılan | Kim değiştirebilir |
| --- | --- | --- |
| API ve telefon eşitleme istekleri | Kişi başına dakikada 60, paylaşımlı | Sabit |
| Yapay zekâ asistanı istekleri | monicahq.com’da her API anahtarı ya da bağlı asistan için dakikada 60, başkasının işlettiği bir örnekte sınır yok | Örnek yapılandırması |
| API’de sayfa başına öğeler | 25, en çok 100 | Yönetici |
| API anahtarları | Asla süresi dolmaz | Sabit |

## Diller

Monica 33 dilde kullanılabilir. Bkz. @doc(account.preferences).
