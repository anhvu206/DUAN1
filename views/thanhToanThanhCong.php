<?php require_once 'layout/header.php'; ?>
<?php require_once 'layout/menu.php'; ?>

<main>
    <div class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb-wrap">
                        <nav aria-label="breadcrumb">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="<?= BASE_URL ?>"><i class="fa fa-home"></i></a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Thanh toán thành công</li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="section-padding">
        <div class="container">
            <div class="text-center">
                <?php $method = $_GET['method'] ?? ''; ?>

                <?php if ($method == 'momo'): ?>
                    <h2>Thanh toán MoMo thành công</h2>
                    <p>Đây là giao diện giả lập thanh toán MoMo.</p>
                <?php elseif ($method == 'vnpay'): ?>
                    <h2>Thanh toán VNPay thành công</h2>
                    <p>Đây là giao diện giả lập thanh toán VNPay.</p>
                <?php else: ?>
                    <h2>Đặt hàng thành công</h2>
                <?php endif; ?>

                <a href="<?= BASE_URL . '?act=lich-su-mua-hang' ?>" class="btn btn-sqr mt-3">
                    Xem lịch sử mua hàng
                </a>
            </div>
        </div>
    </section>
</main>

<?php require_once 'layout/miniCart.php'; ?>
<?php require_once 'layout/footer.php'; ?>