<!doctype html>
<html class="no-js" lang="zxx">

<?php require_once 'views/layout/header.php'; ?>


<body>
    <!-- main menu area start -->
    <?php require_once 'views/layout/menu.php'; ?>
    <!-- main menu area end -->

    <!-- mini cart area start -->
    <?php require_once 'views/layout/miniCart.php'; ?>
    <!-- mini cart area end -->

    <!-- end Header Area -->
    <main>
        <!-- breadcrumb area start -->
        <div class="breadcrumb-area">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="breadcrumb-wrap">
                            <nav aria-label="breadcrumb">
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.html"><i class="fa fa-home"></i></a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Sản Phẩm</li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- breadcrumb area end -->

        <!-- page main wrapper start -->
        <div class="shop-main-wrapper section-padding">
            <div class="container">
                <div class="row">
                    <!-- sidebar area start -->
                    <div class="col-lg-3 order-2 order-lg-1">
                        <aside class="sidebar-wrapper">
                            <!-- single sidebar start -->
                            <div class="sidebar-single">
                                <h5 class="sidebar-title">Thể loại</h5>
                                <div class="sidebar-body">
                                    <ul class="shop-categories">
                                        <li>
                                            <a href="<?= BASE_URL . '?act=san-pham' ?>">
                                                Đồ thời trang
                                            </a>
                                        </li>

                                        <li>
                                            <a href="<?= BASE_URL . '?act=san-pham-theo-danh-muc&danh_muc_id=3' ?>">
                                                Phụ kiện
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- single sidebar end -->
                            <!-- single sidebar start -->
                            <div class="sidebar-single">
                                <h5 class="sidebar-title">size</h5>
                                <div class="sidebar-body">
                                    <ul class="checkbox-container categories-list">
                                        <li>
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="customCheck111">
                                                <label class="custom-control-label" for="customCheck111">S (4)</label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="customCheck222">
                                                <label class="custom-control-label" for="customCheck222">M (5)</label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="customCheck333">
                                                <label class="custom-control-label" for="customCheck333">L (7)</label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="customCheck444">
                                                <label class="custom-control-label" for="customCheck444">XL (3)</label>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- single sidebar end -->

                            <!-- single sidebar start -->
                            <div class="sidebar-banner">
                                <div class="img-container">
                                    <a href="#">
                                        <img src="assets/img/banner/img1-middle.jpg" alt="">
                                    </a>
                                </div>
                            </div>
                            <!-- single sidebar end -->
                        </aside>
                    </div>
                    <!-- sidebar area end -->

                    <!-- shop main wrapper start -->
                    <div class="col-lg-9 order-1 order-lg-2">
                        <div class="shop-product-wrapper">
                            <!-- shop product top wrap start -->
                            <div class="shop-top-bar">
                                <div class="row align-items-center">
                                    <div class="col-lg-7 col-md-6 order-2 order-md-1">
                                        <div class="top-bar-left">
                                            <div class="product-view-mode">
                                                <a class="active" href="#" data-target="grid-view"
                                                    data-bs-toggle="tooltip" title="Grid View"><i
                                                        class="fa fa-th"></i></a>

                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- shop product top wrap start -->
                            <h2 class="title">
                                <?php if (isset($_GET['act']) && $_GET['act'] === 'tim-kiem'): ?>
                                    Kết quả tìm kiếm cho: "<?= htmlspecialchars($_GET['keyword'] ?? '') ?>"
                                <?php else: ?>
                                    Danh sách sản phẩm
                                <?php endif; ?>
                            </h2>

                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="tab1">
                                    <div class="row">
                                        <?php if (empty($listSanPham)): ?>
                                            <div class="col-12">
                                                <p>Không tìm thấy sản phẩm phù hợp.</p>
                                            </div>
                                        <?php endif; ?>
                                        <?php foreach ($listSanPham as $sanPham): ?>

                                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                                <div class="product-item">

                                                    <figure class="product-thumb">
                                                        <a
                                                            href="<?= BASE_URL . '?act=chi-tiet-san-pham&id_san_pham=' . $sanPham['id']; ?>">
                                                            <img class="pri-img"
                                                                src="<?= BASE_URL . $sanPham['hinh_anh'] ?>" alt="product">
                                                            <img class="sec-img"
                                                                src="<?= BASE_URL . $sanPham['hinh_anh'] ?>" alt="product">
                                                        </a>

                                                        <!-- Badge -->
                                                        <div class="product-badge">
                                                            <?php
                                                            $ngayNhap = new DateTime($sanPham['ngay_nhap']);
                                                            $ngayHienTai = new DateTime();
                                                            $tinhNgay = $ngayHienTai->diff($ngayNhap);

                                                            if ($tinhNgay->days <= 7) {
                                                                echo '<div class="product-label new"><span>Mới</span></div>';
                                                            }

                                                            if ($sanPham['gia_khuyen_mai']) {
                                                                echo '<div class="product-label discount"><span>Giảm giá</span></div>';
                                                            }
                                                            ?>
                                                        </div>

                                                        <!-- Hover -->
                                                        <div class="cart-hover">
                                                            <button class="btn btn-cart">Xem chi tiết</button>
                                                        </div>
                                                    </figure>

                                                    <!-- Nội dung -->
                                                    <div class="product-caption text-center">
                                                        <h6 class="product-name">
                                                            <a
                                                                href="<?= BASE_URL . '?act=chi-tiet-san-pham&id_san_pham=' . $sanPham['id']; ?>">
                                                                <?= $sanPham['ten_san_pham']; ?>
                                                            </a>
                                                        </h6>

                                                        <div class="price-box">
                                                            <?php if ($sanPham['gia_khuyen_mai']) { ?>
                                                                <span class="price-regular">
                                                                    <?= formatPrice($sanPham['gia_khuyen_mai']) . 'đ'; ?>
                                                                </span>
                                                                <span class="price-old">
                                                                    <del><?= formatPrice($sanPham['gia_san_pham']) . 'đ'; ?></del>
                                                                </span>
                                                            <?php } else { ?>
                                                                <span class="price-regular">
                                                                    <?= formatPrice($sanPham['gia_san_pham']) . 'đ'; ?>
                                                                </span>
                                                            <?php } ?>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        <?php endforeach ?>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <!-- shop main wrapper end -->
                    </div>
                </div>
            </div>
            <?php if (isset($totalPage) && $totalPage > 1): ?>
                <div class="col-12">
                    <ul class="pagination justify-content-center mt-4">

                        <?php for ($i = 1; $i <= $totalPage; $i++): ?>
                            <li class="page-item <?= ($i == ($page ?? 1)) ? 'active' : '' ?>">
                                <a class="page-link" href="<?= BASE_URL . '?act=san-pham&page=' . $i ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>

                    </ul>
                </div>
            <?php endif; ?>
            <!-- page main wrapper end -->
    </main>

    <!-- Scroll to top start -->
    <div class="scroll-top not-visible">
        <i class="fa fa-angle-up"></i>
    </div>
    <!-- Scroll to Top End -->
    <!-- footer area start -->
    <?php require_once 'views/layout/footer.php'; ?>
    <!-- footer area end -->
</body>

</html>