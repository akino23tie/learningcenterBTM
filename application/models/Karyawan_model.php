<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Karyawan_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_berita()
    {
        $query = $this->db->get('berita');
        return $query->result();
    }

    public function get_all_kelas()
    {
        $query = $this->db->get('kelas');
        return $query->result();
    }

    public function simpan_jawaban($jawaban_data) {
        // Asumsikan tabel database bernama 'posttest_jawaban'
        $this->db->insert_batch('jawaban_soal', $jawaban_data);
    }
}
?>
