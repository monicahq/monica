---
id: hosting.monitoring
title: Örneğinizi Sentry ile izleyin
description: Kendi Monica’nızı Sentry’ye bağlayarak hatalarını görün, ne yaptığını sayın ve yavaş bir sayfanın zamanını nerede harcadığını bulun.
slug: sentry-ile-izleme
section: basvuru-kaynagi
last_updated: 2026-12-04
---

# Örneğinizi Sentry ile izleyin

Bu sayfa, kendi Monica’sını işleten kişi içindir. Monica’yı monicahq.com’da kullanıyorsanız burada kurmanız gereken bir şey yok.

[Sentry](https://sentry.io) bir izleme hizmetidir. Monica’nız bir Sentry projesinin adresini öğrendiğinde oraya üç tür bilgi gönderir:

- **Hatalar**, her biri kendisine yol açanlarla birlikte; böylece örneğinizi kullananlar size söylemeden önce bir sorunu duyarsınız.
- **Ölçümler**, örneğinizin ne yaptığının sayıları: bu hafta kaç kişi oturum açtı, kaç e-posta çıktı, bir asistan bir aracı kaç kez çağırdı.
- **Profiller**, yavaş bir sayfanın ya da yavaş bir arka plan işinin zamanını işlev işlev nerede harcadığını gösterir.

Monica’yı işletmek için bunların hiçbirine ihtiyacınız yok. Örneğinizin sağlıklı olduğunu günlüklerini okumadan bilmek istediğinizde ya da bir şey yavaş olduğunda ve nedenini bilmek istediğinizde kullanın.

## Örneğinizi bağlayın

Sentry’de Laravel türünde bir proje oluşturun ve Sentry’nin ona verdiği adresi kopyalayın (`https://` ile başlar ve bir sayıyla biter). Sonra onu örneğinizin yapılandırmasında ayarlayın:

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

Bundan sonra hatalar ve ölçümler Sentry’ye ulaşır. Adresi boş bırakırsanız örneğinizden hiçbir şey çıkmaz.

## Ayarlar

| Ayar | Ne yapar | Varsayılan |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | Sentry projenizin adresi. Boşken hiçbir şey gönderilmez. | Boş |
| `SENTRY_ENABLE_METRICS` | Aşağıdaki ölçümleri gönderir. Hataları sürdürüp sayımları durdurmak için `false` yapın. | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | Sentry’nin baştan sona izlediği istek ve iş payı, `0` ile `1` arasında. | Kapalı |
| `SENTRY_PROFILES_SAMPLE_RATE` | İzlenen bu istek ve işlerden ayrıca profili çıkarılanların payı, `0` ile `1` arasında. | Kapalı |

`0.1` ondan birini ifade eder. `1` hepsini ifade eder; bu, denerken uygundur ve yoğun bir örnekte maliyetlidir.

## Ne ölçülür

Her ölçüm bir sayımdır. Sentry seçtiğiniz dönemde kaç kez olduğunu gösterir ve sayımı özelliklerine göre bölmenize izin verir.

| Ölçüm | Ne zaman sayılır | Özellikler |
| --- | --- | --- |
| `account.created` | Biri bir hesap oluşturur | `method`: `password`, `passkey` ya da `provider` |
| `account.deleted` | Bir hesap silinir | `requested_by`: `owner` ya da `administrator` |
| `sign_in` | Biri oturum açar ya da reddedilir | `method`: `password`, `email_link`, `passkey` ya da `provider`. `outcome`: `accepted` ya da `refused` |
| `email.sent` | Bir e-posta çıkar | `type`: e-postanın türü, örneğin `login_failed` ya da `new_login`, veya Monica’nın hesabın günlüğünde tutmadığı bir e-posta için `other` |
| `mcp.tool_called` | MCP ile bağlı bir asistan bir aracı çağırır | `tool`: aracın adı ya da `unknown`. `outcome`: `succeeded`, `refused`, `invalid_parameters` ya da `error` |
| `data.transferred` | Bir hesap dışa aktarımı, bir hesap içe aktarımı ya da bir vCard dışa aktarımı biter | `kind`: `account_export`, `account_import` ya da `vcard_export`. `outcome`: `succeeded`, `failed` ya da `refused` |

Birkaç ayrıntı sayımların okunmasını kolaylaştırır:

- İki adımlı doğrulamalı bir oturum açma, ikinci adım bittiğinde bir kez sayılır.
- Anahtarını ya da bağlantısını kullanan bir uygulama ya da asistan oturum açma değildir, bu yüzden sayılmaz.
- Bir grubu vCard olarak dışa aktarmak, dosyadaki her kart için bir sayılır.
- Bir hata nedeniyle bitmeden geri alınan bir şey yapılmış olarak sayılmaz.

İstekler, veritabanı sorguları ve işler burada ölçülmez: bir izleme payı belirlediğinizde süreleri zaten Sentry’ye ulaşır.

## Yavaş bir sayfanın zamanını nerede harcadığını bulun

Profil çıkarmak iki şey gerektirir.

Birincisi, izleme açık olmalıdır, çünkü Monica yalnızca Sentry’nin zaten izlediği bir isteğin ya da işin profilini çıkarır. İki payı da ayarlayın:

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

Bu değerlerle Sentry on istekten birini izler ve izlediği her birinin profilini çıkarır. İzleme payı olmayan bir profil payı hiçbir şeyin profilini çıkarmaz.

İkincisi, PHP’nin, kod çalışırken ne yaptığını kaydeden Excimer uzantısına ihtiyacı vardır. Monica’nın Docker imajı onu zaten içerir. Monica’yı kendi sunucunuza kuruyorsanız `pecl install excimer` ile kurun ve etkinleştirin, sonra PHP’yi yeniden başlatın. Bu olmadan her sayfa yine çalışır ve Sentry yalnızca profil almaz.

Sentry’de yavaş bir isteği **Traces** altında açın. Profili ekli olarak gelir ve zamanı hangi işlevlerin aldığını gösterir.

:::note
`/up` adresindeki sağlık denetimi asla izlenmez ya da profili çıkarılmaz; bu yüzden onu her dakika denetleyen bir izleme hizmeti Sentry projenizi doldurmaz.
:::

## Örneğinizden ne çıkar

Monica bir adres defterinin içeriğini asla Sentry’ye göndermez. Bir ölçüm yalnızca yukarıda listelenen değerleri taşır, hepsi sabit bir listeden seçilir: asla bir hesabı, bir kişiyi, bir kasayı, bir e-posta adresini ya da birinin yazdığı herhangi bir şeyi. Monica ayrıca Sentry’nin, istek yapan kişilerin adresleri gibi kişisel bilgi toplamasını kapalı tutar.

Bir hata raporu, hatanın koddaki yerini içerir ve bir profil çalışan işlevlerin adlarını içerir.

## Sonraki adımlar

- Monica’nın kullandığı sayıları @doc(reference.limits) sayfasında denetleyin.
- Örneğinizin hangi e-postaları gönderdiğini @doc(reference.emails) sayfasında görün.
