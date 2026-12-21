---
id: security.two-factor
title: İki adımlı doğrulamayı açın
description: Oturum açmanıza bir kimlik doğrulama uygulamasından altı haneli bir kod ekleyin; böylece çalınan bir parola tek başına hesabınızı açamaz.
slug: iki-adimli-dogrulamayi-acin
section: hesabiniz-ve-guvenliginiz
last_updated: 2026-12-20
---

# İki adımlı doğrulamayı açın

Bir parola tahmin edilebilir, yeniden kullanılabilir ya da çalınabilir. İki adımlı doğrulama açıkken Monica ayrıca telefonunuzdaki bir uygulamadan altı haneli bir kod ister; bu kod her otuz saniyede bir değişir ve uzaktan alınamaz. Parolanızı öğrenen biri telefonunuz olmadan yine de oturum açamaz.

Telefonunuzda bir kimlik doğrulama uygulaması gerekir; herhangi biri işe yarar. Aşağıda anlatıldığı gibi bir güvenlik anahtarı aynı işi kodsuz yapar.

## Açın

::::steps
:::step title="Güvenlik ayarlarınızı açın"
Ayarlarınızı açın ve **Güvenlik ve erişim** seçeneğini seçin. **Oturum açma** altında **İki adımlı doğrulama** bölümünü açın ve **Kimlik doğrulama uygulaması** yanındaki **Aç** düğmesini seçin. Monica önce sizin olduğunuzu doğrulamanızı ister.

::screenshot{label="Güvenlik ayarlarının İki adımlı doğrulama bölümü: bir Kimlik doğrulama uygulaması satırı ve Aç düğmesi" src="1-settings.security.index.webp"}
:::

:::step title="Uygulamanızı eşleştirin"
Kimlik doğrulama uygulamanızda bir hesap ekleyin ve kamerayı Monica’nın gösterdiği kareye doğrultun. Kamera yoksa **Kamera yok mu? Bunun yerine bunu uygulamaya yazın.** altında gösterilen anahtarı yazın.
:::

:::step title="Çalıştığını kanıtlayın"
Uygulamanızın gösterdiği altı rakamı **Altı haneli kod** alanına yazın, sonra **Aç** düğmesini seçin.
:::

:::step title="Kurtarma kodlarınızı kaydedin"
Monica sekiz kurtarma kodu gösterir. Onları şimdi kaydedin: yalnızca bir kez gösterilirler. @doc(security.recovery-codes) sayfası onları anlatır.
:::
::::

Kod kabul edilene kadar hesabınızda hiçbir şey değişmez, bu yüzden kurulum sırasında kendinizi dışarıda bırakamazsınız. Monica **O kod doğru değil** derse uygulamanın güncel kodu gösterdiğinden emin olun ve yeniden deneyin.

## Açıkken oturum açmak

Parolanızdan, bir oturum açma bağlantısından ya da bir dış hizmetten sonra Monica **Bir adım kaldı** ekranını gösterir. Uygulamanızın gösterdiği kodu **Altı haneli kod** alanına yazın ve **Doğrula** düğmesini seçin.

Monica geçiş anahtarından sonra kod istemez, çünkü geçiş anahtarı hem cihaza sahip olduğunuzu hem de onu açabildiğinizi zaten kanıtlar.

Telefonunuzu kaybettiyseniz aynı alana kurtarma kodlarınızdan birini yazın. Her biri bir kez çalışır.

## Kod yerine bir güvenlik anahtarı kullanın

Güvenlik anahtarı, yazdığınız bir kod yerine dokunduğunuz bir şeydir: küçük bir USB ya da NFC anahtarı, ya da bilgisayarınızın veya telefonunuzun parmak izi okuyucusu ya da ekran kilidi. Uygulama gibi, parolanızdan sonra ikinci bir adımdır ve birini, diğerini ya da ikisini birden kullanabilirsiniz.

**Güvenlik ve erişim** sayfasında **İki adımlı doğrulama** bölümünü açın, **Güvenlik anahtarları** yanındaki **Güvenlik anahtarı ekle** düğmesini seçin ve tarayıcınızın istediklerini izleyin. Eklediğiniz ilk anahtar iki adımlı doğrulamayı açar ve uygulamada olduğu gibi size kurtarma kodları verir.

Oturum açarken **Bir adım kaldı** ekranı **Güvenlik anahtarı veya geçiş anahtarı kullan** seçeneğini sunar. Tarayıcınız istediğinde anahtarınıza dokunun ya da cihazınızı açın.

Son anahtarınızı kaldırırsanız ve eşleşmiş bir uygulama yoksa iki adımlı doğrulama kapanır ve kurtarma kodlarınız çalışmaz olur.

Güvenlik anahtarı yalnızca parolanızdan sonra bir adım ekler. Geçiş anahtarı ise parolanın yerini alır ve tek başına oturumunuzu açar: @doc(security.passkeys) sayfası bunu anlatır.

## Kapatın

**Güvenlik ve erişim** sayfasında **İki adımlı doğrulama** bölümünü açın, **Kapat** düğmesini seçin, sonra onaylayın.

:::warning
Kapatmak, uygulamanızla eşleşmeyi ve kurtarma kodlarınızı unutturur. Bir güvenlik anahtarı eklemediyseniz oturum açmak için yine yalnızca parolanız yeter; eklediyseniz o anahtar yine istenir ve kurtarma kodlarınız çalışmaya devam eder. Yeniden açmak için uygulamanızı baştan eşleştirirsiniz.
:::

Monica, iki adımlı doğrulamayı açtığınızda ya da kapattığınızda e-posta göndermez.
