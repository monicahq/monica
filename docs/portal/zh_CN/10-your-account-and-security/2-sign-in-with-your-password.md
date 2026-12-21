---
id: signin.password
title: 使用密码登录
description: 用邮箱地址和密码登录，选择是否保持登录，并了解 Monica 拒绝登录时说了什么。
slug: shiyong-mima-denglu
section: ni-de-zhanghu-yu-anquan
last_updated: 2026-12-20
---

# 使用密码登录

用创建账户时设置的邮箱地址和密码登录。

::::steps
:::step title="打开登录页面"
前往你的 Monica，例如 monicahq.com。随后会打开 **欢迎回来** 页面。

::screenshot{label="登录表单，包含邮箱地址、密码、保持登录 30 天、忘记密码？和继续" src="1-auth.login.new.webp"}
:::

:::step title="输入你的信息"
输入你的 **邮箱地址** 和 **密码**。
:::

:::step title="选择是否保持登录"
**保持登录 … 天** 默认是勾选的。它显示你的 Monica 会让你保持登录的天数，除非运行它的人另选了数字，否则是 400 天。在只有你自己使用的电脑上请保持勾选，在共用或公共电脑上请取消勾选。
:::

:::step title="继续"
选择 **继续**。如果你开启了两步验证，Monica 接着会要求输入验证码，详见 @doc(security.two-factor)。
:::
::::

## Monica 拒绝登录时

Monica 会显示 **这些凭据与我们的记录不符。** 无论是地址不存在、密码错误，还是账户无法使用，它说的都是同一句话。这是有意为之：如果提示不同，陌生人就能由此知道哪些地址有账户。

每当有人在已有账户上输错密码，Monica 都会给账户所有者发一封邮件，主题为 **你的 Monica 账户登录失败**。如果是你本人操作的，可以忽略它。如果不是，请参阅 @doc(security.suspicious-activity)。

同一地址在同一位置连续失败五次后，Monica 会暂时不再接受尝试，并显示 **登录尝试次数过多。请在 … 秒后重试。** 请稍等片刻，再重新尝试。

## 其他登录方式

- 如果你不想输入密码，请参阅 @doc(signin.magic-link)。
- 如果你添加过通行密钥，请参阅 @doc(signin.passkey)。
- 如果你记不起密码，请参阅 @doc(signin.forgot-password)。
