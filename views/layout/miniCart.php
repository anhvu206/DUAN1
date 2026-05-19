<?php
$tongMiniCart = 0;
?>

<!-- offcanvas mini cart start -->
<div class="offcanvas-minicart-wrapper">
    <div class="minicart-inner">
        <div class="offcanvas-overlay"></div>
        <div class="minicart-inner-content">
            <div class="minicart-close">
                <i class="pe-7s-close"></i>
            </div>

            <div class="minicart-content-box">
                <div class="minicart-item-wrapper">
                    <ul>
                        <?php if (!empty($chiTietGioHang)) : ?>
                            <?php foreach ($chiTietGioHang as $item) : ?>
                                <?php
                                $gia = !empty($item['gia_khuyen_mai']) ? $item['gia_khuyen_mai'] : $item['gia_san_pham'];
                                $tongMiniCart += $gia * $item['so_luong'];
                                ?>
                                <li class="minicart-item">
                                    <div class="minicart-thumb">
                                        <a href="#">
                                            <img src="<?= BASE_URL . $item['hinh_anh'] ?>" alt="product">
                                        </a>
                                    </div>

                                    <div class="minicart-content">
                                        <h3 class="product-name">
                                            <a href="#"><?= $item['ten_san_pham'] ?></a>
                                        </h3>
                                        <p>
                                            <span class="cart-quantity">
                                                <?= $item['so_luong'] ?> <strong>&times;</strong>
                                            </span>
                                            <span class="cart-price"><?= formatPrice($gia) ?> đ</span>
                                        </p>
                                    </div>

                                    <a class="minicart-remove"
                                       href="<?= BASE_URL . '?act=xoa-gio-hang&gio_hang_id=' . $item['gio_hang_id'] . '&san_pham_id=' . $item['san_pham_id'] ?>"
                                       onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng không?')">
                                        <i class="pe-7s-close"></i>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <li class="minicart-item">
                                <div class="minicart-content">
                                    <h3 class="product-name">Giỏ hàng đang trống</h3>
                                </div>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>

                <div class="minicart-pricing-box">
                    <ul>
                        <li>
                            <span>Tạm tính</span>
                            <span><strong><?= formatPrice($tongMiniCart) ?> đ</strong></span>
                        </li>
                        <li>
                            <span>Phí vận chuyển</span>
                            <span><strong>30.000 đ</strong></span>
                        </li>
                        <li class="total">
                            <span>Tổng</span>
                            <span><strong><?= formatPrice($tongMiniCart + 30000) ?> đ</strong></span>
                        </li>
                    </ul>
                </div>

                <div class="minicart-button">
                    <a href="<?= BASE_URL . '?act=gio-hang' ?>">
                        <i class="fa fa-shopping-cart"></i> Xem giỏ hàng
                    </a>
                    <a href="<?= BASE_URL . '?act=thanh-toan' ?>">
                        <i class="fa fa-share"></i> Thanh toán
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- offcanvas mini cart end -->