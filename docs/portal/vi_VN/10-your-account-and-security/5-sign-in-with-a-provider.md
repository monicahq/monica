---
id: signin.provider
title: Đăng nhập bằng GitHub, Google, Apple, Microsoft hoặc Facebook
description: Dùng tài khoản GitHub, Google, Apple, Microsoft hoặc Facebook để đăng nhập, và kết nối một tài khoản như vậy với tài khoản bạn đã có.
slug: dang-nhap-bang-nha-cung-cap
section: tai-khoan-va-bao-mat
last_updated: 2026-12-20
---

# Đăng nhập bằng GitHub, Google, Apple, Microsoft hoặc Facebook

Dùng một tài khoản bạn đã có ở nơi khác để đăng nhập vào Monica. Chỉ những dịch vụ mà Monica của bạn cung cấp mới xuất hiện, dưới dạng **Tiếp tục với GitHub**, **Tiếp tục với Google**, và tương tự. Nếu bạn không thấy dịch vụ nào, Monica của bạn không cung cấp dịch vụ nào.

Một Monica cũng có thể cung cấp Keycloak, Auth0, Okta, hoặc nhà cung cấp danh tính của một tổ chức, xuất hiện dưới tên mà người vận hành Monica của bạn đã đặt cho nó.

## Đăng nhập

Trên màn hình đăng nhập, chọn **Tiếp tục với**, theo sau là dịch vụ. Hãy đăng nhập ở đó nếu được yêu cầu, và cho phép Monica xem tên và địa chỉ thư của bạn. Bạn quay lại Monica, đã đăng nhập. Nếu bạn đã bật xác thực hai lớp, Monica sẽ hỏi một mã trước.

Lần nào Monica cũng gửi thư cho bạn, với chủ đề như **Bạn đã đăng nhập vào Monica bằng Google**.

## Lần đầu tiên

Nếu chưa ai có tài khoản với địa chỉ mà dịch vụ cung cấp, Monica tạo một tài khoản cho bạn, đặt theo tên mà dịch vụ chia sẻ, không có mật khẩu. Nếu bạn chọn ẩn địa chỉ thư của mình ở Apple, địa chỉ Monica nhận được là địa chỉ mà Apple chuyển tiếp cho bạn, và đó là địa chỉ tài khoản của bạn dùng. Sau đó Monica yêu cầu bạn xác nhận địa chỉ, như @doc(start.create-account) giải thích.

Nếu đã có một tài khoản dùng địa chỉ đó, Monica từ chối và nói **Một tài khoản đã dùng địa chỉ email đó. Hãy đăng nhập như thường lệ, rồi kết nối Google trong cài đặt bảo mật của bạn.** Việc này ngăn người khác vào tài khoản của bạn qua một tài khoản dịch vụ mang địa chỉ của bạn.

## Kết nối một dịch vụ với tài khoản của bạn

::::steps
:::step title="Mở phần thiết lập bảo mật"
Mở phần thiết lập của bạn và chọn **Bảo mật và quyền truy cập**.
:::

:::step title="Kết nối"
Mở **Nhà cung cấp bên ngoài**, dưới **Đăng nhập**, và chọn **Kết nối** bên cạnh dịch vụ. Trước tiên Monica yêu cầu bạn xác nhận đúng là bạn.

::screenshot{label="Phần Nhà cung cấp bên ngoài của thiết lập bảo mật, liệt kê Google với nút Kết nối" src="1-settings.security.index.webp"}
:::

:::step title="Cho phép"
Đăng nhập vào dịch vụ nếu được yêu cầu, và cho phép Monica. Bạn quay lại Monica, nơi nói **Google giờ đây đăng nhập cho bạn.**
:::
::::

Tài khoản của bạn có thể kết nối với nhiều dịch vụ, mỗi dịch vụ một lần. Kết nối thêm một dịch vụ là thêm một cách đăng nhập và không làm mất cách nào.

## Ngắt kết nối một dịch vụ

Dưới **Nhà cung cấp bên ngoài**, chọn **Ngắt kết nối**, rồi xác nhận. Từ đó bạn đăng nhập bằng mật khẩu hoặc khóa truy cập, và Monica gửi thư cho bạn với chủ đề **Google đã được ngắt khỏi tài khoản Monica của bạn**.

Bạn chỉ ngắt kết nối một dịch vụ được khi tài khoản có một cách vào khác. Nếu tài khoản không có mật khẩu lẫn khóa truy cập, Monica nói **Hãy đặt mật khẩu hoặc thêm khóa truy cập trước khi ngắt kết nối.** Xem @doc(security.password) hoặc @doc(security.passkeys).

## Nếu bạn tự vận hành Monica

Một dịch vụ được cung cấp khi mọi thiết lập nó cần đã được khai báo, trong môi trường hoặc trong khu quản trị, dưới **Đăng nhập bằng nhà cung cấp bên ngoài**. Tại dịch vụ, hãy đăng ký địa chỉ `/sso/{name}/callback` của Monica của bạn, trong đó `{name}` là tên ở cột thứ hai.

| Dịch vụ | Tên | Bạn cần khai báo gì |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID` (Services ID), `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, hoặc `APPLE_CLIENT_ID` và `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, và `ENTRA_TENANT` để chỉ nhận một tổ chức |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, và `OKTA_AUTH_SERVER` cho một máy chủ ủy quyền tùy chỉnh |
| Mọi nhà cung cấp OpenID Connect khác | `openidconnect` | `OIDC_BASE_URL`, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET`, và `OIDC_NAME` cho tên trên nút |

Apple chỉ được cung cấp khi gói của nó đã được cài, bằng `composer require socialiteproviders/apple`; cho đến lúc đó, khu quản trị báo là còn thiếu. `APPLE_PRIVATE_KEY` là nội dung của khóa `.p8` mà Apple cấp cho bạn, trên một dòng nếu cần, hoặc đường dẫn tới tệp. Monica ký một khóa bí mật mới bằng nó mỗi lần, nên không có gì phải gia hạn. Nếu bạn muốn tự tạo khóa bí mật, hãy để trống khóa riêng và khai báo khóa bí mật đó dưới dạng `APPLE_CLIENT_SECRET`: Apple chỉ chấp nhận một khóa có hiệu lực tối đa sáu tháng, nên bạn sẽ phải tạo khóa mới trước thời hạn đó. Khi cả hai cùng được khai báo, khóa riêng được dùng. Apple chỉ chấp nhận địa chỉ quay về trên một tên miền công khai chạy qua https, nên không thể thử trên một Monica chạy ngay trên máy tính của bạn.

Keycloak, Auth0, Okta, Microsoft và dòng cuối dùng OpenID Connect. Dịch vụ phải truy cập được qua https, công bố một tài liệu khám phá, và chia sẻ một địa chỉ thư. Microsoft chia sẻ tên đăng nhập, và Monica dùng nó làm địa chỉ thư khi nó có dạng của một địa chỉ.
