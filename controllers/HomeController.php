<?php

class HomeController
{
    public $modelSanPham;
    public $modelTaiKhoan;
    public $modelGioHang;
    public $modelDonHang;

    public function __construct()
    {
        $this->modelSanPham = new SanPham();
        $this->modelTaiKhoan = new TaiKhoan();
        $this->modelGioHang = new GioHang();
        $this->modelDonHang = new DonHang();
    }
    public function trangchu()
    {
        echo "Đâ là trang chủ của tôi";
    }
    public function danhSachSanPham()
    {
        $listProduct = $this->modelSanPham->getAllProduct();

        $chiTietGioHang = $this->getChiTietGioHang();

        require_once './views/listProduct.php';
    }
    public function home()
    {
        $listSanPham = $this->modelSanPham->getSanPhamMoi(8);
        $sanPhamBanChay = $this->modelSanPham->getSanPhamBanChay(8);
        $sanPhamGiamGia = $this->modelSanPham->getSanPhamGiamGia(8);

        $chiTietGioHang = $this->getChiTietGioHang();

        require_once './views/home.php';
    }

    public function chiTietSanPham()
    {
        $id = $_GET['id_san_pham'];
        $chiTietSanPham = $this->modelSanPham->getDetailSanPham($id);

        $chiTietGioHang = $this->getChiTietGioHang();
        $listAnhSanPham = $this->modelSanPham->getListAnhSanPham($id);
        // var_dump($listAnhSanPham);
        // die;

        $listBinhLuan = $this->modelSanPham->getBinhLuanFromSanPham($id);
        // var_dump($listBinhLuan);
        // die;
        $listSanPhamCungDanhMuc = $this->modelSanPham->getListSanPhamDanhMuc($chiTietSanPham['danh_muc_id']);
        if ($chiTietSanPham) {
            require_once './views/detailSanPham.php';
        } else {
            header("Location: " . BASE_URL);
            exit();
        }
    }

    public function formLogin()
    {
        require_once './views/auth/formLogin.php';

        deleteSessionError();
        exit();
    }

    public function postLogin()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            // lấy email và pass gửi lên từ form 
            $email = $_POST['email'];
            $password = $_POST['password'];

            // var_dump($email, $password);
            // die;
            // Xử lý kiểm tra thông tin đăng nhập
            $user = $this->modelTaiKhoan->checkLogin($email, $password);

