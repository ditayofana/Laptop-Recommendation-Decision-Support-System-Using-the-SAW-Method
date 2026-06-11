<?php 
namespace App\Models;
use CodeIgniter\Model;

class dataperankingan_model extends Model
{
    protected $table = 'konversi_penilaian';

    function __construct()
    {
        $this->db = db_connect();
    }

    function tampilranking()
    {
        // Ambil nilai max/min untuk semua kriteria
        $dataquery1 = $this->db->query("
            SELECT 
                min(C1) as maxminK1, 
                max(C2) as maxminK2, 
                max(C3) as maxminK3, 
                max(C4) as maxminK4, 
                max(C5) as maxminK5 
            FROM konversi_penilaian
        ");
        $rdataquery1 = $dataquery1->getResult();

        // Ambil semua data konversi penilaian
        $dataquery2 = $this->db->query("SELECT * FROM konversi_penilaian");
        $rdataquery2 = $dataquery2->getResult();

        // Proses ambil bobot untuk semua kriteria
        $dataquery3 = $this->db->query("SELECT nilai_kriteria FROM data_kriteria WHERE kode_kriteria='C1'");
        $rdataquery3 = $dataquery3->getResult();

        $dataquery4 = $this->db->query("SELECT nilai_kriteria FROM data_kriteria WHERE kode_kriteria='C2'");
        $rdataquery4 = $dataquery4->getResult();

        $dataquery5 = $this->db->query("SELECT nilai_kriteria FROM data_kriteria WHERE kode_kriteria='C3'");
        $rdataquery5 = $dataquery5->getResult();

        $dataquery6 = $this->db->query("SELECT nilai_kriteria FROM data_kriteria WHERE kode_kriteria='C4'");
        $rdataquery6 = $dataquery6->getResult();

        $dataquery7 = $this->db->query("SELECT nilai_kriteria FROM data_kriteria WHERE kode_kriteria='C5'");
        $rdataquery7 = $dataquery7->getResult();
        
        // Mengembalikan hasil sebagai array
        return array(
            'maxmin' => $rdataquery1, 
            'all' => $rdataquery2,
            'B1' => $rdataquery3,
            'B2' => $rdataquery4,
            'B3' => $rdataquery5,
            'B4' => $rdataquery6,
            'B5' => $rdataquery7
        );
    }
}
