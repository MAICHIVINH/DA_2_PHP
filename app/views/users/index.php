<?php ob_start(); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="flex-grow-1" style="max-width: 350px;">
            <form class="d-flex" method="GET" action="<?= BASE_URL ?>/users">
                <input type="hidden" name="page" value="1">
                <input type="text" name="search" class="form-control me-2" placeholder="Tìm tên, email, username..."
                    value="<?= htmlspecialchars($search ?? '') ?>">
                <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i></button>
            </form>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                + Thêm người dùng
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['full_name'] ?: '-') ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= htmlspecialchars($u['username']) ?></td>
                        <td>
                            <span class="badge bg-<?= $u['role'] === 'admin' ? 'danger' : ($u['role'] === 'technician' ? 'warning' : 'info') ?>">
                                <?= strtoupper($u['role']) ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-<?= $u['is_active'] ? 'success' : 'secondary' ?>">
                                <?= $u['is_active'] ? 'Hoạt động' : 'Khóa' ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group gap-2" role="group">
                                <button class="btn btn-sm btn-warning"
                                    onclick='openEditModal(<?= json_encode($u, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                                    title="Sửa">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <button class="btn btn-sm btn-info text-white"
                                    onclick='openChangePasswordModal(<?= json_encode($u, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                                    title="Đổi mật khẩu">
                                    <i class="bi bi-key"></i>
                                </button>

                                <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                    <?php if ($u['is_active']): ?>
                                        <button class="btn btn-sm btn-secondary"
                                            onclick='openLockModal(<?= json_encode($u, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                                            title="Khóa tài khoản">
                                            <i class="bi bi-lock"></i>
                                        </button>
                                    <?php else: ?>
                                        <span class="btn btn-sm btn-success btn-disabled" title="Đã khóa">Đã khóa</span>
                                    <?php endif; ?>

                                    <?php
                                    $db = \App\Core\Database::getInstance()->getConnection();
                                    $stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE role = 'admin' AND is_active = 1");
                                    $stmt->execute();
                                    $adminCount = $stmt->fetchColumn();
                                    $isLastAdmin = ($u['role'] === 'admin' && $adminCount <= 1);
                                    ?>
                                    <?php if (!$isLastAdmin): ?>
                                        <button class="btn btn-sm btn-danger"
                                            onclick='openDeleteModal(<?= json_encode($u, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                                            title="Xóa vĩnh viễn">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-outline-danger" disabled title="Không thể xóa Admin cuối cùng">
                                            Không thể xóa
                                        </button>
                                    <?php endif; ?>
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
        $url = BASE_URL . '/users';
        if (!empty($search)) {
            $url .= '?search=' . urlencode($search);
        }
        ?>
        <?= \App\Core\Pagination::render($pagination, $url) ?>
    </div>
</div>

