---
id: security.mobile-app
title: Use Monica on your phone
description: Log in from the Monica app on Android or iOS, and disconnect a phone if you lose it.
slug: mobile-app
section: your-account-and-security
last_updated: 2026-12-18
---

# Use Monica on your phone

The Monica app for Android and iOS reaches the same account as this website. You never type your password into the app: it opens the sign-in page of Monica in your phone’s browser, and you sign in there the way you always do, with your password, a passkey, a link sent by email or an outside provider, plus your second factor if you use one.

## Get the app
The android app can be download from the releases page on GitHub here: [https://github.com/monicahq/android/releases](https://github.com/monicahq/android/releases)
The source for the ios app is available here: [https://github.com/monicahq/ios](https://github.com/monicahq/ios)

## Log in from the app

::::steps
:::step title="Choose your Monica"
The app connects to app.monicahq.com unless you change it. If you or somebody you know runs Monica on their own server, open the settings of the app and type its address, such as monica.example.com. The app checks that it is a Monica it can work with before keeping it.
:::

:::step title="Sign in"
Tap **Log in**. Your browser opens the sign-in page of your Monica. Sign in.
:::

:::step title="Allow the app"
Monica asks **Connect Monica for mobile**. Choose **Allow** only if you just tapped **Log in** or **Sign up** in the app. Monica asks this every time a phone signs in.
:::
::::

The app opens, signed in. It stays signed in while you use it, even when your phone is offline for a while.

If you have no account yet, tap **Sign up** in the app instead. Monica opens its registration page, then brings you back to the app. When your Monica does not accept new accounts, the app tells you before opening anything.

## When you lose a phone

Each phone signed in through the app appears under **Connected apps**, in **Security and access**, with the name it gave itself. Disconnect it there when you lose it, sell it, or no longer recognise it. See @doc(security.assistants).
