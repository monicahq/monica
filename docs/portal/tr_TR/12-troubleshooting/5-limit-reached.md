---
id: troubleshoot.limit-reached
title: Bir sınıra takıldım
description: Monica bir kasa, kişi ya da dosya eklemeyi reddettiğinde adını verdiği sınırı bulun ve bu konuda neler yapabileceğinizi görün.
slug: bir-sinira-takildim
section: sorun-giderme
last_updated: 2026-09-29
---

# Bir sınıra takıldım

Monica bir şey eklemeyi reddediyor ve bir sınır adı veriyor. Sınırların çoğu monicahq.com’daki ücretsiz plana aittir. Birinin kendi sunucusunda çalıştırdığı bir örnekte, tek bir dosyanın boyutu ve isteklerin hızı dışında hiçbiri yoktur. Her sayıyı @doc(reference.limits) listeler.

Bir sınıra ulaştığınızda hesabınızdaki hiçbir şey kaldırılmaz. Monica yalnızca bir sonraki eklemeyi reddeder.

## Ücretsiz plan 1 kasa tutar

İkinci bir kasa oluşturmayı denediniz. monicahq.com’daki ücretsiz plan bir tane tutar. Ayarlarınızdaki **Faturalandırma**’dan tam erişim edinin ya da herkesi elinizdeki kasada tutun. İkinci bir kasanın ne zaman işe yaradığını @doc(vaults.introduction) anlatır.

## Ücretsiz plan tüm kasalar boyunca 30 kişi tutar

Ücretsiz planın ötesinde bir kişi eklemeyi denediniz. Kısmi kişiler ve sizi temsil eden kişi sayılmaz. Şunları yapabilirsiniz:

- ayarlarınızdaki **Faturalandırma**’dan tam erişim edinmek;
- yalnızca bir ad yeterliyse, bunun yerine birini @doc(contacts.add, "kısmi kişi") olarak eklemek;
- iki kez kaydedilmiş kişileri @doc(duplicates.merge) sayfasının gösterdiği gibi birleştirmek.

## This file would take the account past the storage it is allowed.

Fotoğraflar ve dosyalar hesabınızın depolama alanından sayılır: ücretsiz planda 100 MB, tam erişimle daha fazla. Artık ihtiyacınız olmayan fotoğrafları ya da dosyaları kaldırın ya da tam erişim edinin.

## Bir dosya çok büyük

Tek bir dosya varsayılan olarak 10 MB’a, bir kişinin fotoğrafı ise 5 MB’a kadar olabilir. Dosyayı yüklemeden önce küçültün.

## Çok Fazla İstek

Bir betik, bir telefon ya da bir asistan sizin adınıza bir dakikada 60’tan fazla istek gönderdi. API ve telefon eşitlemesi bu payı paylaşır. Bir dakika bekleyin, ardından betiği yavaşlatın. İsteklerin nasıl ayarlanacağını [API başvurusu](/docs/api) anlatır.

## Sayılar farklı olduğunda

Monica’yı çalıştıran kişi başka sınırlar belirleyebilir. Belirlediğinde, gördüğünüz ileti size uygulanan sayıyı belirtir.
