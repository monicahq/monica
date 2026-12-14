---
id: reminders.how-they-work
title: Hatırlatıcılar size nasıl ulaşır
description: Bir hatırlatıcının ne zaman gönderildiğini, neden kendi saat dilimini koruduğunu ve onu neyin geciktirebileceğini öğrenin.
slug: hatirlaticilar-size-nasil-ulasir
section: hatirlaticilar-ve-bildirimler
last_updated: 2026-09-29
---

# Hatırlatıcılar size nasıl ulaşır

Size tam olarak ne zaman, hangi kanaldan haber verildiği ve bir hatırlatıcıyı neyin geciktirebileceği.

## Bir hatırlatıcı ve tarihleri

Bir hatırlatıcı bir kuraldır: “Chandler’in doğum günü, her yıl 8 Nisan’da, New York saatiyle 9:00”. Kuralın düştüğü her gün, ayrı ayrı yanıtladığınız kendi tarihidir. Yinelenen bir hatırlatıcının çok sayıda tarihi vardır, bir kez olan bir hatırlatıcının ise tek bir tarihi.

Monica gelecekteki her tarihi aynı anda tutmaz. Her gece, önümüzdeki aylara, varsayılan olarak 90 güne düşen tarihleri planlar ve zaman geçtikçe daha fazlasını ekler. Kasanın **Hatırlatıcılar** bölümü bu yüzden önümüzdeki on yılı değil, önümüzdeki birkaç ayı gösterir.

Bir hatırlatıcının takvimini değiştirdiğinizde Monica planladığı tarihleri iptal eder ve yeni kuraldan yenilerini planlar. Daha önce yanıtladığınız tarihler olduğu gibi kalır.

## Gün geldiğinde

Bir tarih, hatırlatıcının kendi saat diliminde, yerel saatinde vadesi gelir. Monica birkaç dakikada bir, vadesi gelenleri, açtığınız her kanalda bir kez gönderir. 9:00 için kurulmuş bir hatırlatıcı bu yüzden 9:00’da ya da birkaç dakika sonra gelir.

Günden önce hiçbir şey gönderilmez. Monica sizi bir doğum gününden bir hafta önce asla uyarmaz: bir hediye almak için zamanınız olsun istiyorsanız bir hafta önceye ikinci bir hatırlatıcı ekleyin.

## Bir hatırlatıcı neden kendi saat dilimini korur

Her hatırlatıcı, eklediğinizde seçtiğiniz saat diliminde kurulur ve onu korur. New York’tan Londra’ya taşınırsanız Chandler’in doğum günü hatırlatıcısı yine New York saatiyle 9:00’da gelir, bu da Londra’da 14:00’tür. Monica bunu, bir yere bağlı bir tarih siz seyahat ettiğiniz ya da bir ayarı değiştirdiğiniz için kaymasın diye yapar. Ona başka bir dilim vermek için hatırlatıcıyı düzenleyin.

## Bir kanal başarısız olduğunda

Bir kanal bildirimi kabul etmezse Monica yeniden dener, varsayılan olarak toplamda üç denemeye kadar. O kanalda art arda birkaç kez, varsayılan olarak beş kez hiçbir şey ulaşmazsa Monica kanalı kapatır ve size **Telegram kapatıldı** konusuyla, ya da başarısız olan kanalın adıyla bir e-posta gönderir ve kanaldan dönen yanıtı gösterir. Hiçbir şey kaybolmaz: ayarları düzeltin, kanalı yeniden açın, bildirimleri yine taşır. Nerede olduğunu @doc(notifications.channels) gösterir.

Bu sayfadaki sayılar varsayılandır. Kullandığınız Monica’yı işleten kişi bunları değiştirebilir.

## Sessiz saatler ve günlük özet

Monica, bildirimleri gece gibi sessiz saatlerde tutabilir ve bu saatler bittiğinde gönderebilir. Ayrıca bir günün bildirimlerini, her biri için ayrı bir mesaj yerine, sizin seçtiğiniz saatte gönderilen tek bir özete katabilir.

İkisi de bugün [API](/docs/api) üzerinden ayarlanır. Uygulamada bunları değiştiren bir ekran henüz yok.

## Bir hatırlatıcıyı ne durdurur

- **Tarihi yanıtlarsınız.** O tarih için hâlâ gönderilmeyi bekleyen her şey iptal edilir. Yanıtları @doc(reminders.answer) açıklar.
- **Hatırlatıcıyı silersiniz.** Bundan sonra hiçbir şey gönderilmez.
- **Kişi silinir.** Hatırlatıcıları onunla birlikte durur.
- **Okuduğu tarih kaybolur.** Bir doğum günü hatırlatıcısı, doğum günü temizlendiğinde durur ve tarihi yeniden yazdığınızda yenisi kurulabilir. Alan kişinin şablonundan çıktığında da durur ve alan geri geldiğinde kendiliğinden yeniden başlar.
- **Hiçbir kanal açık değildir.** Monica hatırlatıcılarınızı kaydetmeyi sürdürür ve onları yalnızca uygulamayı açtığınızda görürsünüz.

## Sonraki adımlar

- @doc(notifications.channels, "Nasıl bilgilendirileceğinizi seçin").
- @doc(reminders.create, "Hatırlatıcı ayarlayın").
