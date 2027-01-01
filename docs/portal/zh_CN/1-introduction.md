---
id: portal.introduction
title: 欢迎使用 Monica 指南
description: 了解 Monica 是什么、能记录什么，以及无论使用 monicahq.com 还是自己的实例，应该从哪里开始。
slug: huanying-shiyong-monica-zhinan
section: portal
last_updated: 2027-01-01
---

# 欢迎使用 Monica 指南

Monica 是一款开源的个人数据库，用来记录你的生活。记下你在乎的人、你拥有的物品、你知道的地点，以及一路上学到的东西。

## Monica 是什么

你可以把 Monica 看作一本能把各条记录关联起来的私人笔记本。只需记录一次与 Rachel Green 的晚餐，就能在保险库的时间线和 Rachel 的页面上找到它。把 Rachel 添加为联系人不会通知她。

你的账户是个人账户。你可以@doc(sharing.create-link, "用链接分享联系人")。任何能访问该链接的人都可以阅读你选择显示的内容，但无法编辑。Monica 目前还不提供可供多人共同编辑记录的空间。

你可以单独使用 Monica。如果你选择连接 AI 助手，之后也可以撤销它的访问权限。

## Monica 记录什么

- **人员。** 你想记住的每一个人，每人都有自己的页面。Monica 称他们为联系人。
- **关系。** 两个人之间有什么联系。Ross 是 Rachel 的 **朋友**，Monica 是 Ross 的 **兄弟姐妹**。
- **活动。** 发生在某人身上的事，比如搬家、新工作或婚礼，按发生的先后顺序排列。
- **提醒。** Monica 会告诉你的日期，只提醒一次或每年提醒。
- **模板。** 每个页面的结构：联系人有哪些区块，每个区块包含哪些字段。你可以按自己想记录的内容修改它们。
- **物品和位置。** 记录一辆自行车、你把它放在哪里，以及上次维修的时间。
- **知识库。** 保存备注和列表，比如食谱或读过的书。参见 @doc(knowledge.introduction)。

保险库让你生活中的一部分与另一部分分开。你的联系人、物品和备注属于某个保险库。同一批位置可以在多个保险库中使用。@doc(concepts.model) 说明了这些部分如何组合在一起。

## Monica 在哪里运行

你可以使用 monicahq.com，也可以使用实例，即有人在自己的服务器上运行的一份 Monica。本指南适用于两者。两者有差异的地方，页面会特别说明。如果想自己运行实例，请参阅 @doc(hosting.introduction)。

## 接下来去哪里

- **你刚开始使用 Monica。** @doc(start.introduction, "开始使用") 会带你从创建账户一直到记录第一个人。
- **你想先了解整体情况。** 请阅读 @doc(concepts.model)。
- **你想连接其他工具。** [API 参考](/docs/api) 适用于你自己的脚本，[MCP 指南](/docs/mcp) 用于连接 AI 助手，[CardDAV 和 CalDAV](/docs/carddav) 可让手机上的通讯录和日历应用与 Monica 保持同步。
