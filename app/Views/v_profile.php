<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">

    <!-- FOTO PROFIL -->
    <div class="col-lg-4">

        <div class="card shadow-sm">

            <div class="card-body text-center p-4">

                <img src="<?= base_url('NiceAdmin/assets/img/profile-img.jpg') ?>"
                     alt="Profile"
                     class="rounded-circle mb-3"
                     width="140">

                <h4 class="mb-2">
                    <?= session()->get('username') ?>
                </h4>

                <span class="badge bg-primary">
                    <?= ucfirst(session()->get('role')) ?>
                </span>

            </div>

        </div>

    </div>

    <!-- INFORMASI PROFIL -->
    <div class="col-lg-8">

        <div class="card shadow-sm">

            <div class="card-header">
                <h5 class="mb-0">
                    Informasi Profil
                </h5>
            </div>

            <div class="card-body p-4">

                <table class="table table-borderless">

                    <tr>
                        <th width="180">Username</th>
                        <td><?= session()->get('username') ?></td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td><?= session()->get('email') ?></td>
                    </tr>

                    <tr>
                        <th>Role</th>
                        <td><?= ucfirst(session()->get('role')) ?></td>
                    </tr>

                </table>

            </div>

        </div>

    </div>

</div>

<?= $this->endSection() ?>