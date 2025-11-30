<?php ob_start(); 
?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="flex-grow-1" style="max-width: 350px;">
            <form class="d-flex" method="GET" action="<?= BASE_URL ?>/rooms">
                <input type="hidden" name="page" value="1">
                <input type="text" name="search" class="form-control me-2"
                    placeholder="Tìm tên phòng, vị trí, mô tả..."
                    value="<?= htmlspecialchars($search ?? '') ?>">
                <button class="btn btn-outline-primary" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRoomModal">
                + Thêm phòng
            </button>
        </div>
    </div>

    <table class="table table-striped table-hover align-middle">
        <thead class="table-primary">
            <tr>
                <th class="text-center">STT</th>
                <th>Tên phòng</th>
                <th>Vị trí</th>
                <th>Sức chứa</th>
                <th>Mô tả</th>
                <th width="150">Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rooms as $r): ?>
                <tr>
                    <td class="text-center"><?= $r['id'] ?></td>
                    <td><strong><?= htmlspecialchars($r['name']) ?></strong></td>
                    <td><?= htmlspecialchars($r['location']) ?></td>
                    <td><?= $r['capacity'] ?> chỗ</td>
                    <td><?= htmlspecialchars($r['description'] ?: '-') ?></td>

                    <td>
                        <button class="btn btn-sm btn-warning"
                            onclick='openEditModal(<?= json_encode($r, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                            title="Sửa">
                            <i class="bi bi-pencil"></i>
                        </button>

                        <button class="btn btn-sm btn-danger"
                            onclick='openDeleteModal(<?= json_encode($r, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                            title="Xóa">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- PHÂN TRANG -->
    <div class="mt-5">
        <?php
        $url = BASE_URL . '/rooms';
        if (!empty($search)) {
            $url .= '?search=' . urlencode($search);
        }
        ?>
        <?= \App\Core\Pagination::render($pagination, $url) ?>
    </div>
</div>

<!-- Modal Thêm Phòng -->
<div class="modal fade" id="addRoomModal" tabindex="-1" aria-labelledby="addRoomModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addRoomModalLabel">Thêm phòng lab mới</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?= BASE_URL ?>/rooms/store">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tên phòng <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="VD: Lab 101" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Vị trí</label>
                        <input type="text" name="location" class="form-control" placeholder="VD: Tòa A - Tầng 2">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Sức chứa <span class="text-danger">*</span></label>
                        <input type="number" name="capacity" class="form-control" value="30" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mô tả</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Mô tả về phòng lab..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Tạo phòng</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Sửa Phòng -->
<div class="modal fade" id="editRoomModal" tabindex="-1" aria-labelledby="editRoomModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="editRoomModalLabel">Sửa thông tin phòng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?= BASE_URL ?>/rooms/update" id="editRoomForm">
                <input type="hidden" name="id" id="edit_room_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tên phòng <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit_room_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Vị trí</label>
                        <input type="text" name="location" id="edit_room_location" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Sức chứa <span class="text-danger">*</span></label>
                        <input type="number" name="capacity" id="edit_room_capacity" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mô tả</label>
                        <textarea name="description" id="edit_room_description" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-warning">Cập nhật</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Xóa Phòng -->
<div class="modal fade" id="deleteRoomModal" tabindex="-1" aria-labelledby="deleteRoomModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteRoomModalLabel">Xác nhận xóa phòng</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="bi bi-trash-fill text-danger" style="font-size: 3rem;"></i>
                </div>
                <p class="text-center fs-5">Bạn có chắc chắn muốn <strong class="text-danger">XÓA</strong> phòng này không?</p>
                <div class="alert alert-danger">
                    <strong>Tên phòng:</strong> <span id="delete_room_name"></span><br>
                    <strong>Vị trí:</strong> <span id="delete_room_location"></span><br>
                    <strong>Sức chứa:</strong> <span id="delete_room_capacity"></span> chỗ
                </div>
                <p class="text-danger fw-bold">⚠️ CẢNH BÁO: Tất cả dữ liệu trong phòng sẽ bị xóa!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <a href="#" id="confirmDeleteBtn" class="btn btn-danger">
                     Xác nhận xóa
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    function openEditModal(room) {
        document.getElementById('edit_room_id').value = room.id;
        document.getElementById('edit_room_name').value = room.name;
        document.getElementById('edit_room_location').value = room.location || '';
        document.getElementById('edit_room_capacity').value = room.capacity;
        document.getElementById('edit_room_description').value = room.description || '';

        const modal = new bootstrap.Modal(document.getElementById('editRoomModal'));
        modal.show();
    }

    function openDeleteModal(room) {
        document.getElementById('delete_room_name').textContent = room.name;
        document.getElementById('delete_room_location').textContent = room.location || '-';
        document.getElementById('delete_room_capacity').textContent = room.capacity;
        document.getElementById('confirmDeleteBtn').href = '<?= BASE_URL ?>/rooms/delete?id=' + room.id;

        const modal = new bootstrap.Modal(document.getElementById('deleteRoomModal'));
        modal.show();
    }
</script>

<?php
$content = ob_get_clean();
require '../app/views/layouts/admin.php';
?>