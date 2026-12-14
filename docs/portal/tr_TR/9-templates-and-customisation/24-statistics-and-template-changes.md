---
id: templates.change-many
title: Kayıtlarınızın şablonları nasıl kullandığını görün ve birçoğunu birden değiştirin
description: Bir kasanın kişilerini, hayvanlarını veya diğer kayıtlarını şablona ve sürüme göre sayın, hangi alanların doldurulduğunu görün ve birçok kaydı tek seferde başka bir şablona taşıyın.
slug: istatistikler-ve-sablon-degisiklikleri
section: sablonlar-ve-ozellestirme
last_updated: 2026-11-25
---

# Kayıtlarınızın şablonları nasıl kullandığını görün ve birçoğunu birden değiştirin

Bir kasadaki her kişi, hayvan veya diğer kayıt bir şablonu ve onun kesin bir sürümünü izler. Zamanla bir kasada kayıtlar birkaç şablona ve birkaç sürüme dağılır. **İstatistikler** sayfası bu dağılımı bir bakışta gösterir, insanların gerçekte hangi alanları doldurduğunu söyler ve birçok kaydı tek bir kararla başka bir şablona taşımanıza olanak verir.

Şablonlarla henüz tanışmadıysanız, @doc(templates.introduction) onların ne olduğunu, @doc(templates.versions) ise bir kaydın neden oluşturulduğu sürümde kaldığını açıklar.

## İstatistikleri açın

Kayıt listelerinin her birinde, ekleme düğmesinin yanında bir **İstatistikler** düğmesi vardır: kişiler listesinde **Birini ekle**, hayvanlar listesinde **Hayvan ekle** ve oluşturduğunuz her kayıt türü için böyle devam eder. Dar bir ekranda düğme, listenin üstündeki menüye taşınır.

Sayfa, içinde bulunduğunuz kasadaki o türün her kaydını sayar. Listede yaptığınız bir arama, bir filtre ya da seçtiğiniz bir sayfa rakamları değiştirmez. Başlığın altındaki satır, örneğin **Aile kasası · Arşivlenmemiş Hayvanlar**, neyin sayıldığını size hatırlatır.

## Sayfa neyi gösterir

### Genel bakış

En üstteki rakamlar:

- **Kayıt sayısı**, örneğin **Hayvanlar 18**. Arşivlenmiş kayıtlar buna dahil değildir.
- **Kullanılan şablonlar**: bu kayıtlardan en az birinin kaç şablonu izlediği.
- **Eski sürümlerde**: kaç kaydın, şablonunun şu an yayımladığı sürümden başka bir sürümü izlediği. Bu rakam sıfır olduğunda gizlenir.
- **Arşivlenmiş**, örneğin **Arşivlenmiş Hayvanlar 2**. Arşivlenmiş kayıtlar yalnızca burada sayılır, başka hiçbir yerde sayılmaz.

Kişiler için ayrıca bir **Kısmi kayıtlar** rakamı da görünür. Kısmi kayıtlar toplama dahil edilir, ayrı gösterilir ve henüz doldurulmadıkları için alan doluluğunun dışında bırakılır.

### Şablonlar

O türün her şablonu için bir satır:

- şablonun adı; bu kasada o türün yeni kayıtları ondan başlıyorsa **Varsayılan**, kapatılmış ama hâlâ bazı kayıtlar tarafından izleniyorsa **Etkin değil** işaretiyle;
- kaç kaydın onu izlediği ve toplamdaki payları, örneğin **14 Hayvan · %78**;
- bu kayıtların bulunduğu sürümler, örneğin **v3 · 11 kayıt** ve **v2 · 3 kayıt**.

O şablon ve o sürüm üzerinde filtrelenmiş listeyi açmak için bir sürümü seçin. Listeyi yalnızca şablon üzerinde filtrelenmiş olarak açmak için **Görüntüle: 14 Hayvan** seçeneğini seçin. Liste filtreleri en üstte gösterir, örneğin **Şablon: Evcil hayvan** ve **Sürüm: v2**. Birini seçerek kaldırın ya da **Filtreleri temizle** seçeneğini seçin.

