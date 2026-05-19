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
                                <li class="breadcrumb-item active" aria-current="page">Liên hệ</li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="contact-area section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <h2>Liên hệ với chúng tôi</h2>
                    <p>Nếu bạn cần hỗ trợ, tư vấn sản phẩm hoặc góp ý cho cửa hàng, hãy liên hệ với AV Store.</p>

                    <ul style="list-style:none; padding-left:0; line-height: 2;">
                        <li><strong>Địa chỉ:</strong> 123 Trịnh Văn Bô, Hà Nội</li>
                        <li><strong>Email:</strong> avstore@gmail.com</li>
                        <li><strong>Số điện thoại:</strong> 0332029008</li>
                        <li><strong>Thời gian làm việc:</strong> 8h00 - 22h00</li>
                    </ul>
                </div>

                <div class="col-lg-6">
                    <div class="contact-form">
                        <form action="#" method="post">
                            <div class="single-input-item">
                                <label>Họ tên</label>
                                <input type="text" placeholder="Nhập họ tên của bạn">
                            </div>
                            <div class="single-input-item">
                                <label>Email</label>
                                <input type="email" placeholder="Nhập email của bạn">
                            </div>
                            <div class="single-input-item">
                                <label>Số điện thoại</label>
                                <input type="text" placeholder="Nhập số điện thoại">
                            </div>
                            <div class="single-input-item">
                                <label>Nội dung</label>
                                <textarea rows="5" placeholder="Nhập nội dung liên hệ"></textarea>
                            </div>
                            <div class="single-input-item">
                                <button class="btn btn-sqr" type="submit">Gửi liên hệ</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once 'layout/miniCart.php'; ?>
<?php require_once 'layout/footer.php'; ?>