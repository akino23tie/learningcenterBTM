<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Materi_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        // Load database
        $this->load->database();
    }

    // Function to get all videos
    public function getVideos($kategori) {
        // Use query bindings to prevent SQL injection
        $query = $this->db->query('SELECT * FROM materi WHERE kategori_kelas = ? ', array($kategori));
        return $query->result_array();
    }

    // Function to get all PDFs based on category
    public function getPdf($kategori) {
        // Use query bindings to prevent SQL injection
        $query = $this->db->query('SELECT * FROM materi WHERE kategori_kelas = ?', array($kategori));
        return $query->result_array();
    }
    public function getPostTest($kategori){
        $query = $this->db->query('SELECT * FROM materi WHERE kategori_kelas = ?', array($kategori));
        return $query->result_array();
    }
    public function getMateri($id_materi) {
        $query = $this->db->get_where('materi', array('id_materi' => $id_materi));
        return $query->row(); // Mengembalikan satu baris sebagai objek
    }

    public function getPdfsById($id){
        $query = $this->db->query('SELECT * FROM materi WHERE id_materi = ? ', array($id));
        return $query->result_array();
    }
    
    public function tambahNilai($id_pegawai, $id_materi, $tgl_input, $nilai,$status) {
        $data = array(
                'id_pegawai' => $id_pegawai,
                'id_materi' => $id_materi,
                'tgl_input' => $tgl_input,
                'nilai' => $nilai,
                'status' => $status
        );
        $this->db->insert('nilai', $data);
    }
    public function simpan_notif($id_pegawai, $pesan_notif) {
        $data = array(
            'id_pegawai' => $id_pegawai,
            'pesan_notif' => $pesan_notif,
            'tgl_input' => date('Y-m-d H:i:s'), // Menggunakan format tanggal dan waktu yang benar
            'status' => 0
        );
        $query = $this->db->insert('notifikasi', $data);
        return $query; // Menambahkan return agar bisa mengetahui status insert (sukses/gagal)
    }
    // public function get_pdf() {
    //     $this->db->select('id_materi, judul, file_pdf');
    //     $this->db->where('file_pdf', 'pdf');
    //     $query = $this->db->get('materi');
    //     return $query->result_array();
    // }

    // public function get_pdf_by_id($id) {
    //     $this->db->select('file_pdf');
    //     $this->db->where('id_materi', $id);
    //     $query = $this->db->get('materi');
    //     return $query->row_array();
    // }

    
    public function getVideosById($id){
        $query = $this->db->query('SELECT * FROM materi WHERE id_materi = ?  ', array($id));
        return $query->result_array();
    }

    // public function getVideosById($idVidio, $kategoriKelas) {
    //     $this->db->where('id_materi', $idVidio);
    //     $this->db->where('file_video', $kategoriKelas); // Filter berdasarkan kategori kelas
    //     $query = $this->db->get('materi');
    //     return $query->result();
    // }

}
?>