            if (is_array($user)) {
                $_SESSION['user_client'] = $user; // lưu full user

                header("Location: " . BASE_URL);
                exit();
            } else {
                $_SESSION['error'] = is_array($user) ? implode(', ', $user) : $user;
                $_SESSION['flash'] = true;

                header("Location: " . BASE_URL . '?act=login');
                exit();
            }
        }
    }

    public function formRegister()
    {
        require_once './views/auth/register.php';
    }
    public function postRegister()
    {
        // var_dump($_POST);
        // die;
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $ten = $_POST['ten_khach_hang'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $confirm = $_POST['confirm_password'];

            $error = [];

            // validate
            if (empty($ten)) {
                $error[] = "Không được để trống tên";
            }

            if ($password !== $confirm) {
                $error[] = "Mật khẩu không khớp";
            }

            if (!empty($error)) {
                $_SESSION['error'] = $error;
                header("Location: " . BASE_URL . '?act=register');
                exit();
            }

            // gọi model
            $result = $this->modelTaiKhoan->register($ten, $email, $password);

            if ($result) {
                header("Location: " . BASE_URL . '?act=login');
                exit();
            } else {
                $_SESSION['error'] = "Đăng ký thất bại";
                header("Location: " . BASE_URL . '?act=register');
                exit();
            }
        }
    }
    public function logout()
    {
        session_unset();   // xóa toàn bộ session
        session_destroy(); // hủy session

        header("Location: " . BASE_URL); // về trang chủ
        exit();
    }

    public function addGioHang()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL);
            exit();
        }

        if (!isset($_SESSION['user_client']) || !is_array($_SESSION['user_client'])) {
            header("Location: " . BASE_URL . '?act=login');
            exit();
        }

        $user = $_SESSION['user_client'];
        $tai_khoan_id = (int)$user['id'];
        $san_pham_id = isset($_POST['san_pham_id']) ? (int)$_POST['san_pham_id'] : 0;
        $so_luong = isset($_POST['so_luong']) ? (int)$_POST['so_luong'] : 1;

        // Đảm bảo số lượng tối thiểu là 1
        if ($so_luong <= 0) $so_luong = 1;

        if ($san_pham_id <= 0) {
            header("Location: " . BASE_URL);
            exit();
        }

        $gioHang = $this->modelGioHang->getGioHangFromUser($tai_khoan_id);

        if (!$gioHang) {
            $gio_hang_id = $this->modelGioHang->addGioHang($tai_khoan_id);
        } else {
            $gio_hang_id = $gioHang['id'];
        }

        $this->modelGioHang->themHoacCongDonSanPham($gio_hang_id, $san_pham_id, $so_luong);

        header("Location: " . BASE_URL . '?act=gio-hang');
        exit();
    }


    public function gioHang()
    {
        if (!isset($_SESSION['user_client'])) {
            header("Location: " . BASE_URL . '?act=login');
            exit();
        }

        $user = $_SESSION['user_client'];
        $tai_khoan_id = $user['id'];

        $gioHang = $this->modelGioHang->getGioHangFromUser($tai_khoan_id);

        if (!$gioHang) {
            $gio_hang_id = $this->modelGioHang->addGioHang($tai_khoan_id);
        } else {
            $gio_hang_id = $gioHang['id'];
        }

        $chiTietGioHang = $this->modelGioHang->getDetailGioHang($gio_hang_id);

        require_once './views/gioHang.php';
    }

    public function thanhToan()
    {
        if (isset($_SESSION['user_client'])) {

            $user = $_SESSION['user_client'];
            $tai_khoan_id = $user['id'];
            $tai_khoan_id = $user['id'];
            // Lấy dữ liệu giỏ hàng của người dùng

            $gioHang = $this->modelGioHang->getGioHangFromUser($user['id']);

            if (!$gioHang) {
                $gioHangId = $this->modelGioHang->addGioHang($user['id']);
                $gioHang = ['id' => $gioHangId];
                $chiTietGioHang = $this->modelGioHang->getDetailGioHang($gioHang['id']);
            } else {
                $chiTietGioHang = $this->modelGioHang->getDetailGioHang($gioHang['id']);
            }
            // var_dump($chiTietGioHang);
            // die;

            require_once './views/thanhToan.php';
        } else {
            var_dump('Chưa đăng nhập');
            die;
        }
    }

    public function postThanhToan()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $ten_nguoi_nhan = $_POST['ten_nguoi_nhan'];
            $email_nguoi_nhan = $_POST['email_nguoi_nhan'];
            $sdt_nguoi_nhan = $_POST['sdt_nguoi_nhan'];
            $dia_chi_nguoi_nhan = $_POST['dia_chi_nguoi_nhan'];
            $ghi_chu = $_POST['ghi_chu'];
            $tong_tien = $_POST['tong_tien'];
            $phuong_thuc_thanh_toan_id = $_POST['phuong_thuc_thanh_toan_id'];

            $ngay_dat = date('Y-m-d');
            $trang_thai_id = 1;

            $user = $_SESSION['user_client'];
            $tai_khoan_id = $user['id'];

            $ma_don_hang = 'DH-' . time();

            $donHangId = $this->modelDonHang->addDonHang(
                $tai_khoan_id,
                $ten_nguoi_nhan,
                $email_nguoi_nhan,
                $sdt_nguoi_nhan,
                $dia_chi_nguoi_nhan,
                $ghi_chu,
                $tong_tien,
                $phuong_thuc_thanh_toan_id,
                $ngay_dat,
                $ma_don_hang,
                $trang_thai_id
            );

            $gioHang = $this->modelGioHang->getGioHangFromUser($tai_khoan_id);

            if ($donHangId && $gioHang) {

                $chiTietGioHang = $this->modelGioHang->getDetailGioHang($gioHang['id']);

                if (empty($chiTietGioHang)) {
                    die('Giỏ hàng rỗng');
                }

                foreach ($chiTietGioHang as $item) {
                    $donGia = $item['gia_khuyen_mai'] ?? $item['gia_san_pham'];

                    $this->modelDonHang->addChiTietDonHang(
                        $donHangId,
                        $item['san_pham_id'],
                        $donGia,
                        $item['so_luong'],
                        $donGia * $item['so_luong']
                    );
                }

                $this->modelGioHang->clearDetailGioHang($gioHang['id']);
                $this->modelGioHang->clearGioHang($tai_khoan_id);

                if ($phuong_thuc_thanh_toan_id == 2) {
                    header("Location: " . BASE_URL . '?act=thanh-toan-thanh-cong&method=momo');
                    exit();
                }

                if ($phuong_thuc_thanh_toan_id == 3) {
                    header("Location: " . BASE_URL . '?act=thanh-toan-thanh-cong&method=vnpay');
                    exit();
                }

                header("Location: " . BASE_URL . '?act=lich-su-mua-hang');
                exit();
            } else {
                die('Đặt hàng thất bại');
            }
        }
    }

    public function lichSuMuaHang()
    {
        if (isset($_SESSION['user_client'])) {
            $user = $_SESSION['user_client'];
            $tai_khoan_id = $user['id'];
            $tai_khoan_id = $user['id'];
            $tai_khoan_id = $user['id'];

            $arrTrangThaiDonHang = $this->modelDonHang->getTrangThaiDonHang();
            $trangThaiDonHang = array_column($arrTrangThaiDonHang, 'ten_trang_thai', 'id');

            $arrPhuongThucThanhToan = $this->modelDonHang->getPhuongThucThanhToan();
            $phuongThucThanhToan = array_column($arrPhuongThucThanhToan, 'ten_phuong_thuc', 'id');

            $donHangs = $this->modelDonHang->getDonHangFromUser($tai_khoan_id);
            require_once './views/lichSuMuaHang.php';
        } else {
            var_dump('Chưa đăng nhập');
            die;
        }
    }

    public function chiTietMuaHang()
    {
        if (isset($_SESSION['user_client'])) {
            $user = $_SESSION['user_client'];
            $tai_khoan_id = $user['id'];
            $tai_khoan_id = $user['id'];
            $tai_khoan_id = $user['id'];

            $donHangId = $_GET['id'];

            $arrTrangThaiDonHang = $this->modelDonHang->getTrangThaiDonHang();
            $trangThaiDonHang = array_column($arrTrangThaiDonHang, 'ten_trang_thai', 'id');

            $arrPhuongThucThanhToan = $this->modelDonHang->getPhuongThucThanhToan();
            $phuongThucThanhToan = array_column($arrPhuongThucThanhToan, 'ten_phuong_thuc', 'id');

            $donHang = $this->modelDonHang->getDonHangById($donHangId);

            $chiTietDonHang = $this->modelDonHang->getChiTietDonHangByDonHangId($donHangId);

            if ($donHang['tai_khoan_id'] != $tai_khoan_id) {
                echo "Bạn không có quyền xem đơn hàng này";
                exit();
            }
            require_once './views/chiTietMuaHang.php';
        } else {
            var_dump('Chưa đăng nhập');
            die;
        }
    }

    public function huyDonHang()
    {
        if (isset($_SESSION['user_client'])) {
            $user = $_SESSION['user_client'];
            $tai_khoan_id = $user['id'];
            $tai_khoan_id = $user['id'];
            $tai_khoan_id = $user['id'];

            $donHangId = $_GET['id'];

            $donHang = $this->modelDonHang->getDonHangById($donHangId);

            if ($donHang['tai_khoan_id'] != $tai_khoan_id) {
                echo "Bạn không có quyền hủy đơn hàng này";
                exit();
            }

            if ($donHang['trang_thai_id'] != 1) {
                echo "Chỉ đơn hàng ở trạng thái 'Chưa xác nhận' mới có thể hủy";
                exit();
            }

            $this->modelDonHang->updateTrangThaiDonHang($donHangId, 11);
            header("Location: " . BASE_URL . '?act=lich-su-mua-hang');
            exit();
        } else {
            var_dump('Chưa đăng nhập');
            die;
        }
    }

    public function capNhatGioHang()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_client'])) {
            $gio_hang_id = $_POST['gio_hang_id'];
            $san_pham_id = $_POST['san_pham_id'];
            $hanh_dong = $_POST['hanh_dong'];

            $chiTietGioHang = $this->modelGioHang->getDetailGioHang($gio_hang_id);

            $so_luong_hien_tai = 1;
            foreach ($chiTietGioHang as $item) {
                if ($item['san_pham_id'] == $san_pham_id) {
                    $so_luong_hien_tai = $item['so_luong'];
                    break;
                }
            }

            if ($hanh_dong == 'tang') {
                $so_luong_moi = $so_luong_hien_tai + 1;
                $this->modelGioHang->updateSoLuong($gio_hang_id, $san_pham_id, $so_luong_moi);
            } elseif ($hanh_dong == 'giam') {
                if ($so_luong_hien_tai > 1) {
                    $so_luong_moi = $so_luong_hien_tai - 1;
                    $this->modelGioHang->updateSoLuong($gio_hang_id, $san_pham_id, $so_luong_moi);
                }
            }

            header("Location: " . BASE_URL . '?act=gio-hang');
            exit();
        } else {
            header("Location: " . BASE_URL . '?act=login');
            exit();
        }
    }

    public function xoaGioHang()
    {
        if (isset($_SESSION['user_client']) && isset($_GET['gio_hang_id']) && isset($_GET['san_pham_id'])) {
            $gio_hang_id = $_GET['gio_hang_id'];
            $san_pham_id = $_GET['san_pham_id'];

            $this->modelGioHang->deleteSanPhamKhoiGioHang($gio_hang_id, $san_pham_id);

            header("Location: " . BASE_URL . '?act=gio-hang');
            exit();
        } else {
            header("Location: " . BASE_URL . '?act=login');
            exit();
        }
    }

    public function getChiTietGioHang()
    {
        $chiTietGioHang = [];

        if (isset($_SESSION['user_client']) && is_array($_SESSION['user_client'])) {

            $user = $_SESSION['user_client'];
            $tai_khoan_id = $user['id'];

            $gioHang = $this->modelGioHang->getGioHangFromUser($tai_khoan_id);

            if ($gioHang) {
                $chiTietGioHang = $this->modelGioHang->getDetailGioHang($gioHang['id']);
            }
        }

        return $chiTietGioHang;
    }

    public function sanPham()
    {
        $limit = 12; // mỗi trang 12 sản phẩm
        $page = $_GET['page'] ?? 1;
        $page = max(1, (int)$page);

        $offset = ($page - 1) * $limit;

        $listSanPham = $this->modelSanPham->getAllSanPhamPhanTrang($limit, $offset);
        $totalSanPham = $this->modelSanPham->countSanPham();

        $totalPage = ceil($totalSanPham / $limit);

        require_once './views/sanpham/sanPham.php';
    }

    public function sanPhamTheoDanhMuc()
    {
        // lấy id danh mục từ URL
        $danh_muc_id = $_GET['danh_muc_id'];

        // gọi model
        $listSanPham = $this->modelSanPham->getListSanPhamDanhMuc($danh_muc_id);

        // giỏ hàng (nếu cần)
        $chiTietGioHang = $this->getChiTietGioHang();

        // gọi view
        require_once './views/sanpham/sanPham.php';
    }

    public function gioiThieu()
    {
        $chiTietGioHang = $this->getChiTietGioHang();
        require_once './views/gioiThieu.php';
    }

    public function lienHe()
    {
        $chiTietGioHang = $this->getChiTietGioHang();
        require_once './views/lienHe.php';
    }

    public function thanhToanThanhCong()
    {
        $chiTietGioHang = $this->getChiTietGioHang();
        require_once './views/thanhToanThanhCong.php';
    }

    public function postBinhLuan()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!isset($_SESSION['user_client']) || !is_array($_SESSION['user_client'])) {
                header("Location: " . BASE_URL . '?act=login');
                exit();
            }

            $user = $_SESSION['user_client'];
            $tai_khoan_id = $user['id'];

            $san_pham_id = $_POST['san_pham_id'] ?? 0;
            $noi_dung = trim($_POST['noi_dung'] ?? '');

            if (empty($san_pham_id) || empty($noi_dung)) {
                header("Location: " . BASE_URL . '?act=chi-tiet-san-pham&id_san_pham=' . $san_pham_id);
                exit();
            }

            $this->modelSanPham->addBinhLuan($san_pham_id, $tai_khoan_id, $noi_dung);

            header("Location: " . BASE_URL . '?act=chi-tiet-san-pham&id_san_pham=' . $san_pham_id);
            exit();
        }
    }

    public function timKiemSanPham()
    {
        $keyword = $_GET['keyword'] ?? '';
        $keyword = trim($keyword);

        if ($keyword === '') {
            $listSanPham = [];
        } else {
            $listSanPham = $this->modelSanPham->timKiemSanPham($keyword);
        }

        $chiTietGioHang = $this->getChiTietGioHang();

        require_once './views/sanpham/sanPham.php';
    }
}