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
                                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>"><i class="fa fa-home"></i></a></li>
                                <li class="breadcrumb-item active" aria-current="page">Giới thiệu</li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="about-us section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="about-thumb">
                        <img src="assets/img/banner/img-bottom-banner.jpg" alt="Giới thiệu AV Store" class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-content">
                        <h2>Giới thiệu về AV Store</h2>
                        <p>
                            AV Store là cửa hàng thời trang chuyên cung cấp các sản phẩm quần áo và phụ kiện nam
                            với phong cách hiện đại, trẻ trung và dễ ứng dụng.
                        </p>
                        <p>
                            Chúng tôi luôn hướng tới việc mang đến cho khách hàng những sản phẩm chất lượng,
                            giá hợp lý và trải nghiệm mua sắm thuận tiện nhất.
                        </p>
                        <p>
                            Với tiêu chí “Đơn giản - Đẹp - Dễ mặc”, AV Store liên tục cập nhật các mẫu mới,
                            phù hợp với xu hướng thời trang hiện nay.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once 'layout/miniCart.php'; ?>
<?php require_once 'layout/footer.php'; ?>