<?php
// app/views/bookings/index.php
ob_start(); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="flex-grow-1" style="max-width: 350px;">
            <form class="d-flex" method="GET" action="<?= BASE_URL ?>/bookings">
                <input type="hidden" name="page" value="1">
                <input type="text" name="search" class="form-control me-2"
                    placeholder="Tìm phòng, người đặt, mục đích..."
                    value="<?= htmlspecialchars($search ?? '') ?>">
                <button class="btn btn-outline-primary" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= BASE_URL ?>/bookings/calendar" class="btn btn-info text-white">
                <i class="fas fa-calendar"></i> Lịch tổng quan
            </a>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalBooking">
                + Đặt phòng mới
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>Phòng</th>
                    <th>Người đặt</th>
                    <th>Thời gian</th>
                    <th>Mục đích</th>
                    <th>Trạng thái</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($b['room_name']) ?></strong></td>
                        <td><?= htmlspecialchars($b['user_name']) ?></td>
                        <td>
                            <?= date('d/m/Y H:i', strtotime($b['start_time'])) ?> →
                            <?= date('d/m/Y H:i', strtotime($b['end_time'])) ?>
                        </td>
                        <td><?= htmlspecialchars($b['purpose']) ?></td>
                        <td>
                            <?php
                            $statusColor = match ($b['status']) {
                                'approved' => 'success',
                                'rejected' => 'danger',
                                'cancelled' => 'secondary',
                                default => 'warning'
                            };
                            $statusText = match ($b['status']) {
                                'pending' => 'Chờ duyệt',
                                'approved' => 'Đã duyệt',
                                'rejected' => 'Từ chối',
                                'cancelled' => 'Đã hủy',
                                default => $b['status']
                            };
                            ?>
                            <span class="badge bg-<?= $statusColor ?>">
                                <?= $statusText ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group gap-1" role="group">

                                <!-- NÚT SỬA: CHỈ HIỆN KHI PENDING -->
                                <?php if ($b['status'] === 'pending'): ?>
                                    <button class="btn btn-sm btn-warning"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEdit<?= $b['id'] ?>"
                                        title="Sửa">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                <?php endif; ?>

                                <!-- NÚT HỦY: CHỈ NGƯỜI ĐẶT THẤY, KHI PENDING -->
                                <?php if ($b['user_id'] == $_SESSION['user_id'] && in_array($b['status'], ['pending'])): ?>
                                    <button class="btn btn-sm btn-secondary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalCancel<?= $b['id'] ?>"
                                        title="Hủy đặt phòng">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                <?php endif; ?>

                                <?php if (in_array($_SESSION['role'], ['admin']) && $b['status'] === 'pending'): ?>
                                    <button class="btn btn-sm btn-success"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalApprove<?= $b['id'] ?>"
                                        title="Duyệt">
                                        <i class="bi bi-check-circle"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalReject<?= $b['id'] ?>"
                                        title="Từ chối">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                <?php endif; ?>

                                <!-- NÚT XÓA: CHỈ ADMIN HOẶC NGƯỜI TẠO -->
                                <?php if ($b['user_id'] == $_SESSION['user_id'] || in_array($_SESSION['role'], ['admin'])): ?>
                                    <button class="btn btn-sm btn-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalDelete<?= $b['id'] ?>"
                                        title="Xóa">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                <?php endif; ?>
                            </div>

                            <!-- MODAL SỬA ĐẶT PHÒNG -->
                            <?php if ($b['status'] === 'pending'): ?>
                                <div class="modal fade" id="modalEdit<?= $b['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header bg-warning text-dark">
                                                <h5 class="modal-title">Sửa đặt phòng</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST" action="<?= BASE_URL ?>/bookings/update">
                                                <input type="hidden" name="id" value="<?= $b['id'] ?>">
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label>Chọn phòng <span class="text-danger">*</span></label>
                                                            <select name="room_id" class="form-control" required>
                                                                <option value="">-- Chọn phòng --</option>
                                                                <?php
                                                                $db = \App\Core\Database::getInstance()->getConnection();
                                                                $rooms = $db->query("SELECT * FROM rooms ORDER BY name")->fetchAll();
                                                                foreach ($rooms as $r): ?>
                                                                    <option value="<?= $r['id'] ?>" <?= $r['id'] == $b['room_id'] ? 'selected' : '' ?>>
                                                                        <?= htmlspecialchars($r['name']) ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>

                                                        <div class="col-md-6 mb-3">
                                                            <label>Mục đích sử dụng <span class="text-danger">*</span></label>
                                                            <input type="text" name="purpose" class="form-control"
                                                                placeholder="VD: Học lập trình PHP"
                                                                value="<?= htmlspecialchars($b['purpose']) ?>"
                                                                required>
                                                        </div>

                                                        <div class="col-md-6 mb-3">
                                                            <label>Thời gian bắt đầu <span class="text-danger">*</span></label>
                                                            <input type="datetime-local" name="start_time" class="form-control"
                                                                value="<?= date('Y-m-d\TH:i', strtotime($b['start_time'])) ?>"
                                                                required>
                                                        </div>

                                                        <div class="col-md-6 mb-3">
                                                            <label>Thời gian kết thúc <span class="text-danger">*</span></label>
                                                            <input type="datetime-local" name="end_time" class="form-control"
                                                                value="<?= date('Y-m-d\TH:i', strtotime($b['end_time'])) ?>"
                                                                required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                                    <button type="submit" class="btn btn-warning">
                                                        <i class="bi bi-save"></i> Lưu thay đổi
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- MODAL XÁC NHẬN HỦY -->
                            <div class="modal fade" id="modalCancel<?= $b['id'] ?>" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header bg-secondary text-white">
                                            <h5 class="modal-title">Xác nhận hủy đặt phòng</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="mb-2"><strong>Phòng:</strong> <?= htmlspecialchars($b['room_name']) ?></p>
                                            <p class="mb-2"><strong>Thời gian:</strong>
                                                <?= date('d/m/Y H:i', strtotime($b['start_time'])) ?> →
                                                <?= date('d/m/Y H:i', strtotime($b['end_time'])) ?>
                                            </p>
                                            <p class="mb-3"><strong>Mục đích:</strong> <?= htmlspecialchars($b['purpose']) ?></p>
                                            <p class="text-danger">
                                                <i class="bi bi-exclamation-triangle"></i>
                                                Bạn có chắc chắn muốn hủy đặt phòng này?
                                            </p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Không</button>
                                            <a href="<?= BASE_URL ?>/bookings/cancel?id=<?= $b['id'] ?>"
                                                class="btn btn-secondary">
                                                <i class="bi bi-x-circle"></i> Xác nhận hủy
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- MODAL XÁC NHẬN DUYỆT -->
                            <?php if (in_array($_SESSION['role'], ['admin']) && $b['status'] === 'pending'): ?>
                                <div class="modal fade" id="modalApprove<?= $b['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-success text-white">
                                                <h5 class="modal-title">Xác nhận duyệt đặt phòng</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="mb-2"><strong>Phòng:</strong> <?= htmlspecialchars($b['room_name']) ?></p>
                                                <p class="mb-2"><strong>Người đặt:</strong> <?= htmlspecialchars($b['user_name']) ?></p>
                                                <p class="mb-2"><strong>Thời gian:</strong>
                                                    <?= date('d/m/Y H:i', strtotime($b['start_time'])) ?> →
                                                    <?= date('d/m/Y H:i', strtotime($b['end_time'])) ?>
                                                </p>
                                                <p class="mb-3"><strong>Mục đích:</strong> <?= htmlspecialchars($b['purpose']) ?></p>
                                                <p class="text-success">
                                                    <i class="bi bi-check-circle"></i>
                                                    Bạn có chắc chắn muốn duyệt đặt phòng này?
                                                </p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy</button>
                                                <a href="<?= BASE_URL ?>/bookings/approve?id=<?= $b['id'] ?>"
                                                    class="btn btn-success">
                                                    <i class="bi bi-check-circle"></i> Xác nhận duyệt
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- MODAL XÁC NHẬN TỪ CHỐI -->
                                <div class="modal fade" id="modalReject<?= $b['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title">Xác nhận từ chối đặt phòng</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="mb-2"><strong>Phòng:</strong> <?= htmlspecialchars($b['room_name']) ?></p>
                                                <p class="mb-2"><strong>Người đặt:</strong> <?= htmlspecialchars($b['user_name']) ?></p>
                                                <p class="mb-2"><strong>Thời gian:</strong>
                                                    <?= date('d/m/Y H:i', strtotime($b['start_time'])) ?> →
                                                    <?= date('d/m/Y H:i', strtotime($b['end_time'])) ?>
                                                </p>
                                                <p class="mb-3"><strong>Mục đích:</strong> <?= htmlspecialchars($b['purpose']) ?></p>
                                                <p class="text-danger">
                                                    <i class="bi bi-exclamation-triangle"></i>
                                                    Bạn có chắc chắn muốn từ chối đặt phòng này?
                                                </p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy</button>
                                                <a href="<?= BASE_URL ?>/bookings/reject?id=<?= $b['id'] ?>"
                                                    class="btn btn-danger">
                                                    <i class="bi bi-x-circle"></i> Xác nhận từ chối
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- MODAL XÁC NHẬN XÓA -->
                            <?php if ($b['user_id'] == $_SESSION['user_id'] || in_array($_SESSION['role'], ['admin'])): ?>
                                <div class="modal fade" id="modalDelete<?= $b['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title">Xác nhận xóa đặt phòng</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="mb-2"><strong>Phòng:</strong> <?= htmlspecialchars($b['room_name']) ?></p>
                                                <p class="mb-2"><strong>Thời gian:</strong>
                                                    <?= date('d/m/Y H:i', strtotime($b['start_time'])) ?> →
                                                    <?= date('d/m/Y H:i', strtotime($b['end_time'])) ?>
                                                </p>
                                                <p class="mb-3"><strong>Mục đích:</strong> <?= htmlspecialchars($b['purpose']) ?></p>
                                                <p class="text-danger">
                                                    <i class="bi bi-exclamation-triangle"></i>
                                                    <strong>Lưu ý:</strong> Hành động này sẽ xóa vĩnh viễn đặt phòng khỏi hệ thống!
                                                </p>
                                                <p class="text-danger">Bạn có chắc chắn muốn xóa?</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy</button>
                                                <a href="<?= BASE_URL ?>/bookings/delete?id=<?= $b['id'] ?>"
                                                    class="btn btn-danger">
                                                    <i class="bi bi-trash"></i> Xác nhận xóa
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
     <div class="mt-5">
        <?php
        $url = BASE_URL . '/bookings';
        $params = [];
        if (!empty($search)) $params['search'] = $search;
        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }
        ?>
        <?= \App\Core\Pagination::render($pagination, $url) ?>
    </div>
</div>

<!-- MODAL ĐẶT PHÒNG LAB -->
<div class="modal fade" id="modalBooking" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Đặt phòng lab</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="<?= BASE_URL ?>/bookings/store">
                <div class="modal-body">
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label>Chọn phòng <span class="text-danger">*</span></label>
                            <select name="room_id" class="form-control" required>
                                <option value="">-- Chọn phòng --</option>

                                <?php
                                $db = \App\Core\Database::getInstance()->getConnection();
                                $rooms = $db->query("SELECT * FROM rooms ORDER BY name")->fetchAll();
                                foreach ($rooms as $r): ?>
                                    <option value="<?= $r['id'] ?>">
                                        <?= htmlspecialchars($r['name']) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Mục đích sử dụng <span class="text-danger">*</span></label>
                            <input type="text" name="purpose" class="form-control"
                                placeholder="VD: Học lập trình PHP" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Thời gian bắt đầu <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="start_time" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Thời gian kết thúc <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="end_time" class="form-control" required>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success">Gửi yêu cầu đặt phòng</button>
                </div>
            </form>

        </div>
    </div>
</div>


<?php $content = ob_get_clean();
require '../app/views/layouts/admin.php'; ?>