---
id: contacts.change-template
title: Bir kişinin şablonunu değiştirin
description: Birini başka bir şablona taşıyın, onun hakkında yazdığınız her şeye ne olacağını önceden görün ve fikrinizi değiştirirseniz geri dönün.
slug: bir-kisinin-sablonunu-degistirin
section: kisiler
last_updated: 2026-11-25
---

# Bir kişinin şablonunu değiştirin

Her kişinin sayfası bir şablonla şekillenir. Şablon, sayfanın hangi sekmeleri, bölümleri ve alanları göstereceğini belirler. Birini istediğiniz zaman başka bir şablona taşıyabilirsiniz. Onun hakkında yazdıklarınız asla silinmez ve bu sayfa, her parçasının tam olarak nereye gittiğini açıklar.

Şablonlarla henüz tanışmadıysanız @doc(templates.introduction) bunların ne olduğunu ve iki kişinin neden farklı sayfalara sahip olabileceğini açıklar.

## Şablon ne zaman değiştirilir

Bir kişinin sayfası artık ona uymadığında şablonunu değiştirin. Örneğin:

- Rachel Green’i **Temel kişi** ile eklediniz. Artık sizinle çalışıyor ve onun için masası, ekibi ve yöneticisi için bir **İş** sekmesi olan bir **İş arkadaşı** şablonu oluşturdunuz. Rachel’i **İş arkadaşı** şablonuna taşımak ona bu sekmeyi verir.
- Birini yanlışlıkla yanlış şablonla oluşturdunuz ve sayfa yanlış şeyleri soruyor.
- Bir şablonu silmek istiyorsunuz ve Monica, insanlar hâlâ onu kullanırken reddediyor. Önce onları başka bir şablona taşıyın.

Çok sayıda kişiyi bir seferde taşımak için, örneğin hâlâ eski bir şablonda olan herkesi, bunun yerine kişi listesinin **İstatistikler** sayfasını kullanın; @doc(templates.change-many) bunu açıklar.

Tek bir yanıtı düzeltmek ya da bir kişiye alan eklemek için şablonu değiştirmeniz gerekmez. Bunun yerine bölümü düzenleyin; @doc(contacts.edit) bunu açıklar. Birine zaten kullandığı şablonun daha yeni bir sürümünü vermek için de buna gerek yoktur: kişi sayfası bunu kendiliğinden sunar; @doc(templates.apply-new-version) bunu açıklar.

## Şablonu değiştirin

Şablon, kişi hakkında şablonun belirlemediği şeyleri tutan **Kişiyi düzenle** ekranında seçilir: fotoğrafı, adı ve şablonun kendisi.

::::steps
:::step title="Kişiyi düzenle ekranını açın"
Rachel’in sayfasını açın ve **Kişiyi düzenle** seçeneğini seçin.
:::

:::step title="Şablon listesini açın"
**Şablon** panelinde, **Rachel için kullanılan şablon** altındaki listeyi açın. Kişiler için kullanabileceğiniz her şablonu gösterir. Birden fazla yayımlanmış sürümü olan bir şablon her sürümü listeler ve en yenisi **En son** ile işaretlenir. Rachel’in şu anda kullandığı işaretlidir.
:::

:::step title="Şablonu seçin"
**İş arkadaşı** seçeneğini seçin. Monica henüz hiçbir şeyi değiştirmez. Bunun yerine bir kutu belirir, **Rachel kişisi İş arkadaşı şablonuna geçirilsin mi?** diye sorar ve Rachel’in sayfasına tam olarak ne olacağını listeler.
:::

:::step title="Neler olacağını okuyun, ardından onaylayın"
Kutudaki, aşağıda anlatılan listeleri okuyun. Memnun kaldığınızda **Şablonu değiştir** seçeneğini seçin. Her şeyi olduğu gibi bırakmak için **İptal et** seçeneğini seçin.
:::
::::

Monica sizi, artık **İş arkadaşı** şablonunun sekmelerini ve bölümlerini gösteren Rachel’in sayfasına geri götürür ve **Rachel artık İş arkadaşı şablonunu kullanıyor.** der.

**Şablon** paneli yalnızca seçilecek başka bir şey olduğunda görünür. Kişiler için tek bir şablonunuz ve tek bir yayımlanmış sürümünüz varsa geçilecek bir şey yoktur ve panel gösterilmez.

## Onaylamadan önce Monica size ne söyler

Bir şablon seçtiğinizde beliren kutu **Hiçbir veri kaybolmayacak.** ile başlar. Ardından yalnızca Rachel ve o şablon için şunları listeler:

- **Kullanılmayan yanıtlar bölümüne taşınan bilgiler.** Her alan, ait olduğu bölümle birlikte adlandırılır, örneğin **Sağlık** içindeki **Alerjiler**. Bunlar, yeni şablonun yeri olmayan yanıtlardır.
- **Geri gelen bilgiler.** Daha önce kenara ayrılmış ve yeni şablonun yeniden yeri olan yanıtlar.
- **Duracak hatırlatıcılar** ve **yeniden çalışacak hatırlatıcılar**.

Bir liste yalnızca içinde bir şey olduğunda görünür. Kutu hiçbir liste göstermiyorsa hiçbir şey Kullanılmayan yanıtlar bölümüne taşınmıyordur.

Bir şablon seçmeden önce **Şablonu değiştirmenin bazı sonuçları olacak** satırı aynı kuralları genel terimlerle verir. Açmak için **Devamını oku** seçeneğini seçin.

