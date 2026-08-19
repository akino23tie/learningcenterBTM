<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Hcd_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        // Load library atau helper yang diperlukan
        $this->load->database();
    }

    public function simpan_materi($id_pegawai,$judul, $kategori_kelas, $file_pdf, $file_video,$kkm) {

        // Simpan data materi ke dalam database
        $data = array(
            'id_pegawai' => $id_pegawai,
            'judul' => $judul,
            'kategori_kelas'=> $kategori_kelas,
            'tanggal_input' => date('Y-m-d H:i:s'), // Contoh penggunaan tanggal saat ini
            'file_pdf' => $file_pdf,
            'file_video' => $file_video,
            'kkm' => $kkm,
        );

        $this->db->insert('materi', $data); 
    }

    public function get_all_materi_kedisiplinan($type)
    {
        $this->db->where('kategori_kelas', $type);
        $query = $this->db->get('materi');
        return $query->result();
    }

    public function getMateriById($id) {
        return $this->db->get_where('materi', array('id_materi' => $id))->row();
    }
    
    // public function update_materi($id_materi, $id_pegawai, $judul, $kategori_kelas, $file_pdf = null, $file_video = null) {
    //     $data = array(
    //         'id_pegawai' => $id_pegawai,
    //         'judul' => $judul,
    //         'kategori_kelas' => $kategori_kelas
    //     );
    
    //     if ($file_pdf) {
    //         $data['file_pdf'] = $file_pdf;
    //     }
    //     if ($file_video) {
    //         $data['file_video'] = $file_video;
    //     }
    
    //     $this->db->where('id_materi', $id_materi);
    //     $this->db->update('materi', $data);
    // }

    public function updateMateri($id, $data) {
        $this->db->where('id_materi', $id);
        $this->db->update('materi', $data);
    }
    

    public function hapusMateri_byid($id) {
        $this->db->where('id_materi', $id);
        return $this->db->delete('materi'); // Ganti dengan nama tabel Anda
    }

    public function hapusBerita_byid($id) {
        $this->db->where('id_berita', $id);
        return $this->db->delete('berita'); // Ganti dengan nama tabel Anda
    }

    public function get_berita_by_id($id_berita) {
        $this->db->where('id_berita', $id_berita);
        return $this->db->get('berita')->result_array();
    }

    public function update_berita($id_berita, $data) {
        $this->db->where('id_berita', $id_berita);
        $this->db->update('berita', $data);
    }

    
    public function input_soal($data) {
        $this->db->insert('post_test', $data);
    }
    public function input_soal_batch($data) {
        $this->db->insert_batch('post_test', $data);  // Ganti 'soal_table' dengan nama tabel Anda
    }

    public function hapusSoal_byid($id)
    {
        return $this->db->where('id_posttest', $id)->delete('post_test');
    }

    public function update_soal($id_posttest, $data) {
        $this->db->where('id_posttest', $id_posttest);
        $this->db->update('post_test', $data);
    }
    

    public function simpan_sertifikat( $id_pegawai, $judul_materi, $file_name) {
        // Simpan data sertifikat ke dalam database
        $data = array(
            'id_pegawai' => $id_pegawai,
            'tgl_input' => date('Y-m-d H:i:s'), 
            'judul_materi' => $judul_materi,
            'file_sertif' => $file_name
        );
        $this->db->insert('sertifikat', $data);
    }

    public function simpan_teacher($data) {
        return $this->db->insert('teacher', $data);
    }

    public function simpan_akun($data) {
        return $this->db->insert('pegawai', $data);
    }

    public function get_teacher() {

        $this->db->select('id_teacher, namaLengkap, jenisKelamin, password, emailPegawai, kategoriKelas');
        $query = $this->db->get('teacher');
        return $query->result_array();
    }

    public function get_akun() {
        $query = $this->db->get('pegawai'); // Pastikan tabel 'pegawai' sesuai
        return $query->result_array();
    }

    public function deleteAkunById($id)
    {
        return $this->db->where('id_pegawai', $id)->delete('pegawai');
    }

    public function update_akun($id_pegawai, $akun_data) {
        $this->db->where('id_pegawai', $id_pegawai);
        return $this->db->update('pegawai', $akun_data);
    }
    

    public function update_teacher($id_teacher, $teacher_data) {
        $this->db->where('id_teacher', $id_teacher);
        return $this->db->update('teacher', $teacher_data);
    }
    

    public function deleteTeacherById($id)
    {
        return $this->db->where('id_teacher', $id)->delete('teacher');
    }

    public function updateTeacher($id, $data) {
        $this->db->where('id_teacher', $id);
        return $this->db->update('teacher', $data);
    }

    public function getKategoriKelas() {
        $query = $this->db->get('kelas'); // Replace 'class_categories' with your table name
        return $query->result();
    }

    public function insert_kelas($data)
    {
        return $this->db->insert('kelas', $data);
    }

    public function deleteKelasById($id)
    {
        return $this->db->where('id_kelas', $id)->delete('kelas');
    }

    public function get_all_kelas()
    {
        $query = $this->db->get('kelas');
        return $query->result();
    }

    public function get_kelas_by_id($id_kelas)
    {
        $this->db->where('id_kelas', $id_kelas);
    $query = $this->db->get('kelas');

    // Debugging output
    // var_dump($this->db->last_query()); // Menampilkan query terakhir untuk debug

    return $query->result();
    }

    // public function get_kelas_by_id($id_kelas) {
    //     $this->db->where('id_kelas', $id_kelas);
    //     $query = $this->db->get('kelas'); // Nama tabel yang sesuai
    //     return $query->result();
    // }

    public function insert_berita($data)
    {
        return $this->db->insert('berita', $data);
    }

    public function get_all_berita()
    {
        $query = $this->db->get('berita');
        return $query->result();
    }

    

    ///ini adalaha model untuk postest
    public function lihat_soal_by_materi_id($id){
        $this->db->where('materi_id', $id);
        $query = $this->db->get('post_test');
        return $query->result();
    }
    
}
?>
