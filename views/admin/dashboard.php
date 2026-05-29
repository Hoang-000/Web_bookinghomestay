<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trung Tâm Quản Trị Hệ Thống - Agoda Partner Analytics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; }
        .kpi-card { border: none; border-radius: 12px; transition: transform 0.2s; }
        .kpi-card:hover { transform: translateY(-5px); }
        .chart-container { background: #ffffff; border-radius: 12px; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
    </style>
</head>
<body>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-dark fw-bold">Dashboard Quản Trị Trung Tâm</h1>
            <p class="text-muted small mb-0">Hệ thống phân tích hiệu suất kinh doanh Homestay & Khách sạn thời gian thực</p>
        </div>
        <a href="/admin/export" class="btn btn-primary px-4 shadow-sm fw-bold">📊 Xuất Báo Cáo Kế Toán (.CSV)</a>
    </div>

    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card p-4 bg-white shadow-sm kpi-card border-start border-success border-4">
                <div class="text-uppercase text-muted small fw-bold">Tổng doanh thu thực nhận</div>
                <div class="fs-2 fw-bold text-success mt-1">
                    <?php echo number_format($metrics['total_revenue']); ?> <span class="fs-6 text-muted">VNĐ</span>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card p-4 bg-white shadow-sm kpi-card border-start border-primary border-4">
                <div class="text-uppercase text-muted small fw-bold">Đơn đặt phòng thành công</div>
                <div class="fs-2 fw-bold text-primary mt-1">
                    <?php echo $metrics['total_bookings']; ?> <span class="fs-6 text-muted">Lượt đặt</span>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card p-4 bg-white shadow-sm kpi-card border-start border-danger border-4">
                <div class="text-uppercase text-muted small fw-bold">Phòng đang bảo trì khẩn cấp</div>
                <div class="fs-2 fw-bold text-danger mt-1">
                    <?php echo $metrics['maintenance_rooms']; ?> <span class="fs-6 text-muted">Phòng lỗi</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="chart-container shadow-sm">
                <h6 class="text-dark fw-bold mb-3">💰 Doanh Thu Chi Tiết Theo Từng Cơ Sở</h6>
                <canvas id="homestayBarChart" height="150"></canvas>
            </div>
        </div>
        
        <div class="col-lg-6 mb-4">
            <div class="chart-container shadow-sm">
                <h6 class="text-dark fw-bold mb-3">📈 Xu Hướng Tăng Trưởng Dòng Tiền Chu Kỳ Năm</h6>
                <canvas id="monthlyLineChart" height="150"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
// Nhận mảng dữ liệu thô đã được Controller nạp trực tiếp từ Database của nhóm
const dbHomestayData = <?php echo json_encode($homestayRevenue); ?>;
const dbMonthlyData = <?php echo json_encode($monthlyTrend); ?>;

// 1. CẤU HÌNH VÀ VẼ BIỂU ĐỒ CỘT (DOANH THU CÁC CƠ SỞ HOMESTAY)
const barCtx = document.getElementById('homestayBarChart').getContext('2d');
new Chart(barCtx, {
    type: 'bar',
    data: {
        // Ánh xạ lấy đúng trường 'homestay_name' trong View SQL của bạn
        labels: dbHomestayData.map(item => item.homestay_name), 
        datasets: [{
            label: 'Doanh thu thực tế (VNĐ)',
            // Ánh xạ lấy đúng trường 'total_revenue' trong View SQL của bạn
            data: dbHomestayData.map(item => item.total_revenue), 
            backgroundColor: 'rgba(13, 110, 253, 0.8)',
            borderColor: 'rgb(13, 110, 253)',
            borderWidth: 1,
            borderRadius: 6 // Bo góc cột biểu đồ nhìn cực kỳ chuyên nghiệp và hiện đại
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});

// 2. CẤU HÌNH VÀ VẼ BIỂU ĐỒ ĐƯỜNG (XU HƯỚNG DOANH THU 12 THÁNG)
const lineCtx = document.getElementById('monthlyLineChart').getContext('2d');
new Chart(lineCtx, {
    type: 'line',
    data: {
        // Trích xuất tháng doanh thu từ View bổ sung nâng cao
        labels: dbMonthlyData.map(item => 'Tháng ' + item.revenue_month),
        datasets: [{
            label: 'Dòng tiền thu về (VNĐ)',
            data: dbMonthlyData.map(item => item.total_revenue),
            borderColor: 'rgb(25, 135, 84)',
            backgroundColor: 'rgba(25, 135, 84, 0.08)',
            fill: true, // Đổ dải màu mờ phía dưới đường Line
            tension: 0.3, // Bo tròn đường Line cong mềm mại chuẩn UI cao cấp của Agoda
            borderWidth: 2.5,
            pointBackgroundColor: 'rgb(25, 135, 84)'
        }]
    },
    options: {
        responsive: true,
        scales: { y: { beginAtZero: true } }
    }
});
</script>

</body>
</html>