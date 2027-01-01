---
id: reminders.answer
title: Bir hatırlatıcıyı yanıtlayın
description: Bir hatırlatıcının günü geldiğinde Monica’ya hatırlayıp hatırlamadığınızı söyleyin ve neyin geciktiğini ya da yaklaştığını bulun.
slug: bir-hatirlaticiyi-yanitlayin
section: hatirlaticilar-ve-bildirimler
last_updated: 2027-01-01
---

# Bir hatırlatıcıyı yanıtlayın

Bir hatırlatıcının günü geldiğinde, Monica’ya onun ilgili olduğu şeyi yapıp yapmadığınızı söyleyin. Yanıtınız o tarihi kapatır, onun için hâlâ gönderilmeyi bekleyen her şeyi durdurur ve kimlerle iletişimde kaldığınızı zaman içinde görebilmeniz için saklanır.

## Hatırlatıcılar nerede bekler

Bir hatırlatıcının düştüğü her tarih, yanıtınızı üç yerde bekler:

- **Kişinin sayfasında.** **Genel bakış** sekmesindeki **Hatırlatıcılar** paneli, tarihlerini **Tümü**, **Gecikmiş**, **Bugün** ve **Yaklaşan** altında listeler.
- **Kişinin hatırlatıcılar sayfasında.** O panelin altındaki **Chandler hakkındaki tüm hatırlatıcılar** seçeneğini seçin. Bu sayfa, yanıtlanmış tarihlerin bir **Geçmiş**’ini ekler ve son 12 ayda bunların kaçını hatırladığınızı, kaçını unuttuğunuzu gösterir.
- **Kasada.** Kasanın kenar çubuğunda **Hatırlatıcılar** seçeneğini seçin. **Yaklaşanlar**, kasada gelmemiş her tarihi, gecikmiş olanlar başta olmak üzere listeler. **Şuna göre gruplanmış** altında **Ne zaman gönderildiği** ya da **Kişi** seçeneğini seçin.

::screenshot{label="Kasanın Hatırlatıcılar ekranı, Yaklaşanlar sekmesinde: Chandler Bing hakkında gecikmiş bir hatırlatıcı Hatırladım ve Unuttum seçeneklerini gösteriyor, ardından yaklaşan hatırlatıcılar" src="1-reminders.index.webp"}

Kasanın **Hatırlatıcılar** bölümünün iki sekmesi daha vardır. **Gönderildi** zaten iletilen hatırlatıcıları ve hangi kanaldan iletildiklerini listeler. **Geçmiş** verdiğiniz yanıtları listeler.

## Bir asistana yaklaşanları sorun

Monica’ya bağlı bir asistan, kasanın panelindeki soruyu tek seferde yanıtlayabilir: “Arkadaşlar kasamda bugün ve bu hafta neleri hatırlamam gerekiyor?” Kasadaki her kişi ve grup için neyin gecikmiş olduğunu, neyin bugün düştüğünü ve önümüzdeki yedi günde neyin geleceğini listeler. Bir yıla kadar daha uzun bir süre isterseniz daha ileriye bakar.

Yalnızca doğum günlerini sormak için bunu söyleyin: “Bugün kimin doğum günü ve yaklaşan kimin?” Asistan bu durumda, kimsenin hatırlatılmasını istemediği doğum günlerini de bulur ve doğum yılı biliniyorsa her kişinin kaç yaşına girdiğini söyler. Hassas olarak işaretlenmiş bir alana yazılmış doğum günü, asistandan gizli kalır.

Bir asistan bağlamak için @doc(integrations.overview) sayfasını okuyun. Bir betik aynı soruyu [API](/docs/api) üzerinden sorabilir.

## Bir tarihi yanıtlayın

O tarihte iki yanıttan birini seçin:

- Hatırlatıcının ilgili olduğu şeyi yaptıysanız **Hatırladım**. Bunu günün kendisinden seçebilirsiniz.
- Gün geçip gittiyse **Unuttum**. Bunu ertesi günden seçebilirsiniz.

Monica **Hatırlandı olarak saklandı** ya da **Unutuldu olarak saklandı** der ve tarihi geçmişe taşır.

Yanıt kesindir. Bir tarihi yanıtladıktan sonra yanıtı değiştiremezsiniz ve o tarih için hâlâ gönderilmeyi bekleyen hiçbir şey gönderilmez. Hatırlatıcının kendisi sürer: yıllık bir doğum günü gelecek yıl, yanıtlanacak yeni bir tarihle geri gelir.

Yanıtsız bıraktığınız bir tarih **Gecikmiş** altında kalır. Sonraki tarihlerin gelmesini engellemez.

@doc(tasks.overview) sayfasında anlatıldığı gibi, bir hatırlatıcı her geldiğinde bir görev de oluşturabilir. Tarih ile görev ayrı ayrı kapatılır: tarihi yanıtlamak görevi tamamlamaz, görevi tamamlamak da tarihi yanıtlamaz.

## Bir hatırlatıcı ne zaman durur

Bir hatırlatıcı kendiliğinden durabilir ve sayfası bunun nedenini söyler:

- **Kayıt silinmişken hiçbir şey gönderilmez.** Hakkında olduğu kişi silindi.
- **Bu hatırlatıcının izleyeceği bir tarih yok.** Bir alandan bir tarih okuyordu ve tarih temizlendi. Yeni bir hatırlatıcı kurmak için tarihi, **Bu tarihi bana hatırlat** işaretliyken kişi üzerinde yeniden yazın.
- **Bu hatırlatıcının okuyacağı bir alan yok.** Okuduğu alan, kişinin şablonundan çıkarıldı. Alanı geri koyun, hatırlatıcı kendiliğinden yeniden başlar.
- **Görev kapalıyken hiçbir şey gönderilmez.** İlgili olduğu görev tamamlandı ya da iptal edildi. Görevi yeniden açın, henüz gelmemiş tarihler geri gelsin.

## Sonraki adımlar

- Bir hatırlatıcının size tam olarak ne zaman ulaştığını bilmek için @doc(reminders.how-they-work) sayfasını okuyun.
- @doc(reminders.create, "Başka bir hatırlatıcı ayarlayın").
