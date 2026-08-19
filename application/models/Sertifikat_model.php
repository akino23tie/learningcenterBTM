<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sertifikat_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_kelas()
    {
        $query = $this->db->get('kelas');
        return $query->result();
    }

    public function get_all_sertifikat($type)
    {
        $this->db->where('kategori_kelas', $type);
        $query = $this->db->get('materi');
        return $query->result();
    }
}
?>
