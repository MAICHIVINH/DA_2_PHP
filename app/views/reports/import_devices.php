<?php ob_start(); ?>
<h2>Nhập hàng loạt thiết bị từ Excel</h2>

<div class="card">
    <div class="card-body">
        <p><strong>Tải file mẫu:</strong> <a href="<?= BASE_URL ?>/assets/mau_nhap_thiet_bi.xlsx" class="btn btn-sm btn-info">Tải mẫu Excel</a></p>

        <form method="POST" action="<?= BASE_URL ?>/reports/import-devices/store" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Chọn file Excel (.xlsx)</label>
                <input type="file" name="excel_file" accept=".xlsx" class="form-control" required>
                <small class="text-muted">File phải đúng định dạng như mẫu</small>
            </div>
            <button type="submit" class="btn btn-success">Nhập dữ liệu</button>
            <a href="<?= BASE_URL ?>/devices" class="btn btn-secondary">Hủy</a>
        </form>
    </div>
</div>

<div class="mt-4">
    <h5>Hướng dẫn:</h5>
    <ul>
        <li>Cột A: Mã tài sản (bắt buộc)</li>
        <li>Cột B: Serial</li>
        <li>Cột C: Model</li>
        <li>Cột D: Loại thiết bị (phải trùng tên trong hệ thống)</li>
        <li>Cột E: Phòng (phải trùng tên phòng)</li>
        <li>Cột F: Vị trí trong phòng</li>
        <li>Cột G: Trạng thái (active/maintenance/retired/lost)</li>
        <li>Cột H: Ngày mua (dd/mm/yyyy)</li>
        <li>Cột I: Hết bảo hành (dd/mm/yyyy)</li>
        <li>Cột J: Ghi chú</li>
    </ul>
</div>
<?php $content = ob_get_clean();
require '../app/views/layouts/admin.php'; ?>