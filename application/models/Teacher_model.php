<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Teacher_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        // Load library atau helper yang diperlukan
        $this->load->database();
    }

    public function simpan_materi_t($id_pegawai,$judul, $kategori_kelas, $file_pdf, $file_video) {

        // Simpan data materi ke dalam database
        $data = array(
            'id_pegawai' => $id_pegawai,
            'judul' => $judul,
            'kategori_kelas'=> $kategori_kelas,
            'tanggal_input' => date('Y-m-d H:i:s'), // Contoh penggunaan tanggal saat ini
            'file_pdf' => $file_pdf,
            'file_video' => $file_video
        );

        $this->db->insert('materi', $data); 
    }

    public function input_soal($data) {
        $this->db->insert('post_test', $data);
    }

    public function getTeachers() {
        // Mengambil data teacher dari database
        // Contoh query: $this->db->get('teachers')->result_array();
        return $teachers;
    }

    public function getTeacherById($id) {
        return $this->db->get_where('teacher', ['id_teacher' => $id])->row_array();
    }

    public function get_all_berita()
    {
        $query = $this->db->get('berita');
        return $query->result();
    }

    public function lihat_soal_by_materi_id($id){
        $this->db->where('materi_id', $id);
        $query = $this->db->get('post_test');
        return $query->result();
    }

    public function get_all_materi($type,$id)
    {
        $this->db->where('kategori_kelas', $type);
        $this->db->where('id_pegawai', $id);
        $query = $this->db->get('materi');
        return $query->result();
    }
    
    public function getKategoriKelas() {
        $query = $this->db->get('kelas'); // Replace 'class_categories' with your table name
        return $query->result();
    }
    
    public function getMateriById($id) {
        return $this->db->get_where('materi', array('id_materi' => $id))->row();
    }

    public function updateMateri($id, $data) {
        $this->db->where('id_materi', $id);
        $this->db->update('materi', $data);
    }

    public function hapusMateri_byid($id) {
        $this->db->where('id_materi', $id);
        return $this->db->delete('materi'); // Ganti dengan nama tabel Anda
    }

    public function hapusSoal_byid($id)
    {
        return $this->db->where('id_posttest', $id)->delete('post_test');
    }
    public function update_teacher($id_teacher, $data) {
        // Validasi jika $id_pegawai dan $data tidak kosong

        // Update data pengguna berdasarkan id_pegawai
        $this->db->where('id_teacher ', $id_teacher);
        $result = $this->db->update('teacher', $data);

        // Kembalikan hasil update
        return $result;
    }

}
?>
