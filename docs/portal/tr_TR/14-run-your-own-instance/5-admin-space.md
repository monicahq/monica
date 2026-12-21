---
id: admin.overview
title: Yönetim alanı ne işe yarar
description: Bir yöneticinin yönetim alanında neler yapabileceğini, her alanda neyin bulunduğunu, neyin erişim dışında kaldığını ve her işlemin nasıl kaydedildiğini öğrenin.
slug: yonetim-alani
section: kendi-orneginizi-calistirin
last_updated: 2026-12-20
---

# Yönetim alanı ne işe yarar

Yönetim alanı, örneğe bir bütün olarak baktığınız yerdir: üzerindeki hesaplar, insanların gönderdikleri, ayarları ve kararlarının kaydı. Bu sayfa her alanın ne yaptığını ve bir yöneticinin asla yapamayacağı şeyleri anlatır.

*Bir örneğin yöneticileri için.*

## Örnek, kasalar değil

Monica’daki herkesin kendine ait bir hesabı vardır ve içinde sakladıkları yalnızca onlarındır. Bir yönetici kendi hesabının üstüne bir yetki daha taşır: örneği yönetmek. Monica’nın sahip olduğu tek ayrıcalıklı yetki budur.

Üst çubuktaki **Yönetim alanı** düğmesiyle girersiniz ve **Yönetim alanından çık** ile kendi hesabınıza dönersiniz. İçerideyken bir şerit size şunu hatırlatır: “Örneğe bakıyorsunuz, kendi hesabınıza değil. Burada yaptığınız her değişiklik örnekteki tüm hesaplar için geçerlidir.”

İlk kez girmek için bkz. @doc(admin.first-administrator).

## Alanlar

Yönetim alanı **Genel bakış** ile açılır. Örnek kurulduğundan beri tuttuklarını sayar (hesaplar, insanlar, kasalar, kişiler, depolama ve gönderilen e-postalar), kaç pazar gönderiminin karar beklediğini, yakın zamanda kaç kişinin oturum açtığını veya kaydolduğunu ve bu örneğin gönderdiği e-postalara ne olduğunu gösterir: teslim edildi, geri döndü, spam olarak işaretlendi ya da hâlâ yolda. **Yeniden say** rakamları yeniler.

Diğer alanlar orada ne yaptığınıza göre gruplanmıştır.

**İşlenecek** bir karar bekleyenleri tutar:

- **Pazar incelemesi**: insanların @doc(marketplace.overview, "pazara") gönderdiği şablonlar; bunları onaylarsınız ya da reddedersiniz. Bkz. @doc(admin.moderation).
- **Ajan raporları**: yapay zekâ ajanlarının birinin hesabında çalışırken karşılaştığı sorunlar; her biri, ne istendiğiyle ve ajanın önerdiği düzeltmeyle birlikte.
- **Bekleme listesi**: ziyaretçilerin kayıt kapalıyken bir hesap beklemek için bıraktığı adresler. Birini kabul etmek, o kişiye hesabını oluşturması için bir bağlantı içeren bir e-posta gönderir.

**Kişiler** örnekte kimlerin olduğunu tutar:

- **Hesaplar**: bir hesabı arayın, sınırlarını değiştirin, devre dışı bırakın ya da silin. Bkz. @doc(admin.accounts).
- **Yöneticiler**: yönetim alanına ulaşabilen herkes ve bu erişimi verme veya geri alma yeri.

**Örnek**, bu örneğin nasıl çalıştığını tutar:

- **Örnek ayarları**: örneği yöneten, sunucuya dokunmadan değiştirilen şeyler. Bkz. @doc(admin.configuration).
- **Arama motoru**: örneğin hangi arama motorunu kullandığı, yanıt verip vermediği ve her dizinin neyi tuttuğu.
- **Faturalandırma**: örneğin Stripe üzerinden ödeme alıp alamayacağı ve faturalandırmanın neler getirdiği. Kendi sunucusunda barındırılan bir örnek ödeme almaz, bu yüzden ekranda orada gösterilecek bir şey yoktur.
- **Özellik bayrakları**: hâlâ geliştirilmekte olan özellikler; her hesap için ya da tek bir hesap için açılır. Bkz. @doc(admin.flags).
- **Yönetici günlüğü**: yönetim alanında yapılan her şeyin kaydı.

@doc(admin.other-areas), kendi sayfası olmayan alanları anlatır.

## Yalnızca açıldığında görünen alanlar

İki alan, arkasındaki özellik açılana kadar bulunmaz. İkisi de varsayılan olarak kapalıdır.

