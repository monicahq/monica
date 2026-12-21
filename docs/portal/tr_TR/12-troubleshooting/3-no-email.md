---
id: troubleshoot.no-email
title: E-posta almıyorum
description: Bir oturum açma, parola ya da hatırlatıcı e-postasının neden gelmediğini öğrenmek için spam klasörünüzü, adresinizi ve Gönderilen e-postalar günlüğünü kontrol edin.
slug: e-posta-almiyorum
section: sorun-giderme
last_updated: 2026-12-20
---

# E-posta almıyorum

Monica’dan beklediğiniz bir e-posta gelmedi: bir oturum açma bağlantısı, bir parola bağlantısı, bir onay ya da bir hatırlatıcı.

## Kendi tarafınızda kontrol edin

1. **Bir dakika bekleyin.** E-postalar biraz gecikebilir.
2. **Spam klasörünüze bakın** ve posta programınızın iletileri ayırdığı diğer klasörlere de.
3. **Adresi kontrol edin.** Ayarlarınızı açın ve **Profil**’i seçin. Monica orada gösterilen adrese yazar, yalnızca ona.
4. **Yeniden isteyin.** Yeni bir bağlantı eskisinin yerini alır; bu yüzden en yeni e-postayı açın.

## Monica’nın gönderip göndermediğini kontrol edin

Oturum açabiliyorsanız ayarlarınızı açın, **Günlükler**’i seçin ve **Gönderilen e-postalar**’a bakın. @doc(account.logs) bunu anlatır.

- **E-posta Ulaştı olarak listelenmiş.** Posta sağlayıcınız kabul etti. Spam’e yeniden bakın ya da posta sağlayıcınıza sorun.
- **Geri döndü olarak listelenmiş.** Teslim edilemedi. Profilinizdeki adresi kontrol edin.
- **Yolda olarak listelenmiş.** Monica gönderdi. Bazı örnekler sonrasında ne olduğunu hiç öğrenmez; bu yüzden ulaşmış bir e-posta için bile bu böyle kalabilir.
- **Hiç listelenmemiş.** Hiç gönderilmedi. Sonraki bölüm Monica’yı çalıştıran kişi içindir.

## Örneği çalıştıran kişi için

Hiç e-posta çıkmadığında bunları sırayla kontrol edin:

1. **Bir kuyruk işçisi çalışıyor ve `high` ile `low` kuyruklarına hizmet veriyor.** Monica’nın gönderdiği her e-posta, hemen giden bir bildirim kanalının test iletisi ile `low` kuyruğundan giden günlük özet ve İletişimde kal e-postası dışında, `high` kuyruğunda bekler. Bu kuyrukları işleyen bir işçi yoksa hiçbir şey gönderilmez.
2. **Bir posta hizmeti yapılandırılmış.** Bu örneğin posta ayarlarını, ortamda ya da yöneticinin yapılandırma ekranında kontrol edin.
3. **Posta gönderici günlüğe yazmıyor.** `log` posta göndericisiyle e-postalar gönderilmek yerine uygulama günlüğüne yazılır. Bu bir geliştirme makinesinde yararlıdır, ama gerçek kullanımda asla istemeyeceğiniz bir şeydir.

Bir hatırlatıcı e-postası ayrıca zamanlayıcının her dakika çalışmasını gerektirir; @doc(troubleshoot.reminder-not-received) bunu anlatır.

monicahq.com’da beklediğiniz bir e-posta sürekli gelmiyorsa bizimle iletişime geçin.
