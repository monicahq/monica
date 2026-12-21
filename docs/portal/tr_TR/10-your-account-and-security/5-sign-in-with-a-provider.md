---
id: signin.provider
title: GitHub, Google, Apple, Microsoft veya Facebook ile oturum açın
description: Oturum açmak için bir GitHub, Google, Apple, Microsoft veya Facebook hesabı kullanın ve bunlardan birini var olan hesabınıza bağlayın.
slug: github-google-apple-microsoft-veya-facebook-ile-oturum-acin
section: hesabiniz-ve-guvenliginiz
last_updated: 2026-12-20
---

# GitHub, Google, Apple, Microsoft veya Facebook ile oturum açın

Monica’da oturum açmak için başka bir yerde zaten sahip olduğunuz bir hesabı kullanın. Yalnızca Monica’nızın sunduğu hizmetler görünür: **GitHub ile devam et**, **Google ile devam et** gibi. Hiçbirini görmüyorsanız Monica’nız hiçbirini sunmuyordur.

Bir Monica ayrıca Keycloak, Auth0, Okta ya da bir kuruluşun kimlik sağlayıcısını sunabilir; bu, Monica’nızı barındıran kişinin ona verdiği adla görünür.

## Oturum açın

Oturum açma ekranında, hizmetin adının ardından **ile devam et** yazan düğmeyi seçin. İsterse orada oturum açın ve Monica’nın adınızı ve e-posta adresinizi görmesine izin verin. Oturumunuz açık olarak Monica’ya geri dönersiniz. İki adımlı doğrulamayı açtıysanız Monica önce bir kod ister.

Monica her seferinde size **Monica uygulamasına Google ile girdiniz** gibi bir konuyla e-posta gönderir.

## İlk kez

Hizmetin verdiği adresle kimsenin hesabı yoksa Monica sizin için, hizmetin paylaştığı adla, parolasız bir hesap oluşturur. Apple’da e-posta adresinizi gizlemeyi seçtiyseniz Monica’nın aldığı adres Apple’ın size ilettiği adrestir ve hesabınız o adresi kullanır. Ardından Monica, @doc(start.create-account) sayfasında anlatıldığı gibi adresinizi doğrulamanızı ister.

Bu adresi zaten bir hesap kullanıyorsa Monica reddeder ve şunu söyler: **Bu e-posta adresini kullanan bir hesap zaten var. Her zamanki gibi oturum açın, sonra güvenlik ayarlarınızdan Google bağlayın.** Bu, birinin adresinizle bir hizmet hesabı üzerinden hesabınıza ulaşmasını engeller.

## Hesabınıza bir hizmet bağlayın

::::steps
:::step title="Güvenlik ayarlarınızı açın"
Ayarlarınızı açın ve **Güvenlik ve erişim** seçeneğini seçin.
:::

:::step title="Bağlayın"
**Oturum açma** altında **Dış sağlayıcılar** bölümünü açın ve hizmetin yanındaki **Bağlamak** düğmesini seçin. Monica önce sizin olduğunuzu doğrulamanızı ister.

::screenshot{label="Güvenlik ayarlarının Dış sağlayıcılar bölümü: Google ve yanında bir Bağlamak düğmesi" src="1-settings.security.index.webp"}
:::

:::step title="İzin verin"
İsterse hizmette oturum açın ve Monica’ya izin verin. Monica’ya geri dönersiniz ve Monica şunu söyler: **Google artık oturumunuzu açıyor.**
:::
::::

Hesabınız birkaç hizmete bağlanabilir, her biri yalnızca bir kez. Bir hizmeti bağlamak bir giriş yolu ekler, hiçbirini kaldırmaz.

## Bir hizmetin bağlantısını kesin

**Dış sağlayıcılar** altında **Bağlantıyı kes** seçeneğini seçin, sonra onaylayın. Bundan sonra parolanızla ya da bir geçiş anahtarıyla oturum açarsınız ve Monica size **Google, Monica hesabınızdan bağlantısı kesildi** konulu bir e-posta gönderir.

Bir hizmetin bağlantısını yalnızca hesabınızın başka bir oturum açma yolu varsa kesebilirsiniz. Ne parolası ne de geçiş anahtarı varsa Monica şunu söyler: **Bağlantıyı kesmeden önce bir parola belirleyin veya bir geçiş anahtarı ekleyin.** @doc(security.password) veya @doc(security.passkeys) sayfalarına bakın.

## Monica’yı kendiniz barındırıyorsanız

Bir hizmet, ihtiyaç duyduğu her ayar, ortamda ya da yönetim alanında **Dış sağlayıcı ile oturum açma** altında verildiğinde sunulur. Hizmette, Monica’nızın `/sso/{name}/callback` adresini kaydedin; burada `{name}` ikinci sütundaki addır.

| Hizmet | Ad | Sağlamanız gerekenler |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID` (Services ID), `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY` veya `APPLE_CLIENT_ID` ile `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` ve yalnızca bir kuruluşu kabul etmek için `ENTRA_TENANT` |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` ve özel bir yetkilendirme sunucusu için `OKTA_AUTH_SERVER` |
| Diğer herhangi bir OpenID Connect sağlayıcısı | `openidconnect` | `OIDC_BASE_URL`, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` ve düğmedeki ad için `OIDC_NAME` |

Apple yalnızca paketi `composer require socialiteproviders/apple` ile kurulduktan sonra sunulur; o zamana kadar yönetim alanı eksik olduğunu söyler. `APPLE_PRIVATE_KEY`, Apple’ın size verdiği `.p8` anahtarının metnidir, gerekirse tek satırda, ya da dosyanın yoludur. Monica her seferinde onunla yeni bir gizli değer imzalar, bu yüzden yenilenecek bir şey yoktur. Gizli değeri kendiniz üretmek isterseniz anahtarı boş bırakın ve `APPLE_CLIENT_SECRET` olarak verin: Apple en çok altı ay geçerli bir tane kabul eder, bu yüzden o süre dolmadan yenisini üretmeniz gerekir. İkisi birden verilirse anahtar kullanılır. Apple dönüş adresini yalnızca https üzerinden sunulan herkese açık bir alan adında kabul eder, bu yüzden kendi bilgisayarınızda çalışan bir Monica’da denenemez.

Keycloak, Auth0, Okta, Microsoft ve son satır OpenID Connect kullanır. Hizmete https üzerinden ulaşılmalı, bir keşif belgesi yayımlamalı ve bir e-posta adresi paylaşmalıdır. Microsoft oturum açma adını paylaşır; Monica bu ad bir e-posta adresi biçimindeyse onu e-posta adresi olarak kullanır.
