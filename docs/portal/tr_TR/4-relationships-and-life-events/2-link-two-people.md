---
id: relationships.add
title: İki kişiyi bağlayın
description: İki kişinin nasıl bağlı olduğunu kaydedin, böylece her sayfa diğerini göstersin. Diğer kişinin adını henüz bilmeseniz bile olur.
slug: iki-kisiyi-baglayin
section: iliskiler-ve-etkinlikler
last_updated: 2026-12-20
---

# İki kişiyi bağlayın

İki kişinin nasıl bağlı olduğunu kaydedin, böylece her birinin sayfası diğerini göstersin.

Diyelim ki Ross’un Emma’nın ebeveyni olduğunu not etmek istiyorsunuz. İlişkiyi iki sayfadan birinden yalnızca bir kez eklersiniz ve Monica onu her ikisinde de gösterir: Ross, Emma’nın **ebeveyni**, Emma ise Ross’un **çocuğu** olarak görünür.

## Başlamadan önce

İki kişiden en az birinin Monica’da kayıtlı olması gerekir. Diğeri zaten orada olabilir ya da onu ilişki formunun içinden yazabilirsiniz. Birini nasıl ekleyeceğinizi @doc(contacts.add) anlatır.

## İlişki ekleyin

::::steps
:::step title="Formu açın"
Ross’un sayfasında **İlişkiler** sekmesini, ardından **İlişki ekle** seçeneğini seçin. **Genel bakış** sekmesinde, **Yakın aile** içindeki **Ekle** aynı formu açar.
:::

:::step title="Türü seçin"
**İlişki türü** alanında **Ebeveyn ↔ Çocuk** seçeneğini seçin. Türler aile, romantik ve arkadaşlık gibi çeşitlere göre gruplanmıştır.
:::

:::step title="Hangi rolü kimin üstlendiğini kontrol edin"
Form Ross’u ilk role, yani **Ebeveyn** rolüne koyar ve ikinci rolü, yani **Çocuk** rolünü kimin üstlendiğini sorar. Durum tersiyse **İki rolü yer değiştir** seçeneğini seçin. **Kardeş** ya da **Arkadaş** gibi iki taraftan aynı okunan türlerde değiştirilecek bir şey yoktur.

::screenshot{label="Ross Geller için İlişki ekle formu: Ebeveyn ↔ Çocuk seçili, Ross ebeveyn, İki rolü yer değiştir seçeneği ve çocuğun kim olduğunu söylemenin üç yolu" src="1-contacts.relationships.new.webp"}
:::

:::step title="Diğer kişinin kim olduğunu söyleyin"
Aşağıdaki üç seçenekten birini seçin, sonra istediği bilgileri doldurun.
:::

:::step title="İlişkiyi ekleyin"
Monica’nın formun altında gösterdiği cümleyi okuyun, örneğin **Ross Geller, Emma Geller Green’in ebeveyni**, ardından **İlişkiyi ekle** seçeneğini seçin.
:::
::::

Monica **İlişki kaydedildi** der ve ilişkiyi **İlişkiler** sekmesinde gösterir. Onu Emma’nın tarafından yeniden eklemeniz gerekmez: tek bir ilişki iki sayfadan aynı anda okunur.

## Diğer kişiyi adlandırmanın üç yolu

- **Zaten yazılmış birini seçin.** Kasada ada göre arayın ve kişiyi seçin. Diğer kişi zaten Monica’daysa bunu kullanın.
- **Adını biliyorum.** Bir ad, biliyorsanız bir de soyadı yazın. Monica kişiyi sizin için kaydeder.
- **Adını bilmiyorum.** Monica yalnızca rolü kaydeder, başka hiçbir şeyi, örneğin “adı bilinmeyen bir ebeveyn”. Birinin var olduğunu ama kim olduğunu bilmediğinizde kullanın, örneğin Chandler’in büyükannesi için.

Son iki seçenekte form ayrıca **Bu kişi için bir kişi kaydı oluştur** seçeneğini sunar:

- İşaretlenirse yeni kişi, herkes gibi kişi listenize katılır.
- İşaretlenmezse yeni kişi kısmi bir kayıt olur. Kendi sayfası vardır ama kişi listenizin dışında kalır, monicahq.com’daki ücretsiz planın sayımına da girmez. Kısmi kayıtları @doc(contacts.add) anlatır.

## Aile ilişkileri ve soy ağacı

Ebeveynler, çocuklar ve partnerler **İlişkiler** sekmesinin dışında da görünür. **Genel bakış** sekmesi ebeveynleri, çocukları ve mevcut partneri içeren **Yakın aile**’yi gösterir, **İlişkiler** sekmesi ise ebeveynlerin, partnerlerin ve çocukların **Soy ağacı**’nı çizer. Arkadaşlar, iş arkadaşları ve diğer ilişkiler yalnızca listede görünür.

## Form reddederse

- **Seçilecek bir ilişki türü yok.** Hesabınızda hiç ilişki türü yok. Önce hesap ayarlarınızdan bir tane ekleyin.
- **İki kişinin de aynı kasada olması gerekir.** Bir ilişki, aynı kasadaki iki kişiyi bağlar. Monica kasalar arasında kişileri bağlayamaz.
- **Bir kişi kendisiyle ilişki içinde olamaz.** Sayfasında bulunduğunuz kişiyi seçtiniz.
- **Bu iki kişi zaten bu şekilde bağlı.** Bu iki kişi arasında bu türden geçerli bir ilişki zaten var, belki diğer kişinin sayfasından eklenmiştir. Değiştirmek için onu **İlişkiler** sekmesinde açın. Sona ermiş bir ilişki sayılmaz, bu yüzden bir aradan sonra iki kişiyi yeniden bağlayabilirsiniz.

## API’den veya bir asistandan

Bu ekrandaki her şey, [API başvurusu](/docs/api) üzerinden ve [MCP kılavuzunda](/docs/mcp) anlatıldığı gibi bağlanmış bir asistan aracılığıyla da yapılabilir. Ondan Kevin’in eşini ya da adını bilmediğiniz bir çocuğu eklemesini isterseniz, kendi kayıtlarını istemediğiniz sürece onları kısmi kayıt olarak kaydeder.

## Sonraki adımlar

- @doc(relationships.edit, "Bir ilişkinin ne zaman bittiğini kaydedin") ya da türünü değiştirin.
- Her iki kişi için @doc(life-events.record, "olan bir şeyi kaydedin").
