<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Hasil Matriks Normalisasi</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Perhitungan Normalisasi</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card-body">
                        <p>[Note: B = Benefit, C = Cost]</p>
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Laptop</th>
                                    <th>N1 - Jenis Usaha [C]</th>
                                    <th>N2 - Jumlah Pekerja [B]</th>
                                    <th>N3 - Modal Usaha [B]</th>
                                    <th>N4 - Kriteria 4 [B]</th>
                                    <th>N5 - Kriteria 5 [B]</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                foreach ($dataMb['all'] as $row) {
                                    // Ambil nilai MIN/MAX dari hasil query model
                                    $minC1 = $dataMb['maxmin']->minC1;
                                    $maxC2 = $dataMb['maxmin']->maxC2;
                                    $maxC3 = $dataMb['maxmin']->maxC3;
                                    $maxC4 = $dataMb['maxmin']->maxC4;
                                    $maxC5 = $dataMb['maxmin']->maxC5;

                                    // Hitung nilai normalisasi
                                    $N1 = $row->C1 ? round($minC1 / $row->C1, 2) : '-'; // Cost (min)
                                    $N2 = $row->C2 ? round($row->C2 / $maxC2, 2) : '-'; // Benefit (max)
                                    $N3 = $row->C3 ? round($row->C3 / $maxC3, 2) : '-'; // Benefit (max)
                                    $N4 = $row->C4 ? round($row->C4 / $maxC4, 2) : '-'; // Benefit (max)
                                    $N5 = $row->C5 ? round($row->C5 / $maxC5, 2) : '-'; // Benefit (max)
                                    ?>

                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= $row->nama_laptop; ?></td>
                                        <td><?= $N1; ?></td>
                                        <td><?= $N2; ?></td>
                                        <td><?= $N3; ?></td>
                                        <td><?= $N4; ?></td>
                                        <td><?= $N5; ?></td>
                                    </tr>

                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
