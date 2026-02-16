<?php
require_once __DIR__ . "/../../config/database.php";
?>

<div class="page-inner mt-1">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Manajemen User</h4>
            <a href="?module=form_user&form=add" class="btn btn-primary btn-sm">
                Add User
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Employe</th>
                            <th>Status</th>
                            <th class="text-center">Device</th>
                            <th class="text-center" style="width: 120px;">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $query = mysqli_query($mysqli, "
                            SELECT 
                                e.id,
                                e.employe,
                                COUNT(us.id) AS device_count
                            FROM gudang.anandam_employe e
                            LEFT JOIN user_sessions us 
                                ON us.user_id = e.id
                                AND us.is_active = 1
                                AND us.last_activity >= NOW() - INTERVAL 5 MINUTE
                            GROUP BY e.id
                            ORDER BY e.employe ASC
                        ");

                        while ($data = mysqli_fetch_assoc($query)) {
                            $online = $data['device_count'] > 0;
                        ?>
                            <tr>
                                <td><?= $data['employe'] ?></td>

                                <td>
                                    <?= $online
                                        ? '<span class="badge badge-success">Online</span>'
                                        : '<span class="badge badge-secondary">Offline</span>' ?>
                                </td>

                                <td class="text-center">
                                    <?= $data['device_count'] ?> device
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center">
                                        <a href="?module=form_user&form=edit&id=<?= $data['id'] ?>"
                                        class="btn btn-warning btn-sm px-3 mr-2">
                                            Edit
                                        </a>

                                        <a href="modules/user/proses_user.php?act=delete&id=<?= $data['id'] ?>"
                                        class="btn btn-danger btn-sm px-3"
                                        onclick="return confirm('Hapus user ini?')">
                                            Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>
