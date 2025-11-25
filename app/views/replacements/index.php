<?php ob_start(); ?>
<a href="<?= BASE_URL ?>/replacements/create" class="btn btn-primary mb-3">
    <i class="fas fa-exchange-alt"></i> Thay thế thiết bị
</a>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead class="table-info">
                <tr>
                    <th width="5%">#</th>
                    <th width="15%">Phòng</th>
                    <th width="15%">Thiết bị cũ</th>
                    <th width="15%">Thiết bị mới</th>
                    <th width="20%">Lý do</th>
                    <th width="10%">Ngày thay</th>
                    <th width="12%">Người thực hiện</th>
                    <th width="8%">Ghi chú</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($replacements)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            Chưa có lịch sử thay thế nào
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1;
                    foreach ($replacements as $r): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <span class="badge bg-secondary">
                                    <?= htmlspecialchars($r['room_name']) ?>
                                </span>
                            </td>
                            <td>
                                <del class="text-danger"><?= htmlspecialchars($r['old_asset_tag']) ?></del>
                                <br>
                                <small class="text-muted"><?= htmlspecialchars($r['old_model']) ?></small>
                            </td>
                            <td>
                                <strong class="text-success"><?= htmlspecialchars($r['new_asset_tag']) ?></strong>
                                <br>
                                <small class="text-muted"><?= htmlspecialchars($r['new_model']) ?></small>
                            </td>
                            <td>
                                <small><?= nl2br(htmlspecialchars($r['reason'])) ?></small>
                            </td>
                            <td>
                                <span class="badge bg-info">
                                    <?= date('d/m/Y', strtotime($r['replaced_at'])) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($r['replaced_by_name']) ?></td>
                            <td>
                                <?php if (!empty($r['notes'])): ?>
                                    <small><?= htmlspecialchars($r['notes']) ?></small>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    // Khởi tạo Bootstrap tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>

<?php $content = ob_get_clean();
require '../app/views/layouts/admin.php'; ?>