---
id: hosting.monitoring
title: 用 Sentry 监控你的实例
description: 把你自己的 Monica 连接到 Sentry，查看它的错误、统计它的操作，并找出慢页面把时间花在了哪里。
slug: yong-sentry-jiankong
section: cankao
last_updated: 2026-12-04
---

# 用 Sentry 监控你的实例

本页面向自己运行 Monica 的人。如果你使用 monicahq.com 上的 Monica，这里没有需要你设置的内容。

[Sentry](https://sentry.io) 是一项监控服务。一旦你的 Monica 知道了某个 Sentry 项目的地址，它就会向那里发送三类信息：

- **错误**，附带导致错误的过程，这样你可以赶在使用你的实例的人告诉你之前，就知道出了问题。
- **测量**，即实例所做操作的计数：本周有多少人登录、发出了多少封邮件、助手调用工具的频率有多高。
- **性能分析数据**，显示慢页面或慢的后台任务把时间花在了哪里，精确到每个函数。

运行 Monica 不需要这些。当你想不翻日志就知道实例是否健康，或者某处很慢而你想知道原因时，可以使用它。

## 连接你的实例

在 Sentry 中创建一个 Laravel 类型的项目，并复制 Sentry 给它的地址（以 `https://` 开头，以一个数字结尾）。然后把它设置在你的实例的配置中：

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

从此，错误和测量就会送到 Sentry。如果把地址留空，就不会有任何内容离开你的实例。

## 设置

| 设置 | 作用 | 默认值 |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | 你的 Sentry 项目的地址。为空时不发送任何内容。 | 空 |
| `SENTRY_ENABLE_METRICS` | 发送下面的测量。设为 `false` 可保留错误并停止计数。 | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | Sentry 从头到尾跟踪的请求和任务所占的比例，从 `0` 到 `1`。 | 关闭 |
| `SENTRY_PROFILES_SAMPLE_RATE` | 在这些被跟踪的请求和任务中，同时进行性能分析的比例，从 `0` 到 `1`。 | 关闭 |

`0.1` 表示十分之一。`1` 表示全部，试用期间这样设置合适，但在繁忙的实例上成本很高。

## 测量了什么

每项测量都是一个计数。Sentry 会显示它在你所选时段内发生了多少次，并允许你按属性拆分计数。

| 测量 | 计数时机 | 属性 |
| --- | --- | --- |
| `account.created` | 有人创建账户 | `method`：`password`、`passkey` 或 `provider` |
| `account.deleted` | 账户被删除 | `requested_by`：`owner` 或 `administrator` |
| `sign_in` | 有人登录或被拒绝 | `method`：`password`、`email_link`、`passkey` 或 `provider`；`outcome`：`accepted` 或 `refused` |
| `email.sent` | 一封邮件发出 | `type`：邮件的种类，例如 `login_failed` 或 `new_login`，对于 Monica 不记入账户日志的邮件则为 `other` |
| `mcp.tool_called` | 通过 MCP 连接的助手调用工具 | `tool`：工具的名称，或 `unknown`；`outcome`：`succeeded`、`refused`、`invalid_parameters` 或 `error` |
| `data.transferred` | 账户导出、账户导入或 vCard 导出完成 | `kind`：`account_export`、`account_import` 或 `vcard_export`；`outcome`：`succeeded`、`failed` 或 `refused` |

有几个细节会让计数更容易理解：

- 使用两步验证的登录只计一次，在第二步结束时计数。
- 应用或助手使用它的密钥或连接，不算登录，因此不计数。
- 把一个群组导出为 vCard，每张卡片计一次。
- 因错误而在完成之前被撤销的操作，不算作已完成。

请求、数据库查询和任务不在这里测量：一旦你设置了跟踪比例，它们的耗时就已经会送到 Sentry。

## 找出慢页面把时间花在哪里

性能分析需要两个条件。

第一，必须开启跟踪，因为 Monica 只会对 Sentry 已在跟踪的请求或任务进行性能分析。请同时设置两个比例：

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

使用这些值，Sentry 会跟踪十分之一的请求，并对它跟踪的每一个都进行性能分析。只有性能分析比例而没有跟踪比例，就不会分析任何内容。

第二，PHP 需要 Excimer 扩展，它会记录代码运行时在做什么。Monica 的 Docker 镜像已经包含它。如果你在自己的服务器上安装 Monica，请用 `pecl install excimer` 安装并启用它，然后重启 PHP。没有它，每个页面仍可正常使用，只是 Sentry 收不到性能分析数据。

在 Sentry 中，在 **跟踪** 下打开一个慢请求。它的性能分析数据会附在上面，显示哪些函数耗费了时间。

:::note
位于 `/up` 的健康检查从不被跟踪或分析，因此每分钟检查它的监控服务不会塞满你的 Sentry 项目。
:::

## 哪些内容会离开你的实例

Monica 从不向 Sentry 发送通讯录的内容。一项测量只携带上面列出的值，这些值全都取自固定的列表：绝不会有账户、某个人、保险库、邮箱地址，或任何人写下的内容。Monica 还会让 Sentry 收集个人信息的功能保持关闭，例如发出请求的人的地址。

错误报告确实包含错误发生处的代码位置，性能分析数据则包含所运行函数的名称。

## 下一步

- 在 @doc(reference.limits) 中查看 Monica 使用的数值。
- 在 @doc(reference.emails) 中查看你的实例会发送哪些邮件。
