<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="row">

    <!-- FAQ Kiri -->
    <div class="col-lg-6">

        <div class="card basic">
            <div class="card-body">

                <h5 class="card-title">Basic Questions</h5>

                <div>
                    <h6>1. Apa itu halaman FAQ?</h6>

                    <p>
                        FAQ adalah halaman yang berisi kumpulan pertanyaan
                        dan jawaban yang sering ditanyakan pengguna.
                    </p>
                </div>

                <div class="pt-2">
                    <h6>2. Apakah website ini responsive?</h6>

                    <p>
                        Ya, website menggunakan template NiceAdmin berbasis
                        Bootstrap 5 sehingga responsive.
                    </p>
                </div>

                <div class="pt-2">
                    <h6>3. Apakah data bisa diubah?</h6>

                    <p>
                        Data dapat diubah melalui controller dan database
                        menggunakan CodeIgniter 4.
                    </p>
                </div>

            </div>
        </div>

        <!-- FAQ Group 1 -->
        <div class="card">
            <div class="card-body">

                <h5 class="card-title">Tentang Website</h5>

                <div class="accordion accordion-flush" id="faq-group-1">

                    <div class="accordion-item">

                        <h2 class="accordion-header">

                            <button class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faq1">

                                Bagaimana cara login?
                            </button>

                        </h2>

                        <div id="faq1"
                             class="accordion-collapse collapse"
                             data-bs-parent="#faq-group-1">

                            <div class="accordion-body">
                                Login dapat dilakukan menggunakan username
                                dan password yang telah didaftarkan.
                            </div>

                        </div>
                    </div>

                    <div class="accordion-item">

                        <h2 class="accordion-header">

                            <button class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faq2">

                                Apakah website dapat dibuka di HP?
                            </button>

                        </h2>

                        <div id="faq2"
                             class="accordion-collapse collapse"
                             data-bs-parent="#faq-group-1">

                            <div class="accordion-body">
                                Ya, website dapat dibuka melalui smartphone,
                                tablet, maupun desktop.
                            </div>

                        </div>
                    </div>

                </div>

            </div>
        </div>

    </div>

    <!-- FAQ Kanan -->
    <div class="col-lg-6">

        <div class="card">
            <div class="card-body">

                <h5 class="card-title">Informasi Layanan</h5>

                <div class="accordion accordion-flush" id="faq-group-2">

                    <div class="accordion-item">

                        <h2 class="accordion-header">

                            <button class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faq3">

                                Bagaimana cara menghubungi admin?
                            </button>

                        </h2>

                        <div id="faq3"
                             class="accordion-collapse collapse"
                             data-bs-parent="#faq-group-2">

                            <div class="accordion-body">
                                Anda dapat menghubungi admin melalui
                                halaman contact.
                            </div>

                        </div>
                    </div>

                    <div class="accordion-item">

                        <h2 class="accordion-header">

                            <button class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faq4">

                                Apakah data pengguna aman?
                            </button>

                        </h2>

                        <div id="faq4"
                             class="accordion-collapse collapse"
                             data-bs-parent="#faq-group-2">

                            <div class="accordion-body">
                                Seluruh data pengguna disimpan dalam database
                                dan dikelola oleh sistem.
                            </div>

                        </div>
                    </div>

                </div>

            </div>
        </div>

    </div>

</div>

<?= $this->endSection() ?>