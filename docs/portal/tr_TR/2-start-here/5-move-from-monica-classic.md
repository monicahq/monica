---
id: import.monica-classic
title: Monica Classic’ten taşının
description: Verilerinizi Monica Classic’ten JSON dosyası olarak dışa aktarın, Monica’da okutun, gideceği kasayı seçin ve nelerin taşındığını kontrol edin.
slug: monica-classicten-tasinin
section: buradan-baslayin
last_updated: 2026-12-11
---

# Monica Classic’ten taşının

Monica’nın önceki sürümü olan Monica Classic’te kaydettiğiniz kişileri bu sürüme getirin.

Monica Classic, Monica 4 olarak da bilinir ve içe aktarma ekranları bu adı kullanır. Taşıma iki adımda olur: verilerinizi Monica Classic’ten tek bir dosya olarak dışa aktarır, ardından o dosyayı burada içe aktarırsınız. Dosyanın neyi içerdiğini görüp nereye gideceğini seçene kadar Monica’ya hiçbir şey yazılmaz, bu yüzden dosyayı önce okuyabilir, kararı sonra verebilirsiniz.

## Başlamadan önce

- **Bir Monica hesabı.** Henüz yoksa önce @doc(start.create-account) sayfasını izleyin.
- **Monica Classic hesabınıza erişim.** Dışa aktarmayı istemek için ona bir kez daha oturum açmanız gerekir.
- **Veriler için bir kasa ya da yeni bir kasaya yer.** İçe aktarma her şeyi tek bir @doc(concepts.model, "kasaya") yazar: ya sahip olduğunuz bir kasaya ya da oluşturduğu yeni bir kasaya. Ücretsiz plan, bir hesabın kaç kişi ve kasa tutabileceğini sınırlar; @doc(reference.limits) bunları listeler. Dosya planın izin verdiğinden fazla kişi içeriyorsa ya da yeni bir kasa sınırı aşacaksa Monica başlamayı reddeder ve hangi sınırın engel olduğunu söyler.

## Verilerinizi Monica Classic’ten dışa aktarın

Monica Classic iki dışa aktarma sunar. **JSON olarak dışa aktar** seçeneğini seçin. SQL dışa aktarması, Monica Classic’i kendi sunucusunda çalıştıran kişiler içindir ve Monica onu okuyamaz.

::::steps
:::step title="Dışa aktarma ekranını açın"
Monica Classic’e oturum açın, **Ayarlar** seçeneğini açın, ardından **Verileri dışa aktar** seçeneğini seçin.
:::

:::step title="JSON dışa aktarmasını isteyin"
**JSON olarak dışa aktar** altında **JSON olarak dışa aktar** seçeneğini seçin. Monica Classic **Dışa aktarmanız gönderildi** der ve dışa aktarma **Son dışa aktarmalar** altında **Gönderildi** olarak görünür.

::screenshot{label="Monica Classic’in Verileri dışa aktar ekranı: SQL olarak dışa aktar ve JSON olarak dışa aktar düğmeleri ve Son dışa aktarmalar altında Gönderildi olarak listelenen bir JSON dışa aktarması" src="1-classic.settings.export.webp"}
:::

:::step title="E-postayı bekleyin"
Dosyanın hazırlanması birkaç dakika sürer. Hazır olduğunda Monica Classic size bir e-posta gönderir.

::screenshot{label="Monica Classic’ten gelen, veri dışa aktarmasının indirilmeye hazır olduğunu söyleyen ve Dışa aktarmayı indir düğmesi bulunan e-posta" src="2-classic.email--export-ready.webp"}
:::

:::step title="Dosyayı indirin"
E-postadaki **Dışa aktarmayı indir** seçeneğini ya da **Verileri dışa aktar** ekranında dışa aktarmanın yanındaki **İndir** seçeneğini seçin. `.json` ile biten bir dosya alırsınız. Onu bulabileceğiniz bir yerde saklayın.
:::
::::

:::warning
Dosya şifrelenmemiştir. Monica Classic hesabınızdaki her şeyi içerir, bu yüzden eline geçiren herkes hepsini okuyabilir. İçe aktarma bittiğinde dosyayı silin.
:::

## Dosyayı Monica’da okutun

Monica önce dosyanın tamamını okur ve size neyi içerdiğini söyler. Bu adım hiçbir şey yazmaz.

::::steps
:::step title="İçe aktarmayı açın"
Monica’da ayarlarınızı açın ve **İçe aktarmak** seçeneğini seçin.
:::

:::step title="Dosyayı seçin"
İndirdiğiniz `.json` dosyasını **İçe aktarılacak dosya** alanında seçin, ardından **Bu dosyayı oku** seçeneğini seçin. Dosya bir hesabın tamamını içerdiği için Monica önce parolanızı ya da geçiş anahtarınızı ister. Dosya en fazla 512 MB olabilir.
:::

:::step title="Dosyanın içerdiklerini kontrol edin"
**Monica 4 kaynağından içe aktar** ekranı açılır. **Dosyanın içerdikleri** altında Monica, dosyadaki her türden şeyi sayar: kişiler, hatırlatıcılar, notlar, etkinlikler, ilişkiler ve benzerleri. Bir şey taşınmayacaksa sayının yanında bunu söyler.

::screenshot{label="Dosyanın okunduğunu söyleyen Monica 4 kaynağından içe aktar ekranı; Dosyanın içerdikleri altında kişilerin, hatırlatıcıların, aramaların, etkinliklerin, adreslerin, notların ve diğer türlerin sayısı listeleniyor" src="3-settings.accountImports.show--file-read.webp"}
:::
::::

