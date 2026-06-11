<?php 

namespace App\Models;

use CodeIgniter\Model;

class datakeputusan_model extends Model
{
    protected $table = 'konversi_penilaian';

    function __construct()
    {
        $this->db = db_connect();
    }

    function tampilkeputusan()
    {
        // Mengambil nilai maksimum atau minimum untuk kriteria
        $dataquery1 = $this->db->query("
            SELECT 
                MIN(nilai_bobot) AS maxminK1 
            FROM konversi_penilaian WHERE kode_kriteria='C1'
        ")->getRow();

        $dataquery2 = $this->db->query("
            SELECT 
                MAX(nilai_bobot) AS maxminK2 
            FROM konversi_penilaian WHERE kode_kriteria='C2'
        ")->getRow();

        $dataquery3 = $this->db->query("
            SELECT 
                MAX(nilai_bobot) AS maxminK3 
            FROM konversi_penilaian WHERE kode_kriteria='C3'
        ")->getRow();

        $dataquery4 = $this->db->query("
            SELECT 
                MAX(nilai_bobot) AS maxminK4 
            FROM konversi_penilaian WHERE kode_kriteria='C4'
        ")->getRow();

        $dataquery5 = $this->db->query("
            SELECT 
                MAX(nilai_bobot) AS maxminK5 
            FROM konversi_penilaian WHERE kode_kriteria='C5'
        ")->getRow();

        return array(
            'maxminK1' => $dataquery1->maxminK1,
            'maxminK2' => $dataquery2->maxminK2,
            'maxminK3' => $dataquery3->maxminK3,
            'maxminK4' => $dataquery4->maxminK4,
            'maxminK5' => $dataquery5->maxminK5,
        );
    }
}
