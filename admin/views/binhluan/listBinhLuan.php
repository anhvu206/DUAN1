<!-- header -->
<?php require './views/layout/header.php'; ?>
<!-- Navbar -->
<?php include './views/layout/navbar.php'; ?>
<!-- /.navbar -->

<!-- Main Sidebar Container -->
<?php include './views/layout/sidebar.php'; ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Quản lý danh sách bình luận</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Danh sách bình luận</h3>
                        </div>

                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Sản phẩm</th>
                                        <th>Người bình luận</th>
                                        <th>Nội dung</th>
                                        <th>Ngày đăng</th>
                                        <th>Trạng thái</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($listBinhLuan as $key => $bl): ?>
                                        <tr>
                                            <td><?= $key + 1 ?></td>
                                            <td><?= $bl['ten_san_pham'] ?></td>
                                            <td><?= $bl['ho_ten'] ?></td>
                                            <td style="max-width: 350px; white-space: normal;">
                                                <?= $bl['noi_dung'] ?>
                                            </td>
                                            <td><?= $bl['ngay_dang'] ?></td>
                                            <td>
                                                <?php if ($bl['trang_thai'] == 1): ?>
                                                    <span class="badge badge-success">Hiển thị</span>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary">Đã ẩn</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="<?= BASE_URL_ADMIN . '?act=duyet-binh-luan&id=' . $bl['id'] ?>">
                                                        <button class="btn btn-success btn-sm">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                    </a>

                                                    <a href="<?= BASE_URL_ADMIN . '?act=an-binh-luan&id=' . $bl['id'] ?>">
                                                        <button class="btn btn-warning btn-sm">
                                                            <i class="fas fa-eye-slash"></i>
                                                        </button>
                                                    </a>

                                                    <a href="<?= BASE_URL_ADMIN . '?act=xoa-binh-luan&id=' . $bl['id'] ?>"
                                                       onclick="return confirm('Xóa bình luận này?')">
                                                        <button class="btn btn-danger btn-sm">
                                                            <i class="far fa-trash-alt"></i>
                                                        </button>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>STT</th>
                                        <th>Sản phẩm</th>
                                        <th>Người bình luận</th>
                                        <th>Nội dung</th>
                                        <th>Ngày đăng</th>
                                        <th>Trạng thái</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- footer  -->
<?php include './views/layout/footer.php'; ?>
<!-- end footer -->


</body>
</html>