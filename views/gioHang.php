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
                                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>">shop</a></li>
                                <li class="breadcrumb-item active" aria-current="page">cart</li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb area end -->

    <!-- cart main wrapper start -->
    <div class="cart-main-wrapper section-padding">
        <div class="container">
            <div class="section-bg-color">
                <div class="row">
                    <div class="col-lg-12">
                        <!-- Cart Table Area -->
                        <div class="cart-table table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th class="pro-thumbnail">Ảnh sản phẩm</th>
                                        <th class="pro-title">Tên sản phẩm</th>
                                        <th class="pro-price">Giá tiền</th>
                                        <th class="pro-quantity">Số lượng</th>
                                        <th class="pro-subtotal">Tổng tiền</th>
                                        <th class="pro-remove">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                    $tongGioHang = 0;
                                    foreach ($chiTietGioHang as $key => $item):
                                        ?>
                                        <tr>
                                            <td class="pro-thumbnail">
                                                <a href="#">
                                                    <img class="img-fluid" src="<?= BASE_URL . $item['hinh_anh'] ?>"
                                                        alt="Product" />
                                                </a>
                                            </td>

                                            <td class="pro-title">
                                                <a href="#"><?= $item['ten_san_pham'] ?></a>
                                            </td>

                                            <td class="pro-price">
                                                <span>
                                                    <?php if ($item['gia_khuyen_mai']) { ?>
                                                        <?= formatPrice($item['gia_khuyen_mai']) . ' đ' ?>
                                                    <?php } else { ?>
                                                        <?= formatPrice($item['gia_san_pham']) . ' đ' ?>
                                                    <?php } ?>
                                                </span>
                                            </td>

                                            <td class="pro-quantity">
                                                <form action="<?= BASE_URL . '?act=cap-nhat-gio-hang' ?>" method="POST"
                                                    style="display:flex; align-items:center; gap:5px;">
                                                    <input type="hidden" name="gio_hang_id"
                                                        value="<?= $item['gio_hang_id'] ?>">
                                                    <input type="hidden" name="san_pham_id"
                                                        value="<?= $item['san_pham_id'] ?>">

                                                    <button type="submit" name="hanh_dong" value="giam"
                                                        style="width:35px;">-</button>

                                                    <input type="text" value="<?= $item['so_luong'] ?>" readonly
                                                        style="width:50px; text-align:center;">

                                                    <button type="submit" name="hanh_dong" value="tang"
                                                        style="width:35px;">+</button>
                                                </form>
                                            </td>

                                            <td class="pro-subtotal">
                                                <span>
                                                    <?php
                                                    $tongTien = 0;
                                                    if ($item['gia_khuyen_mai']) {
                                                        $tongTien = $item['gia_khuyen_mai'] * $item['so_luong'];
                                                    } else {
                                                        $tongTien = $item['gia_san_pham'] * $item['so_luong'];
                                                    }
                                                    $tongGioHang += $tongTien;
                                                    echo formatPrice($tongTien) . ' đ';
                                                    ?>
                                                </span>
                                            </td>

                                            <td class="pro-remove">
                                                <a href="<?= BASE_URL . '?act=xoa-gio-hang&gio_hang_id=' . $item['gio_hang_id'] . '&san_pham_id=' . $item['san_pham_id'] ?>"
                                                    onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng không?')">
                                                    <i class="fa fa-trash-o"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- Cart Update Option -->
                        <div class="cart-update-option d-block d-md-flex justify-content-between">
                            <div class="apply-coupon-wrapper">
                                <form action="#" method="post" class=" d-block d-md-flex">
                                    <input type="text" placeholder="Enter Your Coupon Code" required />
                                    <button class="btn btn-sqr">Apply Coupon</button>
                                </form>
                            </div>
                            <div class="cart-update">
                                <a href="#" class="btn btn-sqr">Update Cart</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-5 ml-auto">
                        <!-- Cart Calculation Area -->
                        <div class="cart-calculator-wrapper">
                            <div class="cart-calculate-items">
                                <h6>Tổng đơn hàng</h6>
                                <div class="table-responsive">
                                    <table class="table">
                                        <tr>
                                            <td>Tổng tiền sản phẩm</td>
                                            <td><?= formatPrice($tongGioHang) . ' đ' ?></td>
                                        </tr>
                                        <tr>
                                            <td>Vận chuyển</td>
                                            <td>30.000 đ</td>
                                        </tr>
                                        <tr class="total">
                                            <td>Tổng thanh toán</td>
                                            <td class="total-amount">
                                                <?= formatPrice($tongGioHang + 30000) . ' đ' ?>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <a href="<?= BASE_URL . '?act=thanh-toan' ?>" class="btn btn-sqr d-block">Tiến hành đặt
                                hàng</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- cart main wrapper end -->
</main>


<?php require_once 'layout/miniCart.php'; ?>
<?php require_once 'layout/footer.php'; ?>