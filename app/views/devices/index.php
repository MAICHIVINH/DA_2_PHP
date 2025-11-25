<?php
// app/views/devices/index.php
ob_start(); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="flex-grow-1" style="max-width: 350px;">
            <form class="d-flex" method="GET" action="<?= BASE_URL ?>/devices">
                <input type="hidden" name="page" value="1">
                <input type="text" name="search" class="form-control me-2"
                    placeholder="Tìm kiếm..."
                    value="<?= htmlspecialchars($search ?? '') ?>">
                <button class="btn btn-outline-primary" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
        <?php if (in_array($_SESSION['role'], ['admin', 'technician'])): ?>
            <div class="d-flex gap-2">

                <a href="<?= BASE_URL ?>/devices/create" class="btn btn-primary">
                    + Thêm thiết bị
                </a>

                <a href="<?= BASE_URL ?>/reports/import-devices" class="btn btn-success">
                    Nhập từ Excel
                </a>

                <a href="<?= BASE_URL ?>/reports/devices/export" class="btn btn-info">
                    Xuất Excel
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>Ảnh</th>
                    <th>Mã tài sản</th>
                    <th>Model</th>
                    <th>Loại</th>
                    <th>Phòng</th>
                    <th>Trạng thái</th>
                    <th>Ngày mua</th>
                    <th>Hết bảo hành</th>
                    <th width="170">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($devices as $d): ?>
                    <tr>
                        <!-- ẢNH -->
                        <td style="width:100px;">
                            <?php if (!empty($d['photo_url'])): ?>
                                <img src="<?= $d['photo_url'] ?>" class="img-thumbnail" style="width:80px; height:80px; object-fit:cover;">
                            <?php else: ?>
                                <div class="text-center text-muted">
                                    <i class="bi bi-image" style="font-size:40px;"></i>
                                </div>
                            <?php endif; ?>
                        </td>

                        <!-- MÃ TÀI SẢN -->
                        <td class="fw-bold text-primary">
                            <?= htmlspecialchars($d['asset_tag']) ?>
                        </td>

                        <!-- MODEL -->
                        <td><?= htmlspecialchars($d['model'] ?? '-') ?></td>

                        <!-- LOẠI -->
                        <td><?= htmlspecialchars($d['type_name'] ?? '-') ?></td>

                        <!-- PHÒNG -->
                        <td>
                            <?= htmlspecialchars($d['room_name'] ?? 'Chưa gắn') ?>
                        </td>

                        <!-- TRẠNG THÁI -->
                        <td>
                            <?php if ($d['device_status'] === "active"): ?>
                                <span class="badge bg-success">Active</span>
                            <?php elseif ($d['device_status'] === "inactive"): ?>
                                <span class="badge bg-secondary">Inactive</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">
                                    <?= htmlspecialchars(ucfirst($d['device_status'])) ?>
                                </span>
                            <?php endif; ?>
                        </td>

                        <!-- NGÀY MUA -->
                        <td>
                            <?= $d['purchase_date']
                                ? date('d/m/Y', strtotime($d['purchase_date']))
                                : '-' ?>
                        </td>

                        <!-- HẾT BẢO HÀNH -->
                        <td>
                            <?= $d['warranty_end']
                                ? date('d/m/Y', strtotime($d['warranty_end']))
                                : '-' ?>
                        </td>

                        <!-- HÀNH ĐỘNG -->
                        <td>
                            <div class="btn-group">
                                <a href="<?= BASE_URL ?>/devices/show/<?= $d['id'] ?>"
                                    class="btn btn-sm btn-info">
                                    Xem
                                </a>

                                <?php if (in_array($_SESSION['role'], ['admin', 'technician'])): ?>
                                    <a href="<?= BASE_URL ?>/devices/edit?id=<?= $d['id'] ?>"
                                        class="btn btn-sm btn-warning">
                                        Sửa
                                    </a>

                                    <a href="<?= BASE_URL ?>/devices/delete?id=<?= $d['id'] ?>"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Xóa thiết bị \" <?= htmlspecialchars($d['asset_tag']) ?>\"?')">
                                        Xóa
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-5">
        <?php
        $url = BASE_URL . '/devices';
        $params = [];
        if (!empty($search)) $params['search'] = $search;
        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }
        ?>
        <?= \App\Core\Pagination::render($pagination, $url) ?>
    </div>
</div>
<?php
$content = ob_get_clean();
require '../app/views/layouts/admin.php';
?>