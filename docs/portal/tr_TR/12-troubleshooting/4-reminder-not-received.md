---
id: troubleshoot.reminder-not-received
title: Bir hatırlatıcı ulaşmadı
description: Neden ulaşmadığını bulmak için hatırlatıcının tarihinden ve saat diliminden kanallarınıza kadar kontrolleri sırayla izleyin.
slug: bir-hatirlatici-ulasmadi
section: sorun-giderme
last_updated: 2026-09-29
---

# Bir hatırlatıcı ulaşmadı

Bu kontrolleri sırayla izleyin. Her biri nereye bakacağınızı söyler. Bir hatırlatıcıdan gelen kutunuza kadar tüm yolu @doc(reminders.how-they-work) anlatır.

## 1. Hatırlatıcı var mı ve etkin mi?

Kişinin sayfasını, ardından **Hatırlatıcılar** panelinin altındaki **… hakkındaki tüm hatırlatıcılar** bağlantısını açın. Hatırlatıcıyı açın.

- **Sayfasında durdurulduğu yazıyor**, örneğin **Kayıt silinmişken hiçbir şey gönderilmez** ya da **Bu hatırlatıcının izleyeceği bir tarih yok**. Kişisi silinmiş ya da okuduğu tarih temizlenmiş veya şablondan kaldırılmış. Her durumu ve ne yapılacağını @doc(reminders.answer) listeler.
- **Tarih henüz listelenmemiş.** Monica, önümüzdeki ayların tarihlerini her gece planlar. Çok ilerideki bir gün için yeni eklediğiniz bir hatırlatıcı tarihini henüz göstermeyebilir.

## 2. Tarih zaten yanıtlandı mı?

Bir tarih **Hatırladım** ya da **Unuttum** olarak işaretlendiğinde, onun için artık hiçbir şey gönderilmez. Hatırlatıcının **Geçmiş** bölümüne bakın.

## 3. Doğru gün ve saat miydi?

Bir hatırlatıcı, kendi gününde, kendi yerel saatinde, kendi saat diliminde ulaşır ve asla ondan önce ulaşmaz. New York’ta 9:00’a ayarlanmış bir hatırlatıcı Paris’te 15:00’te ulaşır. **Saat dilimi**’ni görmek için hatırlatıcıyı **Düzenle** ile açın; @doc(reminders.create) bunu anlatır.

## 4. Bir kanal açık ve çalışıyor mu?

Ayarlarınızı açın ve **Bildirimler**’i seçin.

- **Her kanal kapalı.** Monica hatırlatıcıyı kaydeder ama hiçbir şey göndermez. Birini açın.
- **Bir kanal kapatıldığını söylüyor.** Üzerinden art arda birkaç kez hiçbir şey geçmedi; bu yüzden Monica onu kullanmayı bıraktı ve size e-posta gönderdi. Nedenini giderin ve yeniden açın. @doc(notifications.channels) sayfasına bakın.
- **Bir kanalda Test gönder’i seçin.** Test ulaşırsa kanal çalışıyordur.

## 5. Gönderildi mi?

Ayarlarınızda **Günlükler**’i, ardından **Gönderilen e-postalar**’ı seçin. Bir hatırlatıcı e-postası, hatırlatıcının metniyle listelenir. Orada varsa sorun Monica ile gelen kutunuz arasındadır: @doc(troubleshoot.no-email) sayfasına bakın.

Kendinize şimdi bir kopya da gönderebilirsiniz: kasanın **Hatırlatıcılar** bölümünde, hatırlatıcıda **Daha fazla**’yı, ardından **Bana bir test gönder**’i seçin.

## 6. Sessiz saatler ve günlük özet

API üzerinden sessiz saatler ya da günlük özet belirlediyseniz bir hatırlatıcı sessiz saatlerin bitmesini bekleyebilir ya da seçtiğiniz saatte özetin içinde ulaşabilir.

## Örneği çalıştıran kişi için

Hatırlatıcılar her zaman çalışan iki şey gerektirir:

- **Zamanlayıcı**, her dakika. Tarihleri her gece planlar ve vakti gelenleri her beş dakikada bir gönderir.
- **`high` ve `low` kuyruklarına hizmet veren bir kuyruk işçisi.**

Zamanlayıcı çalışmıyorsa hiçbir hatırlatıcı gönderilmez ve test iletileri yine de çalışır; bu da bunu gözden kaçırmayı kolaylaştırır.
