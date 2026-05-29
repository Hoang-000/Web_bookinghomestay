<?php

class AdminController extends BaseModel {

    public function __construct() {
        parent::__construct();
        // Bảo mật trang quản trị
        AdminMiddleware::handle();
    }

    // ==========================================
    // 1. QUẢN LÝ TÀI KHOẢN (BẢNG `users`)
    // ==========================================

    // Hiển thị danh sách thành viên
    public function listUsers() {
        $stmt = $this->db->query("SELECT `id`, `username`, `full_name`, `email`, `role`, `created_at` FROM `users` ORDER BY `id` DESC");
        $users = $stmt->fetchAll();
        require_once 'WEB_BOOKINGHOMESTAY/views/admin/users/list.php';
    }

    // Xóa một tài khoản người dùng
    public function deleteUser($id) {
        // Không cho phép Admin tự xóa chính mình
        if ($id == 1) {
            header('Location: /WEB_BOOKINGHOMESTAY/admin/users?error=cannot_delete_root_admin');
            exit();
        }
        $stmt = $this->db->prepare("DELETE FROM `users` WHERE `id` = :id");
        $stmt->execute(['id' => $id]);
        header('Location: /WEB_BOOKINGHOMESTAY/admin/users?success=user_deleted');
        exit();
    }


    // ==========================================
    // 2. QUẢN LÝ DANH SÁCH (BẢNG `homestays`)
    // ==========================================

    // Xử lý thêm mới một cơ sở Homestay (Liên kết với dịch vụ Upload ảnh của bạn)
    public function createHomestay() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $address = $_POST['address'];
            $description = $_POST['description'];
            
            // Xử lý nhận đường dẫn ảnh tương đối để lưu DB
            $image_url = 'uploads/default.png'; 
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $image_url = UploadService::upload($_FILES['image']);
            }

            $sql = "INSERT INTO `homestays` (`name`, `address`, `description`, `image_url`) 
                    VALUES (:name, :address, :description, :image_url)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'name' => $name,
                'address' => $address,
                'description' => $description,
                'image_url' => $image_url
            ]);

            header('Location: /WEB_BOOKINGHOMESTAY/admin/homestays?success=created');
            exit();
        }
        require_once 'WEB_BOOKINGHOMESTAY/views/admin/homestays/create.php';
    }

    // Cập nhật thông tin Homestay
    public function updateHomestay($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $address = $_POST['address'];
            $description = $_POST['description'];

            // Nếu admin upload ảnh mới thì cập nhật, không thì giữ nguyên ảnh cũ
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $image_url = UploadService::upload($_FILES['image']);
                $sql = "UPDATE `homestays` SET `name` = :name, `address` = :address, `description` = :description, `image_url` = :image_url WHERE `id` = :id";
                $params = ['name' => $name, 'address' => $address, 'description' => $description, 'image_url' => $image_url, 'id' => $id];
            } else {
                $sql = "UPDATE `homestays` SET `name` = :name, `address` = :address, `description` = :description WHERE `id` = :id";
                $params = ['name' => $name, 'address' => $address, 'description' => $description, 'id' => $id];
            }

            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            header('Location: /WEB_BOOKINGHOMESTAY/admin/homestays?success=updated');
            exit();
        }
        
        // Lấy dữ liệu cũ đổ vào các ô Input sửa
        $stmt = $this->db->prepare("SELECT * FROM `homestays` WHERE `id` = :id");
        $stmt->execute(['id' => $id]);
        $homestay = $stmt->fetch();
        require_once 'WEB_BOOKINGHOMESTAY/views/admin/homestays/edit.php';
    }


    // ==========================================
    // 3. QUẢN LÝ ĐƠN ĐẶT PHÒNG (BẢNG `bookings`)
    // ==========================================

    // Tính năng duyệt đơn đặt phòng bằng tay (Dành cho phương thức trả tiền mặt hoặc thanh toán trực tiếp)
    public function approveBooking($booking_id) {
        // Chuyển trạng thái đơn phòng sang 'confirmed'
        $stmt = $this->db->prepare("UPDATE `bookings` SET `status` = 'confirmed' WHERE `id` = :id");
        $stmt->execute(['id' => $booking_id]);

        // Đồng thời cập nhật hóa đơn liên quan sang 'success' để ghi nhận dòng tiền vào đồ thị
        $stmtPayment = $this->db->prepare("UPDATE `payments` SET `status` = 'success', `paid_at` = CURRENT_TIMESTAMP() WHERE `booking_id` = :booking_id");
        $stmtPayment->execute(['booking_id' => $booking_id]);

        header('Location: /WEB_BOOKINGHOMESTAY/admin/bookings?success=approved');
        exit();
    }

    // Tính năng hủy đơn đặt phòng
    public function cancelBooking($booking_id) {
        $stmt = $this->db->prepare("UPDATE `bookings` SET `status` = 'cancelled' WHERE `id` = :id");
        $stmt->execute(['id' => $booking_id]);
        
        header('Location: /WEB_BOOKINGHOMESTAY/admin/bookings?success=cancelled');
        exit();
    }
}