Monica dosyayı okuyamazsa nedenini söyler ve hiçbir şey yazılmaz. En yaygın neden, SQL dışa aktarması gibi Monica Classic’in JSON dışa aktarması olmayan bir dosyadır. Yeniden JSON olarak dışa aktarın ve yeni dosyayı yükleyin.

## Bazı şeyler neden taşınmayacak

**Bazı şeyler neden taşınmayacak** altında Monica, her nedenin kapsadığı şeylerin gerekçesini ve sayısını verir. En sık göreceğiniz ikisi şunlardır:

- **Aynı ilişki, diğer taraftan görüldüğünde, yalnızca bir kez taşındı.** Monica Classic her ilişkiyi iki kez, her kişiden bir kez kaydediyordu. Ross, Emma’nın ebeveynidir ve Emma, Ross’un çocuğudur: Monica bunu bir kez kaydeder ve iki sayfada da görünür.
- **Bu türden hiçbir şey bir kasada tutulmaz.** Bazı şeyler hesaptaki kişilere değil Monica Classic hesabına aitti, örneğin diğer kullanıcılar, değişiklik geçmişi ve hatırlatıcı kuralları. Monica’nın bunlar için bir kasada yeri yoktur.

Başlamadan önce bu listeyi okuyun. Önemsediğiniz bir şey listelenmişse dosyayı yine de saklayabilir ve kararı sonra verebilirsiniz.

## Nereye gideceğini seçin

::::steps
:::step title="Bir kasa seçin"
**Dosyanın gideceği yer** altında, **Kasa** alanında, her şeyi kendi kasasına koymak için **Yeni bir kasa** seçeneğini bırakın ve **Yeni kasanın adı** alanına bir ad verin. Ya da kişileri eklemek için sahip olduğunuz bir kasayı seçin.

::screenshot{label="Dosyanın gideceği yer paneli: Yeni bir kasa seçili, yeni kasa için Monica 4 adı, Bu kişilerden hangisi sizsiniz başlığı altında Hiçbiri ben değilim seçili, kalan depolama alanı ve İçe aktarmayı başlat düğmesi" src="4-settings.accountImports.show--where-it-goes.webp"}
:::

:::step title="Hangi kişinin siz olduğunu söyleyin"
**Bu kişilerden hangisi sizsiniz** alanında, varsa Monica Classic’te sizi temsil eden kişiyi seçin. Bu kişi kasada size katılır ve kendiniz hakkında önceden kaydettiğiniz hiçbir şeyin üzerine yazılmaz. Aksi hâlde **Hiçbiri ben değilim** seçeneğini seçin.
:::

:::step title="İçe aktarmayı başlatın"
**İçe aktarmayı başlat** seçeneğini seçin. Monica ilerlemeyi gösterir ve dosyayı kasaya yazar. Ekrandan ayrılabilirsiniz: bittiğinde Monica size bir e-posta gönderir.
:::
::::

Planınız bir kasa daha tutmanıza izin veriyorsa, ilk seferde yeni bir kasa seçmek daha güvenlidir. Monica Classic’ten gelen her şey bir arada kalır ve sonuç istediğiniz gibi değilse o kasayı başka hiçbir şeye dokunmadan silebilirsiniz; @doc(vaults.delete) bunu açıklar.

Devam etmek istemezseniz ekranın altındaki **Bu içe aktarmadan vazgeç** seçeneğini seçin. Yüklenen dosya silinir ve hiçbir kasaya hiçbir şey yazılmamış olur. Ne başlattığınız ne de vazgeçtiğiniz bir dosya yedi gün sonra silinir.

:::note
Aynı dosyayı iki kez içe aktarırsanız Monica, dosyanın daha önce içe aktarıldığı konusunda sizi uyarır. Yeniden içe aktarmak, içerdiği her şeyin ikinci bir kopyasını ekler.
:::

## Nelerin taşındığını kontrol edin

İçe aktarma bittiğinde ekran **İçe aktarma tamamlandı** der ve **Taşınanlar** altında, tür tür, nelerin taşındığını ve nelerin dışarıda kaldığını gösterir.

::screenshot{label="Tamamlanmış Monica 4 kaynağından içe aktar ekranı; Taşınanlar tablosu her tür için kaç tanesinin taşındığını ve kaç tanesinin dışarıda kaldığını listeliyor" src="5-settings.accountImports.show--finished.webp"}

**Dışarıda kalanlar ve nedenleri** altında Monica, taşınmayan şeyleri gerekçeleriyle listeler. Mesela tek bir tarih için olan ve geçmişte kalmış bir hatırlatıcı dışarıda bırakılır; bu Monica dosya tutmuyorsa fotoğraflar ve belgeler de dışarıda kalır.

Kişilerinizi görmek için **Kasayı aç** seçeneğini seçin. İçe aktarmayı istediğiniz zaman **İçe aktarmak** ekranında **Önceki içe aktarmalar** altında yeniden bulabilirsiniz.

Çalışırken bir içe aktarmayı **İçe aktarmayı durdur** ile durdurursanız Monica o ana kadar yazdığı her şeyi kaldırır ve hesabınız başlamadan önceki hâline döner.

## Sonra ne yapmalı

- Kasadaki kişilerinize göz atın; @doc(contacts.list) nasıl yapılacağını gösterir.
- Aynı kişi Monica’da zaten varsa @doc(duplicates.review) onu sizin için bulur.
- Getirdiğiniz kişilerin nasıl düzenlendiğini görmek için @doc(concepts.model) sayfasını okuyun.
