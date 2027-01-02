---
id: signin.provider
title: سجّل الدخول عبر GitHub أو Google أو Apple أو Microsoft أو Facebook
description: استخدم حساب GitHub أو Google أو Apple أو Microsoft أو Facebook لتسجيل الدخول، واربط واحدًا بحساب لديك بالفعل.
slug: sajjil-al-dukhul-abr-muzawwid
section: hisabuk-wa-amanuh
last_updated: 2026-12-20
---

# سجّل الدخول عبر GitHub أو Google أو Apple أو Microsoft أو Facebook

استخدم حسابًا لديك في مكان آخر لتسجيل الدخول إلى Monica. لا تظهر إلا الخدمات التي يتيحها Monica الخاص بك، على هيئة **المتابعة باستخدام GitHub** و**المتابعة باستخدام Google** وهكذا. إذا لم ترَ أيًّا منها، فلا يتيح Monica الخاص بك أيًّا منها.

يمكن أن يتيح Monica أيضًا Keycloak أو Auth0 أو Okta، أو مزوّد الهوية الخاص بمؤسسة ما، ويظهر باسم أطلقه عليه من يستضيف Monica الخاص بك.

## سجّل الدخول

في شاشة تسجيل الدخول، اختر **المتابعة باستخدام** متبوعًا باسم الخدمة. سجّل الدخول هناك إن طُلب منك ذلك، واسمح لـ Monica برؤية اسمك وعنوان بريدك الإلكتروني. ثم تعود إلى Monica وقد سُجّل دخولك. وإذا فعّلت المصادقة الثنائية، يطلب Monica رمزًا أولًا.

يراسلك Monica في كل مرة، بموضوع مثل **سجّلت الدخول إلى Monica عبر Google**.

## المرة الأولى

إذا لم يكن لأحد حساب بالعنوان الذي تعطيه الخدمة، ينشئ Monica حسابًا لك، يحمل الاسم الذي تشاركه الخدمة، ودون كلمة مرور. وإذا اخترت إخفاء بريدك الإلكتروني في Apple، فالعنوان الذي يستلمه Monica هو العنوان الذي تعيد Apple توجيه الرسائل منه إليك، وهو العنوان الذي يستخدمه حسابك. ثم يطلب منك Monica تأكيد عنوانك، كما توضّح الصفحة @doc(start.create-account).

وإذا كان حساب يستخدم هذا العنوان بالفعل، يرفض Monica ويقول **يستخدم حساب آخر عنوان البريد الإلكتروني هذا بالفعل. سجّل الدخول بالطريقة المعتادة، ثم اربط Google من إعدادات الأمان.** هذا يمنع أحدًا من الوصول إلى حسابك عبر حساب في خدمة يحمل عنوانك.

## اربط خدمة بحسابك

::::steps
:::step title="افتح إعدادات الأمان"
افتح إعداداتك واختر **الأمان والوصول**.
:::

:::step title="اربط"
افتح **مزوّدون خارجيون**، تحت **تسجيل الدخول**، واختر **اتصال** بجانب الخدمة. يطلب منك Monica أولًا تأكيد أنك أنت.

::screenshot{label="قسم المزوّدين الخارجيين في إعدادات الأمان، وفيه Google وزر اتصال" src="1-settings.security.index.webp"}
:::

:::step title="اسمح بذلك"
سجّل الدخول إلى الخدمة إن طُلب منك ذلك، واسمح لـ Monica. ثم تعود إلى Monica، الذي يقول **أصبح Google يسجّل دخولك الآن.**
:::
::::

يمكن ربط حسابك بعدة خدمات، كل واحدة منها مرة واحدة. وربط خدمة يضيف طريقة دخول ولا يزيل أي طريقة.

## افصل خدمة

تحت **مزوّدون خارجيون**، اختر **قطع الاتصال**، ثم أكّد. بعد ذلك تسجّل الدخول بكلمة مرورك أو بمفتاح مرور، ويراسلك Monica بموضوع **فُصل Google عن حسابك في Monica**.

لا يمكنك فصل خدمة إلا إذا كان لحسابك طريقة دخول أخرى. فإن لم تكن له كلمة مرور ولا مفتاح مرور، يقول Monica **عيّن كلمة مرور أو أضف مفتاح مرور قبل أن تفصله.** راجع @doc(security.password) أو @doc(security.passkeys).

## إذا كنت تستضيف Monica

تُتاح الخدمة حين تُقدَّم كل الإعدادات التي تحتاج إليها، إما في البيئة أو في مساحة المسؤول، تحت **تسجيل الدخول عبر مزوّد خارجي**. عند الخدمة، سجّل العنوان `/sso/{name}/callback` الخاص بـ Monica، حيث `{name}` هو الاسم الموجود في العمود الثاني.

| الخدمة | الاسم | ما الذي تقدّمه |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID` و`GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID` و`GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID` (معرّف الخدمات)، و`APPLE_TEAM_ID`، و`APPLE_KEY_ID`، و`APPLE_PRIVATE_KEY`، أو `APPLE_CLIENT_ID` و`APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID` و`ENTRA_CLIENT_SECRET`، و`ENTRA_TENANT` لقبول مؤسسة واحدة فقط |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID` و`FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL` و`KEYCLOAK_REALM` و`KEYCLOAK_CLIENT_ID` و`KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN` و`AUTH0_CLIENT_ID` و`AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN` و`OKTA_CLIENT_ID` و`OKTA_CLIENT_SECRET`، و`OKTA_AUTH_SERVER` لخادم ترخيص مخصص |
| أي مزوّد OpenID Connect آخر | `openidconnect` | `OIDC_BASE_URL` و`OIDC_CLIENT_ID` و`OIDC_CLIENT_SECRET`، و`OIDC_NAME` للاسم الظاهر على الزر |

لا تُتاح Apple إلا بعد تثبيت حزمتها بالأمر `composer require socialiteproviders/apple`؛ وإلى ذلك الحين تقول مساحة المسؤول إنها مفقودة. `APPLE_PRIVATE_KEY` هو نص مفتاح `.p8` الذي تعطيك إياه Apple، في سطر واحد إن لزم، أو مسار الملف. يوقّع Monica سرًّا جديدًا به في كل مرة، فلا شيء يحتاج إلى تجديد. وإذا فضّلت أن تنشئ السر بنفسك، فاترك المفتاح فارغًا وقدّمه باسم `APPLE_CLIENT_SECRET`: تقبل Apple سرًّا واحدًا لمدة ستة أشهر على الأكثر، فعليك إنشاء سر جديد قبل ذلك. وحين يُقدَّم الاثنان معًا، يُستخدم المفتاح. لا تقبل Apple عنوان عودة إلا على نطاق عام يُخدَّم عبر https، فلا يمكن تجربتها على Monica يعمل على حاسوبك.

تستخدم Keycloak وAuth0 وOkta وMicrosoft والسطر الأخير OpenID Connect. يجب أن يكون الوصول إلى الخدمة عبر https، وأن تنشر وثيقة اكتشاف، وأن تشارك عنوان بريد إلكتروني. تشارك Microsoft اسم تسجيل الدخول، ويستخدمه Monica عنوانَ بريد إلكتروني حين يكون على هيئة عنوان.
