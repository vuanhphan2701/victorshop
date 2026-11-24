# VictorShop — Hệ thống Bán Gói Dịch Vụ & Tài Khoản Số

VictorShop là website giới thiệu và bán các gói dịch vụ/tài khoản số (AI, Thiết kế, Lập trình, Văn phòng, Giải trí, Mạng xã hội) dành cho thị trường Việt Nam. Khách hàng chọn gói dịch vụ, thời hạn (1 / 3 / 12 tháng) và bấm **"Mua qua Zalo"** để kết nối trực tiếp qua Zalo `0901809114`.

## Yêu cầu hệ thống

- PHP `>= 8.2`
- Composer `>= 2.x`
- MySQL / MariaDB (`utf8mb4`) hoặc SQLite
- Node.js `>= 18.x` & NPM

## Cài đặt từ đầu

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Cấu hình thông tin kết nối Database và tài khoản Admin trong file `.env`:

```env
APP_NAME=VictorShop
ADMIN_EMAIL=admin@victorshop.vn
ADMIN_PASSWORD=YourSecurePassword123!
ZALO_PHONE=0901809114
```

Chạy migration, seed dữ liệu dịch vụ và build giao diện:

```bash
php artisan migrate:fresh --seed
php artisan storage:link
npm install
npm run build
```

## Đường dẫn chính

- **Trang chủ**: `/`
- **Chi tiết dịch vụ**: `/dich-vu/{slug}`
- **Chính sách bảo hành**: `/chinh-sach-bao-hanh`
- **Chuyển hướng & ghi nhận Lead Zalo**: `POST /go-zalo`
- **Sitemap**: `/sitemap.xml`
- **Khu quản trị**: `/quan-tri` (Đăng nhập tại `/quan-tri/dang-nhap`)

## Chạy kiểm thử (Feature Tests)

```bash
php artisan test
```

## Bản quyền

© VictorShop. VictorShop là đơn vị bán dịch vụ độc lập, tên và nhãn hiệu thuộc về chủ sở hữu tương ứng.
