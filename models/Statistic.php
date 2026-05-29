<?php

class Statistic extends BaseModel {

    // 1. Lấy số liệu nhanh hiển thị lên các thẻ KPI trên cùng Dashboard
    public function getQuickMetrics() {
        // Tính tổng doanh thu từ cột `amount` của các bản ghi `success` trong bảng `payments`
        $stmt1 = $this->db->query("SELECT IFNULL(SUM(`amount`), 0) AS total FROM `payments` WHERE `status` = 'success'");
        $totalRevenue = $stmt1->fetch()['total'];

        // Đếm tổng số đơn đặt phòng không bị hủy trong hệ thống
        $stmt2 = $this->db->query("SELECT COUNT(*) AS total FROM `bookings` WHERE `status` <> 'cancelled'");
        $totalBookings = $stmt2->fetch()['total'];

        // Đếm số phòng đang bảo trì từ bảng `rooms` để nhắc nhở kỹ thuật viên
        $stmt3 = $this->db->query("SELECT COUNT(*) AS total FROM `rooms` WHERE `status` = 'maintenance'");
        $maintenanceRooms = $stmt3->fetch()['total'];

        return [
            'total_revenue'   => $totalRevenue,
            'total_bookings'  => $totalBookings,
            'maintenance_rooms' => $maintenanceRooms
        ];
    }

    // 2. Doanh thu theo cơ sở (Trích xuất chính xác từ VIEW `vw_homestay_revenue` trong file SQL của bạn)
    public function getRevenuePerHomestay() {
        // Tên trường trong VIEW gốc: homestay_name, total_bookings, total_revenue
        $sql = "SELECT `homestay_name`, `total_bookings`, `total_revenue` FROM `vw_homestay_revenue` ORDER BY `total_revenue` DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // 3. Lấy xu hướng dòng tiền 12 tháng từ VIEW phân tích nâng cao
    public function getMonthlyTrend() {
        $stmt = $this->db->prepare("SELECT `revenue_month`, `total_revenue` FROM `vw_monthly_revenue_analytics`");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Thống kê dòng tiền 12 tháng theo năm được truyền vào từ bộ lọc Dashboard
     */
    public function getMonthlyTrendByYear($year) {
        $sql = "SELECT 
                    m.month AS revenue_month,
                    IFNULL(SUM(p.amount), 0) AS total_revenue
                FROM (
                    SELECT 1 AS month UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 
                    UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 
                    UNION SELECT 9 UNION SELECT 10 UNION SELECT 11 UNION SELECT 12
                ) m
                LEFT JOIN `bookings` b ON MONTH(b.check_in) = m.month AND YEAR(b.check_in) = :year
                LEFT JOIN `payments` p ON b.id = p.booking_id AND p.status = 'success'
                GROUP BY m.month
                ORDER BY m.month ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['year' => $year]);
        return $stmt->fetchAll();
    }
}