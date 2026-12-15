---
id: hosting.introduction
title: Kendi örneğinizi çalıştırın
description: Bir Monica örneğinin nelerden oluştuğunu, kendi örneğinizi çalıştırdığınızda nelerin değiştiğini ve her iş için hangi sayfayı okumanız gerektiğini öğrenin.
slug: kendi-orneginizi-calistirin
section: kendi-orneginizi-calistirin
last_updated: 2026-12-06
---

# Kendi örneğinizi çalıştırın

Monica açık kaynaklıdır ve bir kopyasını kendi sunucunuzda çalıştırabilirsiniz. Bu kopyaya örnek denir. Bu sayfalar, bir örnek çalıştıran kişi içindir.

*Kendi sunucusunda barındırılan bir örneğin operatörleri için.*

## Aynı ürün, sınırlar olmadan

Çalıştırdığınız örnek, monicahq.com ile aynı Monica’dır. Hiçbir özellik barındırılan sürüm için saklanmaz ve bu rehberin tamamı örneğinizi kullanan kişiler için geçerlidir.

Değişen şey sınırlardır. Bir örnek kendi sunucusunda barındırılan olarak bildirildiğinde, üzerindeki bir hesabın kasa, kişi ya da depolama sınırı olmaz, satışa sunulan bir şey olmaz ve yapay zekâ asistanları yavaşlatılmaz. @doc(reference.limits) her sayıyı listeler ve hangilerini değiştirebileceğinizi söyler.

:::note
Siz söyleyene kadar bir örnek kendi sunucusunda barındırılan sayılmaz; bunu `MONICA_SELF_HOSTED` değerini `true` yaparak söylersiniz. Bu ayar olmadan, monicahq.com üzerindeki ücretsiz planın sınırları her hesap için geçerlidir. Bkz. @doc(hosting.configuration).
:::

## İki rol

Bu sayfalar, çoğu zaman aynı kişi olan iki kişiye seslenir.

- **Operatör** sunucuyu çalıştırır: Monica’yı kurar, ortamını ayarlar, çalışır durumda tutar ve yedekler.
- **Yönetici**, örnekte bir hesaba sahiptir ve yönetici erişimini elinde tutar. Monica’nın içindeki yönetim alanında çalışır ve hiçbir zaman komut satırına ihtiyaç duymaz.

Her sayfa, ilk paragrafının altında bu ikisinden hangisi için yazıldığını söyler.

## Bir örneğin içeriği

- **Web uygulaması.** Monica’nın kendisi; PHP ile yazılmıştır, tarayıcıya, API’ye ve onunla eşitlenen telefonlara yanıt verir.
- **Bir veritabanı.** SQLite, MySQL, MariaDB ya da PostgreSQL. İnsanların kaydettiği her şeyi tutar.
- **Bir kuyruk işçisi.** Bir e-posta göndermek gibi işleri arka planda yapan bir süreç; böylece kimse bir ekranda bunu beklemez.
- **Bir zamanlayıcı.** İşleri belirli zamanlarda başlatan bir süreç. Zamanı gelen bildirimleri her beş dakikada bir iletir ve her gece düzenleme yapar.
- **Giden e-posta.** Monica; oturum açma bağlantılarını, güvenlik bildirimlerini ve hatırlatıcıları e-postayla gönderir. Bir posta hizmeti ayarlayana kadar her e-postayı günlüğüne yazar ve hiçbir şey göndermez.
- **Dosya depolama.** İnsanların eklediği dosyalar ve fotoğraflar; varsayılan olarak sunucunun diskinde ya da S3 uyumlu bir kovada.
- **Bir arama motoru.** İsteğe bağlı. Olmadan Monica kendi veritabanında arar.

## Lisans

Monica, GNU Affero Genel Kamu Lisansı’nın 3. ya da sonraki sürümü (`AGPL-3.0-or-later`) altında yayımlanır. Onu çalıştırabilir, inceleyebilir ve değiştirebilirsiniz. Değiştirdiğiniz bir sürümü başkalarının kullanmasına izin verirseniz, lisans onlara değişikliklerinizin kaynağını sunmanızı ister. Tam metin, deponun `LICENSE.md` dosyasındadır.

## Örneğinizi kurun

1. @doc(hosting.configuration). Monica’ya ortamı aracılığıyla verdiğiniz her ayar.
2. @doc(hosting.install). Docker Compose ile ya da kaynaklardan bir örnek kurun.

## Örneğinizi yönetin

3. @doc(admin.first-administrator). Siz birini atamadıkça kimse yönetici değildir.
4. @doc(admin.overview). Bir yöneticinin neler yapabileceği ve asla yapamayacakları.
5. @doc(admin.configuration). Sunucuya dokunmadan bir ayarı değiştirin.
6. @doc(admin.accounts). Depolama, erişim, devre dışı bırakma ve silme.
7. @doc(admin.moderation). İnsanların pazara gönderdiklerini gözden geçirin.
8. @doc(admin.flags). Hâlâ geliştirilmekte olan bir özelliği kimin göreceğine karar verin.
9. @doc(admin.other-areas). Destek talepleri, ajan raporları, değişiklik günlüğü geri bildirimleri ve faturalama.

:::note
Bu bölüm hâlâ yazılıyor. E-postayı, dosya depolamayı, oturum açma seçeneklerini, aramayı, yedeklemeleri, yükseltmeleri ve izlemeyi henüz kapsamıyor.
:::
