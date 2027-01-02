---
id: import.vcard
title: Bir vCard dosyasını içe aktarın
description: Bir .vcf dosyasındaki kişileri bir kasaya alın, önce dosyanın içeriğini görün ve kasada zaten bulunan kişilere ne olacağını seçin.
slug: bir-vcard-dosyasini-ice-aktarin
section: paylasma-disa-aktarma-ve-esitleme
last_updated: 2026-12-20
---

# Bir vCard dosyasını içe aktarın

`.vcf` ile biten bir vCard dosyası, bir telefonun, bir e-posta sağlayıcısının ya da başka bir kişi uygulamasının dışa aktardığı şeydir. Bir ya da çok sayıda kişi içerir. Monica onu okur, içeriğini gösterir ve siz onaylayınca kişileri bir kasaya ekler.

İçe aktarmayı iki yerden başlatabilirsiniz:

- **Bir kasanın Kişiler sayfasından.** Kişiler o kasaya girer ve hiçbir şey size nereye diye sormaz.
- **Ayarlarınızın İçe aktarma ekranından.** Dosya okunduktan sonra kasayı seçersiniz ya da yeni bir kasaya ad verirsiniz.

## Başlamadan önce

- **Sizin olduğunuzu doğrulamanın bir yolu.** **Bu dosyayı oku** seçeneğini seçtiğinizde Monica, sizin olduğunuzu parolanızla, bir geçiş anahtarıyla ya da e-posta adresinize gönderilen bir bağlantıyla doğrulamanızı ister.
- **Kişiler için bir kasa ya da yeni bir kasaya yer.** Ücretsiz plan, bir hesabın tutabileceği kişi ve kasa sayısını sınırlar; @doc(reference.limits) bunları listeler. Dosya bir sınırı aşacaksa Monica başlamayı reddeder ve hangisi olduğunu söyler.

## Dosyayı bir kasaya içe aktarın

::::steps
:::step title="İçe aktarmayı kasadan açın"
Kasayı açın, ardından **Kişiler**’i. **Birini ekle** düğmesinin yanındaki menüde **vCard dosyası içe aktar**’ı seçin. Ekran, kişilerin gireceği kasanın adını söyler.
:::

:::step title="Dosyayı seçin"
`.vcf` dosyanızı seçin ve **Bu dosyayı oku**’yu seçin. Henüz hiçbir şey yazılmaz. Monica, dosyanın kaç kişi içerdiğini ve bunların kaç e-posta, telefon numarası, adres ve fotoğraf taşıdığını listeler.
:::

:::step title="İçe aktarmayı başlatın"
Kasa gösterilir ve değiştirilemez. **İçe aktarmayı başlat**’ı seçin. İşlem bittiğinde bir e-posta alırsınız ve ekran kaç kişinin geldiğini ve hangi kartların dışarıda bırakıldığını gösterir.
:::
::::

Bu yol yalnızca vCard dosyası kabul eder. Bir kasadan gönderilen bir Monica dışa aktarması okunduktan sonra reddedilir ve nedeni sizi ayarlarınızın İçe aktarma ekranına yönlendirir.

## Dosyayı ayarlardan içe aktarın

::::steps
:::step title="İçe aktarma ekranını açın"
**Ayarlar**’ı, ardından **İçe aktarmak**’ı açın. Ekran, kabul ettiği her dosya türünü listeler: ikisi de `.json` ile biten bir Monica 4 dışa aktarması ve bir Monica dışa aktarması, ve `.vcf` ile biten bir vCard dosyası.
:::

:::step title="Dosyayı seçin"
`.vcf` dosyanızı seçin ve **Bu dosyayı oku**’yu seçin. Henüz hiçbir şey yazılmaz ve Monica dosyanın içeriğini listeler.
:::

:::step title="Kasayı seçin"
Var olan bir kasayı seçin ya da yeni bir kasaya ad verin. Bir vCard dosyası kimseyi adlandırmadığı için hangi kişinin siz olduğunu asla sormaz.
:::

:::step title="İçe aktarmayı başlatın"
**İçe aktarmayı başlat**’ı seçin. İşlem bittiğinde bir e-posta alırsınız ve ekran kaç kişinin geldiğini ve hangi kartların dışarıda bırakıldığını gösterir.
:::
::::

## Kişiler zaten kasadayken

İçe aktarılan her kişi, geldiği kartın tanımlayıcısını hatırlar. Kasada bu dosyanın kartlarından oluşturulmuş kişiler zaten varsa Monica kaç tane olduğunu söyler ve hepsi için bir kez sorar:

- **Dışarıda bırak.** Önceden seçili olan seçenek budur.
- **Yeni kişiler olarak yeniden ekle.** Her çift o zaman Yinelenenler ekranında görünür ve orada birleştirebilirsiniz.

İçe aktarma yalnızca kişi ekler. Kasanın zaten tuttuğu bir kişiyi asla değiştirmez, birleştirmez ya da yerine geçmez.

## Neler gelir

Her ad, e-posta adresi, telefon numarası, posta adresi, doğum günü ve gömülü fotoğraf gelir. Kişi şablonunda karşılığı olmayan her şey kişinin kartında kalır ve rapor onu sayar. Web adresi olarak verilen bir fotoğraf indirilmez ve rapor onu getirilmemiş olarak sayar.

Bazı kartlar dışarıda bırakılır ve rapor her birini dosyadaki konumu ve taşıdığı adla listeler:

- bozuk ya da yarım kalmış bir kart;
- adı, kuruluşu, takma adı, e-posta adresi ya da telefon numarası olmayan bir kart;
- başka kartları üye olarak listeleyen bir grup kartı.

Dosyanın her kartı ya içe aktarılır ya da listelenir; yani hiçbiri sessizce kaybolmaz.

## Bir içe aktarmayı geri alın

İçe aktarma yazarken **İçe aktarmayı durdur**’u, ardından **Durdur ve geri al**’ı seçerek yazdığı her şeyi kaldırın. Hesabınız başlamadan önceki haline döner.

## Sonraki adımlar

- Bir kişiyi dosya olarak çıkarmak için @doc(export.vcard).
- Monica Classic’ten geçmek için @doc(import.monica-classic).
