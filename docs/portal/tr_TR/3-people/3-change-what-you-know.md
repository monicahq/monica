---
id: contacts.edit
title: Bir kişi hakkında bildiklerinizi değiştirin
description: Bir kişinin sayfasındaki bölümleri tek tek düzenleyin, ikinci bir telefon numarası ekleyin ya da bir adı düzeltin ve sekmelerin nasıl düzenlendiğini öğrenin.
slug: bir-kisi-hakkinda-bildiklerinizi-degistirin
section: kisiler
last_updated: 2026-11-25
---

# Bir kişi hakkında bildiklerinizi değiştirin

Bir kişinin sayfasındaki bir bölümü doldurun, ikinci bir telefon numarası ekleyin ya da bir adı düzeltin.

Diyelim ki Chandler Bing’in yeni bir iş telefonu var ve onu cep telefonunun yanında tutmak istiyorsunuz. Sayfasını açar, bir bölümü düzenler ve kaydedersiniz.

## Bir kişinin sayfası nasıl düzenlenir

Bir kişinin sayfası, adının altında gösterilen sekmelere ayrılır:

- **Genel bakış** her zaman ilk sekmedir. Zaman çizelgesini, yakın ailesini ve hatırlatıcılarını gösterir.
- Ortadaki sekmeler kişinin şablonundan gelir. Monica’nın sizi başlattığı şablon olan **Temel kişi** ile bunlar **Genel**, **İletişim yolları** ve **Bilgi** olur.
- **İlişkiler** her zaman sonuncudur. Kişinin diğer insanlarla nasıl bağlantılı olduğunu listeler.

Her şablon sekmesi, **İletişim bilgileri** veya **Adresler** gibi bölümler tutar ve her bölüm alanlar tutar. Bir sekmenin yanındaki sayı, o sekmede yazılı girdileri sayar. @doc(concepts.model) şablonları ve iki kişinin neden farklı sekmeler gösterebileceğini açıklar.

## Bir bölümü düzenleyin

Bölümleri tek tek düzenlersiniz. Kaydetmek yalnızca o bölümü yazar, bu yüzden sayfanın geri kalanı tam olduğu gibi kalır.

::::steps
:::step title="Sekmeyi açın"
Chandler’in sayfasında **İletişim yolları** seçeneğini seçin.
:::

:::step title="Bölümü düzenleyin"
**İletişim bilgileri** içinde **Düzenle** seçeneğini seçin. Bölüm düzenleme moduna geçer ve köşesinde **Düzenleniyor** yazar.
:::

:::step title="İkinci telefon numarasını ekleyin"
**Telefonlar** altında **Bir tane daha ekle** seçeneğini seçin. Yeni satırın yanındaki listeden **İş** seçeneğini seçin, ardından numarayı yazın.

::screenshot{label="Chandler Bing’in İletişim bilgileri bölümü düzenleme modunda: e-posta adresi, cep telefonu numarası, her birinin altında bir Bir tane daha ekle düğmesi ve Bu bölümü kaydet" src="1-contacts.sections.edit.webp"}
:::

:::step title="Bölümü kaydedin"
**Bu bölümü kaydet** seçeneğini seçin.
:::
::::

Monica **Kaydedildi** der ve **İletişim bilgileri** artık iki numarayı da listeler. Kaydetmeden düzenleme modundan çıkmak için **İptal et** seçeneğini seçin.

## Birden fazla değer tutan alanlar

Bazı alanlar **E-postalar** ve **Telefonlar** gibi birden fazla değer tutar. Her değerin kendi satırı vardır ve çoğunun ne için olduğunu söyleyen bir etiketi bulunur, örneğin **Ev**, **İş** veya **Cep**.

- Boş bir satır eklemek için **Bir tane daha ekle** seçeneğini seçin.
- Bir satırı çıkarmak için o satırda **Kaldır** seçeneğini seçin. Monica **Bölümü kaydettiğinizde bu gider** der ve fikrinizi değiştirirseniz **Kalsın** satırı geri getirir.

Bir alan kendi sınırlarını belirleyebilir, örneğin en az ya da en fazla satır sayısı. Birini aştığınızda Monica bunu söyler ve hiçbir şey kaydetmez.

## Bir bölüm kaydedilmeyi reddettiğinde

Monica yazdıklarınızı korur ve dikkat gerektiren alanı adıyla belirtir:

- **… doldurulmalı.** Şablon bu alanı zorunlu olarak işaretlemiştir. Alanı doldurun ya da **İptal et** seçeneğini seçin.
- **Bu kasadaki başka bir kayıt bu … değerini zaten içeriyor.** Alan kasada benzersiz olmalıdır ve başka bir kişide bu değer zaten var. Doğru kişiyi düzenleyip düzenlemediğinizi kontrol edin ya da yinelenen bir kayıt arayın.