Kimsenin izlemediği bir şablonun da satırı vardır, **0** ile; böylece sunulduğunu görebilirsiniz.

### Alan doluluğu

Bir şablon ve isteğe bağlı olarak onun sürümlerinden birini seçin. Monica o şablonun her alanını, bölümlere göre gruplanmış olarak ve kaç kaydın onu doldurduğuyla birlikte listeler, örneğin **Mikroçip numarası: 11 içinden 5 · %45**.

- İkinci sayı, alanın sunulduğu kayıtları sayar. 3. sürümde eklenen bir alan yalnızca 3. sürümdeki kayıtlara sunulur ve Monica altında **v3 sürümünden itibaren kullanılabilir** der.
- Bir kayıt, içinde birkaç değer olsa bile alan başına bir kez sayılır.
- Daha önceki bir şablon değişikliğiyle kenara ayrılmış bir değer sayılmaz.
- İnsanların ihmal ettiği alanları en üstte görmek için **Önce en düşük doluluk** seçeneğini, form onları nasıl gösteriyorsa öyle okumak için **Form sırası** seçeneğini seçin.

Seçtiğiniz şablonu kimse izlemiyorsa Monica **Henüz hiçbir kayıt bu şablonu kullanmıyor.** der.

## Birçok kaydı başka bir şablona taşıyın

Tek bir kişinin şablonunu değiştirmek @doc(contacts.change-template) sayfasında anlatılır. Birçok kaydın aynı değişikliğe ihtiyacı olduğunda, bunu bunun yerine istatistiklerden yapın.

::::steps
:::step title="Ayrılacak şablonu seçin"
Kayıtlarınızın ayrıldığı şablonun **Şablonlar** satırında, örneğin **At**, menüyü açın ve **Şablonu değiştir…** seçeneğini seçin. Menü bunu yalnızca satırda kayıt varsa ve onları başka bir şablon alabiliyorsa sunar.
:::

:::step title="Hangi kayıtların taşınacağını kontrol edin"
Monica toplu işlemi gösterir, örneğin **At · 4 Hayvan · Aile kasası**. Bu kasadaki, arşivlenmemiş, o şablona ait her kaydı alır. Yalnızca bir sürümdeki kayıtları almak için sayının üstünden o sürümü seçin. Listede görmek için **Bu 4 Hayvanı görüntüle** seçeneğini seçin.
:::

:::step title="Nereye gideceklerini seçin"
**Şuraya taşı** altında, kayıtların izlemesi gereken şablonu seçin. Açık olan ve yayımlanmış bir sürümü bulunan diğer her şablon sunulur. Kayıtlar, şablonun şu an yayımladığı sürüme gider. Ardından **Değişiklikleri önizle** seçeneğini seçin.
:::

:::step title="Önizlemeyi okuyun"
Monica, taşımanın neler yapacağını henüz hiçbir şeyi değiştirmeden, aşağıda anlatıldığı gibi hesaplar. Seçiminizi değiştirmek için **Geri** seçeneğini seçin.
:::

:::step title="Onaylayın"
**Şunu taşı: 4 Hayvan** seçeneğini seçin. Sayı, önizlemenin taşınabileceğini söylediği kayıtların sayısıdır.
:::
::::

Monica ardından sonucu gösterir. Büyük bir toplu işlem biraz zaman alır: sayfa ne kadar ilerlediğini gösterir ve kendiliğinden güncellenir. Ayrılıp sonra geri gelebilirsiniz.

### Kayıtları şablonlarının en yeni sürümüne güncelleyin

Bir şablonun bazı kayıtları eski bir sürümdeyse, satırı şablonun şu an yayımladığı sürümü belirten **v3 sürümüne güncelle…** seçeneğini sunar. Hedef önceden belirlenmiş ve yalnızca eski sürümlerdeki kayıtlar alınmış olarak, aynı üç adımdır. Tek şablonlu bir kasa bile bunu kullanabilir.

