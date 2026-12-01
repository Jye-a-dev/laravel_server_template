# Quy ước phát triển dự án (AGENTS.md)

## 1. Kiến trúc Laravel 12+/13+ Slim Skeleton

- Cấu hình routing, middleware và exception handling tập trung tại `bootstrap/app.php` (`Application::configure(...)`).
- Đăng ký service providers trong `bootstrap/providers.php` và logic khởi tạo tại `app/Providers/AppServiceProvider.php`.
- **CẤM** tạo hoặc sử dụng các file kiến trúc cũ: `app/Http/Kernel.php`, `app/Providers/RouteServiceProvider.php`, `app/Console/Kernel.php`, `app/Exceptions/Handler.php`.

## 2. Tổ chức mã nguồn (Feature-Based Hybrid)

- Code dùng chung đặt trong `app/Support/` (`ApiResponse`, `AppException`, `EnvValidator`, middlewares).
- Mỗi nghiệp vụ mới đặt trong `app/Features/<FeatureName>/` gồm:
  - `Http/Controllers/`: Thin controller, chỉ nhận `FormRequest`, gọi `Action` và trả về `ApiResponse`.
  - `Http/Requests/`: `FormRequest` kiểm tra dữ liệu đầu vào và chuyển đổi sang DTO (`toDto()`).
  - `Actions/`: Chứa business logic đơn nhiệm (`execute(...)`).
  - `Data/`: Sử dụng `final readonly class` cho toàn bộ DTOs.
  - `routes.php`: Khai báo route riêng của feature và mount vào `routes/api.php`.

## 3. Quy chuẩn PHP & API

- Mọi file `.php` **BẮT BUỘC** bắt đầu với `<?php\n\ndeclare(strict_types=1);`.
- Khai báo đầy đủ kiểu tham số, kiểu trả về và PHPDoc chuẩn để **PHPStan/Larastan (level 6)** và **Scramble OpenAPI 3.1** phân tích chính xác.
- Mọi response API phải trả về qua `App\Support\ApiResponse` với cấu trúc `{ success, data, message, timestamp }`.
- Lỗi nghiệp vụ ném `App\Support\AppException`; không tự xử lý try/catch lặp lại trong controller.
- Biến môi trường mới phải được khai báo trong `.env.example` và kiểm tra fail-fast tại `App\Support\EnvValidator`.

## 4. Chất lượng code & Git Workflow

- Trước khi hoàn tất thay đổi PHP, chạy `./vendor/bin/pint --test` và `./vendor/bin/phpstan analyse`.
- Định dạng file JS/JSON/Markdown/Blade bằng `npx prettier --check .`.
- Tuân thủ **Conventional Commits** (`feat:`, `fix:`, `docs:`, `refactor:`, `test:`, `chore:`) theo cấu hình `commitlint.config.js` và `.husky/`.
