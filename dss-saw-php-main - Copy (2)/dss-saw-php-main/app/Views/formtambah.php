<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Tambah Data Laptop</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Tambah Data</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <form action="/home/simpan" method="post">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="nama_laptop">Nama Laptop</label>
                                <input type="text" name="nama_laptop" class="form-control" placeholder="Masukkan Nama Laptop">
                            </div>
                            <div class="form-group">
                                <label for="jenis_processor">Jenis Processor</label>
                                <input type="text" name="jenis_processor" class="form-control" placeholder="Masukkan Jenis Processor">
                            </div>
                            <div class="form-group">
                                <label for="RAM">RAM</label>
                                <input type="text" name="RAM" class="form-control" placeholder="Masukkan Kapasitas RAM">
                            </div>
                            <div class="form-group">
                                <label for="tipe_harddisk">Tipe Harddisk</label>
                                <input type="text" name="tipe_harddisk" class="form-control" placeholder="Masukkan Tipe Harddisk">
                            </div>
                            <div class="form-group">
                                <label for="kapasitas_harddisk">Kapasitas Harddisk</label>
                                <input type="text" name="kapasitas_harddisk" class="form-control" placeholder="Masukkan Kapasitas Harddisk">
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
