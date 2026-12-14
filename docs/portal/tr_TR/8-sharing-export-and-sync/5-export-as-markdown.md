---
id: export.markdown
title: Bir kişiyi Markdown olarak dışa aktarın
description: Bir kişi hakkında kaydettiğiniz her şeyi metin belgesi olarak indirin ya da kopyalayın; saklamak veya bir yapay zekâ asistanına vermek için.
slug: bir-kisiyi-markdown-olarak-disa-aktarin
section: paylasma-disa-aktarma-ve-esitleme
last_updated: 2026-11-20
---

# Bir kişiyi Markdown olarak dışa aktarın

Markdown, başlıklar ve listeler için birkaç işaret içeren düz metindir; bu yüzden olduğu gibi iyi okunur ve her yapay zekâ asistanı onu anlar. Bir asistana biri hakkında soru sormak istediğinizde, örneğin Jim’e doğum günü için ne alınacağını, ya da hakkında yazdığınız her şeyin okunabilir bir kopyasını saklamak istediğinizde bir kişiyi bu şekilde dışa aktarın.

## Bir kişiyi indirin ya da kopyalayın

::::steps
:::step title="Kişiyi açın"
Dışa aktarmak istediğiniz kişinin sayfasını açın, örneğin Pam Beesly.
:::

:::step title="Dosyayı indirin"
**Kişiyi düzenle** düğmesinin yanındaki menüyü açın ve **Markdown olarak dışa aktar**’ı seçin. Tarayıcınız, kişinin adını taşıyan bir dosya indirir, örneğin `pam-beesly.md`.

::screenshot{label="Phoebe Buffay’nin sayfasının üst kısmı: Kişiyi düzenle düğmesi ve yanındaki menü düğmesi" src="1-contacts.show.webp"}
:::

:::step title="Ya da metni kopyalayın"
Bunun yerine **Markdown olarak kopyala**’yı seçin. Aynı metin panonuza konur ve bir asistanla konuşmaya yapıştırılmaya hazırdır. Metin panoya ulaştığında sayfa **Kopyalandı** der.
:::
::::

## Belgede neler var

Belge, kişi sayfasının gösterdiği her şeyi aynı sırayla içerir:

- ad, takma ad ve adın yazılabileceği diğer biçimler;
- bir değer içeren her alan, ait olduğu sayfa ve bölümün altında;
- ilişkiler, kategoriye göre;
- etkinlikler, en yeniden başlayarak, orada başka kimlerin bulunduğuyla birlikte;
- gruplar, etkin hatırlatıcılar ve ödünç verilenler.

İçinde hiçbir şey olmayan bölüm dışarıda bırakılır. Başlıklar sizin dilinizde yazılır ve sizin yazdıklarınız olduğu gibi kalır. Belge siz istediğinizde oluşturulur ve asla saklanmaz.

:::warning
Belge, hassas olarak işaretlediğiniz alanları içerir. Belgeyi verdiğiniz herkes ya da her şey, bir asistanın arkasındaki şirket dahil, bunları okuyabilir. Yapıştırmadan önce paylaşmak istemediklerinizi kaldırın.
:::

## Bir programdan ya da asistandan

Aynı belge API ve MCP sunucusu üzerinden de alınabilir; böylece bağladığınız bir asistan bir kişinin tamamını tek adımda okuyabilir. API ve MCP üzerinden hassas değerler yalnızca anahtar hassas alanlar kapsamını taşıyorsa dahil edilir. [API başvurusuna](/docs/api) ve [MCP sunucusuna](/docs/mcp) bakın.

İndirilen, kopyalanan ya da alınan her dışa aktarma hesap günlüğünüze yazılır.

## Sonraki adımlar

- Bunun yerine bir adres defterine koymak için @doc(export.vcard, "Kişiyi vCard olarak dışa aktarın").
- Bir asistanın kasalarınızı doğrudan okumasına izin vermek için @doc(integrations.overview, "Monica’yı diğer araçlara bağlayın").