## Adı değiştirin

Ad hiçbir bölümün parçası değildir, çünkü her kişinin şablonu ne olursa olsun bir adı vardır.

::::steps
:::step title="Kişiyi düzenle ekranını açın"
Kişinin sayfasında **Kişiyi düzenle** seçeneğini seçin.
:::

:::step title="Adı düzeltin"
**Adı değiştir** altında adın herhangi bir parçasını düzeltin: **Ad**, **Soyadı**, **Takma ad** ve diğerleri. **Şöyle okunur**, önce verilen adın mı yoksa soyadının mı geleceğini belirler.

::screenshot{label="Chandler Bing için Kişiyi düzenle ekranındaki Adı değiştir paneli; adı, soyadı ve takma adı doldurulmuş" src="2-contacts.edit.webp"}
:::

:::step title="Adı kaydedin"
**Adı kaydet** seçeneğini seçin.
:::
::::

Monica **Kaydedildi** der, ardından yeni adla birlikte **Artık adı Chandler Bing** der.

Bir kişinin sayfasının adresi adından oluşturulur, bu yüzden adla birlikte değişir. Eski adrese giden bir yer imi çalışmaz olur. Kişiyi **Kişiler** içinden açın ve bunun yerine yeni adresi yer imlerine ekleyin.

## Artık sorulmayan sorulara verilmiş yanıtlar

Bir şablon değişebilir. Bir alan, bir kişinin kullandığı şablon sürümünden kalkarsa, içine yazdıklarınız silinmez. Monica onları gizler ve saklar.

Bu yanıtları görmek için **Kişiyi düzenle** seçeneğinin yanındaki menüyü açın, **Sürüm geçmişi** seçeneğini, ardından **Kullanılmayan yanıtlar** seçeneğini seçin. **Artık sorulmayan sorulara verilmiş yanıtlar** ekranı, gizlenen her yanıtı ve ne zaman kullanılmaz olduğunu listeler. Alanı şablona geri koyun, yanıtlar kendiliğinden kişinin sayfasına geri gelir. Birini başka bir şablona geçirmek yanıtları aynı şekilde kenara ayırır; @doc(contacts.change-template) bunu açıklar.

## Şablonun yeni bir sürümü hazır olduğunda

Bir kişinin kullandığı şablonun daha yeni bir sürümü olduğunda sayfası, kendi şablonunuzun numarası ve adıyla **Temel kişi şablonunun 2 numaralı sürümü hazır** der. **2 numaralı sürümü uygula** seçeneğini seçene kadar sayfada hiçbir şey değişmez. Uygulamak kişinin hangi bölümleri ve alanları gösterdiğini değiştirir ve önceden yazılan her şey kalır.

## Birini kısmi kayıt yapın

Kısmi kayıt, yalnızca başka bir kişi aracılığıyla tanımanız gereken biri için kullanılır, örneğin bir iş arkadaşının partneri ya da bir arkadaşın çocuğu. Tam bir kişiyi kısmi kayıt yapmak için:

1. Sayfasını açın ve **Kişiyi düzenle** seçeneğini seçin.
2. **Kişiyi sil** seçeneğinin üstünde **Kısmi kayıt yap** seçeneğini seçin.
3. Nelerin değiştiğini okuyun, ardından **Kısmi kayıt yap** seçeneğini yeniden seçin.

Bundan sonra kişi:

- **Herkes** ve **Sık kullanılanlar** listelerinden çıkar ve **Kısmi kayıtlar** altında görünür;
- artık monicahq.com’daki ücretsiz plana dahil edilmez;
- yeniden tam kişi olana kadar telefonlarınızın eşitlediği adres defterlerinden ve doğum günü takviminden çıkar;
- hakkında yazılan her şeyi, ilişkileri, etkinlikleri ve hatırlatıcıları dahil, korur ve aramayla yine bulunur.

Kimse ona bağlı değilse onay ekranı, onu yalnızca **Kısmi kayıtlar** altında ya da aramayla bulacağınızı söyler.

Sizi temsil eden kişi her zaman tam kişidir, bu yüzden düğme onun üzerinde kullanılamaz kalır. Birini yeniden tam kişi yapmak için sayfasının en üstündeki şeridi kullanın. @doc(contacts.add) kısmi kayıtları açıklar.

## Sonraki adımlar

- Kişiye @doc(contacts.photo, "bir fotoğraf ekleyin").
- Listeniz büyüdüğünde @doc(contacts.list, "bir kasadaki kişileri bulun").
