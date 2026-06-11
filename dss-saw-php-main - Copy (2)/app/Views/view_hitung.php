<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>SPK Bantuan UMKM</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Perhitungan</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card-body">
                        <p>[Note: B = Benefit, C = Cost]</p>
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Keterangan</th>
                                    <th>C1 - Jenis Usaha [C] | min</th>
                                    <th>C2 - Jumlah Pekerja [B] | max</th>
                                    <th>C3 - Modal Usaha [B] | max</th>
                                    <th>C4 - Jum [B] | max</th>
                                    <th>C5 - Mo [B] | max</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th>Nilai Max/Min Kriteria</th>
                                    <td><?= $dataMb['maxminK1'] ?></td>
                                    <td><?= $dataMb['maxminK2'] ?></td>
                                    <td><?= $dataMb['maxminK3'] ?></td>
                                    <td><?= $dataMb['maxminK4'] ?></td>
                                    <td><?= $dataMb['maxminK5'] ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
