<?php

// 1. Kích hoạt Session toàn hệ thống để Middleware kiểm tra đăng nhập
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Nạp tự động các file Core, Model và Middleware cốt lõi
// Giúp hệ thống hiểu được BaseModel, Statistic và AdminMiddleware là gì
require_once 'models/BaseModel.php';
require_once 'models/Statistic.php';
require_once 'middlewares/AdminMiddleware.php';
require_once 'controllers/DashboardController.php';
require_once 'controllers/AdminController.php';

// 3. ĐOẠN CODE GIẢ LẬP: Tự động cấp quyền Admin cho Quang để test nhanh trên Localhoat
// (Nhu làm xong login thì xóa đoạn này đi nhé)
if (!isset($_SESSION['user'])) {
    $_SESSION['user'] = [
        'id' => 1,
        'username' => 'Quang',
        'role' => 'admin'
    ];
}

// 4. BỘ ĐIỀU PHỐI URL ĐƠN GIẢN (Thay thế tạm thời cho Route nếu Router của nhóm chưa chạy)
// Lấy tham số url từ file .htaccess truyền về
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';

// Phân tích và kích hoạt đúng Controller dựa theo URL bạn gõ trên trình duyệt
if ($url === 'admin/dashboard') {
    $controller = new DashboardController();
    $controller->index();
} 
elseif ($url === 'admin/dashboard/maintenance-detail') {
    $controller = new DashboardController();
    $controller->getMaintenanceRoomsDetail();
}
elseif ($url === 'admin/users') {
    $controller = new AdminController();
    $controller->listUsers();
}
elseif (preg_match('/^admin\/users\/delete\/([0-9]+)$/', $url, $matches)) {
    $controller = new AdminController();
    $controller->deleteUser($matches[1]);
}
else {
    // Nếu gõ các link khác hoặc link trống, tự động chuyển hướng về trang Dashboard của bạn để test
    $controller = new DashboardController();
    $controller->index();
}