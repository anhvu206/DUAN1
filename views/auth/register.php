<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/menu.php'; ?>

<main>
    <!-- breadcrumb area start -->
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
                                <li class="breadcrumb-item active">Đăng ký</li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb area end -->

    <!-- register wrapper start -->
    <div class="login-register-wrapper section-padding">
        <div class="container" style="max-width: 40vw">
            <div class="member-area-from-wrap">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="login-reg-form-wrap">

                            <h5 class="text-center">ĐĂNG KÝ</h5>

                            <!-- Hiển thị lỗi -->
                            <?php if (isset($_SESSION['error'])): ?>
                                <div class="text-danger text-center">
                                    <?php if (is_array($_SESSION['error'])): ?>
                                        <?php foreach ($_SESSION['error'] as $error): ?>
                                            <p><?= $error ?></p>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p><?= $_SESSION['error'] ?></p>
                                    <?php endif; ?>
                                </div>
                                <?php unset($_SESSION['error']); ?>
                            <?php else: ?>
                                <p class="text-center">Vui lòng nhập thông tin để đăng ký</p>
                            <?php endif; ?>

                            <!-- FORM ĐĂNG KÝ -->
                            <form action="<?= BASE_URL . '?act=post-register' ?>" method="post">

                                <div class="single-input-item">
                                    <input type="text" name="ten_khach_hang" placeholder="Họ và tên" required />
                                </div>

                                <div class="single-input-item">
                                    <input type="email" name="email" placeholder="Email" required />
                                </div>

                                <div class="single-input-item">
                                    <input type="password" name="password" placeholder="Mật khẩu" required />
                                </div>

                                <div class="single-input-item">
                                    <input type="password" name="confirm_password" placeholder="Nhập lại mật khẩu"
                                        required />
                                </div>

                                <div class="single-input-item">
                                    <button class="btn btn-sqr">Đăng ký</button>
                                </div>

                            </form>

                            <div class="text-center mt-3">
                                <a href="<?= BASE_URL . '?act=login' ?>">Đã có tài khoản? Đăng nhập</a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</main>

<?php require_once 'views/layout/footer.php'; ?>