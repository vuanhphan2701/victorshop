# WHITELABEL CHANGELOG — VictorShop

Tài liệu này ghi nhận toàn bộ quá trình dọn dẹp source code cũ (hệ thống cổng việc làm thời vụ **MicroJob**) và chuẩn hóa thương hiệu thành **VictorShop** (website bán gói dịch vụ & tài khoản số).

---

## 1. Đã XÓA (Files, Classes, Routes, Migrations, Packages & Dữ liệu mẫu cũ)

### 1.1. Packages thừa trong `composer.json`
- `php-open-source-saver/jwt-auth` (`2.8.0`): Chỉ phục vụ xác thực API JWT của hệ thống cũ.
- `pragmarx/google2fa-laravel` (`3.0.1`): Chỉ dùng tạo mã 2FA cho `MicroJobAdmin`.
- `bacon/bacon-qr-code` (`^3.1`): Chỉ dùng render QR code cho `MicroJobAdmin`.
- `laravel/sanctum` (`^4.3`): Không sử dụng trong ứng dụng Blade monolithic.
- Autoload PSR-4 `"Core\\": "core/"`.

### 1.2. Thư mục `core/` (Custom API Boilerplate cũ)
- `core/Controllers/BaseController.php`
- `core/Exceptions/BussinessException.php`
- `core/Repositories/BaseRepository.php`
- `core/Repositories/BaseRepositoryInterface.php`
- `core/Traits/OptimisticLocking.php`
- `core/Validators/BaseValidator.php`
- `core/Response.php`

### 1.3. Routes & Configs cũ
- `routes/api.php` (Toàn bộ 21 API routes cho người tìm việc & nhà tuyển dụng)
- `routes/admin.php` (Toàn bộ 18 API routes cho CMS quản trị tuyển dụng)
- `config/jwt.php`

### 1.4. Console Commands & Middleware cũ
- `app/Console/Commands/ExpireJobsCommand.php` (`jobs:expire`)
- `app/Http/Middleware/JwtMiddleware.php` (`jwt.custom`)

### 1.5. Controllers cũ (`app/Http/Controllers`)
- `app/Http/Controllers/Admin/AdminAuthController.php`
- `app/Http/Controllers/Admin/AdminJobApplicationController.php`
- `app/Http/Controllers/Admin/AdminJobCategoryController.php`
- `app/Http/Controllers/Admin/AdminJobPostController.php`
- `app/Http/Controllers/Admin/AdminUserController.php`
- `app/Http/Controllers/Client/AuthController.php`
- `app/Http/Controllers/Client/JobApplicationController.php`
- `app/Http/Controllers/Client/JobCategoryController.php`
- `app/Http/Controllers/Client/JobPostController.php`
- `app/Http/Controllers/Client/NotificationController.php`

### 1.6. Models cũ (`app/Models`)
- `app/Models/Admin.php`
- `app/Models/AdminActivityLog.php`
- `app/Models/AdminBackupCode.php`
- `app/Models/AdminSession.php`
- `app/Models/FailedLoginAttempt.php`
- `app/Models/JobApplication.php`
- `app/Models/JobCategory.php`
- `app/Models/JobPost.php`
- `app/Models/Notification.php`

### 1.7. Notifications, Repositories, Services & Validators cũ
- `app/Notifications/Channels/CustomDbChannel.php`
- `app/Notifications/JobApplicationStatusNotification.php`
- `app/Notifications/JobAppliedNotification.php`
- `app/Notifications/ResetPasswordNotification.php`
- `app/Notifications/UserStatusNotification.php`
- `app/Notifications/VerifyEmailNotification.php`
- `app/Repositories/Admin/*` (`AdminActivityLogRepository`, `AdminNotificationRepository`, `AdminRepository`, `AdminSessionRepository`, `AdminUserRepository`, `FailedLoginAttemptRepository`)
- `app/Repositories/Client/*` (`JobApplicationRepository`, `JobCategoryRepository`, `JobPostRepository`, `NotificationRepository`, `UserRepository`)
- `app/Services/Admin/*` (`AdminAuthService`, `AdminUserService`)
- `app/Services/Client/*` (`ClientAuthService`, `JobApplicationService`, `JobCategoryService`, `JobPostService`, `NotificationService`)
- `app/Validators/Admin/AdminAuthValidator.php`
- `app/Validators/Client/*` (`ClientAuthValidator`, `JobApplicationValidator`, `JobPostValidator`)

