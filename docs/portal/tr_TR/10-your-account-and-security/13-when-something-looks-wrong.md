---
id: security.suspicious-activity
title: Bir e-posta birinin oturum açtığını söylüyor
description: Monica’dan gelen bir güvenlik e-postasının konusunu bulun, ne anlama geldiğini öğrenin ve oturum açan siz değilseniz ne yapacağınızı görün.
slug: bir-sey-yanlis-gorunuyorsa
section: hesabiniz-ve-guvenliginiz
last_updated: 2026-10-29
---

# Bir e-posta birinin oturum açtığını söylüyor

Monica, hesabınıza girişinizi etkileyen bir şey olduğunda size e-posta gönderir. Çoğu zaman bunu yapan sizsinizdir. Bu sayfa farkı anlamanıza yardımcı olur ve siz değilseniz ne yapacağınızı söyler. Aşağıda aldığınız e-postanın konusunu bulun.

## Monica hesabınızda başarısız giriş denemesi

Biri adresinizi ve yanlış bir parolayı yazdı. Sizdiyseniz görmezden gelin. Değilse biri adresinizi biliyor ve tahmin yürütüyor: @doc(security.password, "parolanızı") başka hiçbir yerde kullanmadığınız birine değiştirin ve @doc(security.two-factor, "iki adımlı doğrulamayı açın").

## Monica uygulamasına parolasız girdiniz

Biri adresinize gönderilen bir oturum açma bağlantısını kullandı. Siz değilseniz, bunu yapan kişinin posta kutunuza erişimi olabilir. Önce e-posta hesabınızı güvenceye alın, sonra Monica parolanızı değiştirin.

## Monica uygulamasına geçiş anahtarıyla girdiniz

Bir geçiş anahtarı oturum açtı. Siz değilseniz, @doc(security.passkeys) sayfasında gösterildiği gibi tanımadığınız geçiş anahtarlarını kaldırın ve parolanızı değiştirin.

## Monica uygulamasına Google ile girdiniz

Hizmetin adı değişir: GitHub, Google, Apple, Microsoft, Facebook ya da Monica’nızın sunduğu başka bir hizmet. Siz değilseniz o hizmetteki hesabınızı güvenceye alın, sonra @doc(signin.provider) sayfasında gösterildiği gibi Monica’yla bağlantısını kesin.

## Monica hesabınıza yeni bir yerden giriş

Hesabınıza, Monica’nın son girişiniz için görmediği bir internet adresinden girildi. Monica yalnızca bu adresi öncekiyle karşılaştırır: cihaz ya da ülke hakkında hiçbir şey bilmez. Seyahat, bir VPN, yeni bir telefon ya da internet sağlayıcınızın adresinizi değiştirmesi bile buna yol açabilir, bu yüzden çoğu zaman önemli bir şey değildir. Saati tanımıyorsanız parolanızı değiştirin.

## Monica hesabınıza bir geçiş anahtarı eklendi ya da hesabınızdan kaldırıldı

Bunu siz yapmadıysanız hesabınıza başkası erişmiş olabilir. Parolanızı hemen değiştirin ve tanımadığınız geçiş anahtarlarını kaldırın.

## Bir parola belirlendi, değiştirildi ya da kaldırıldı

Konular **Monica hesabınızda bir parola belirlendi**, **Monica parolanız değiştirildi** ve **Monica parolanız kaldırıldı** biçimindedir. Bunu siz yapmadıysanız hemen @doc(signin.forgot-password, "yeni bir parola seçmek için bir bağlantı isteyin") ve geçiş anahtarlarınızı ve bağlı hizmetlerinizi denetleyin.

## Google, Monica hesabınızdan bağlantısı kesildi

Bir hizmet artık oturumunuzu açmıyor. Başka hiçbir şey değişmedi. Bunu siz yapmadıysanız güvenlik ayarlarınızdan yeniden bağlayın.

## Hesabınızı güvenceye alın

Hesabınıza başkasının eriştiğini düşünüyorsanız:

1. @doc(security.password, "Parolanızı") başka hiçbir yerde kullanmadığınız birine değiştirin.
2. **Güvenlik ve erişim** sayfasında, **Oturum açtığınız yerler** altında **Cihazlar** bölümünü açın ve tanımadığınız her cihazı kaldırın. Cihazdan bir sonraki istekte yeniden oturum açması istenir. Kullandığınız dışındaki her oturumu bitirmek için **Diğer her yerde oturumu kapat** düğmesini seçin ve parolanızı yazın.
3. Tanımadığınız her geçiş anahtarını, API anahtarını ya da bağlı asistanı aynı yerden kaldırın.
4. @doc(security.two-factor, "İki adımlı doğrulamayı açın").
5. Neler yapıldığını görmek için @doc(account.logs, "etkinlik günlüğünüzü") okuyun.