### Önizleme size ne söyler

Önizleme taşımayı adlandırır, örneğin **At → Evcil hayvan v3**, kaç kaydın taşınabileceğini söyler ve şunları sayar:

- **Taşınmaya hazır kayıtlar**;
- **Alan değeri kenara ayrılmayan veya geri yüklenmeyen kayıtlar**: sayfaları yalnızca biçim değiştirir;
- **Alan değerleri kenara ayrılan kayıtlar**: bazı değerlerinin yeni şablonda karşılık gelen alanı yoktur;
- **Alan değerleri geri yüklenen kayıtlar**: daha önceki bir değişiklikle kenara ayrılmış değerler geri gelir, çünkü yeni şablonda onlar için yeniden bir alan vardır;
- **Hatırlatıcılar duraklatıldı** ve **Hatırlatıcılar sürdürüldü**.

Dokunulan her alanı ve kaç kaydı ilgilendirdiğini görmek için **Alana göre ayrıntılar** seçeneğini seçin, örneğin **Ahır adı · 2 Hayvan**.

**Kenara ayrıldı**, Monica’nın değeri tuttuğu ama sayfa artık onu istemediği için artık göstermediği anlamına gelir. Hiçbir şey silinmez. Kenara ayrılan bir değer, kayıt karşılık gelen bir alana sahip bir şablonu yeniden izlediği anda kendiliğinden geri gelir. Bir kişi için bu değerleri, @doc(contacts.change-template) sayfasında anlatıldığı gibi **Kullanılmayan yanıtlar** altında okuyabilirsiniz.

Başka bir şablon değişikliği kayıtların bir kısmını zaten taşıyorsa, önizleme onları listeler ve bu toplu işlemde kaç tanesinin kaldığını söyler. O kayıtlar dışarıda bırakılır.

### Taşıma sırasında ne olur

Her kayıt, tek bir kişinin taşındığı gibi taşınır: Monica önce mevcut durumunu sürüm geçmişinde saklar, sonra her değeri karşılık gelen alana taşır, yeri olmayanı kenara ayırır ve kenara ayırdığı şeyin hatırlatıcılarını duraklatır. Herhangi bir kaydı sürüm geçmişinden geri alabilirsiniz.

Önizlemeden sonra değişen bir kayıt, örneğin biri onu elle taşıdığı için, kimsenin önizlemediği bir şeye taşınmak yerine atlanır. Bu arada arşivlenen veya silinen bir kayıt da öyle. Diğerleri yine de taşınır.

### Sonuç

Sonuç kaç kaydın taşındığını, atlandığını ya da başarısız olduğunu söyler, örneğin **3 Hayvan taşındı · 1 atlandı**, ve taşınmayan her kayıt için nedeni verir, örneğin **Bu Hayvan kaydının şablonu önizlemeden sonra değişti.** İstatistikler yalnızca gerçekten taşınan kayıtları sayar.

Listeyi yalnızca bu değişikliğin taşıdığı kayıtları gösterecek şekilde açmak için **Etkilenen kayıtları (Hayvan) görüntüle** seçeneğini ya da **İstatistiklere dön** seçeneğini seçin. Filtre listenin üstünde görünür ve diğerleri gibi kaldırılabilir.

## Yapamayacaklarınız

- Kayıtları bir kasadan diğerine taşımak ya da bir kişiyi hayvana çevirmek. Bir şablon değişikliği, kaydı olduğu yerde ve olduğu türde tutar.
- Kayıtları tek tek seçmek. Bir toplu işlem, bir kasadaki bir şablon ya da onun bir sürümüdür. Bir kayıt türü binlerce kayıt içerebilir ve aralarından seçim yapmak filtrelenmiş listenin işidir.
- Kayıtları başka bir şablonun eski bir sürümüne taşımak. Bir toplu işlem her zaman şablonun şu an yayımladığı sürüme gider.
