---
id: templates.change
title: Bir şablonu değiştirin
description: Bir taslakta sayfa, bölüm ve alan ekleyin, taşıyın, yeniden adlandırın ya da kaldırın; sonucu yeni bir sürüm olarak yayımlayın.
slug: bir-sablonu-degistirin
section: sablonlar-ve-ozellestirme
last_updated: 2026-11-25
---

# Bir şablonu değiştirin

Bir şablonun sayfalarını, bölümlerini ve alanlarını ekleyin, taşıyın, yeniden adlandırın ya da kaldırın; ardından sonucu yeni bir sürüm olarak yayımlayın. Şablonda zaten bulunan kişiler, siz onları taşıyana kadar gösterdiklerini korur; @doc(templates.versions) bunu açıklar.

Ayarlarınızı açın, **Şablonlar**’ı seçin, ardından şablonun üzerinde **Açık**’ı ya da bir taslak zaten sürüyorsa **Taslağa devam et**’i seçin.

## Bir taslak başlatın

Yayımlanmış bir sürüm değiştirilemez. Oluşturucu **Bu sürüm yayımlandı, dolayısıyla değiştirilemez** der ve denetimleri kullanılamaz.

::screenshot{label="v1 olarak yayımlanmış Temel kişi’nin oluşturucusu; değiştirilemeyeceğini söyleyen uyarı ve Yeni bir sürüm oluştur düğmesi görünüyor" src="1-settings.templateBuilder.index.webp"}

**Yeni bir sürüm oluştur**’u seçin. Monica **Bir taslak başlatıldı** der ve yayımlanmış sürümü taslağın içine kopyalar. Yayımlanmış sürüm değişmez ve onu kullanan her kişi eskisi gibi çalışır. Bir şablonun en fazla bir taslağı olur: biri varsa **Taslağa devam et** onu açar.

Bir taslaktan vazgeçmek için **Taslağı sil**’i, ardından **Sil**’i seçin. Yayımlanmış olan değişmez.

## Sayfalar

Sayfa, kişinin sayfasındaki bir sekmedir.

- **Sayfa ekle**’yi seçin ve ona `İş` gibi bir ya da iki sözcüklük bir ad verin.
- **Bu sayfa** içinde **Yeniden adlandır**’ı, sekmeleri sola ve sağa taşımak için **Sırala**’yı ya da **Kaldır**’ı seçin.

Bir sayfa yalnızca hiçbir bölüm içermediğinde kaldırılabilir ve bir şablon her zaman en az bir sayfa tutar.

## Bölümler

- Bulunduğunuz sekmenin adını taşıyan **Genel sayfasına bölüm ekle**, bir bölüm ekler. Simgesini seçin, bir ad verin ve **Ekle**’yi seçin.
- **Yeniden adlandır**, başlığını bu şablonda değiştirir.
- **Şuraya taşı**, onu başka bir sayfaya koyar.
- Sayfadaki yerini değiştirmek için tutamacından sürükleyin.
- **Kaldır**, onu bu şablondan çıkarır. Bölümün kendisine dokunulmaz ve onu taşıyan diğer şablonların hiçbiri değişmez.

Bir bölümü birden fazla şablon taşıyabilir. Paylaşılan ya da yayımlanmış bir bölümdeki bir alanı değiştirdiğinizde, Monica bölüme yeni bir sürüm verir ve diğer şablonlar olduğu gibi kalır.

## Alanlar

- **Alan ekle**, **Adı ne?** ve **Peki bu ne tür bir şey?** diye soran bir sayfa açar. Bir **Etiket** yazın, bir tür seçin ve **Alanı ekle**’yi seçin. Seçenek sunan bir tür, seçeneklerin hangi değer listesinden geleceğini de sorar; @doc(customise.value-lists) bunu açıklar.
- Ayarlarını açmak için bir alanı seçin: **Etiket**, **Yardım metni** ve **Yer tutucu** ile alanın **Zorunlu**, **Hassas** ya da **Öne çıkarılmış** olup olmadığı. **Alanı kaydet**’i seçin.
- Bir alanı bölümü içinde taşımak için tutamacından sürükleyin.
- Bir alanı silmek için onu açın ve **Alanı sil**’i seçin, ardından onaylayın. Yalnızca taslaktan kaldırılır. Yayımlanmış sürüm onu korur.

Bir alanın türü, eklendikten sonra sabittir. Değiştirmek için alanı kaldırın ve istediğinizi ekleyin.

### Tekrarlanan bir blok içindeki alanlar

