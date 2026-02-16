<?php
require_once __DIR__ . "/../../config/database.php";

if ($_GET['form'] == 'edit') {
    $id = $_GET['id'];
    $query = mysqli_query($mysqli, "SELECT * FROM gudang.anandam_employe WHERE id='$id'");
    $data  = mysqli_fetch_assoc($query);
} else {
    $data = ['employe' => '', 'team_id' => '', 'username' => ''];
}
?>

<div class="page-inner">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">
                <?= $_GET['form'] == 'edit' ? 'Edit User' : 'Tambah User' ?>
            </h4>
        </div>

        <form method="POST" action="modules/user/proses_user.php?act=<?= $_GET['form'] ?>">
            <div class="card-body">

                <input type="hidden" name="id" value="<?= $data['id'] ?? '' ?>">

                <div class="form-group">
                    <label>Nama Employe</label>
                    <input type="text" name="employe" class="form-control" value="<?= $data['employe'] ?>" required>
                </div>

                <div class="form-group">
                    <label>Team</label>
                    <input type="text" name="team_id" class="form-control" value="<?= $data['team_id'] ?>" required>
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" value="<?= $data['username'] ?>" required>
                </div>

                <div class="form-group">
                    <label>Password (isi jika ganti)</label>
                    <input type="password" name="password" class="form-control">
                </div>

            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
