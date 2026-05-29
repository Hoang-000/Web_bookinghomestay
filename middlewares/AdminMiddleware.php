<?php

class AdminMiddleware {
    /**
     * Hàm gác cổng: Chặn toàn bộ các truy cập trái phép vào phân hệ Admin
     */
    public static function handle() {
        // 1. Kích hoạt Session nếu hệ thống chưa tự động bật
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // 2. CHỨC NĂNG 1: Kiểm tra trạng thái đăng nhập
        // Nếu không tồn tại thông tin user trong Session (chưa đăng nhập)
        if (!isset($_SESSION['user'])) {
            // Lưu lại đường dẫn hiện tại để sau khi đăng nhập xong có thể quay lại ngay trang này (Tính năng chuẩn Agoda)
            $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
            
            // Đá người dùng về trang đăng nhập của hệ thống (Do Như Lê viết)
            header('Location: /WEB_BOOKINGHOMESTAY/login?error=unauthenticated');
            exit();
        }

        // 3. CHỨC NĂNG 2: Kiểm tra phân quyền dựa chính xác vào cấu trúc SQL của nhóm
        // Trường quyền 'role' trong bảng users chỉ nhận 2 giá trị: 'admin' và 'user'
        if ($_SESSION['user']['role'] !== 'admin') {
            
            // Nếu tài khoản chỉ là 'user' thường mà cố tình vào link admin, đá thẳng về trang chủ cho khách
            header('Location: /WEB_BOOKINGHOMESTAY/home?error=unauthorized_access');
            exit();
        }

        // Nếu vượt qua được tất cả các điều kiện trên, hệ thống cho phép tiếp tục chạy vào Controller của bạn
    }
}