Bir **Tekrarlayıcı**, her kayıt için yeniden sorulan alanları tutar; örneğin bir evcil hayvana bakan her kişi ve onun rolü gibi. Tekrarlayıcıyı açın ve **İçine bir alan ekle**’yi seçin. Bir tekrarlayıcı, başka bir tekrarlayıcının içinde yer alamaz.

### Hassas ve öne çıkarılmış alanlar

- **Hassas**, değeri siz gösterene kadar ekranda gizler ve hassas alanları dahil etmediğiniz sürece onu bir paylaşım bağlantısının dışında bırakır. Bir kilit değildir: hesabınızda oturum açmış herkes onu gösterebilir.
- **Öne çıkarılmış**, değeri bölümünün yanı sıra kişinin sayfasının üst bilgisinde de gösterir.

Monica ayrıca bazı alanları yinelenenleri bulmak için kullanır; örneğin **Temel kişi**’nin e-posta ve telefon alanları. Bu ayar bugün oluşturucudan değiştirilemez.

## Taslağı yayımlayın

**Bu sürümü yayımla**’yı seçin. Monica sürümün yayımlandığını söyler ve bundan sonra değiştirilemez.

:::note
Bir şablonun birkaç sayfası varsa, yayımlamadan önce her sayfa en az bir bölüm içermelidir. Önce boş bir sayfayı kaldırın ya da ona bir bölüm ekleyin.
:::

Yayımlamak hiçbir kişiyi değiştirmez. Kişileri yeni sürüme taşımak için @doc(templates.apply-new-version) sayfasına bakın. Yeni kişilerin onunla başlaması için onu @doc(vaults.settings, "kasa ayarlarında") varsayılan şablon olarak seçin.

## Bir şablonun neyi anlattığı

Bir şablon oluşturduğunuzda, **Neyi anlattığı** onun kişiler için mi yoksa oluşturduğunuz tek bir kayıt türü için mi, örneğin **Hayvanlar** için mi olduğunu söyler. Şablonun nerede sunulacağına karar verir: kişiler için bir şablon yalnızca biri bir kişi eklerken, hayvanlar için bir şablon yalnızca biri bir hayvan eklerken görünür.

Bu seçim sonradan değiştirilemez, çünkü şablonla yapılan her kayıt başka bir şey için tasarlanmış alanları gösterirdi. Yanlış olanı seçtiyseniz başka bir şablon oluşturun ve bunu hiçbir şey kullanmıyorken silin.

## Bir şablonu yeniden adlandırın ya da silin

Şablonda **Ad** ve **Açıklama** alanlarını değiştirmek için **Düzenle**’yi seçin. Slug’ı, yani adresindeki kısa ad, asla değişmez; böylece eski bağlantılar çalışmaya devam eder.

Bir şablonu silmek için aynı ekranda **Şablonu sil**’i seçin, ardından onaylayın. Herhangi bir kişi hâlâ sürümlerinden birini kullanırken Monica reddeder ve **Şablon hâlâ kayıtları görüntülüyor ve kalıyor** der. Önce o kişileri başka bir şablona taşıyın: @doc(contacts.change-template) açıklandığı gibi tek tek ya da @doc(templates.change-many) açıklandığı gibi listenin istatistiklerinden hepsini birden. Silinmiş bir şablonun slug’ı alınmış kalır; böylece eski bir bağlantı asla başka bir şeye ulaşamaz.

Kişiler için son şablonunuz silinemez, çünkü yeni bir kasa kendi kişinizi ondan başlatır. Ekran, düğme yerine bunu söyler. Bir kasanın yeni kayıtlarını başlattığı bir şablonu sildiğinizde, o kasa **Temel kişi**’ye geçer; Temel kişi yoksa Monica’nın sağladığı bir sonraki şablona, ardından sizin kendi şablonlarınızdan birine.

Ekranlar, silmek yerine bir şablonu kapatmaktan söz eder. Bunun için web’de henüz bir denetim yok.

## Sağlanan şablonlar

Monica’nın sağladığı **Temel kişi**, **Temel hayvan** ve **Hayvan** gibi şablonlar **Monica ile birlikte gelir** altında listelenir. Olduğu gibi çalışırlar ve liste, birini değiştirmeden önce kopyalamayı önerir. Kendi kopyanızı yapmak için @doc(templates.build-your-own) sayfasını izleyin.

## Sonraki adımlar

- @doc(templates.apply-new-version, "Kişileri yeni sürüme taşıyın").
- @doc(templates.import-export, "Şablonu bir dosya olarak paylaşın").
