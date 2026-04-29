<?php $this->extend('layout') ?>

<?php $this->section('content') ?>

<div class="card border-0 bg-light p-4">
    <h6 class="fw-bold text-primary mb-4">
        <i class="bi bi-info-circle me-2"></i>Profile Information
    </h6>

    <table class="table table-borderless mb-0" style="max-width:550px;">
        <tbody>
            <tr>
                <td class="fw-semibold text-primary" style="width:130px;">Username</td>
                <td>
                    <?= esc($username) ?>
                    <span class="badge bg-warning text-dark ms-1"><?= esc($role) ?></span>
                </td>
            </tr>
            <tr>
                <td class="fw-semibold text-primary">Email</td>
                <td>
                    <a href="mailto:<?= esc($email) ?>" class="text-decoration-none text-success">
                        <?= esc($email) ?>
                    </a>
                </td>
            </tr>
            <tr>
                <td class="fw-semibold text-primary">Login Time</td>
                <td><?= esc($login_time) ?></td>
            </tr>
            <tr>
                <td class="fw-semibold text-primary">Status</td>
                <td>
                    <?php if ($isLoggedIn): ?>
                        <span class="badge bg-success">
                            <i class="bi bi-check-circle-fill me-1"></i>Sudah Login
                        </span>
                    <?php else: ?>
                        <span class="badge bg-danger">
                            <i class="bi bi-x-circle-fill me-1"></i>Belum Login
                        </span>
                    <?php endif; ?>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<?php $this->endSection() ?>
