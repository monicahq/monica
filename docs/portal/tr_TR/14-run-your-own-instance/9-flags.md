---
id: admin.flags
title: Bayrakları açın ve kapatın
description: Bayrağın ne olduğunu öğrenin ve birini her hesap ya da tek bir hesap için yönetim alanından ya da komut satırından açın veya kapatın.
slug: bayraklar
section: kendi-orneginizi-calistirin
last_updated: 2026-12-05
---

# Bayrakları açın ve kapatın

Bir bayrak, hâlâ geliştirilmekte olan bir özelliği, siz açana kadar gözden uzak tutar. Bu sayfa bayrakların ne olduğunu ve birini herkes için ya da tek bir hesap için nasıl değiştireceğinizi anlatır.

*Bir örneğin yöneticileri için.*

## Bayrak nedir

Monica’nın bazı parçaları bitmeden yayımlanır. Her biri bir bayrağın arkasındadır ve bir yönetici açana kadar bayrak kapalıdır. Bir özelliği önce kendi hesabınızda deneyebilir, ona güvendiğinizde herkese verebilirsiniz.

:::note
Yeni bir örnekte `mcp-server` dışındaki her bayrak her hesap için kapalıdır. Diğerlerinin arkasındaki özellikler, siz açana kadar örneğinizdeki herkes için bulunmaz.
:::

Bir bayrak yalnızca hazır olmakla ilgilidir, başka bir şeyle değil. Asla bir plana bağlı değildir ve kendi sunucusunda barındırılan bir örnekte de başka her yerdeki gibi çalışır.

Bayraklar geçicidir. Bir özellik bittiğinde Monica’nın yeni bir sürümü onu herkese verir ve bayrağı ortadan kalkar. Bu yüzden liste bir sürümden diğerine değişir ve boş olabilir. Bu yazı yazılırken `groups`, `carddav` ve `vcard-export` gibi adlar içeriyor. Bunları yalnızca örnek olarak alın.

## Bir bayrak kapalıyken insanlar ne görür

Bayrağı kapalı olan biri özellikten hiçbir şey görmez: menü girdisi, düğme, sayfa yok. Monica onu gri olarak göstermez.

Bir bayrağı kapatmak hiçbir şeyi silmez. İnsanların özellikle oluşturdukları her şey saklanır ve bayrak yeniden açıldığında geri gelir.

## Özellik bayrakları ekranını açın

Üst çubukta **Yönetim alanı** öğesini seçin, ardından kenar çubuğunda **Örnek** altındaki **Özellik bayrakları** öğesini seçin.

Ekran her bayrağı adıyla listeler. Adın altında “12 hesabın 3 tanesi için açık” gibi bir satır, kaç hesabın ona sahip olduğunu söyler. Bir rozet **Her hesap için açık** veya **Her hesap için kapalı** der. Ekran **Tanımlı bayrak yok** diyorsa örneğinizin her özelliği zaten herkes tarafından kullanılabilir durumdadır.

## Bir bayrağı her hesap için değiştirin

::::steps
:::step title="Bayrağı seçin"
Bayrağın yanında **Her hesap için etkinleştir** öğesini seçin.
:::

:::step title="Ne yaptığını okuyun"
Bir kart ne olmak üzere olduğunu söyler. **Bayrağı etkinleştir** öğesini seçin.
:::

:::step title="Sizin olduğunuzu doğrulayın"
Parolanızı verin, bir geçiş anahtarınız varsa onu kullanın ya da **Doğrulama bağlantısı gönder** öğesini seçin. Kısa bir süre boyunca yeniden sorulmaz.
:::
::::

Özellik, her kişinin açtığı bir sonraki sayfadan itibaren her hesapta görünür. Daha sonra oluşturulan hesaplarda da bulunur.

Geri almak için **Her hesap için devre dışı bırak** öğesini, ardından **Bayrağı devre dışı bırak** düğmesini seçin.

