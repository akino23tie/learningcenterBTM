<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Teacher extends CI_Controller {

    public function __construct() {
		parent::__construct();
		$this->load->model('Teacher_model');
	}

    public function posttest_t()
	{
        $id_materi = $_GET['materi_id'];
        $kategori_kelas  = $_GET['kategori_kelas'];
        $data['data_soal'] = $this->Teacher_model->lihat_soal_by_materi_id($id_materi);
        $data['id_materi'] = $id_materi;
        $data['kategori_kelas'] = $kategori_kelas;
        $this->load->view('layout/teacher_header');
		$this->load->view('teacher/posttest_teacher',$data);
	}

	public function simpan_soal_t() {
        // Mengambil ID Pegawai dari sesi
        $idPegawai = $this->session->userdata('user_id');
    
        // Mengambil data input dari form
        $soal = $this->input->post('soal');
        $option_a = $this->input->post('option_a');
        $option_b = $this->input->post('option_b');
        $option_c = $this->input->post('option_c');
        $option_d = $this->input->post('option_d');
        $kuncijawab = $this->input->post('kuncijawab');
        $id_materi = $this->input->post('id_materi');
        $kategori_kelas = $this->input->post('kategori_kelas');
    
        // Pastikan variabel adalah array dan memiliki panjang yang sama
        
        $data = array(
            'id_pegawai' => $idPegawai, // Menyimpan idPegawai bersama data soal
            'materi_id' =>  $id_materi,
                    'tgl_input' => date('Y-m-d H:i:s'),
                    'soal' => $soal,
                    'option_a' => $option_a,
                    'option_b' => $option_b,
                    'option_c' => $option_c,
                    'option_d' => $option_d,
                    'kuncijawab' => $kuncijawab,
                    'kategori_kelas' => $kategori_kelas
            );
                $this->Teacher_model->input_soal($data);
            
            redirect('Teacher/posttest_t?materi_id=' . $id_materi.'&kategori_kelas='.$kategori_kelas);
       
    }

    public function hapus_soal_t($id) {
        $materi_id =$_GET['materi_id'];
        // Call model function to delete teacher by id
        if ($this->Teacher_model->hapusSoal_byid($id)) {
            // Set success message
            $this->session->set_flashdata('success', 'Materi deleted successfully.');
        } else {
            // Set error message
            $this->session->set_flashdata('error', 'Failed to delete materi.');
        }
    
        // Redirect to the teacher list page
        redirect('teacher/posttest_t?materi_id=' . $materi_id.'&kategori_kelas='.$kategori_kelas);
    }

	public function materi_t()
	{
        $this->load->view('layout/teacher_header');
		$this->load->view('teacher/materi_teacher');
	}

    public function upload_materi_t()
	{
        $data['kelas'] = $this->Teacher_model->getKategoriKelas();
        $this->load->view('layout/teacher_header');
		$this->load->view('teacher/materi_teacher');

	}

    public function upload_materi_t2(){
        $id_pegawai = $this->session->userdata('user_id');
        $judul = $this->input->post('judul');
        $kategoriMateri = $this->session->userdata('kategoriKelas');
        // Get file names and generate unique names
        $file_pdf = $_FILES['file_pdf']['name'];
        $file_video = $_FILES['file_video']['name'];
    
        $unique_pdf_name = time() . '_' . uniqid() . '_' . $file_pdf;
        $unique_video_name = time() . '_' . uniqid() . '_' . $file_video;
    
        // Configuration for PDF upload
        $configPdf['upload_path'] = './assets/materi/pdf/';
        $configPdf['allowed_types'] = 'pdf';
        $configPdf['max_size'] = 1000000000; // Set maximum file size (in KB)
        $configPdf['file_name'] = $unique_pdf_name;
    
        // Configuration for Video upload
        $configVideo['upload_path'] = './assets/materi/Video/';
        $configVideo['allowed_types'] = 'mp4';
        $configVideo['max_size'] = 1000000000; // Set maximum file size (in KB)
        $configVideo['file_name'] = $unique_video_name;
    
        $this->load->library('upload');
    
        // Handle PDF upload
        $this->upload->initialize($configPdf);
        if (!$this->upload->do_upload('file_pdf')) {
            // If upload fails, display error
            $error = $this->upload->display_errors();
            echo "PDF upload error: " . $error;
            return;
        } else {
            // If upload succeeds, get the uploaded file data
            $file_pdf_data = $this->upload->data();
        }
    
        // Handle Video upload
        $this->upload->initialize($configVideo);
        if (!$this->upload->do_upload('file_video')) {
            // If upload fails, display error
            $error = $this->upload->display_errors();
            echo "Video upload error: " . $error;
            return;
        } else {
            // If upload succeeds, get the uploaded file data
            $file_video_data = $this->upload->data();
        }
    
        // Save the data if both uploads were successful
        if (isset($file_pdf_data) && isset($file_video_data)) {
            $this->Teacher_model->simpan_materi_t($id_pegawai, $judul, $kategoriMateri, $file_pdf_data['file_name'], $file_video_data['file_name']);
            redirect('/Teacher/tambah_materi_t');
        }
    }

    public function hapus_materi_t() {
        // Gunakan $this->input->get untuk mengambil data input
        $materi_id = $this->input->get('materi_id');
        $kategori_kelas = $this->input->get('kategori_kelas');
        
        // Panggil fungsi model untuk menghapus materi berdasarkan id
        if ($this->Teacher_model->hapusMateri_byid($materi_id)) {
            // Set pesan sukses
            $this->session->set_flashdata('success', 'Materi berhasil dihapus.');
        } else {
            // Set pesan error
            $this->session->set_flashdata('error', 'Gagal menghapus materi.');
        }
        
        // Redirect ke halaman tambah materi dengan parameter kategori kelas
        redirect('teacher/tambah_materi_t?materi_id=' . $materi_id);
    }

    public function ubah_materi_t($id = null) {
        $data['kelas'] = $this->Teacher_model->getKategoriKelas();
        if ($id) {
            $data['materi'] = $this->Teacher_model->getMateriById($id);
        }
        $this->load->view('layout/teacher_header');
        $this->load->view('teacher/ubah_materi_teacher', $data);
    }
    
    public function ubah_materi_t2() {
        // $this->form_validation->set_rules('judul', 'Judul', 'required');
        // $this->form_validation->set_rules('kategori_kelas', 'Kategori Kelas', 'required');
    
        $id = $this->input->post('id');
        $data = array(
            'judul' => $this->input->post('judul'),
        );
            $this->ubah_materi_t($id);
           
    
            if (!empty($_FILES['file_pdf']['name'])) {
                $config['upload_path'] = './assets/materi/pdf/';
                $config['allowed_types'] = 'pdf';
                $config['file_name'] = $_FILES['file_pdf']['name'];
    
                $this->load->library('upload', $config);
    
                if ($this->upload->do_upload('file_pdf')) {
                    $data['file_pdf'] = $this->upload->data('file_name');
                }
            }
    
            if (!empty($_FILES['file_video']['name'])) {
                $config['upload_path'] = './assets/materi/video/';
                $config['allowed_types'] = 'mp4|avi|mov|flv';
                $config['file_name'] = $_FILES['file_video']['name'];
    
                $this->load->library('upload', $config);
    
                if ($this->upload->do_upload('file_video')) {
                    $data['file_video'] = $this->upload->data('file_name');
                }
            }
    
            $this->Teacher_model->updateMateri($id, $data);
            redirect('Teacher/tambah_materi_t');
    }
    

    public function dashboard_t()
	{
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM teacher WHERE id_teacher = ?', array($idPegawai));

        $queryJumlahKelas = $this->db->query('SELECT COUNT(id_kelas) AS jumlah_kelas FROM  kelas');
        $queryJumlahMateri = $this->db->query('SELECT COUNT(id_materi) AS jumlah_materi FROM  materi');
        $queryJumlahKaryawan = $this->db->query('SELECT COUNT(id_pegawai) AS jumlah_pegawai FROM  pegawai');
        $queryJumlahLulus = $this->db->query('SELECT COUNT(*) AS jumlah_lulus FROM nilai Where status ="Lulus"');
        $data['jumlahKelas'] = $queryJumlahKelas->row_array();
        $data['jumlahMateri'] = $queryJumlahMateri->row_array();
        $data['jumlahPegawai'] = $queryJumlahKaryawan->row_array();
        $data['jumlahLulus'] = $queryJumlahLulus->row_array();
        
        $data['teacher'] = $query->row_array();
        $kategori_kelas = $this->session->userdata('kategoriKelas');
        $id_teacher = $this->session->userdata('user_id');
        $data['nilai'] = $this->db->select('nilai.*, materi.*, pegawai.nama AS nama_pegawai')
        ->from('nilai')
        ->join('materi', 'nilai.id_materi = materi.id_materi')
        ->join('pegawai', 'nilai.id_pegawai = pegawai.id_pegawai')
        ->where('materi.kategori_kelas', $kategori_kelas)
        ->where('materi.id_pegawai', $id_teacher)
        ->get()
        ->result_array();
        $data['karyawan'] = $this->db->query("SELECT 
    m.judul AS label,
    CAST(ROUND(AVG(CAST(n.nilai AS DECIMAL(10,2))), 0) AS SIGNED) AS data
FROM 
    materi m
LEFT JOIN 
    nilai n ON m.id_materi = n.id_materi
WHERE 
    m.id_pegawai = ?
GROUP BY 
    m.id_materi, m.judul
ORDER BY 
    data DESC", array($id_teacher))->result_array();
        $this->load->view('layout/teacher_header', $data);
		$this->load->view('teacher/dashboard_teacher', $data);
	}

    public function berita_t()
	{
		$data['berita'] = $this->Teacher_model->get_all_berita();
		$idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        $this->load->view('layout/teacher_header', $data);
		$this->load->view('teacher/berita_teacher', $data);
	}

    public function pencapaian_t()
	{
        $kategori_kelas = $this->session->userdata('kategoriKelas');
        $id_teacher = $this->session->userdata('user_id');
        $data['nilai'] = $this->db->select('nilai.*, materi.*, pegawai.nama AS nama_pegawai')
        ->from('nilai')
        ->join('materi', 'nilai.id_materi = materi.id_materi')
        ->join('pegawai', 'nilai.id_pegawai = pegawai.id_pegawai')
        ->where('materi.kategori_kelas', $kategori_kelas)
        ->where('materi.id_pegawai', $id_teacher)
        ->get()
        ->result_array();
        $data['karyawan'] = $this->db->query("SELECT 
    m.judul AS label,
    CAST(ROUND(AVG(CAST(n.nilai AS DECIMAL(10,2))), 0) AS SIGNED) AS data
FROM 
    materi m
LEFT JOIN 
    nilai n ON m.id_materi = n.id_materi
WHERE 
    m.id_pegawai = ?
GROUP BY 
    m.id_materi, m.judul
ORDER BY 
    data DESC", array($id_teacher))->result_array();

        $this->load->view('layout/teacher_header');
		$this->load->view('teacher/pencapaian_teacher',$data);
	}

    

    public function tambah_materi_t() {
        // Memeriksa apakah indeks 'kategori_kelas' ada di dalam array $_GET
        // if (isset($_GET['kategori_kelas'])) {
        //     $namaKategori = $_GET['kategori_kelas'];
        // } else {
        //     // Jika 'kategori_kelas' tidak ada, atur default atau tangani error
        //     $namaKategori = ''; // Atau bisa juga diatur ke nilai default yang sesuai
        //     // Atau tampilkan pesan error jika diperlukan
        //     show_error('Kategori kelas tidak ditemukan.');
        //     return;
        // }
    
        // Mengambil data materi berdasarkan kategori kelas
        // $data['materi'] = $this->Teacher_model->get_all_materi($namaKategori);
    
        // Memuat tampilan
        $kategoriMateri = $this->session->userdata('kategoriKelas');
        $user_id = $this->session->userdata('user_id');
        $data['materi'] = $this->Teacher_model->get_all_materi($kategoriMateri, $user_id);
        $this->load->view('layout/teacher_header', $data);
        $this->load->view('teacher/tambah_materi', $data);
    }



}