- **Destek talepleri**, insanlar Monica’nın içinden yöneticilere yazabildiğinde **İşlenecek** altında görünür. Her talebi orada okur ve yanıtlarsınız. `MONICA_SUPPORT_ENABLED` ile açılır.
- **Değişiklik günlüğü geri bildirimi**, örnek Yenilikler’i gösterdiğinde görünür. İnsanların orada bıraktığı yorumları ve oyları tutar. `MONICA_CHANGELOG_ENABLED` ile ya da **Örnek ayarları** üzerinden açılır.

Biri kapalıyken ekranları, bir yönetici için bile “bulunamadı” yanıtı verir. @doc(hosting.configuration) iki ayarı da listeler.

## Bir yöneticinin asla yapamayacağı şeyler

Monica insanlara, hayatları hakkında kaydettiklerinin kendilerine ait kaldığı sözünü verir. Yönetim alanı bu söz etrafında kurulmuştur.

- Bir kasanın içinde olanı okumak. Bir hesabın ne olduğunu görürsünüz: kimlerin üzerinde olduğunu, nasıl oturum açtıklarını, kaç kasa ve kişi tuttuğunu, ne kadar depolama kullandığını. Bir kasada tutulan bir kişiyi, notu, alanı ya da dosyayı asla görmezsiniz ve hiçbir ekran bunlardan birine bağlantı vermez. Size ulaşan şey, bir kişinin göndermeyi seçtiği şeydir: bir destek talebinin metni ve dosyaları ile ajanın kasadan ad ve ayrıntı kullanmadan kaleme aldığı bir ajan raporu.
- Başkası olarak oturum açmak. Yönetim alanında başka biri adına davranmanın ya da hesabını açmanın bir yolu yoktur.
- Kendinize erişim vermek ya da kendi erişiminizi almak. Erişim başka bir yöneticiden veya komut satırından gelir ve onu yalnızca başka bir yönetici geri alabilir.
- Buradan kendi hesabınızı devre dışı bırakmak ya da silmek. Bu, bir yöneticinin kazara kendini dışarıda bırakmasını önler.
- Kaydı değiştirmek. Yönetici günlüğündeki hiçbir şey düzenlenemez ya da kaldırılamaz.

@doc(concepts.privacy) aynı sınırı örneğinizi kullanan insanların açısından anlatır.

## Ona kimler ulaşabilir

Yalnızca oturum açabilen bir yönetici. Diğer herkes için yönetim alanının her adresi, sanki yokmuş gibi “bulunamadı” yanıtı verir: bir ziyaretçi, sıradan bir hesabı olan bir kişi ve hesabı devre dışı bırakılmış bir yönetici.

Bazı değişiklikler, her hesabı etkilediği için önce sizin olduğunuzu parolanız, bir geçiş anahtarı ya da e-postayla gönderilen bir bağlantıyla doğrulamanızı ister: bir örnek ayarını değiştirmek, bir bayrağı her hesap için açmak ve bir arama dizinini yeniden oluşturmak.

## Yönetici günlüğü

Yönetim alanında yapılan her işlem, en yenisi önce, kimin ve ne zaman yaptığıyla birlikte **Yönetici günlüğü**’ne yazılır. Girdiler güne göre gruplanır. Kaydı tek bir yöneticiye daraltabilirsiniz ve bir hesabın sayfasında, kaydı o hesaba daraltan bir düğme, **Bu hesabın kaydını gör**, bulunur.

Günlük şunları kaydeder:

- bir pazar gönderimini onaylamak veya reddetmek;
- bir hesabı devre dışı bırakmak, yeniden etkinleştirmek veya silmek ve depolama sınırını ya da yaşam boyu erişimini değiştirmek;
- yönetici erişimi vermek veya geri almak, komut satırından yapılanlar dahil;
- bir örnek ayarını değiştirmek veya geri almak ve Telegram botunu kaydetmek;
- bir bayrağı, tek bir hesap için ya da her hesap için değiştirmek;
- bir arama dizininin yeniden oluşturulmasını başlatmak ve Stripe kataloğunu yeniden okumak;
- bir destek talebini yanıtlamak, durumunu değiştirmek veya üzerine not bırakmak;
- Yenilikler’deki bir yorumu incelemek, gizlemek veya yanıtlamak;
- bir ajan raporunun durumunu değiştirmek veya üzerine not bırakmak.

Bir hesap silindiğinde günlük hesap numarasını tutar, kime ait olduğuna dair başka bir şey tutmaz.

:::note
Girdiler arka planda, kuyruk işçisi tarafından yazılır. Yeni bir işlem günlükte görünmüyorsa işçinin çalıştığını denetleyin.
:::
