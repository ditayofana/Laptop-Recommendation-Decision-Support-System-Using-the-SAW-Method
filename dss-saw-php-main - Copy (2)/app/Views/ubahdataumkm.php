<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Ubah Data UMKM</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Ubah Data</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    
                    <form action="<?= site_url('/home/update/' . $dataUmkm['id_umkm']) ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="nama_usaha">Nama Usaha:</label>
                                <input type="text" name="nama_usaha" class="form-control" placeholder="Masukkan Nama Usaha" value="<?= old('nama_usaha', $dataUmkm['nama_usaha']) ?>" required>
                                
                            </div>
                            <div class="form-group">
                                <label for="nama_pimpinan">Nama Pimpinan:</label>
                                <input type="text" name="nama_pimpinan" class="form-control" placeholder="Masukkan Nama Pimpinan" value="<?= old('nama_pimpinan', $dataUmkm['nama_pimpinan']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="jalan">Jalan:</label>
                                <input type="text" name="jalan" class="form-control" placeholder="Masukkan Alamat Jalan" value="<?= old('jalan', $dataUmkm['jalan']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="desa">Desa:</label>
                                <input type="text" name="desa" class="form-control" placeholder="Masukkan Desa" value="<?= old('desa', $dataUmkm['desa']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="kecamatan">Kecamatan:</label>
                                <input type="text" name="kecamatan" class="form-control" placeholder="Masukkan Kecamatan" value="<?= old('kecamatan', $dataUmkm['kecamatan']) ?>" required>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<?= $this->endSection() ?>
