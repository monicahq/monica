---
id: security.mobile-app
title: 在手机上使用 Monica
description: 从 Android 或 iOS 上的 Monica 应用登录，并在丢失手机时断开它。
slug: shouji-yingyong
section: ni-de-zhanghu-yu-anquan
last_updated: 2026-11-27
---

# 在手机上使用 Monica

Android 和 iOS 版 Monica 应用访问的账户与本网站相同。你永远不需要在应用中输入密码：它会在手机浏览器中打开 Monica 的登录页面，你在那里照常登录，方式可以是密码、通行密钥、邮件发送的链接或外部提供方，如果你使用第二步验证，还需要完成它。

## 从应用登录

::::steps
:::step title="选择你的 Monica"
除非你更改，否则应用会连接到 app.monicahq.com。如果你或你认识的人在自己的服务器上运行 Monica，请打开应用的设置并输入它的地址，例如 monica.example.com。应用会先检查它是否是可以使用的 Monica，然后才会保存。
:::

:::step title="登录"
点击 **登录**。浏览器会打开你的 Monica 的登录页面。请登录。
:::

:::step title="允许应用"
Monica 会询问 **连接 Monica for mobile**。只有当你刚刚在应用中点击了 **登录** 或 **注册** 时，才选择 **允许**。每次有手机登录时，Monica 都会询问。
:::
::::

应用随后打开，并已登录。你使用期间它会保持登录状态，即使你的手机离线一段时间也是如此。

如果你还没有账户，请在应用中点击 **注册**。Monica 会打开它的注册页面，然后带你回到应用。如果你的 Monica 不接受新账户，应用会在打开任何页面之前告诉你。

## 丢失手机时

每部通过应用登录的手机，都会以它给自己起的名称出现在 **安全与访问** 的 **已连接的应用** 下。当你丢失、卖掉手机，或不再认得它时，请在那里将其断开。请参阅 @doc(security.assistants)。