### 1.8. Migrations & Seeders cũ (`database/`)
- `database/migrations/2026_05_02_103525_create_admins_table.php`
- `database/migrations/2026_05_02_103526_create_admin_activity_logs_table.php`
- `database/migrations/2026_05_02_103527_create_admin_sessions_table.php`
- `database/migrations/2026_05_02_103528_create_failed_login_attempts_table.php`
- `database/migrations/2026_05_02_103529_create_admin_backup_codes_table.php`
- `database/migrations/2026_05_06_080952_create_notifications_table.php`
- `database/migrations/2026_05_06_101353_create_job_categories_table.php`
- `database/migrations/2026_05_06_101447_create_job_posts_table.php`
- `database/migrations/2026_05_20_041816_create_job_applications_table.php`
- `database/migrations/2026_05_31_000001_add_avatar_skills_bio_to_users_table.php`
- `database/migrations/2026_05_31_000002_alter_job_applications_add_done_cancelled.php`
- `database/migrations/2026_06_06_170000_remove_pending_verification_from_users_status.php`
- `database/seeders/AdminSeeder.php` (chứa email cá nhân `pavu2701@gmail.com`)
- `database/seeders/UserSeeder.php` (dữ liệu mẫu worker/employer)
- `database/seeders/JobSeeder.php` (dữ liệu mẫu 50 tin việc làm)

### 1.9. Views & Assets nhận diện nguồn gốc cũ
- `resources/views/welcome.blade.php`
- `resources/views/emails/layouts/app.blade.php` (chứa thương hiệu `MicroJob`)
- `resources/views/emails/job_application_status.blade.php` (`microjob.website`)
- `resources/views/emails/new_job_application.blade.php` (`microjob.website`)
- `resources/views/emails/reset_password.blade.php` (`MicroJob`)
- `resources/views/emails/user_status.blade.php` (`support@microjob.vn`)
- `resources/views/emails/verify_email.blade.php` (`MicroJob`)
- `public/logo.png` (Logo MicroJob cũ)
- `storage/app/private/identity_cards/*` (3 file ảnh CCCD mẫu)
- `storage/app/public/avatars/*` (3 file avatar mẫu)
- `storage/app/public/resumes/*` (13 file CV mẫu)

---

## 2. Đã ĐỔI TÊN / THAY THƯƠNG HIỆU (Whitelabel sang VictorShop)

- **`composer.json`**: Đổi `"name": "laravel/laravel"` thành `"victorshop/victorshop"`, cập nhật `description` và `keywords` thành `VictorShop`.
- **`.env.example` & `.env`**:
  - Đổi `APP_NAME=VictorShop`, `APP_LOCALE=vi`, `APP_FALLBACK_LOCALE=vi`, `APP_FAKER_LOCALE=vi_VN`.
  - Xóa toàn bộ comment `#APP_URL=http://microjob.test/backend/public`, `FRONTEND_CMS_URL`, `FRONTEND_CLIENT_URL`, thông tin SMTP cá nhân `pavu2701@gmail.com`, `MAIL_FROM_NAME="Microjob"` và `JWT_SECRET`.
  - Bổ sung `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`, `ZALO_PHONE=0901809114`.
- **`config/app.php`**: Đổi default `'name'` thành `'VictorShop'`, `'locale'` và `'fallback_locale'` thành `'vi'`, `'faker_locale'` thành `'vi_VN'`, xóa `'frontend_url'`.
- **`config/auth.php`**: Xóa guards `api`, `admin` (driver `jwt`) và provider `admins`. Chỉ giữ guard `web` (session) với provider `users`.
- **`config/cors.php`**: Xóa toàn bộ origins cũ (`http://microjob.test`, `https://microjob.website`, `https://micrpjob.website`).
- **`config/cache.php`, `config/database.php`, `config/session.php`**: Đổi prefix mặc định từ `laravel` sang `victorshop`.
- **`config/mail.php`**: Đổi `from.address` mặc định thành `contact@victorshop.vn` và `from.name` thành `VictorShop`.
- **`README.md`**: Thay toàn bộ nội dung mặc định của Laravel bằng tài liệu cài đặt và vận hành hệ thống **VictorShop**.

---

## 3. Đã GIỮ LẠI (và làm sạch để phục vụ VictorShop)

- `app/Http/Controllers/Controller.php` (Base abstract controller chuẩn của Laravel 12)
- `app/Providers/AppServiceProvider.php` (Đã xóa macro `commonFields` cũ)
- `app/Models/User.php` (Đã làm sạch các cột KYC/JWT cũ, giữ `name`, `email`, `password`, `is_admin`)
- `bootstrap/app.php` & `bootstrap/providers.php`
- `database/migrations/0001_01_01_000000_create_users_table.php` (Làm sạch bảng `users`, giữ `password_reset_tokens` và `sessions`)
- `database/migrations/0001_01_01_000001_create_cache_table.php`
- `database/migrations/0001_01_01_000002_create_jobs_table.php`
- `database/factories/UserFactory.php`
- `database/seeders/DatabaseSeeder.php`
- `routes/web.php` & `routes/console.php`
- `resources/css/app.css`, `resources/js/app.js`, `resources/js/bootstrap.js`, `vite.config.js`, `package.json`
