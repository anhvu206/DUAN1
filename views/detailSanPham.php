<?php require_once 'layout/header.php';

use Dom\Comment; ?>
<?php require_once 'layout/menu.php'; ?>




<main>
    <!-- breadcrumb area start -->
    <div class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb-wrap">
                        <nav aria-label="breadcrumb">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>"><i class="fa fa-home"></i></a>
                                </li>
                                <li class="breadcrumb-item"><a href="shop.html">Sản phẩm</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Chi tiết sản phẩm</li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb area end -->

    <!-- page main wrapper start -->
    <div class="shop-main-wrapper section-padding pb-0">
        <div class="container">
            <div class="row">
                <!-- product details wrapper start -->
                <div class="col-lg-12 order-1 order-lg-2">
                    <!-- product details inner end -->
                    <div class="product-details-inner">
                        <div class="row">
                            <div class="col-lg-5">
                                <div class="product-large-slider">
                                    <?php foreach ($listAnhSanPham as $key => $anhSanPham): ?>
                                        <div class="pro-large-img img-zoom">
                                            <img src="<?= BASE_URL . $anhSanPham['link_hinh_anh'] ?>"
                                                alt="product-details" />
                                        </div>
                                    <?php endforeach ?>
                                </div>
                                <div class="pro-nav slick-row-10 slick-arrow-style">
                                    <?php foreach ($listAnhSanPham as $key => $anhSanPham): ?>
                                        <div class="pro-nav-thumb">
                                            <img src="<?= BASE_URL . $anhSanPham['link_hinh_anh'] ?>"
                                                alt="product-details" />
                                        </div>
                                    <?php endforeach ?>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="product-details-des product-detail-box">
                                    <div class="manufacturer-name">
                                        <a href="#">
                                            <?= $chiTietSanPham['ten_danh_muc'] ?? '' ?>
                                        </a>
                                    </div>

                                    <h2 class="detail-product-title">
                                        <?= $chiTietSanPham['ten_san_pham']; ?>
                                    </h2>

                                    <div class="ratings d-flex align-items-center gap-2 mb-2">
                                        <div class="pro-review">
                                            <?php $countComment = count($listBinhLuan); ?>
                                            <span><?= $countComment . ' bình luận'; ?></span>
                                        </div>
                                    </div>

                                    <div class="price-box detail-price-box">
                                        <?php if ($chiTietSanPham['gia_khuyen_mai']) { ?>
                                            <span class="price-regular">
                                                <?= formatPrice($chiTietSanPham['gia_khuyen_mai']) . 'đ'; ?>
                                            </span>
                                            <span class="price-old">
                                                <del><?= formatPrice($chiTietSanPham['gia_san_pham']) . 'đ'; ?></del>
                                            </span>
                                        <?php } else { ?>
                                            <span class="price-regular">
                                                <?= formatPrice($chiTietSanPham['gia_san_pham']) . 'đ'; ?>
                                            </span>
                                        <?php } ?>
                                    </div>

                                    <div class="availability detail-stock">
                                        <i class="fa fa-check-circle"></i>
                                        <span><?= $chiTietSanPham['so_luong'] . ' sản phẩm trong kho' ?></span>
                                    </div>

                                    <div class="pro-desc detail-desc">
                                        <?= nl2br(htmlspecialchars($chiTietSanPham['mo_ta'] ?? '')); ?>
                                    </div>

                                    <form action="<?= BASE_URL . '?act=them-gio-hang' ?>" method="post" class="detail-cart-form">
                                        <input type="hidden" name="san_pham_id" value="<?= $chiTietSanPham['id'] ?? 0; ?>">

                                        <div class="quantity-cart-box detail-cart-box">
                                            <h6 class="option-title">Số lượng:</h6>

                                            <div class="quantity">
                                                <div class="pro-qty">
                                                    <input type="text" value="1" name="so_luong">
                                                </div>
                                            </div>

                                            <div class="action_link">
                                                <button class="btn btn-cart2 detail-add-cart-btn">Thêm giỏ hàng</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- product details inner end -->

                    <!-- product details reviews start -->
                    <div class="product-details-reviews section-padding pb-0">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="product-review-info">
                                    <ul class="nav review-tab">
                                        <li>
                                            <a class="active" data-bs-toggle="tab" href="#tab_three">Bình luận
                                                (<?php echo $countComment; ?>)</a>
                                        </li>
                                    </ul>
                                    <div class="tab-content reviews-tab">

                                        <div class="tab-pane fade show active" id="tab_three">
                                            <?php foreach ($listBinhLuan as $binhLuan): ?>
                                                <div class="total-reviews">
                                                    <div class="rev-avatar">
                                                        <img
                                                            src="http://localhost/DuAn1/shopbanhang/uploads/1774099219post-6-mid.jpg">
                                                    </div>
                                                    <div class="review-box">
                                                        <div class="ratings">
                                                            <span class="good"><i class="fa fa-star"></i></span>
                                                            <span class="good"><i class="fa fa-star"></i></span>
                                                            <span class="good"><i class="fa fa-star"></i></span>
                                                            <span class="good"><i class="fa fa-star"></i></span>
                                                            <span><i class="fa fa-star"></i></span>
                                                        </div>
                                                        <div class="post-author">
                                                            <p><span><?php echo $binhLuan['ho_ten'] ?>-</span><?php echo $binhLuan['ngay_dang'] ?>
                                                            </p>
                                                        </div>
                                                        <p><?php echo $binhLuan['noi_dung'] ?></p>
                                                    </div>
                                                </div>
                                            <?php endforeach ?>
                                            <div class="form-group row">
                                                <form action="<?= BASE_URL . '?act=post-binh-luan' ?>" method="POST" class="review-form">
                                                    <input type="hidden" name="san_pham_id" value="<?= $chiTietSanPham['id'] ?>">

                                                    <div class="col">
                                                        <label class="col-form-label">
                                                            <span class="text-danger">*</span> Nội dung bình luận
                                                        </label>
                                                        <textarea class="form-control" name="noi_dung" required></textarea>
                                                    </div>

                                                    <div class="buttons mt-3">
                                                        <button class="btn btn-sqr" type="submit">Bình luận</button>
                                                    </div>
                                                </form>
                                            </div>
                                            </form> <!-- end of review-form -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- product details reviews end -->
                </div>
                <!-- product details wrapper end -->
            </div>
        </div>
    </div>
    <!-- page main wrapper end -->

    <!-- related products area start -->
    <section class="related-products section-padding">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!-- section title start -->
                    <div class="section-title text-center">
                        <h2 class="title">Sản phẩm liên quan</h2>
                        <p class="sub-title">Một số sản phẩm cùng danh mục dành cho bạn</p>
                    </div>
                    <!-- section title start -->
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="product-carousel-4 slick-row-10 slick-arrow-style">
                        <!-- product item start -->
                        <?php foreach ($listSanPhamCungDanhMuc as $key => $sp): ?>
                            <!-- product item start -->
                            <div class="product-item">
                                <figure class="product-thumb">
                                    <a href="<?= BASE_URL . '?act=chi-tiet-san-pham&id_san_pham=' . $sp['id']; ?>">
                                        <img class="pri-img" src="<?= BASE_URL . $sp['hinh_anh'] ?>" alt="product">
                                        <img class="sec-img" src="<?= BASE_URL . $sp['hinh_anh'] ?>" alt="product">
                                    </a>
                                    <div class="product-badge">
                                        <?php
                                        $ngayNhap = new DateTime($sp['ngay_nhap']);
                                        $ngayHienTai = new DateTime();
                                        $tinhNgay = $ngayHienTai->diff($ngayNhap);

                                        if ($tinhNgay->days <= 7) {
                                        ?>
                                            <div class="product-label new">
                                                <span>Mới</span>
                                            </div>
                                        <?php
                                        }
                                        ?>
                                        <?php
                                        if ($sp['gia_khuyen_mai']) { ?>
                                            <div class="product-label discount">
                                                <span>Giảm giá</span>
                                            </div>
                                        <?php } ?>
                                    </div>

                                    <div class="cart-hover">
                                        <button class="btn btn-cart">Xem chi tiết</button>
                                    </div>
                                </figure>
                                <div class="product-caption text-center">

                                    <h6 class="product-name">
                                        <a href="<?= BASE_URL . '?act=chi-tiet-san-pham&id_san_pham=' . $sp['id']; ?>">
                                            <?php echo $sp['ten_san_pham']; ?>
                                        </a>
                                    </h6>
                                    <div class="price-box">
                                        <?php if ($sp['gia_khuyen_mai']) { ?>
                                            <span class="price-regular">
                                                <?php echo formatPrice($sp['gia_khuyen_mai']) . 'đ'; ?>
                                            </span>
                                            <span class="price-old">
                                                <del>
                                                    <?php echo formatPrice($sp['gia_san_pham']) . 'đ'; ?>
                                                </del>
                                            </span>
                                        <?php } else { ?>
                                            <span class="price-regular">
                                                <?php echo formatPrice($sp['gia_san_pham']) . 'đ'; ?>
                                            </span>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                            <!-- product item end -->
                        <?php endforeach ?>
                        <!-- product item end -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- related products area end -->
</main>



<?php require_once 'layout/miniCart.php'; ?>


<?php require_once 'layout/footer.php'; ?>