---
id: tasks.overview
title: Yapmanız gerekenleri takip edin
description: Görevleri bir asistan ya da API aracılığıyla ilgili oldukları kişilerin ve şeylerin yanında tutun ve bir hatırlatıcının onları sizin için oluşturmasını sağlayın.
slug: gorevler
section: kasalar
last_updated: 2027-01-01
---

# Yapmanız gerekenleri takip edin

Görev, yapmayı düşündüğünüz tek bir şeydir: Monica’nın doğum günü için masa ayırtmak, Ross’a kitabını geri göndermek, Marcel için veterineri aramak. İlgili olduğu kişilerin ve şeylerin yanında, bir kasada durur.

:::note
Görevlerin henüz bir ekranı yok. Onları Monica’ya bağlı bir asistan ya da [API](/docs/api) üzerinden oluşturur ve tamamlarsınız. **Kasalar** sayfası her kasada henüz yapılacak görevleri sayar, bir görevle ilgili hatırlatıcılar da diğer hatırlatıcılarınızla birlikte görünür.
:::

## Bir görev neler tutar

- **Bir başlık** ve isterseniz daha uzun bir açıklama.
- Yapılmış olması gereken **bir gün** ya da hiç gün. Günün saati yoktur.
- **Neyle ilgili olduğu**: aynı kasadaki kişiler, profiller, gruplar, etkinlikler, eşyalar, notlar ya da listeler. Bir görev bunların birkaçıyla ilgili olabilir.
- **Kimin yapacağı.** Kimseye atanmamış bir görev istemediğiniz sürece bu sizsiniz.
- **Diğer görevler.** Bir görev başka bir görevden önce gelebilir ya da yalnızca onunla ilişkili olabilir. Monica bir görevin bir başkasını beklediğini size söyler ve yine de onu tamamlamanıza izin verir.

## Bir asistana sorun

@doc(integrations.overview) sayfasında gösterildiği gibi bir asistan bağladıktan sonra, ne istediğinizi ona sade sözlerle söyleyin:

- “Cumaya kadar Monica’nın doğum günü için masa ayırtma görevi ekle, Monica ile ilgili olsun.”
- “Friends kasamda bu hafta ne yapmam gerekiyor?”
- “Masayı ayırttım. Tamamlandı olarak işaretle.”

## Tamamlayın, iptal edin ya da silin

Bir görevi yapıldığında **tamamlayın**. Ondan vazgeçtiyseniz ve bir izini saklamak istiyorsanız **iptal edin**. Her ikisi de yeniden açılabilir.

:::warning
Silinen bir görev çöp kutusuna gitmez. Hatırlatıcılarıyla birlikte tamamen yok olur. İlgili olduğu şey kalır.
:::

## Bir görevi size hatırlatsın

Bir görevin, her biri kendi gününde olmak üzere istediğiniz kadar hatırlatıcısı olabilir. @doc(reminders.how-they-work) sayfasında anlatıldığı gibi size her zamanki kanallarınızdan ulaşırlar. Görevi tamamlamak ya da iptal etmek onları susturur. Yeniden açmak, henüz gelmemiş tarihleri geri getirir.

## Görevi bir hatırlatıcı oluştursun

Bazı hatırlatıcılar her geldiklerinde sizden bir şey yapmanızı ister. Diyelim ki Chandler’ın kirası her ayın birinde ödeniyor: bir asistandan hatırlatıcının görev oluşturmasını isteyin; her ay, adını hatırlatıcıdan alan, o gün yapılacak ve Chandler ile ilgili yeni bir görev bulursunuz.

Yalnızca gelecek tarihler görev oluşturur ve aynı gün için asla iki tane oluşturmaz. Hatırlatıcıyı değiştirmek ya da silmek, önceden oluşturulmuş görevleri olduğu gibi bırakır.

Hatırlatıcının tarihi ile görevi ayrı ayrı kapatılır. Görevi tamamlamak tarihi yanıtlamaz, @doc(reminders.answer, "tarihi yanıtlamak") da görevi tamamlamaz.

Hassas olarak işaretlenmiş bir alanı okuyan bir hatırlatıcı, alanın söylediği kadarını söyleyen görevler oluşturur. Bir asistan onları asla görmez; bir betik ise yalnızca hassas alanları okumasına izin verilen bir API anahtarıyla görür.

## Dışa aktarmada görevler

Hesabınızı dışa aktardığınızda görevleri de onunla birlikte gider: durumları, geçmişleri, neyle ilgili oldukları, sıraları ve hatırlatıcıları. Dosyayı içe aktarmak, içe aktarmanın sizin için listelediği birkaç istisna dışında onları geri getirir:

- Eşyalara, notlara ve listelere olan bağlantılar dışarıda bırakılır, çünkü dışa aktarma bunları henüz taşımaz.
- Bir görevin atandığı başka biri dışarıda bırakılır. Size atanmış olan sizde kalır.
- Günü çoktan geçmiş tek bir güne ayarlanmış bir hatırlatıcı dışarıda bırakılır.

## Sonraki adımlar

- @doc(integrations.overview, "Bir asistan ya da bir betik bağlayın").
- Bir kişi hakkında @doc(reminders.create).
