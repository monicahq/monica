---
id: import.monica-classic
title: 从 Monica Classic 迁移
description: 把 Monica Classic 的数据导出为 JSON 文件，在 Monica 中读取它，选择它要进入的保险库，并检查迁入了什么。
slug: cong-monica-classic-qianyi
section: kaishi-shiyong
last_updated: 2026-12-11
---

# 从 Monica Classic 迁移

把你在 Monica Classic（Monica 的早期版本）中记录的人带到这个版本中。

Monica Classic 也叫 Monica 4，导入页面用的就是这个名称。迁移分两步：先把数据从 Monica Classic 导出为一个文件，再把该文件导入到这里。在你看到文件包含什么、并选好去向之前，Monica 不会写入任何内容，所以你可以先读文件，之后再决定。

## 开始之前

- **一个 Monica 账户。** 如果还没有，请先按照 @doc(start.create-account) 操作。
- **你的 Monica Classic 账户的访问权限。** 你需要再登录一次，以申请导出。
- **用来存放数据的保险库，或者可新建保险库的余量。** 导入会把所有内容写入同一个 @doc(concepts.model, "保险库")，可以是你已有的保险库，也可以是导入时新建的。免费方案限制账户可拥有的联系人和保险库数量，具体见 @doc(reference.limits)。如果文件中的联系人超出方案允许的数量，或者新保险库会超出限额，Monica 会拒绝开始，并说明是哪项限制造成的。

## 从 Monica Classic 导出数据

Monica Classic 提供两种导出。请选择 **导出为 JSON**。SQL 导出是给在自己服务器上运行 Monica Classic 的人用的，Monica 无法读取。

::::steps
:::step title="打开导出页面"
登录 Monica Classic，打开 **设置**，然后选择 **导出数据**。
:::

:::step title="申请 JSON 导出"
在 **导出为 JSON** 下，选择 **导出为 JSON**。Monica Classic 会显示 **你的导出已提交**，该导出会在 **最近的导出** 下列出，状态为 **已提交**。

::screenshot{label="Monica Classic 的导出数据页面，有导出为 SQL 和导出为 JSON 两个按钮，最近的导出中列出一个状态为已提交的 JSON 导出" src="1-classic.settings.export.webp"}
:::

:::step title="等待邮件"
准备文件需要几分钟。准备好后，Monica Classic 会给你发一封邮件。

::screenshot{label="来自 Monica Classic 的邮件，说明数据导出已可下载，邮件中有下载导出按钮" src="2-classic.email--export-ready.webp"}
:::

:::step title="下载文件"
选择邮件中的 **下载导出**，或者 **导出数据** 页面上该导出旁边的 **下载**。你会得到一个以 `.json` 结尾的文件。请把它放在容易找到的地方。
:::
::::

:::warning
这个文件没有加密。它包含你 Monica Classic 账户中的一切，任何拿到它的人都能读到全部内容。导入完成后，请删除它。
:::

## 在 Monica 中读取文件

Monica 会先读取整个文件，并告诉你它包含什么。这一步不会写入任何内容。

::::steps
:::step title="打开导入"
在 Monica 中，打开你的设置，然后选择 **导入**。
:::

:::step title="选择文件"
在 **要导入的文件** 中选择你下载的 `.json` 文件，然后选择 **读取此文件**。因为文件包含整个账户，Monica 会先要求你输入密码或使用通行密钥。文件最大可达 512 MB。
:::

:::step title="检查文件包含的内容"
**从 Monica 4 导入** 页面随即打开。在 **文件包含的内容** 下，Monica 会统计文件中每一类内容的数量：联系人、提醒、备注、活动、关系等等。如果某些内容不会迁入，数量旁边会有说明。

::screenshot{label="“从 Monica 4 导入”页面，提示文件已读取，文件包含的内容列出联系人、提醒、通话、活动、地址、备注及其他种类的数量" src="3-settings.accountImports.show--file-read.webp"}
:::
::::

如果 Monica 无法读取文件，它会说明原因，并且不会写入任何内容。最常见的原因是文件不是 Monica Classic 的 JSON 导出，比如是 SQL 导出。请重新以 JSON 格式导出，再上传新文件。

## 部分内容不会迁入的原因

在 **部分内容不会迁入的原因** 下，Monica 会给出每条原因及其涉及的数量。最常见的两条是：

- **从另一方看到的同一关系只迁入了一次。** Monica Classic 把每段关系记录了两次，每个人各一次。Ross 是 Emma 的父亲或母亲，Emma 是 Ross 的孩子：Monica 只记录一次，并显示在两个页面上。
- **这类内容不会保存在保险库中。** 有些内容属于 Monica Classic 账户本身，而不属于账户里的人，例如它的其他用户、更改历史和提醒规则。Monica 的保险库里没有放它们的地方。

开始之前请先读一下这份列表。如果其中有你在意的内容，你仍然可以保留文件，稍后再决定。

## 选择去向

::::steps
:::step title="选择保险库"
在 **文件去向** 下的 **保险库** 中，保持 **新保险库**，就会把所有内容放进一个独立的保险库，并在 **新保险库的名称** 中为它命名。或者选择你已有的保险库，把这些人添加进去。

::screenshot{label="文件去向面板，已选择新保险库，新保险库的名称为 Monica 4，这些联系人中哪个是你下选择了这些都不是我，并显示剩余存储空间和开始导入按钮" src="4-settings.accountImports.show--where-it-goes.webp"}
:::

:::step title="说明哪个联系人是你"
在 **这些联系人中哪个是你** 中，如果有的话，选择 Monica Classic 中代表你的那个联系人。该联系人会与你一同进入保险库，你之前记录的关于自己的内容不会被覆盖。否则请选择 **这些都不是我**。
:::

:::step title="开始导入"
选择 **开始导入**。Monica 会显示进度，并把文件写入保险库。你可以离开这个页面：完成后 Monica 会给你发邮件。
:::
::::

如果你的方案允许再建一个保险库，第一次导入时新建保险库更稳妥。来自 Monica Classic 的一切都放在一起，如果结果不是你想要的，可以直接删除那个保险库，而不会影响其他任何内容，具体见 @doc(vaults.delete)。

如果你不想继续，请选择页面底部的 **丢弃此导入**。上传的文件会被删除，也不会向任何保险库写入内容。既没有开始也没有丢弃的文件，会在七天后被丢弃。

:::note
如果你把同一个文件导入两次，Monica 会警告你它以前导入过。再次导入会把其中的一切再添加一份。
:::

## 检查迁入了什么

导入完成后，页面会显示 **导入已完成。**，并按类别显示 **迁入的内容**，包括迁入的数量和未迁入的数量。

::screenshot{label="已完成的“从 Monica 4 导入”页面，迁入的内容表格按类别列出迁入多少、未迁入多少" src="5-settings.accountImports.show--finished.webp"}

在 **未迁入的内容及原因** 下，Monica 会列出没有迁入的内容，并附上各自的原因。例如，已经过去的一次性日期提醒不会迁入；如果当前这个 Monica 不保存文件，照片和文档也不会迁入。

选择 **打开保险库** 查看你的人员。你随时可以在 **导入** 页面的 **以前的导入** 下再次找到这次导入。

如果你在导入进行中用 **停止导入** 终止它，Monica 会删除到目前为止写入的所有内容，你的账户恢复到开始之前的样子。

## 接下来做什么

- 在保险库中浏览你的人员，具体见 @doc(contacts.list)。
- 如果同一个人在 Monica 中已经存在，@doc(duplicates.review) 可以帮你找出来。
- 阅读 @doc(concepts.model)，了解你迁入的人是如何组织的。
