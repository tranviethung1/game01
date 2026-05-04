Game Donation Platform - Laravel + PayPal Sandbox
Tổng quan
Xây dựng website Laravel chạy trên Docker Sail, cho phép người dùng donate cho game thông qua PayPal sandbox. Khi người dùng donate với uid, hệ thống sẽ lưu lịch sử giao dịch và hiển thị profile người donate.

Luồng hoạt động
Người dùng click Donate → Redirect PayPal Sandbox → PayPal callback IPN/Webhook
→ Lưu vào DB → Hiển thị transaction history + profile
IMPORTANT

PayPal Integration Strategy: paypal.me/hungtranviet/uid=1234444 không phải URL hợp lệ của PayPal. Cần dùng PayPal Checkout SDK hoặc PayPal REST API trên Sandbox để tích hợp đúng cách. UID sẽ được truyền qua custom field của PayPal, không phải trong URL paypal.me.

NOTE

Sandbox vs Production:

Sandbox: Dùng tài khoản test của developer.paypal.com
Production: Dùng tài khoản paypal.me/hungtranviet
Chỉ cần thay đổi credentials và mode trong .env
Câu hỏi mở
IMPORTANT

1. Tên game: Website này cho game nào? (Tên game, mô tả, ảnh bìa)

IMPORTANT

2. Thông tin người dùng: UID 1234444 đến từ đâu? Game có hệ thống user riêng không? Hay chỉ là số ID tùy ý người dùng nhập?

NOTE

3. Số tiền donate: Người dùng tự nhập số tiền hay có các mức cố định (ví dụ $5, $10, $20)?

NOTE

4. Profile hiển thị: Profile người donate gồm những thông tin gì? (Tên, avatar, UID, lịch sử donate...)

Kiến trúc hệ thống
Stack
Framework: Laravel 11
Database: MySQL 8.0 (qua Sail)
Cache/Queue: Redis (qua Sail)
Frontend: Blade + Vite + TailwindCSS (hoặc vanilla CSS)
Container: Laravel Sail (Docker)
Payment: PayPal Checkout JS SDK + PayPal REST API (Sandbox)
Cấu trúc dự án
game01/
├── docker-compose.yml (Sail)
├── .env
├── app/
│   ├── Http/Controllers/
│   │   ├── DonationController.php
│   │   ├── ProfileController.php
│   │   └── PayPalWebhookController.php
│   ├── Models/
│   │   ├── User.php
│   │   └── Donation.php
│   └── Services/
│       └── PayPalService.php
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── home.blade.php          # Trang chính, form donate
│   ├── profile.blade.php       # Profile người donate
│   └── transactions.blade.php  # Lịch sử giao dịch
└── database/migrations/
    ├── create_users_table.php
    └── create_donations_table.php
Đề xuất thay đổi
Database Schema
[NEW] Migration: donations table
id - primary key
uid - UID của game user (string, indexed)
paypal_transaction_id - ID giao dịch PayPal
paypal_payer_email - Email người donate
paypal_payer_name - Tên người donate
amount - Số tiền donate
currency - Đơn vị tiền (USD)
status - Trạng thái: pending, completed, failed, refunded
message - Lời nhắn kèm theo (optional)
created_at, updated_at
[NEW] Migration: users (game profiles)
id - primary key
uid - Game UID (unique)
username - Tên hiển thị
avatar_url - Ảnh đại diện
total_donated - Tổng tiền đã donate
created_at, updated_at
Backend
[NEW] PayPalService.php
Tạo PayPal order với custom_id = uid
Capture payment sau khi user approve
Xử lý webhook từ PayPal
[NEW] DonationController.php
index() - Trang chính với form donate
create() - Tạo PayPal order, trả về order_id
capture() - Capture payment, lưu vào DB
history() - Danh sách giao dịch
[NEW] ProfileController.php
show($uid) - Hiển thị profile và lịch sử donate của UID
Frontend
[NEW] home.blade.php
Form nhập UID + số tiền
PayPal Smart Payment Buttons
Top donors leaderboard
[NEW] profile.blade.php
Avatar, username, UID
Tổng tiền đã donate
Lịch sử donate cá nhân
[NEW] transactions.blade.php
Bảng tất cả giao dịch
Lọc theo UID, trạng thái, ngày
Docker / Sail
[MODIFY] docker-compose.yml
Laravel App (PHP 8.2)
MySQL 8.0
Redis
Mailpit (optional)
PayPal Sandbox Setup
Cần làm thủ công
Truy cập developer.paypal.com
Tạo Sandbox App → lấy Client ID & Client Secret
Tạo 2 tài khoản sandbox test:
Buyer account (để test mua)
Business account (để nhận tiền)
Cấu hình Webhook URL: https://yourdomain/paypal/webhook
Biến môi trường .env
env
PAYPAL_MODE=sandbox
PAYPAL_SANDBOX_CLIENT_ID=your_sandbox_client_id
PAYPAL_SANDBOX_CLIENT_SECRET=your_sandbox_secret
PAYPAL_LIVE_CLIENT_ID=paypal.me/hungtranviet (live)
PAYPAL_LIVE_CLIENT_SECRET=your_live_secret
PAYPAL_WEBHOOK_ID=your_webhook_id
Kế hoạch xác minh
Automated
php artisan test - Unit tests cho DonationService
php artisan migrate --env=testing
Manual
Chạy ./vendor/bin/sail up -d
Truy cập http://localhost
Nhập UID 1234444 và số tiền test
Hoàn thành thanh toán với tài khoản PayPal sandbox buyer
Kiểm tra DB có bản ghi donation mới
Kiểm tra profile http://localhost/profile/1234444 hiển thị đúng
Kiểm tra lịch sử giao dịch