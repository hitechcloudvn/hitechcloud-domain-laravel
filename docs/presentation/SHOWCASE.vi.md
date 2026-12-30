<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Domains & DNS cho Laravel"></p>

# Showcase: HiTechCloud Domains & DNS cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Tìm tên miền, gia hạn và bản ghi DNS ngay trong ứng dụng Laravel.

Tải về: [PowerPoint](hitechcloud-domain-laravel-vi.pptx) · [PDF](hitechcloud-domain-laravel-vi.pdf)

## Từ script rời vào trong ứng dụng

| Trước đây | Với dự án này |
| --- | --- |
| Nhắc hết hạn nằm ngoài ứng dụng | Job theo lịch đọc danh sách sắp hết hạn và báo cho người dùng |
| Không biết cấu hình trên máy chủ mới đã đúng chưa | hitechcloud:domain:ping kiểm tra cấu hình và kết nối |
| Kiểm thử gọi API thật hoặc bị bỏ qua | Bind HttpSender của bạn, client chạy không cần mạng |

## Phần Laravel quanh client PHP

<img src="images/features-vi.png" alt="Kiểm tra tên và TLD; Đặt mua và gia hạn; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan">

## Bốn bước để có client chạy được

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi">

## Những gì được cài

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/domain-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/domain-sdk | Client PHP với 69 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-domain.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Thiết lập

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Thêm khoá vào .env
3. Chạy lệnh ping
4. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/domain-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-domain-config

# .env
HITECHCLOUD_TOKEN=...
HITECHCLOUD_API_URL=ote      # sandbox, remove for production

php artisan hitechcloud:domain:ping
php artisan hitechcloud:domain:endpoints
```

## Trước khi triển khai

- **Đặt mua là tốn tiền.** Đăng ký và gia hạn tạo hoá đơn thật khi không dùng sandbox OTE
- **Không phải API đại lý.** Đại lý có hợp đồng API nên dùng SDK HiTechCloud Registrar
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-domain-laravel-vi.pdf)
