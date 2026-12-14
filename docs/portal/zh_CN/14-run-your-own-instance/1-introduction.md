---
id: hosting.introduction
title: 运行你自己的实例
description: 了解 Monica 实例由什么组成、自己运行时有什么不同，以及每项工作该读哪个页面。
slug: yunxing-ni-ziji-de-shili
section: yunxing-ni-ziji-de-shili
last_updated: 2026-12-06
---

# 运行你自己的实例

Monica 是开源的，你可以在自己的服务器上运行一份副本。这份副本称为实例。这些页面写给运行实例的人。

*适用于自托管实例的运维人员。*

## 同一个产品，没有限制

你运行的实例与 monicahq.com 是同一个 Monica。没有任何功能只留给托管版本，本指南整体也适用于使用你的实例的人。

不同的是限制。一旦实例被声明为自托管，其上的账户在保险库、联系人或存储方面就没有限制，不会提供任何付费内容，AI 助手也不会被限速。@doc(reference.limits) 列出了每一个数字，并说明哪些可以由你更改。

:::note
在你把 `MONICA_SELF_HOSTED` 设为 `true` 来声明之前，实例不算自托管。没有这项设置时，每个账户都适用 monicahq.com 免费方案的限制。请参阅 @doc(hosting.configuration)。
:::

## 两种角色

这些页面面向两种人，他们常常是同一个人。

- **运维人员** 负责运行服务器：安装 Monica、设置它的环境，并让它保持运行和备份。
- **管理员** 在实例上拥有账户并持有管理员权限。他们在 Monica 内部的管理区中工作，不需要使用 shell。

每个页面都会在第一段下方说明它是写给这两种人中的哪一种。

## 实例由什么组成

- **网页应用。** Monica 本身，用 PHP 编写，响应浏览器、API 以及与它同步的手机。
- **数据库。** SQLite、MySQL、MariaDB 或 PostgreSQL。它保存人们记录的一切。
- **队列工作进程。** 在后台完成工作的进程，比如发送邮件，这样没有人需要在屏幕上等待。
- **调度器。** 在设定时间启动工作的进程。它每五分钟发送一次到期的通知，并在每晚进行整理。
- **外发邮件。** Monica 会发送登录链接、安全通知和提醒邮件。在你配置邮件服务之前，它会把每封邮件写入日志，而不发送任何邮件。
- **文件存储。** 人们附加的文件和照片，默认存放在服务器的磁盘上，也可以存放在兼容 S3 的存储桶中。
- **搜索引擎。** 可选。没有它时，Monica 会搜索自己的数据库。

## 许可证

Monica 以 GNU Affero 通用公共许可证第 3 版或更高版本（`AGPL-3.0-or-later`）发布。你可以运行、研究和修改它。如果你让其他人使用你修改过的版本，许可证要求你向他们提供你所做修改的源代码。完整文本在仓库的 `LICENSE.md` 文件中。

## 设置你的实例

1. @doc(hosting.configuration)。你通过环境提供给 Monica 的每一项设置。
2. @doc(hosting.install)。用 Docker Compose 或从源代码安装实例。

## 管理你的实例

3. @doc(admin.first-administrator)。在你指定之前，没有人是管理员。
4. @doc(admin.overview)。管理员能做什么，以及他们永远不能做什么。
5. @doc(admin.configuration)。不碰服务器就能更改设置。
6. @doc(admin.accounts)。存储、访问、停用和删除。
7. @doc(admin.moderation)。审核人们提交到市场的内容。
8. @doc(admin.flags)。决定谁能看到仍在开发中的功能。
9. @doc(admin.other-areas)。支持请求、助手报告、更新日志反馈和账单。

:::note
本部分仍在撰写中。目前尚未涵盖邮件、文件存储、登录选项、搜索、备份、升级和监控。
:::
