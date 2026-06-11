<?php 
namespace App\Models;
use CodeIgniter\Model;

class datakonversi_model extends Model
{
    protected $table = 'konversi_penilaian';
 
    function __construct()
    {
        $this->db = db_connect();
    }

    // Fungsi untuk menampilkan semua data
    function tampilkonversi()
    {
        $dataquery = $this->db->query("SELECT * FROM konversi_penilaian");
        return $dataquery->getResult();
    }

    // Fungsi untuk mendapatkan nilai max/min untuk normalisasi
    function tampilminmax()
    {
        // C1 menggunakan MIN, selebihnya menggunakan MAX
        $dataquery1 = $this->db->query("
            SELECT 
                min(C1) as maxminK1,  -- C1 menggunakan MIN
                max(C2) as maxminK2,  -- C2 menggunakan MAX
                max(C3) as maxminK3,  -- C3 menggunakan MAX
                max(C4) as maxminK4,  -- C4 menggunakan MAX
                max(C5) as maxminK5   -- C5 menggunakan MAX
            FROM konversi_penilaian
        ");
        return $dataquery1->getResult();
    }
}
