<?php
namespace App\Models;

use CodeIgniter\Model;
use App\Models\datanormalisasi_model; // Pastikan model normalisasi diimport

class dataperankingan_model extends Model
{
    protected $table = 'konversi_penilaian';

    function __construct()
    {
        $this->db = db_connect();
        $this->normalisasiModel = new datanormalisasi_model(); // Inisialisasi model normalisasi
    }

    public function perhitunganPerankingan()
    {
        // Ambil hasil normalisasi dari model normalisasi
        $normalisasiData = $this->normalisasiModel->tampilnormalisasi()['all'];

        // Bobot per kriteria
        $bobot = [
            'C1' => 0.30,
            'C2' => 0.25,
            'C3' => 0.20,
            'C4' => 0.15,
            'C5' => 0.10
        ];

        $perankingan = [];

        // Proses perhitungan untuk setiap laptop
        foreach ($normalisasiData as $data) {
            $total = 0;
            $total += $data->C1 * $bobot['C1']; // Jenis Usaha
            $total += $data->C2 * $bobot['C2']; // Jumlah Pekerja
            $total += $data->C3 * $bobot['C3']; // Modal Usaha
            $total += $data->C4 * $bobot['C4']; // Kriteria 4
            $total += $data->C5 * $bobot['C5']; // Kriteria 5

            // Masukkan hasil ke dalam array perangkingan
            $perankingan[] = [
                'nama_laptop' => $data->nama_laptop,
                'C1' => round($data->C1 * $bobot['C1'], 3),
                'C2' => round($data->C2 * $bobot['C2'], 3),
                'C3' => round($data->C3 * $bobot['C3'], 3),
                'C4' => round($data->C4 * $bobot['C4'], 3),
                'C5' => round($data->C5 * $bobot['C5'], 3),
                'total' => round($total, 3) // Total nilai
            ];
        }

        // Urutkan berdasarkan total nilai secara descending
        usort($perankingan, function ($a, $b) {
            return $b['total'] <=> $a['total'];
        });

        return $perankingan;
    }
}
