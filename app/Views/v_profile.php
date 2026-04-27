<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<section class="section profile">
  <div class="row">
    <div class="col-xl-4">

      <div class="card">
        <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
          <img src="<?= base_url()?>NiceAdmin/assets/img/profile-img.jpg" alt="Profile" class="rounded-circle">
          <h2><?= esc(session()->get('username')) ?></h2>
          <h3><?= esc(session()->get('role')) ?></h3>
        </div>
      </div>

    </div>

    <div class="col-xl-8">
      <div class="card">
        <div class="card-body pt-3">

          <h5 class="card-title">Profil Pengguna</h5>

          <div class="row mb-2">
            <div class="col-lg-3 col-md-4 label fw-bold">Username</div>
            <div class="col-lg-9 col-md-8"><?= esc(session()->get('username')) ?></div>
          </div>

          <div class="row mb-2">
            <div class="col-lg-3 col-md-4 label fw-bold">Role</div>
            <div class="col-lg-9 col-md-8"><?= esc(session()->get('role')) ?></div>
          </div>

          <div class="row mb-2">
            <div class="col-lg-3 col-md-4 label fw-bold">Email</div>
            <div class="col-lg-9 col-md-8"><?= esc(session()->get('email')) ?></div>
          </div>

          <div class="row mb-2">
            <div class="col-lg-3 col-md-4 label fw-bold">Waktu Login</div>
            <div class="col-lg-9 col-md-8"><?= esc(session()->get('loginTime')) ?></div>
          </div>

          <div class="row mb-2">
            <div class="col-lg-3 col-md-4 label fw-bold">Status Login</div>
            <div class="col-lg-9 col-md-8">
              <?= session()->get('isLoggedIn') ? 'Sudah Login' : 'Belum Login' ?>
            </div>
          </div>

        </div>
      </div>
    </div>

  </div>
</section>

<?= $this->endSection() ?>