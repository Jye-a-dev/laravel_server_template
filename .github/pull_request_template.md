## Mô tả thay đổi

<!-- Tóm tắt ngắn gọn mục đích của PR và vấn đề được giải quyết -->

## Loại thay đổi

- [ ] `feat`: Tính năng mới
- [ ] `fix`: Sửa lỗi
- [ ] `refactor`: Tái cấu trúc mã nguồn (không đổi hành vi)
- [ ] `docs`: Cập nhật tài liệu
- [ ] `chore`: Cập nhật cấu hình / dependencies / CI

## Checklist kiểm tra

- [ ] Tuân thủ Laravel Slim Skeleton (`bootstrap/app.php`, không thêm `Kernel.php`/`RouteServiceProvider.php`)
- [ ] Mọi file PHP đều có `declare(strict_types=1);` và dùng `final readonly` cho DTOs
- [ ] Đã chạy Laravel Pint (`npm run lint`) không lỗi
- [ ] Đã chạy Larastan / PHPStan level 6 (`npm run type-check`) không lỗi
- [ ] Đã chạy Prettier (`npx prettier --check .`) và PHPUnit (`composer test`)
- [ ] Đã cập nhật `.env.example` và `EnvValidator` nếu thêm biến môi trường mới
