---
id: templates.versions
title: Şablonların neden sürümleri vardır
description: Yeni bir şablon sürümü yayımlamanın kişilerinizi neden olduğu gibi bıraktığını ve siz istediğinizde nasıl yetiştiklerini öğrenin.
slug: sablonlarin-neden-surumleri-vardir
section: sablonlar-ve-ozellestirme
last_updated: 2026-09-29
---

# Şablonların neden sürümleri vardır

Bir şablonu değiştirmenin kişilerinizi neden değiştirmediği ve siz istediğinizde nasıl güncellendikleri.

## Şablon sürümler halinde yayımlanır

Şablon, bir kişinin sayfasının biçimidir: sekmeleri, her sekmedeki bölümler ve her bölümdeki alanlar. @doc(concepts.model) bu fikri açıklar.

Bir şablonu asla yerinde değiştirmezsiniz. Hiçbir kişinin kullanmadığı bir **taslak** üzerinde çalışırsınız ve hazır olunca onu **yayımlarsınız**. Yayımlamak, o sürümü olduğu gibi dondurur. Sonraki değişiklik, yanında yeni bir taslak başlatır; onu yayımladığınızda bir sonraki sürüm olur.

Bir şablonun aynı anda en fazla bir taslağı olur. **Sürüm geçmişi**, her sürümü, ne zaman yayımlandığını, neleri içerdiğini ve bir öncekinden neyin değiştiğini listeler.

## Kişiler kendi sürümlerinde kalır

Her kişi, bir şablonun tek bir sürümüne bağlıdır. 2 numaralı sürümü yayımladığınızda, 1 numaralı sürümdeki kişiler 1 numaralı sürümde kalır. Sayfaları tıpkı eskisi gibi görünür ve yazdığınız hiçbir şey yer değiştirmez.

Yeni bir kişi, kasasının varsayılan olarak belirlediği sürümle başlar; daha yeni bir sürüm yayımlasanız da bu aynı kalır. Yeni kişilerin 2 numaralı sürümle başlaması için, @doc(vaults.settings) sayfasında gösterildiği gibi kasa ayarlarından onu seçin. Zaten yazılmış kişiler ancak siz onları taşıdığınızda, tek tek, sayfalarındaki **2 numaralı sürümü uygula** ile güncellenir. @doc(templates.apply-new-version) bunun nasıl yapıldığını gösterir.

Arkadaş şablonunuzun, yeni bir **Nasıl tanıştık** bölümü olan 2 numaralı sürümünü yayımladığınızı varsayalım. Geçen yıl yazılan Rachel, siz ona 2 numaralı sürümü uygulayana kadar 1 numaralı sürümü göstermeye devam eder. Kasa ayarlarında 2 numaralı sürümü seçtiğinizde, o andan sonra eklediğiniz kişiler onunla başlar.

## Neden böyle çalışıyor

Hiçbir şeyin sizin bilginiz dışında değişmemesi gerektiğine inanıyoruz. Bir şablonu birçok kişi paylaşır; bu şablondaki bir değişiklik, aksi halde hepsinin sayfasını bir anda yeniden düzenler ve belki de güvendiğiniz bir şeyi gizlerdi. Sürümler her değişikliği bilinçli kılar ve diğerlerini taşımadan önce etkisini tek bir kişide görmenizi sağlar.

## Yazdığınız hiçbir şey kaybolmaz

Bir kişiyi başka bir sürüme taşımak hiçbir yanıtı asla silmez:

- **Taşımadan önce**, Monica kişinin bir anlık görüntüsünü alır; böylece kişinin **Sürüm geçmişi** hangi sürümleri kullandığını gösterebilir ve onu daha eski bir sürüme geri döndürebilir.
- **Yeni sürümde artık bulunmayan bir alana verilmiş yanıt** silinmez, kenara ayrılır. **Artık sorulmayan sorulara verilmiş yanıtlar** altında bekler ve alan geri gelirse kendiliğinden geri döner. @doc(contacts.edit) bu yanıtları nerede bulacağınızı gösterir.

## Sonraki adımlar

- @doc(templates.build-your-own, "Kendi kişi şablonunuzu oluşturun").
- @doc(templates.apply-new-version, "Bir kişiyi yeni bir sürüme taşıyın").