:::warning
Bir bayrağı her hesap için devre dışı bırakmak, özelliği herkes için, açtıkları bir sonraki sayfadan itibaren aynı anda kaldırır. Verileri saklanır, ancak bayrak yeniden açılana kadar ona ulaşamazlar.
:::

## Bir bayrağı tek bir hesap için değiştirin

Diyelim ki Rachel Green bir özelliği herkesten önce denemek istedi.

Kenar çubuğunda **Hesaplar** öğesini açın ve onun hesabını seçin (bkz. @doc(admin.accounts)). **Özellik bayrakları** bölümünde her bayrak bu hesap için **Açık** veya **Kapalı** gösterir. **Aç** veya **Kapat** öğesini seçin. Değişiklik anında olur ve bu parola istemez.

O bölümdeki **Tüm hesaplar için bayraklar** bağlantısı sizi ana ekrana geri götürür.

## Son değişiklik geçerlidir

Tek bir hesap için değiştirilen bir bayrak, biri bayrağı her hesap için değiştirene kadar yalnızca o hesap için geçerlidir. Her hesap için değiştirmek, tek bir hesap için yapılmış her seçimin yerini, hangi yönde olursa olsun, alır.

Diyelim ki `groups` bayrağını Rachel için açıyor, ardından her hesap için kapatıyorsunuz. Rachel de onu kaybeder. Onu yeniden yalnızca onun için açarsanız özelliğe yalnızca o sahip olur.

## Komut satırından

İki komut aynısını sunucudaki bir terminalden yapar. Parola istemezler.

`monica:list-flags` her bayrağı, her hesap için açık olup olmadığını ve kaç hesabın ona sahip olduğunu gösterir:

```
$ php artisan monica:list-flags
groups: off for every account, on for 1 of 12 accounts
mcp-server: on for every account, on for 12 of 12 accounts
Flags declared: 2.
```

Gerçek bir örnek bu kısaltılmış örnekten daha fazla bayrak listeler. Hiç bayrak yoksa komut `No flag is declared.` yanıtını verir.

`monica:switch-flag` bayrağın adını, ardından `on` veya `off` değerini, ardından iki seçenekten tam olarak birini alır: kastettiğiniz hesabın sahibinin adresiyle `--email=` ya da `--every-account`.

```
$ php artisan monica:switch-flag groups on --email=rachel.green@fortunata.example
groups is now on for Rachel Green.

$ php artisan monica:switch-flag groups off --every-account
groups is now off for every account.
```

Komut var olmayan bir bayrağı, örnekte kimsenin kullanmadığı bir adresi, `on` veya `off` dışındaki bir durumu ve iki seçenekle ya da hiçbiriyle yapılan bir çağrıyı reddeder. Adres, büyük harflerine bakılmadan eşleştirilir.

## MCP sunucusu anahtarı

Bir bayrak farklıdır: `mcp-server`. Bitirilmeyi beklemez. Başından beri açıktır ve listede kalıcı olarak durur. Yapay zekâ asistanlarının bir hesaba ulaşmasını sağlayan MCP sunucusunu (bkz. @doc(security.assistants)) tek bir hesaptan ya da herkesten geri çekmenin yolunuzdur.

Bir hesap için kapalıyken asistanlar o hesaba artık ulaşamaz, yeni bir asistan bağlanamaz ve MCP sunucusuyla ilgili sayfalar ortadan kalkar. Zaten bağlı olan asistanlar saklanır ve kişi güvenlik ayarlarında MCP sunucusunun şimdilik kullanılamadığını okur.

## Nelerin kaydedildiği

Her değişiklik, bayrağın adıyla ve tek bir hesap için kişinin adıyla birlikte **Yönetici günlüğü**’ne yazılır. Komut satırından yapılan bir değişiklik de oraya yazılır.

## Sonraki adımlar

- Bir hesabı açıp bayraklarını görmek için @doc(admin.accounts).
- Bayrak olmayan ayarlar için @doc(admin.configuration).
- Yönetim alanının geri kalanı için @doc(admin.overview).
