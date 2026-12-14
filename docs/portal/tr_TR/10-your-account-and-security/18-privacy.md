---
id: concepts.privacy
title: Monica neyi saklar ve kim görebilir
description: Monica’nın sizin ve kişileriniz hakkında neleri sakladığını, yöneticilerin neleri görüp göremediğini ve hesabınızdan neyin çıktığını görün.
slug: gizlilik
section: hesabiniz-ve-guvenliginiz
last_updated: 2026-11-27
---

# Monica neyi saklar ve kim görebilir

Sizin ve kaydettiğiniz kişiler hakkında neyin saklandığı ve ona kimin ulaşabileceği.

## Hesabınız yalnızca sizindir

Bir hesapta bir kişi vardır. Başka hiç kimse oraya oturum açmaz ve hiç kimse kasalarınıza katılmaz. Hakkında yazdığınız kişilere asla söylenmez ve yazdıklarınıza erişimleri yoktur. Fikri @doc(concepts.model) sayfası anlatır.

## Monica’nızın yöneticisi neyi görür

Monica’nın her örneğinin, monicahq.com dahil, ona bakan yöneticileri vardır: hesaplarına, depolamasına ve ayarlarına. Ekranları bir hesabın ne olduğunu gösterir, kasalarının içinde neyin olduğunu asla:

- **Görürler:** adınızı ve e-posta adresinizi, hesabın ne zaman oluşturulduğunu ve en son ne zaman oturum açıldığını, nasıl oturum açtığınızı ve iki adımlı doğrulamanın açık olup olmadığını, kaç kasanız ve kişiniz olduğunu ve ne kadar depolama kullandığınızı.
- **Ekranları üzerinden asla görmezler:** kişilerinizi, onlar hakkında yazdıklarınızı, hatırlatıcılarınızı ya da dosyalarınızı.

Hesabınıza bağlı bir asistan, yöneticilere çalışmayan bir araç hakkında rapor da gönderebilir. Ondan kasalarınızın ayrıntılarını dışarıda bırakması istenir, ama ne yazdığı asistana bağlıdır. Bkz. @doc(security.assistants).

Bir yöneticinin bir hesaba yaptığı şey, örneğin kapatmak, adına kaydedilir. Bir yönetici ayrıca bir hesabı ve içindeki her şeyi silebilir; genellikle sahibi destekten istediği için. Bunun kaydı hesap numarasını tutar, sizinle ilgili başka hiçbir şeyi değil.

## Hesabınızdan neyin çıktığı ve yalnızca siz seçtiğinizde

- **Bir paylaşım bağlantısı**, sizin seçtiklerinizle bir kişiyi, onu elinde tutan kişiye gösterir. Tam olarak neyi gösterdiğini @doc(sharing.what-a-link-shows) sayfası listeler.
- **Bir vCard dosyası**, hassas olarak işaretlenmiş alanlar dahil bir kişiyi içerir. Bkz. @doc(export.vcard).
- **Bir API anahtarı ya da bağlı bir asistan**, erişiminizle sizin adınıza hareket eder. Bkz. @doc(integrations.overview).

## Hassas olarak işaretlenmiş alanlar

Bir şablonda hassas olarak işaretlenmiş bir alan, siz gösterene kadar ekranda gizlidir. Dahil etmediğiniz sürece paylaşım bağlantılarının dışında bırakılır, anahtar izin vermedikçe telefonunuzun adres defterinin dışında bırakılır ve kişi listesinin sütunlarının dışında bırakılır. Bir kilit değildir: hesabınızda oturum açmış herkes onu gösterebilir.

## Gizli değerler nasıl saklanır

- **Parolanız** karıştırılmış olarak saklanır, bu yüzden bir yönetici bile onu geri okuyamaz.
- **İki adımlı doğrulama eşleşmeniz ve kurtarma kodlarınız** şifrelenmiş olarak saklanır.
- **Giriş bağlantıları, paylaşım bağlantıları ve API anahtarları** karıştırılmış olarak saklanır. Monica her anahtarı ve her paylaşım bağlantısını bu yüzden yalnızca bir kez gösterir.

## Monica sizin hakkınızda neyi kaydeder

@doc(account.logs, "Günlükleriniz") hesabınızdaki her eylemi, zamanı ve internet adresiyle, ve size gönderilen her e-postanın bağlantıları olmayan bir kopyasını tutar. Onları istediğiniz zaman okuyabilirsiniz. Hesabınızla birlikte silinirler.

## Kim sorumlu

monicahq.com’da hizmeti biz işletiriz ve [şartlarımız](https://monicahq.com/terms) ile [gizlilik politikamız](https://monicahq.com/privacy) geçerlidir. Birinin kendi sunucusunda işlettiği bir örnekte verilerinizi o kişi tutar ve nasıl saklanacağına ve yedekleneceğine o karar verir.
