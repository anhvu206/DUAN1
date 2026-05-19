<?php
if (!isset($chiTietGioHang)) {
    $chiTietGioHang = [];
}
?>
<!-- Start Header Area -->
<header class="header-area header-wide">
    <!-- main header start -->
    <div class="main-header d-none d-lg-block">


        <!-- header middle area start -->
        <div class="header-main-area sticky">
            <div class="container">
                <div class="row align-items-center position-relative">

                    <!-- start logo area -->
                    <div class="col-lg-2">
                        <div class="logo">
                            <a href="<?= BASE_URL ?>">
                                <img src="http://localhost/DUAN1/shopbanhang/assets/img/logo/logomoi.png"
                                    alt="Brand Logo">
                            </a>
                        </div>
                    </div>
                    <!-- start logo area -->

                    <!-- main menu area start -->
                    <div class="col-lg-6 position-static">
                        <div class="main-menu-area">
                            <div class="main-menu">
                                <!-- main menu navbar start -->
                                <nav class="desktop-menu">
                                    <ul>
                                        <li>
                                            <a href="<?= BASE_URL ?>">Trang chủ</a>
                                        </li>

                                        <li>
                                            <a href="<?= BASE_URL . '?act=san-pham' ?>">
                                                Sản phẩm <i class="fa fa-angle-down"></i>
                                            </a>
                                            <ul class="dropdown">
                                                <li>
                                                    <a href="<?= BASE_URL . '?act=san-pham' ?>">Tất cả sản phẩm</a>
                                                </li>
                                                <li>
                                                    <a
                                                        href="<?= BASE_URL . '?act=san-pham-theo-danh-muc&danh_muc_id=1' ?>">Quần</a>
                                                </li>
                                                <li>
                                                    <a
                                                        href="<?= BASE_URL . '?act=san-pham-theo-danh-muc&danh_muc_id=2' ?>">Áo</a>
                                                </li>
                                                <li>
                                                    <a
                                                        href="<?= BASE_URL . '?act=san-pham-theo-danh-muc&danh_muc_id=3' ?>">Phụ
                                                        kiện</a>
                                                </li>
                                            </ul>
                                        </li>

                                        <li>
                                            <a href="<?= BASE_URL . '?act=gioi-thieu' ?>">Giới thiệu</a>
                                        </li>

                                        <li>
                                            <a href="<?= BASE_URL . '?act=lien-he' ?>">Liên hệ</a>
                                        </li>
                                    </ul>
                                </nav>
                                <!-- main menu navbar end -->
                            </div>
                        </div>
                    </div>
                    <!-- main menu area end -->

                    <!-- mini cart area start -->
                    <div class="col-lg-4">
                        <div
                            class="header-right d-flex align-items-center justify-content-xl-between justify-content-lg-end">
                            <div class="header-search-container">
                                <button class="search-trigger d-xl-none d-lg-block"><i
                                        class="pe-7s-search"></i></button>
                                <form action="<?= BASE_URL ?>" method="GET" class="header-search-box d-lg-none d-xl-block">
                                    <input type="hidden" name="act" value="tim-kiem">
                                    <input
                                        type="text"
                                        name="keyword"
                                        value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '' ?>"
                                        placeholder="Nhập tên sản phẩm"
                                        class="header-search-field">
                                    <button type="submit" class="header-search-btn">
                                        <i class="pe-7s-search"></i>
                                    </button>
                                </form>
                            </div>
                            <div class="header-configure-area">
                                <ul class="nav justify-content-end align-items-center header-icon-list">

                                    <li class="user-hover icon-item">
                                        <a href="#" class="icon-link">
                                            <i class="pe-7s-user"></i>
                                        </a>

                                        <ul class="dropdown-list">

                                            <?php if (!isset($_SESSION['user_client'])): ?>

                                                <li>
                                                    <a href="<?= BASE_URL . '?act=login' ?>">Đăng nhập</a>
                                                </li>
                                                <li>
                                                    <a href="<?= BASE_URL . '?act=register' ?>">Đăng ký</a>
                                                </li>

                                            <?php else: ?>
                                                <li>
                                                    <a href="<?= BASE_URL . '?act=lich-su-mua-hang' ?>">Đơn hàng</a>
                                                </li>

                                                <li>
                                                    <a href="<?= BASE_URL . '?act=logout' ?>"
                                                        onclick="return confirm('Bạn có chắc chắn muốn đăng xuất không?')">
                                                        Đăng xuất
                                                    </a>
                                                </li>

                                            <?php endif; ?>

                                        </ul>
                                    </li>

                                    <?php
                                    $soLuongGioHang = 0;
                                    if (!empty($chiTietGioHang)) {
                                        foreach ($chiTietGioHang as $sanPham) {
                                            $soLuongGioHang += (int) $sanPham['so_luong'];
                                        }
                                    }
                                    ?>

                                    <li class="cart-item icon-item">
                                        <a href="#" class="minicart-btn icon-link">
                                            <i class="pe-7s-shopbag"></i>
                                            <span class="notification"><?= $soLuongGioHang ?></span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- mini cart area end -->

                </div>
            </div>
        </div>
        <!-- header middle area end -->
    </div>
    <!-- main header start -->

</header>
<!-- end Header Area -->