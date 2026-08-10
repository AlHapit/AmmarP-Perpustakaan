<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $this->load->view('admin/v_header');
        $this->load->view('admin/v_index');
        $this->load->view('admin/v_footer');
    }
    public function ganti_password()
    {
        $this->load->view('admin/v_header');
        $this->load->view('admin/v_ganti_password');
        $this->load->view('admin/v_footer');
    }

    public function ganti_password_aksi()
{
    $baru  = $this->input->post('password_baru');
    $ulang = $this->input->post('password_ulang');

    $this->form_validation->set_rules(
        'password_baru',
        'Password Baru',
        'required|matches[password_ulang]'
    );

    $this->form_validation->set_rules(
        'password_ulang',
        'Ulangi Password',
        'required'
    );

    if ($this->form_validation->run() == TRUE) {

        // ambil ID user yang sedang login
        $id = $this->session->userdata('ID');

        $where = array(
            'ID' => $id
        );

        $data = array(
            'PASSWORD' => md5($baru)
        );

        $this->m_data->update_data($where, $data, 'users');

        redirect(base_url('admin/ganti_password?alert=sukses'));

    } else {

        $this->load->view('admin/v_header');
        $this->load->view('admin/v_ganti_password');
        $this->load->view('admin/v_footer');

    }
}
public function petugas()
{
    $data['petugas'] = $this->m_data->get_data('users')->result();

    $this->load->view('admin/v_header');
    $this->load->view('admin/v_petugas', $data);
    $this->load->view('admin/v_footer');
}
public function petugas_tambah()
{
    $this->load->view('admin/v_header');
    $this->load->view('admin/v_petugas_tambah');
    $this->load->view('admin/v_footer');
}
public function petugas_tambah_aksi()
{
    $nama     = $this->input->post('nama');
    $username = $this->input->post('username');
    $password = md5($this->input->post('password'));

    $data = array(
        'NAMA'     => $nama,
        'USERNAME' => $username,
        'PASSWORD' => $password,
        'ROLE'     => 'petugas'
    );

    $this->m_data->insert_data($data,'users');

    redirect(base_url('admin/petugas'));
}
public function petugas_edit($id)
{
    $where = array(
        'ID' => $id
    );

    $data['petugas'] = $this->m_data->edit_data($where,'users')->result();

    $this->load->view('admin/v_header');
    $this->load->view('admin/v_petugas_edit',$data);
    $this->load->view('admin/v_footer');
}
public function petugas_hapus($id)
{
    $where = array(
        'ID' => $id
    );

    $this->m_data->delete_data($where,'users');

    redirect(base_url('admin/petugas'));
}
public function petugas_update()
{
    $id       = $this->input->post('id');
    $nama     = $this->input->post('nama');
    $username = $this->input->post('username');
    $password = $this->input->post('password');

    $where = array(
        'ID' => $id
    );

    // Jika password dikosongkan
    if ($password == "") {

        $data = array(
            'NAMA'     => $nama,
            'USERNAME' => $username
        );

    } else {

        $data = array(
            'NAMA'     => $nama,
            'USERNAME' => $username,
            'PASSWORD' => md5($password)
        );

    }

    $this->m_data->update_data($where, $data, 'users');

    redirect(base_url('admin/petugas'));
}
public function anggota()
{
    // Mengambil semua data anggota
    $data['anggota'] = $this->m_data
        ->get_data('anggota')
        ->result();

    $this->load->view('admin/v_header');
    $this->load->view('admin/v_anggota', $data);
    $this->load->view('admin/v_footer');
}
public function anggota_kartu($id)
{
    // Ambil data anggota berdasarkan ID
    $where = array(
        'ID' => $id
    );

    $data['anggota'] = $this->m_data
        ->edit_data($where, 'anggota')
        ->result();

    // Tampilkan halaman kartu anggota
    $this->load->view('admin/v_anggota_kartu', $data);
}
// Buku
public function buku()
{
    // Mengambil semua data buku
    $data['buku'] = $this->m_data
        ->get_data('buku')
        ->result();

    // Menampilkan halaman buku
    $this->load->view('admin/v_header');
    $this->load->view('admin/v_buku', $data);
    $this->load->view('admin/v_footer');
}
// Akhir Buku
// Laporan Peminjaman
// Laporan Peminjaman
public function peminjaman_laporan()
{
    $mulai  = $this->input->get('tanggal_mulai');
    $sampai = $this->input->get('tanggal_sampai');

    $sql = "
        SELECT
            peminjaman.ID,
            peminjaman.TGL_PINJAM,
            peminjaman.TGL_KEMBALI,
            peminjaman.STATUS,

            anggota.NIS,
            anggota.NAMA AS NAMA_ANGGOTA,

            GROUP_CONCAT(
                CONCAT(
                    buku.JUDUL,
                    ' (',
                    detail_peminjaman.JUMLAH,
                    ')'
                )
                SEPARATOR ', '
            ) AS DAFTAR_BUKU

        FROM peminjaman

        JOIN anggota
            ON peminjaman.ID_ANGGOTA = anggota.ID

        JOIN detail_peminjaman
            ON peminjaman.ID = detail_peminjaman.ID_PEMINJAMAN

        JOIN buku
            ON detail_peminjaman.ID_BUKU = buku.ID
    ";

    if (!empty($mulai) && !empty($sampai)) {

        $sql .= "
            WHERE DATE(peminjaman.TGL_PINJAM)
            BETWEEN " . $this->db->escape($mulai) . "
            AND " . $this->db->escape($sampai) . "
        ";
    }

    $sql .= "
        GROUP BY
            peminjaman.ID,
            peminjaman.TGL_PINJAM,
            peminjaman.TGL_KEMBALI,
            peminjaman.STATUS,
            anggota.NIS,
            anggota.NAMA

        ORDER BY peminjaman.ID DESC
    ";

    $data['peminjaman'] = $this->db
        ->query($sql)
        ->result();

    $data['tanggal_mulai']  = $mulai;
    $data['tanggal_sampai'] = $sampai;

    $this->load->view('admin/v_header');
    $this->load->view('admin/v_peminjaman_laporan', $data);
    $this->load->view('admin/v_footer');
}
public function peminjaman_cetak()
{
    $mulai  = $this->input->get('tanggal_mulai');
    $sampai = $this->input->get('tanggal_sampai');

    // Kalau tanggal tidak lengkap, kembali ke halaman laporan
    if (empty($mulai) || empty($sampai)) {
        redirect(base_url('admin/peminjaman_laporan'));
        return;
    }

    $sql = "
        SELECT
            peminjaman.ID,
            peminjaman.TGL_PINJAM,
            peminjaman.TGL_KEMBALI,
            peminjaman.STATUS,

            anggota.NIS,
            anggota.NAMA AS NAMA_ANGGOTA,

            GROUP_CONCAT(
                CONCAT(
                    buku.JUDUL,
                    ' (',
                    detail_peminjaman.JUMLAH,
                    ')'
                )
                SEPARATOR ', '
            ) AS DAFTAR_BUKU

        FROM peminjaman

        JOIN anggota
            ON peminjaman.ID_ANGGOTA = anggota.ID

        JOIN detail_peminjaman
            ON peminjaman.ID = detail_peminjaman.ID_PEMINJAMAN

        JOIN buku
            ON detail_peminjaman.ID_BUKU = buku.ID

        WHERE DATE(peminjaman.TGL_PINJAM)
            BETWEEN " . $this->db->escape($mulai) . "
            AND " . $this->db->escape($sampai) . "

        GROUP BY
            peminjaman.ID,
            peminjaman.TGL_PINJAM,
            peminjaman.TGL_KEMBALI,
            peminjaman.STATUS,
            anggota.NIS,
            anggota.NAMA

        ORDER BY peminjaman.ID DESC
    ";

    $data['peminjaman'] = $this->db
        ->query($sql)
        ->result();

    // Kirim tanggal untuk ditampilkan di laporan cetak
    $data['tanggal_mulai']  = $mulai;
    $data['tanggal_sampai'] = $sampai;

    // Tampilkan halaman cetak
    $this->load->view(
        'admin/v_peminjaman_cetak',
        $data
    );
}



}