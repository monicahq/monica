---
id: security.assistants
title: Bağlı uygulamalarınızı yönetin
description: Hesabınıza ulaşması için izin verdiğiniz her uygulamayı, telefondaki Monica uygulamasını ya da bir yapay zekâ asistanını görün ve artık kullanmadıklarınızın bağlantısını kesin.
slug: bagli-uygulamalar
section: hesabiniz-ve-guvenliginiz
last_updated: 2026-12-10
---

# Bağlı uygulamalarınızı yönetin

Bazı uygulamalar hesabınıza bir API anahtarıyla değil, sizden oturum açmanızı ve onları onaylamanızı isteyerek ulaşır: telefonunuzdaki Monica uygulaması ya da Claude veya ChatGPT gibi bir yapay zekâ asistanı. Her onay bir bağlantıdır. Uygulama, oturumu kapanana, 30 gün kullanılmadan kalana ya da siz bağlantısını kesene kadar sizin adınıza hareket eder.

Her uygulama aynı şekilde oturum açar. Monica onun oturum açma sayfasını açar, siz her zamanki gibi oturum açarsınız, sonra Monica, uygulamanın adını taşıyan bir bağlantı sorusunu (örneğin **Monica for mobile asistanını bağla**) ve sizi geri göndereceği adresi gösterir. Bağlantıyı kendiniz başlattıysanız **İzin ver** düğmesini seçin, çünkü bir uygulama kendi adını kendisi koyar. Monica bunu, daha önce izin vermiş olsanız bile, bir uygulama her bağlandığında sorar.

Telefonunuzdaki uygulamayı bağlamak için @doc(security.mobile-app) sayfasına bakın. Bir asistanın nasıl bağlanacağını [MCP kılavuzu](/docs/mcp) anlatır.

## Bağlı uygulamalarınızı görün

Ayarlarınızı açın ve **Güvenlik ve erişim** seçeneğini seçin. **Adınıza neyin hareket ettiği** altında **Bağlı uygulamalar** bölümünü açın. Her bağlantıyı, en yenisi başta olacak şekilde listeler. Örneğin telefonunuz **Pixel 9** olarak, ardından **Monica for mobile**, neler yapabileceği, ne zaman bağlandığı ve en son ne zaman kullanıldığıyla görünür. Bir asistan kendi adıyla görünür. Hiçbir şey bağlı değilse **Bağlı uygulama yok** der.

Her oturum açma ayrı bir bağlantıdır. İki telefon iki satırdır ve iki kez bağladığınız bir asistan da iki satırdır. Bunun yerine bir API anahtarı kullanan uygulama **API anahtarları** altında listelenir. Bkz. @doc(security.api-keys).

:::note
Bağlantılar listelenmeden önce bağladığınız bir asistan, tüm erişimi için tek satır olarak görünür. Çalışmaya devam eder ve bağlantısını kesmek hepsini keser.
:::

## Bir uygulamanın bağlantısını kesin

Bir telefonu kaybettiğinizde, sattığınızda ya da bir asistanı artık kullanmadığınızda bunu yapın.

:::warning
Uygulama erişimini hemen kaybeder ve geri gelebilmesi için size yeniden sorması gerekir.
:::

::::steps
:::step title="Başlayın"
Uygulamada **Bağlantıyı kes** düğmesini seçin.
:::

:::step title="Onaylayın"
Monica, uygulamanın erişimini hemen kaybedeceğini ve diğer bağlantılarınızın olduğu gibi kalacağını söyler. **Bağlantıyı kes** düğmesini seçin. Monica önce sizin olduğunuzu doğrulamanızı ister.
:::
::::

Monica uygulamanın bağlantısının kesildiğini söyler. Diğer telefonlarınız, asistanlarınız ve API anahtarlarınız çalışmaya devam eder. Uygulamadan çıkış yapmak, o tek bağlantı için aynı işi yapar.

## Bir asistan sorun bildirdiğinde

Monica’nın bir aracı başarısız olduğunda, eksik olduğunda ya da bir asistanı yanıltığında asistan, aracı düzeltebilmeleri için Monica’nızın yöneticilerine bir rapor gönderebilir. Ondan, isteğinizi kendi sözcükleriyle anlatması ve kasalarınızdaki adları, tarihleri ve diğer ayrıntıları dışarıda bırakması istenir. Rapor hangi hesaptan geldiğini söyler.

Her rapor hesap günlüğünüzde, çağrı ise entegrasyon etkinliğinizde görünür.

## Bir uygulamanın ya da anahtarın ne yaptığını görün

Ayarlarınızı açın, **Güvenlik ve erişim** seçeneğini seçin, **Bağlı uygulamalar** bölümünü açın, sonra **Entegrasyon etkinliğini görüntüle** düğmesini seçin. Bir API anahtarının, bağlı bir uygulamanın ya da bir asistanın hesabınıza yaptığı her isteği, yalnızca okuduklarını ve Monica’nın reddettiklerini de içerecek şekilde, en yenisi başta olarak listeler. Yalnızca o isteklere bakmak için bir anahtarın ya da uygulamanın yanındaki **Etkinlik** seçeneğini seçin.

Her istek hangi anahtarın ya da uygulamanın yaptığını, neyi istediğini, nasıl bittiğini ve ne kadar sürdüğünü söyler. Geldiği internet adresini ve yaptığı değişiklikleri görmek için açın; değişiklikler @doc(account.logs) sayfasında da görünür. Kaldırdığınız bir uygulama ya da anahtar adını burada **Artık bağlı değil** işaretiyle korur.

Monica yalnızca bir isteğin adını verdiği kayıtların tanımlayıcılarını saklar; gönderilenleri ya da alınanları asla. İstekler 90 gün sonra ya da örneğinizin belirlediği süre sonunda kaldırılır.
