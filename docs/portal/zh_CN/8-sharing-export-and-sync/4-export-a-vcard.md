---
id: export.vcard
title: 把联系人导出为 vCard
description: 把一个联系人下载为任何通讯录都能导入的 .vcf 文件，用于一次性交给别人。
slug: daochu-vcard
section: fenxiang-daochu-yu-tongbu
last_updated: 2026-12-20
---

# 把联系人导出为 vCard

vCard 是一个以 `.vcf` 结尾的小文件，任何通讯录都能读取：手机上的通讯录应用、邮件程序，或者另一份 Monica。当你想一次性把某个联系人交给别人，或者在删除某人之前保留一份副本时，就可以导出。

## 导出联系人

::::steps
:::step title="打开联系人"
打开你想导出的那个人的页面，例如 Joey Tribbiani。
:::

:::step title="导出"
打开 **编辑联系人** 旁边的菜单并选择 **导出为 vCard**。你的浏览器会下载一个以联系人命名的文件，例如 `joey-tribbiani.vcf`。

::screenshot{label="Joey Tribbiani 页面的顶部，带有“编辑联系人”按钮和它旁边的菜单按钮" src="1-contacts.show.webp"}
:::

:::step title="在别处打开"
在需要接收这个联系人的设备或程序上打开该文件。大多数通讯录会直接导入。
:::
::::

## 文件包含什么

文件包含通讯录能理解的内容：名字、昵称、生日和其他每年的日期、邮箱地址、电话号码、邮寄地址、网站、分类和照片。你在 Monica 中写下的其他一切，例如备注、关系和活动，都留在 Monica 中。

:::warning
文件包含你标记为敏感的字段。任何收到它的人都能读到这些字段。如果只想分享部分详情，请改用 @doc(sharing.create-link, "分享链接")。
:::

## 多个联系人

- **群组。** 在群组的页面上，打开 **添加人员** 旁边的菜单并选择 **导出为 vCard**。文件先包含群组本身的名片，然后是其中每个人各一张名片。
- **整个保险库或整个账户。** 设置中的 **导出**，或保险库设置中的 **导出此保险库**，会准备一个 Monica 导出文件，它是 `.json` 文件而不是 vCard，你可以下载七天。

要导入联系人文件，请按照 @doc(import.vcard) 操作。要从手机导入联系人，或让手机与保险库始终保持同步，请设置 [CardDAV 和 CalDAV](/docs/carddav)。它支持双向同步。

## 下一步

- @doc(integrations.overview, "把 Monica 连接到其他工具")，实现持续同步。
