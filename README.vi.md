# HiTechCloud Domains & DNS cho Laravel

[English](README.md)

Gói tích hợp Laravel cho [SDK PHP HiTechCloud Domains & DNS](https://github.com/hitechcloudvn/hitechcloud-domain-sdk) (`hitechcloud/domain-sdk`), xây trên [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Yêu cầu: PHP 8.2+, Laravel 10, 11 hoặc 12 (khuyên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép).

## Cài đặt

Khi gói chưa lên Packagist, thêm repositories vào `composer.json` của ứng dụng:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-domain-laravel"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-domain-sdk"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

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

## Sử dụng

```php
use HiTechCloud\Laravel\Domain\Facades\Domain;

$result = Domain::client()->domains->domain2();
```

Lỗi là lớp con của `HiTechCloud\Domain\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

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

## Giấy phép

MIT, xem [LICENSE](LICENSE).
