# Laravel API Template (Laravel 13 Slim Skeleton)

Template API chuẩn production xây dựng trên **Laravel 13 Slim Skeleton** với kiến trúc **Feature-Based Hybrid**, strict typing PHP 8.3+, tài liệu OpenAPI 3.1 tự động qua **Scramble**, cùng hệ thống kiểm soát chất lượng **Laravel Pint**, **Larastan (PHPStan level 6)**, **Husky**, **lint-staged** và **Commitlint**.

---

## 1. Tổng quan & Tech Stack

### Backend (Composer - `composer.json`)

| Thành phần             | Phiên bản  | Vai trò                                       |
| ---------------------- | ---------- | --------------------------------------------- |
| PHP                    | `^8.3`     | Ngôn ngữ nền tảng (`declare(strict_types=1)`) |
| `laravel/framework`    | `^13.43`   | Core Laravel 13 Slim Skeleton                 |
| `dedoc/scramble`       | `^0.13.55` | Sinh OpenAPI 3.1 & Swagger UI tự động         |
| `laravel/pint`         | `^1.32.3`  | Code formatter chuẩn PSR-12 / Laravel         |
| `larastan/larastan`    | `^3.15`    | Static analysis (PHPStan level 6)             |
| `nunomaduro/collision` | `^8.9.6`   | CLI / Test error reporting                    |
| `phpunit/phpunit`      | `^13.4.8`  | Feature & Unit testing                        |

### Tooling (npm - `package.json`)

| Thành phần                        | Phiên bản       | Vai trò                                        |
| --------------------------------- | --------------- | ---------------------------------------------- |
| Node.js                           | `22` (`.nvmrc`) | Chạy tooling & script dev/start                |
| `husky`                           | `^9.1.7`        | Quản lý Git hooks (`pre-commit`, `commit-msg`) |
| `lint-staged`                     | `^17.6.3`       | Chạy Pint, PHPStan, Prettier trước khi commit  |
| `@commitlint/cli`                 | `^21.3.0`       | Kiểm tra Conventional Commits                  |
| `@commitlint/config-conventional` | `^21.3.0`       | Bộ quy tắc Conventional Commits                |
| `prettier`                        | `^3.10.1`       | Format JSON, JS, YAML, Markdown, Blade         |
| `@shufo/prettier-plugin-blade`    | `^1.16.3`       | Plugin Prettier cho Blade templates            |

---

## 2. Kiến trúc dự án

Dự án sử dụng **Laravel 13 Slim Skeleton** (không chứa `Kernel.php`, `RouteServiceProvider.php`, `Handler.php`) kết hợp mô hình **Feature-Based Hybrid**:

- `bootstrap/app.php`: Cấu hình routing (`apiPrefix`), global/API middleware (`RequestIdMiddleware`, `SecurityHeadersMiddleware`, `throttle:api`) và global exception handler trả về JSON thống nhất.
- `bootstrap/providers.php`: Đăng ký `AppServiceProvider`.
- `app/Support/`: Các thành phần dùng chung (`ApiResponse`, `AppException`, `EnvValidator`, `RequestIdMiddleware`, `SecurityHeadersMiddleware`).
- `app/Features/<Feature>/`: Tổ chức theo từng tính năng độc lập gồm `Actions/`, `Data/` (`final readonly` DTOs), `Http/Controllers/` (thin controllers), `Http/Requests/`, `Storage/`, và `routes.php`.

---

## 3. Cài đặt & Cấu hình môi trường

```bash
# 1. Cài đặt dependencies
composer install
npm install

# 2. Tạo file môi trường (nếu chưa có)
cp .env.example .env
php artisan key:generate
```

Các biến môi trường chính trong `.env`:

- `PORT=3000`: Cổng chạy server (mặc định `3000`, được `scripts/serve.mjs` đọc tự động).
- `API_PREFIX=/api`: Tiền tố cho toàn bộ API routes.
- `SWAGGER_PATH=/docs`: Đường dẫn giao diện OpenAPI (`/docs`) và JSON spec (`/docs-json`).
- `CORS_ORIGIN=*`: Danh sách origin cho phép (`*` hoặc phân tách bởi dấu phẩy).
- `CACHE_STORE=array` & `SESSION_DRIVER=array`: Chạy không cần database/Redis ngoài.

`App\Support\EnvValidator` kiểm tra fail-fast toàn bộ biến môi trường quan trọng ngay khi ứng dụng boot.

---

## 4. Chạy ứng dụng & Scripts

```bash
npm run dev         # Khởi chạy server dev (đọc PORT từ .env hoặc env, mặc định 3000)
npm run build       # Cài production deps & tối ưu cache Laravel
npm run start       # Khởi chạy server production theo PORT
npm run lint        # Kiểm tra style PHP với Laravel Pint (--test)
npm run type-check  # Phân tích tĩnh với PHPStan / Larastan (level 6)
npm run format      # Format toàn bộ PHP (Pint) và config/docs (Prettier)
composer test       # Chạy test suite với PHPUnit
```

---

## 5. API Endpoints & Tài liệu OpenAPI

Mọi response đều tuân theo định dạng JSON thống nhất:

```json
{
  "success": true,
  "data": {},
  "message": "OK",
  "timestamp": "2026-12-01T10:00:00+00:00"
}
```

### Endpoints mặc định

- `GET /api/health` — Kiểm tra trạng thái hệ thống (`status`, `uptime`, `environment`, `version`).
- `GET /api/examples` — Danh sách các bản ghi mẫu.
- `GET /api/examples/{id}` — Chi tiết bản ghi theo ID.
- `POST /api/examples` — Tạo mới bản ghi (`title`, `description`, `status`).
- `PATCH /api/examples/{id}` — Cập nhật một phần bản ghi.
- `DELETE /api/examples/{id}` — Xóa bản ghi.
- `GET /docs` — Giao diện Scramble OpenAPI 3.1 (tích hợp Bearer JWT security scheme).
- `GET /docs-json` — File đặc tả OpenAPI 3.1 dạng JSON.

---

## 6. Quy chuẩn mã nguồn & Git Workflow

- Mọi file `.php` bắt buộc mở đầu bằng `<?php\n\ndeclare(strict_types=1);`.
- Static analysis bắt buộc đạt **PHPStan Level 6** và code style chuẩn **Laravel Pint**.
- Git hooks qua **Husky v9**:
  - `pre-commit`: Chạy `lint-staged` (Pint, PHPStan, Prettier).
  - `commit-msg`: Kiểm tra thông điệp commit theo chuẩn **Conventional Commits** (`feat:`, `fix:`, `docs:`, `refactor:`, `chore:`, ...).
