<?php require './views/layout/header.php'; ?>
<?php include './views/layout/navbar.php'; ?>
<?php include './views/layout/sidebar.php'; ?>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1>Báo Cáo Thống Kê</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">

                <!-- LEFT -->
                <div class="col-lg-6">

                    <!-- ĐƠN HÀNG -->
                    <div class="card">
                        <div class="card-header border-0">
                            <h3 class="card-title">Đơn hàng</h3>
                        </div>

                        <div class="card-body">
                            <div class="d-flex">
                                <p class="d-flex flex-column">
                                    <span class="text-bold text-lg">
                                        <?= $tongDon ?? 0 ?>
                                    </span>
                                    <span>7 ngày gần nhất</span>
                                </p>

                                <p class="ml-auto text-right">
                                    <span class="<?= ($salesRate ?? 0) >= 0 ? 'text-success' : 'text-danger' ?>">
                                        <i
                                            class="fas <?= ($salesRate ?? 0) >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' ?>"></i>
                                        <?= round(abs($salesRate ?? 0), 2) ?>%
                                    </span>
                                </p>
                            </div>

                            <canvas id="visitors-chart" height="200"></canvas>
                        </div>
                    </div>

                    <!-- TABLE -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Sản phẩm bán chạy</h3>
                        </div>

                        <div class="card-body p-0">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Tên</th>
                                        <th>Ảnh</th>
                                        <th>Giá</th>
                                        <th>Đã bán</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <tbody>
                                    <?php foreach ($topProducts as $sp): ?>
                                        <tr>
                                            <td><?= $sp['ten'] ?></td>
                                            <td>
                                                <img src="http://localhost/DuAn1/shopbanhang/uploads/<?= basename($sp['anh']) ?>"
                                                    width="50">
                                            </td>

                                            <td><?= number_format($sp['gia']) ?>đ</td>
                                            <td><?= $sp['ban'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

                <!-- RIGHT -->
                <div class="col-lg-6">

                    <!-- DOANH THU -->
                    <div class="card">
                        <div class="card-header">
                            <h3>Doanh thu</h3>
                        </div>

                        <div class="card-body">
                            <h3>
                                <?= number_format($doanhThu ?? 0, 0, ',', '.') ?> VNĐ
                            </h3>

                            <span class="<?= ($salesRate ?? 0) >= 0 ? 'text-success' : 'text-danger' ?>">
                                <i class="fas <?= ($salesRate ?? 0) >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' ?>"></i>
                                <?= round(abs($salesRate ?? 0), 2) ?>%
                            </span>

                            <canvas id="sales-chart" height="200"></canvas>
                        </div>
                    </div>

                    <!-- TỔNG QUAN -->
                    <div class="card">
                        <div class="card-header">
                            <h3>Tổng quan</h3>
                        </div>

                        <div class="card-body">

                            <!-- CONVERSION -->
                            <div class="d-flex justify-content-between mb-3">
                                <span>Tỷ lệ chuyển đổi</span>
                                <span class="<?= ($conversion ?? 0) >= 0 ? 'text-success' : 'text-danger' ?>">
                                    <?= round(abs($conversion ?? 0), 2) ?>%
                                </span>
                            </div>

                            <!-- SALES -->
                            <div class="d-flex justify-content-between mb-3">
                                <span>Tỷ lệ bán hàng</span>
                                <span class="<?= ($salesRate ?? 0) >= 0 ? 'text-success' : 'text-danger' ?>">
                                    <?= round(abs($salesRate ?? 0), 2) ?>%
                                </span>
                            </div>

                            <!-- REGISTER -->
                            <div class="d-flex justify-content-between">
                                <span>Tỷ lệ đăng ký</span>
                                <span class="<?= ($registrationRate ?? 0) >= 0 ? 'text-success' : 'text-danger' ?>">
                                    <?= round(abs($registrationRate ?? 0), 2) ?>%
                                </span>
                            </div>

                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

</div>

<?php include './views/layout/footer.php'; ?>

<!-- CHART -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const labels = <?= json_encode($labels ?? []) ?>;
    const data = <?= json_encode($dataChart ?? []) ?>;

    new Chart(document.getElementById('visitors-chart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Đơn hàng',
                data: data
            }]
        }
    });

    new Chart(document.getElementById('sales-chart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Doanh thu',
                data: data
            }]
        }
    });
</script>