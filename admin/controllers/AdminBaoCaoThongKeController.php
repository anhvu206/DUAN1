<?php
require_once './models/AdminDonHang.php';

class AdminBaoCaoThongKeController
{
    public function home()
    {
        $donHangModel = new AdminDonHang();

        // thống kê
        $thongKe = $donHangModel->getThongKeDashboard();
        $tongDon = $thongKe['tong_don'] ?? 0;
        $doanhThu = $thongKe['doanh_thu'] ?? 0;

        // dữ liệu chart
        $data7Ngay = $donHangModel->getDonHang7NgayGanNhat();

        $labels = [];
        $dataChart = [];

        foreach ($data7Ngay as $item) {
            $labels[] = $item['ngay'];
            $dataChart[] = $item['tong'];
        }

        // ✅ THÊM DÒNG NÀY (QUAN TRỌNG NHẤT)
        $topProducts = $donHangModel->getTopProducts();

        // conversion (tạm)
        $conversion = $tongDon > 0 ? ($tongDon / 100) * 100 : 0;

        // sales rate
        $salesRate = 0;
        if (count($dataChart) >= 2) {
            $cu = $dataChart[count($dataChart) - 2];
            $moi = $dataChart[count($dataChart) - 1];

            if ($cu > 0) {
                $salesRate = (($moi - $cu) / $cu) * 100;
            }
        }

        // registration
        $registrationRate = rand(-20, 20);

        require_once './views/home.php';
    }
}