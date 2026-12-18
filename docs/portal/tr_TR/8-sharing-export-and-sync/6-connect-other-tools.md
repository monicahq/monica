---
id: integrations.overview
title: Monica’yı diğer araçlara bağlayın
description: Başka yazılımların kayıtlarınıza ulaşması için telefon eşitlemesi, API ve bir yapay zekâ asistanı arasında seçim yapın.
slug: monicayi-diger-araclara-baglayin
section: paylasma-disa-aktarma-ve-esitleme
last_updated: 2026-12-18
---

# Monica’yı diğer araçlara bağlayın

Monica, başka yazılımların kaydettiklerinize ulaşması için üç yol sunar. Kimin kullandığı ve neler yapabildikleri bakımından farklıdırlar. Aşağıda bağlantısı verilen kılavuzlar ayrıntıları içerir; bu sayfa birini seçmenize yardımcı olur.

## Telefonunuz ve bilgisayarınız: CardDAV ve CalDAV

Monica kişilerinizi zaten kullandığınız kişiler ve takvim uygulamalarında görmek için kullanın.

- **Kişiler** iki yönde eşitlenir. Her kasa bir adres defteri olarak görünür. Telefonunuza eklediğiniz bir kişi Monica’da görünür, Monica’daki bir değişiklik telefonunuza ulaşır.
- **Takvimler** salt okunurdur. Her kasa, doğum günleri gibi yinelenen tarihlerin bir takvimini ve görev listelerini destekleyen uygulamalar için yanıt bekleyen hatırlatıcıların bir listesini sunar.

[CardDAV ve CalDAV](/docs/carddav) ile kurun.

## Kendi betikleriniz: API

Kayıtlarınızı okuyan ya da değiştiren bir program yazdığınızda, örneğin başka bir sistemden kişi içe aktarmak için, bunu kullanın. API JSON ile yanıt verir ve bir betik, ayarlarınızda oluşturduğunuz bir API anahtarıyla oturum açar. Bir anahtar, hassas olarak işaretlenmiş alanlara ancak oluştururken **Bu anahtarın hassas olarak işaretlenmiş alanların değerlerini okumasına izin ver**’i işaretlerseniz ulaşır; @doc(security.api-keys) bunu gösterir.

[API başvurusunu](/docs/api) okuyun.

## Bir yapay zekâ asistanı: MCP

Claude ya da ChatGPT gibi bir asistanın bir konuşmada kişileri bulmasına, eklemesine ya da şablonlarınızı biçimlendirmesine izin vermek için bunu kullanın. Asistan bir API anahtarıyla ya da sizin adınıza Monica’da oturum açarak bağlanır. Bir asistanın bağlantısını ayarlarınızdan istediğiniz zaman kesebilirsiniz.

monicahq.com’da Claude ve ChatGPT’nin her birinin resmî bir Monica eklentisi vardır: [Claude eklentisini](https://claude.ai/customize/plugins/id/20fe9e77-9efa-4905-a06c-85f6b847be8b%40anthropic-plugin-directory?via=directory) ya da [ChatGPT eklentisini](https://chatgpt.com/plugins/plugin_asdk_app_6b133941a42c8191b2519b88fc0dfd25) açın, bağlayın ve Monica hesabınızda oturum açın. API anahtarı gerekmez. Eklentiler yalnızca monicahq.com’a ulaşır. Birinin kendi sunucusunda çalıştırdığı bir örnekte, MCP kılavuzunun gösterdiği gibi Monica’yı asistana özel bir bağlayıcı olarak ekleyin.

[MCP kılavuzunu](/docs/mcp) izleyin.

## Üçünün ortak yanları

- **Sizin adınıza hareket ederler.** Bir telefonun, betiğin ya da asistanın yaptığı her şey, kullandığınız ekranlarla aynı kurallara tabi olarak, sizin adınıza yapılır.
- **Yalnızca hesabınıza ulaşırlar.** Bir anahtar ya da bağlantı, başkasının kayıtlarına asla ulaşmaz.
- **İstek sınırları vardır.** API ve CardDAV birlikte kişi başına dakikada 60 istek kabul eder. monicahq.com’da bir asistanın dakikada 60 istekle kendi sınırı vardır. Birinin kendi sunucusunda çalıştırdığı bir örnek, asistanlar için sınır koymaz.

## Hangisini seçmeli

| İstediğiniz | Kullanın |
| --- | --- |
| Monica kişilerini telefonunuzda görmek | CardDAV |
| Doğum günlerini takvim uygulamanızda görmek | CalDAV |
| Başka bir sistemden bir kez kişi içe aktarmak | API |
| Kişileriniz hakkında sade sözlerle soru sormak | MCP |
| Bir kişiyi birine teslim etmek | İkisi de değil: @doc(export.vcard, "bir vCard dışa aktarın") ya da @doc(sharing.create-link, "bir bağlantı paylaşın") |