<!-- Modal Thêm Người Dùng -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addUserModalLabel">Thêm người dùng mới</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?= BASE_URL ?>/users/store">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Họ tên</label>
                        <input type="text" name="full_name" class="form-control" placeholder="Nguyễn Văn A">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mật khẩu <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Vai trò</label>
                        <select name="role" class="form-select">
                            <option value="student">Sinh viên</option>
                            <option value="lecturer">Giảng viên</option>
                            <option value="technician">Kỹ thuật viên</option>
                            <option value="admin">Quản trị viên</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success">Thêm</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Sửa Người Dùng -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="editUserModalLabel">Sửa thông tin người dùng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?= BASE_URL ?>/users/update" id="editUserForm">
                <input type="hidden" name="id" id="edit_user_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Họ tên <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" id="edit_full_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" id="edit_username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="edit_email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Vai trò</label>
                        <select name="role" id="edit_role" class="form-select">
                            <option value="student">Sinh viên</option>
                            <option value="lecturer">Giảng viên</option>
                            <option value="technician">Kỹ thuật viên</option>
                            <option value="admin">Quản trị viên</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" id="edit_is_active" value="1" class="form-check-input">
                            <label class="form-check-label" for="edit_is_active">
                                Hoạt động
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success">Cập nhật</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Khóa Tài Khoản -->
<div class="modal fade" id="lockUserModal" tabindex="-1" aria-labelledby="lockUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-secondary text-white">
                <h5 class="modal-title" id="lockUserModalLabel">Xác nhận khóa tài khoản</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="bi bi-lock-fill text-warning" style="font-size: 4rem;"></i>
                </div>
                <p class="text-center fs-5">Bạn có chắc chắn muốn <strong class="text-danger">KHÓA</strong> tài khoản này không?</p>
                <div class="alert alert-warning">
                    <strong>Người dùng:</strong> <span id="lock_user_name"></span><br>
                    <strong>Username:</strong> <span id="lock_username"></span><br>
                    <strong>Email:</strong> <span id="lock_email"></span>
                </div>
                <p class="text-muted small">⚠️ Người dùng sẽ không thể đăng nhập sau khi bị khóa.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <a href="#" id="confirmLockBtn" class="btn btn-warning">
                     Xác nhận khóa
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Xóa Người Dùng -->
<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteUserModalLabel">Xác nhận xóa vĩnh viễn</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="bi bi-trash-fill text-danger" style="font-size: 3rem;"></i>
                </div>
                <p class="text-center fs-5">Bạn có chắc chắn muốn <strong class="text-danger">XÓA VĨNH VIỄN</strong> người dùng này không?</p>
                <div class="alert alert-danger">
                    <strong>Người dùng:</strong> <span id="delete_user_name"></span><br>
                    <strong>Username:</strong> <span id="delete_username"></span><br>
                    <strong>Email:</strong> <span id="delete_email"></span>
                </div>
                <p class="text-danger fw-bold">⚠️ CẢNH BÁO: Dữ liệu sẽ mất mãi mãi và không thể khôi phục!</p>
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

<!-- Modal Đổi Mật Khẩu -->
<div class="modal fade" id="changePasswordModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Đổi mật khẩu</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= BASE_URL ?>/users/change-password">
                <div class="modal-body">
                    <input type="hidden" name="user_id" id="cp_user_id">

                    <div class="alert alert-info">
                        <strong>Người dùng:</strong> <span id="cp_full_name"></span> (<span id="cp_username"></span>)
                    </div>

                    <?php if (!(isset($_SESSION['role']) && $_SESSION['role'] === 'admin')): ?>
                        <div class="mb-3">
                            <label class="form-label">Mật khẩu hiện tại <span class="text-danger">*</span></label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Mật khẩu mới <span class="text-danger">*</span></label>
                        <input type="password" name="new_password" class="form-control" required minlength="6">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                        <input type="password" name="confirm_password" class="form-control" required minlength="6">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Cập nhật mật khẩu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openEditModal(user) {
        document.getElementById('edit_user_id').value = user.id;
        document.getElementById('edit_full_name').value = user.full_name || '';
        document.getElementById('edit_username').value = user.username;
        document.getElementById('edit_email').value = user.email;
        document.getElementById('edit_role').value = user.role;
        document.getElementById('edit_is_active').checked = user.is_active == 1;

        const modal = new bootstrap.Modal(document.getElementById('editUserModal'));
        modal.show();
    }

    function openLockModal(user) {
        document.getElementById('lock_user_name').textContent = user.full_name || '-';
        document.getElementById('lock_username').textContent = user.username;
        document.getElementById('lock_email').textContent = user.email;

        document.getElementById('confirmLockBtn').href = "<?= BASE_URL ?>/users/lock?id=" + user.id;

        const modal = new bootstrap.Modal(document.getElementById('lockUserModal'));
        modal.show();
    }

    function openDeleteModal(user) {
        document.getElementById('delete_user_name').textContent = user.full_name || '-';
        document.getElementById('delete_username').textContent = user.username;
        document.getElementById('delete_email').textContent = user.email;

        document.getElementById('confirmDeleteBtn').href = "<?= BASE_URL ?>/users/destroy?id=" + user.id;

        const modal = new bootstrap.Modal(document.getElementById('deleteUserModal'));
        modal.show();
    }

    function openChangePasswordModal(user) {
        document.getElementById('cp_user_id').value = user.id;
        document.getElementById('cp_full_name').textContent = user.full_name || '-';
        document.getElementById('cp_username').textContent = user.username;

        const modal = new bootstrap.Modal(document.getElementById('changePasswordModal'));
        modal.show();
    }
</script>

<?php
$content = ob_get_clean();
require '../app/views/layouts/admin.php';
?>