---
id: integrations.overview
title: 把 Monica 连接到其他工具
description: 在手机同步、API 和 AI 助手之间做出选择，让其他软件访问你的记录。
slug: lianjie-qita-gongju
section: fenxiang-daochu-yu-tongbu
last_updated: 2026-12-18
---

# 把 Monica 连接到其他工具

Monica 提供三种方式，让其他软件访问你记录的内容。它们的区别在于谁来使用，以及能做什么。下面链接的指南包含详细说明；本页帮助你选择。

## 你的手机和电脑：CardDAV 和 CalDAV

用它可以在你已经在用的通讯录和日历应用中看到你的 Monica 联系人。

- **联系人** 双向同步。每个保险库显示为一本通讯录。你在手机上添加的人会出现在 Monica 中，在 Monica 中所做的更改也会同步到手机。
- **日历** 是只读的。每个保险库提供一个包含其周期性日期（例如生日）的日历，以及一份等待回复的提醒列表，供支持任务列表的应用使用。

请按照 [CardDAV 和 CalDAV](/docs/carddav) 设置。

## 你自己的脚本：API

当你编写程序来读取或更改你的记录时，例如从另一个系统导入人员，就用它。API 以 JSON 格式返回数据，脚本使用你在设置中创建的 API 密钥登录。只有在创建密钥时勾选了 **允许此密钥读取标记为敏感的字段的值**，密钥才能访问标记为敏感的字段，@doc(security.api-keys) 会说明做法。

请阅读 [API 参考](/docs/api)。

## AI 助手：MCP

用它可以让 Claude 或 ChatGPT 之类的助手在对话中查找人员、添加人员，或调整你的模板。助手使用 API 密钥连接，或者代表你登录 Monica。你可以随时在设置中断开助手的连接。

在 monicahq.com 上，Claude 和 ChatGPT 各有一个官方 Monica 插件：打开 [Claude 插件](https://claude.ai/customize/plugins/id/20fe9e77-9efa-4905-a06c-85f6b847be8b%40anthropic-plugin-directory?via=directory) 或 [ChatGPT 插件](https://chatgpt.com/plugins/plugin_asdk_app_6b133941a42c8191b2519b88fc0dfd25)，连接它，然后登录你的 Monica 账户。无需 API 密钥。这些插件只能连接 monicahq.com。在由个人在自己的服务器上运行的实例上，请按照 MCP 指南所示，把 Monica 作为自定义连接器添加到助手中。

请按照 [MCP 指南](/docs/mcp) 操作。

## 三者的共同点

- **它们以你的身份行事。** 手机、脚本或助手所做的一切，都以你的名义完成，遵循与你所用页面相同的规则。
- **它们只能访问你的账户。** 密钥或连接永远无法访问其他任何人的记录。
- **它们有请求限制。** API 和 CardDAV 合计每人每分钟接受 60 个请求。在 monicahq.com 上，助手另有每分钟 60 个请求的限制。由个人在自己的服务器上运行的实例，不对助手设置限制。

## 该选哪一个

| 你想要 | 使用 |
| --- | --- |
| 在手机上看到 Monica 联系人 | CardDAV |
| 在日历应用中看到生日 | CalDAV |
| 一次性从另一个系统导入人员 | API |
| 用日常语言询问关于联系人的问题 | MCP |
| 把一个联系人交给别人 | 都不用：@doc(export.vcard, "导出 vCard") 或 @doc(sharing.create-link, "分享链接") |
