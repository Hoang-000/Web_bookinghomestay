<?php

class DashboardController extends BaseModel {
    private $statisticModel;

    public function __construct() {
        parent::__construct();
        // Kiểm tra quyền Admin, nếu không phải Admin sẽ bị đẩy ra trang chủ
        AdminMiddleware::handle();
        
        // Khởi tạo Model thống kê dữ liệu
        $this->statisticModel = new Statistic();
    }

    /**
     * Chức năng 1: Hiển thị giao diện Dashboard trung tâm kèm bộ lọc năm
     */
    public function index() {
        // Mặc định lấy năm hiện tại (2026), nếu trên URL có tham số ?year=... thì lấy theo năm đó
        $selectedYear = isset($_GET['year']) ? intval($_GET['year']) : 2026;

        // 1. Lấy dữ liệu 3 thẻ KPI trên cùng (Doanh thu, Tổng đơn, Phòng lỗi)
        $metrics = $this->statisticModel->getQuickMetrics();
        
        // 2. Lấy dữ liệu biểu đồ cột (Doanh thu theo từng cơ sở Homestay)
        $homestayRevenue = $this->statisticModel->getRevenuePerHomestay();
        
        // 3. Lấy dữ liệu biểu đồ đường (Xu hướng tăng trưởng dòng tiền theo năm được chọn)
        $monthlyTrend = $this->statisticModel->getMonthlyTrendByYear($selectedYear);

        // 4. Lấy danh sách 5 đơn đặt phòng mới nhất cần xử lý khẩn cấp (Tính năng hiển thị nhanh)
        $recentBookings = $this->getRecentAlertBookings();

        // Nạp file giao diện view chính xác từ thư mục bạn mới tạo
        require_once 'WEB_BOOKINGHOMESTAY/views/admin/dashboard.php';
    }

    /**
     * Chức năng 2: API lấy danh sách chi tiết các phòng đang bảo trì
     * Trả về định dạng JSON để hiển thị lên Modal giao diện khi Admin click vào thẻ "Phòng lỗi"
     */
    public function getMaintenanceRoomsDetail() {
        $sql = "SELECT r.room_number, h.name as homestay_name, r.price_per_night 
                FROM rooms r
                JOIN homestays h ON r.homestay_id = h.id
                WHERE r.status = 'maintenance'
                ORDER BY h.name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $rooms = $stmt->fetchAll();

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($rooms);
        exit();
    }

    /**
     * Hàm phụ trợ nội bộ: Lấy danh sách các đơn hàng mới nhất đang chờ duyệt
     */
    private function getRecentAlertBookings() {
        $sql = "SELECT b.id, u.full_name, h.name as homestay_name, r.room_number, b.total_price, b.status 
                FROM bookings b
                JOIN users u ON b.user_id = u.id
                JOIN rooms r ON b.room_id = r.id
                JOIN homestays h ON r.homestay_id = h.id
                ORDER BY b.id DESC LIMIT 5";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}