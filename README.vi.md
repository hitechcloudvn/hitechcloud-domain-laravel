<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud Domains & DNS cho Laravel: Tìm tên miền, gia hạn và bản ghi DNS ngay trong ứng dụng Laravel"></p>

# HiTechCloud Domains & DNS cho Laravel

[English](README.md) · **Tiếng Việt**

Gói Laravel cho HiTechCloud Domains & DNS. Gói đăng ký client PHP `hitechcloud/domain-sdk` vào container, kèm tệp cấu hình, facade và lệnh Artisan. Dành cho lập trình viên Laravel không muốn tự nối client bằng tay. Cần PHP 8.2 trở lên và Laravel 10, 11 hoặc 12, cùng token my.hitechcloud.vn.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-domain-laravel-vi.pptx), [PDF](docs/presentation/hitechcloud-domain-laravel-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Phần Laravel quanh client PHP: Kiểm tra tên và TLD; Đặt mua và gia hạn; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi"></p>

## Yêu cầu

[![CI](https://github.com/hitechcloudvn/hitechcloud-domain-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-domain-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/domain-laravel)](https://packagist.org/packages/hitechcloud/domain-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 trở lên
- Laravel 10, 11 hoặc 12. Nên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép.
- [`hitechcloud/domain-sdk`](https://github.com/hitechcloudvn/hitechcloud-domain-sdk/blob/main/README.vi.md) và [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core/blob/main/README.vi.md), Composer tự cài.

## Cài đặt

Gói có trên [Packagist](https://packagist.org/packages/hitechcloud/domain-laravel), Laravel tự nhận (auto-discovery):

```bash
composer require hitechcloud/domain-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-domain-config
```

Service provider và facade `HiTechCloudDomain` được đăng ký tự động.

## Cấu hình

| Biến | Ý nghĩa |
| --- | --- |
| `HITECHCLOUD_API_URL` | Địa chỉ API (mặc định `https://api.hitechcloud.vn/api`) |
| `HITECHCLOUD_TOKEN` | Khoá API |
| `HITECHCLOUD_TIMEOUT`, `HITECHCLOUD_MAX_RETRIES` | Thời gian chờ (30 giây) và số lần thử lại (3) |

Đặt `HITECHCLOUD_API_URL=ote` để dùng sandbox OTE: đọc trả dữ liệu thật của bạn, ghi chỉ là mô phỏng.

Các mục khác trong `config/hitechcloud-domain.php`: `max_retry_delay` (thời gian chờ tối đa trước khi thử lại, 30 giây) và `headers` (gửi kèm mọi yêu cầu).

## Sử dụng

```php
use HiTechCloud\Domain\DomainClient;
use HiTechCloud\Laravel\Domain\Facades\Domain;

$result = Domain::client()->domains->domain2();

// hoặc inject client
public function show(DomainClient $client) { return $client->domains->domain2(); }
```

Lỗi là lớp con của `HiTechCloud\Domain\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Các nhóm endpoint

| Nhóm | Số endpoint | Ví dụ |
| --- | --- | --- |
| `domains` | 26 | WHOIS tên miền; Liệt kê tên miền; Chi tiết tên miền; Chi tiết tên miền theo tên |
| `dnsManage` | 10 | Đăng ký nameserver con; Bản ghi DNS; Tạo bản ghi DNS; Sửa bản ghi DNS |
| `services` | 9 | Liệt kê dịch vụ; Chi tiết dịch vụ; Liệt kê thao tác mà dịch vụ hỗ trợ; Huỷ dịch vụ |
| `dns` | 9 | Liệt kê vùng DNS; Thêm vùng DNS; Liệt kê DNS của dịch vụ; Chi tiết vùng DNS |
| `clouDns` | 5 | Liệt kê vùng DNS; Liệt kê bản ghi trong vùng; Thêm bản ghi DNS; Sửa bản ghi DNS |
| `willExpired` | 10 | Liệt kê tên miền sắp hết hạn; Tổng hợp sắp hết hạn; Cấu hình module; Hoá đơn gia hạn đang mở |

Mỗi nhóm là một thuộc tính của client, ví dụ `Domain::client()->domains`. `php artisan hitechcloud:domain:endpoints` in mọi phương thức kèm đường dẫn. Giới hạn và mã lỗi xem trong [README của SDK](https://github.com/hitechcloudvn/hitechcloud-domain-sdk/blob/main/README.vi.md).

## Lệnh Artisan

```bash
php artisan hitechcloud:domain:ping        # kiểm tra cấu hình và kết nối
php artisan hitechcloud:domain:endpoints   # liệt kê 69 endpoint
php artisan hitechcloud:about
```

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

Trong kiểm thử của ứng dụng, hãy bind `HiTechCloud\Domain\HttpSender` của bạn vào container để giả lập HTTP.

## Giấy phép

MIT, xem [LICENSE](LICENSE).

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.md)
