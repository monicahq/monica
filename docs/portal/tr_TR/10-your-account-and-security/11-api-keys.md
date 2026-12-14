---
id: security.api-keys
title: API anahtarı oluşturun
description: Bir betiğin, bir yapay zekâ asistanının ya da telefonunuzun adres defterinin sizin adınıza hareket etmesini sağlayan bir anahtar oluşturun ve Monica’nın onu neden yalnızca bir kez gösterdiğini öğrenin.
slug: api-anahtari-olusturun
section: hesabiniz-ve-guvenliginiz
last_updated: 2026-11-20
---

# API anahtarı oluşturun

API anahtarı, bir betiğin, bir yapay zekâ asistanının ya da telefonunuzdaki kişiler uygulamasının sizin adınıza, tam olarak sizin sahip olduğunuz erişimle hareket etmesini sağlar. Hangisine ihtiyacınız olduğunu @doc(integrations.overview) sayfası anlatır.

## Anahtar oluşturun

::::steps
:::step title="Güvenlik ayarlarınızı açın"
Ayarlarınızı açın, **Güvenlik ve erişim** seçeneğini seçin, **Adınıza neyin hareket ettiği** altında **API anahtarları** bölümünü açın ve **Anahtar oluştur** düğmesini seçin.

::screenshot{label="Güvenlik ayarlarının API anahtarları bölümü: bir Anahtar oluştur düğmesi ve henüz anahtar yok" src="1-settings.security.index.webp"}
:::

:::step title="Ona ad verin"
**Ad** alanına bir yıl sonra tanıyacağınız bir şey yazın, örneğin `Telefon adres defteri` ya da betiğin adı.
:::

:::step title="Neyin kullanacağını söyleyin"
**Bu anahtarı ne kullanacak** alanında **Kişisel betik** ya da **Yapay zekâ asistanı** seçeneğini seçin. Bu yalnızca anahtarlarınızı listede ve günlüklerinizde birbirinden ayırır. Anahtarın neye eriştiğini hiç değiştirmez.
:::

:::step title="Hassas alanlara karar verin"
Bir cihazın ihtiyacı olmadıkça **Bu anahtarın hassas olarak işaretlenmiş alanların değerlerini okumasına izin ver** seçeneğini kapalı bırakın. Bir telefondaki adres defterini, telefondaki diğer uygulamalar okuyabilir.
:::

:::step title="Oluşturun"
**Anahtar oluştur** düğmesini seçin. Monica önce sizin olduğunuzu doğrulamanızı ister.
:::
::::

:::warning
Anahtarı şimdi, **Panoya kopyala** ile kopyalayın. Monica onu yalnızca bu seferde gösterebilir: yalnızca karıştırılmış bir sürümünü saklar. Kaybederseniz iptal edin ve başka bir tane oluşturun.
:::

Bir anahtarın süresi kendiliğinden dolmaz. Liste her anahtarın ne zaman oluşturulduğunu ve en son ne zaman kullanıldığını gösterir.

## Telefonunuzda kullanın

Adresi görmek için **API anahtarları** bölümünden sonraki **Kişiler ve takvim uygulamaları** bölümünü açın. Telefonunuzun ya da bilgisayarınızın kişiler uygulamasında o adresi, e-posta adresinizi ve parola olarak bir API anahtarını kullanın. Hesap parolanız orada çalışmaz. [CardDAV ve CalDAV](/docs/carddav) her cihazı adım adım anlatır.

Betikler için [API başvurusu](/docs/api) anahtarın nasıl gönderileceğini anlatır.

## Anahtarı iptal edin

Anahtarda **İptal et** düğmesini seçin, sonra onaylayın. Onu hâlâ kullanan her şey hemen çalışmaz olur ve anahtar geri getirilemez.