## Her bilgi türüne ne olur

Şablonu değiştirmek, yazdıklarınızı değil sayfayı değiştirir. Her şeyin nereye gittiği aşağıdadır.

### Yeni şablonda yeri olan yanıtlar

Bir yanıt, yeni şablonun eşleşen alanına taşınır. Bir alan, aynı soruyu aynı biçimde sorduğunda eşleşir: aynı alan, aynı türden, örneğin bir tarih için bir tarih. Monica önce aynı bölüme, sonra şablonun başka her yerine bakar.

Rachel’in **Temel kişi** üzerinde yazılan doğum günü, **İş arkadaşı** şablonunda böyle bir alan varsa onun doğum günü alanında görünür. Hatırlatıcısı dokunulmadan çalışmaya devam eder.

### Yeni şablonda yeri olmayan yanıtlar

Eşleşen alanı olmayan bir yanıt **Kullanılmayan yanıtlar** bölümüne gider. Silinmez. Sayfa artık o soruyu sormadığı için sayfada görünmez, ancak Monica onu saklar.

Bu yanıtları görmek için **Kişiyi düzenle** seçeneğinin yanındaki menüyü açın, **Sürüm geçmişi** seçeneğini, ardından **Kullanılmayan yanıtlar** seçeneğini seçin. **Artık sorulmayan sorulara verilmiş yanıtlar** ekranı her birini ve ne zaman kullanılmaz olduğunu listeler.

Kullanılmayan bir yanıt, kişi eşleşen bir alanı olan bir şablonu yeniden kullanır kullanmaz kendiliğinden geri gelir; kişiyi geri taşıyın ya da alanı şablona ekleyin.

Böyle bir alanda tutulan bir dosya, örneğin taranmış bir kart, yanıtıyla birlikte saklanır ve onunla birlikte geri gelir.

### Hatırlatıcılar

**Kullanılmayan yanıtlar** bölümüne giden bir tarihteki hatırlatıcı durur ve nedenini söyler. Durduğu sürece hiçbir şey göndermez. Tarih geri geldiğinde yeniden başlar.

Yeni şablonda yeri olan bir tarihteki hatırlatıcı çalışmaya devam eder.

### Hiçbir zaman değişmeyenler

Bazı şeyler şablona değil kişiye aittir ve bir şablon değişikliği onlara asla dokunmaz:

- ad ve okunma biçimi;
- fotoğraf;
- ilişkiler, etkinlikler ve gruplar;
- kişinin yaşadığı kasa.

### Sürüm geçmişi

Monica, bir şey değiştirmeden önce Rachel’in sayfasının olduğu hâlinin bir kopyasını **Sürüm geçmişi** içinde saklar. Geçmiş, hangi şablonu ve hangi sürümü kullandığını ve ne zamandan ne zamana kadar kullandığını gösterir.

## Geri dönün

Yeni şablon bir hataysa geri dönmenin iki yolu vardır.

- **Eski şablonu yeniden seçin.** **Kişiyi düzenle** ekranında Rachel’in daha önce kullandığı şablonu seçin. **Kullanılmayan yanıtlar** bölümüne giden yanıtların alanları yeniden vardır, bu yüzden geri gelirler ve hatırlatıcıları yeniden çalışır.
- **Sürüm geçmişinden geri dönün.** **Kişiyi düzenle** seçeneğinin yanındaki menüden **Sürüm geçmişi** seçeneğini açın, daha önce kullandığı şablonun girişini bulun ve **Geri dön** seçeneğini seçin. Bu, onu tam olarak o sürüme geri koyar.

Her iki durumda da gidiş dönüşte hiçbir şey kaybolmaz.

Yalnızca hâlâ yayımlanmış bir sürüme, hâlâ açık olan bir şablonun sürümüne geri dönebilirsiniz. Böyle olmadığında geçmiş, girişin yanında nedenini söyler.

## API veya bir asistan aracılığıyla

Betikler ve yapay zekâ asistanları aynı şeyi aynı kurallar ve aynı ret yanıtlarıyla yapabilir.

- [API başvurusu](/docs/api), bir şablon değişikliğinin nasıl önizleneceğini ve her seferinde bir kişi için nasıl yapılacağını açıklar.
- Bağlı bir asistan değişikliği önizler, size neler olacağını söyler ve bir şeyi değiştirmeden önce sorar. [MCP kılavuzu](/docs/mcp) birini nasıl bağlayacağınızı, @doc(security.assistants) ise nasıl yöneteceğinizi açıklar.

## Henüz yapamayacaklarınız

- **Bir kişi olmayan bir şeyin şablonunu değiştirmek**, örneğin bir hayvanın. Şimdilik yalnızca kişiler şablon değiştirebilir.
- **Çok sayıda kişiyi bir seferde değiştirmek.** Ekranda her seferinde bir kişiyi değiştirirsiniz.
- **Kapalı bir şablon seçmek.** Kapalı bir şablon sunulmaz. Zaten onu kullanan biri, siz onu taşıyana kadar onu korur.

## Sonraki adımlar

- İnsanlara uyan sayfayı vermek için @doc(templates.build-your-own, "kendi şablonunuzu oluşturun").
- Bir şablon sürümünün ne olduğunu anlamak için @doc(templates.versions) sayfasına bakın.
- Hatırlatıcıların yanıtlarınızı nasıl izlediğini görmek için @doc(reminders.how-they-work) sayfasına bakın.
