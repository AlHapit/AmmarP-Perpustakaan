<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Petugas extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('m_data');
        $this->load->library('form_validation');
        $this->load->library('session');
    }

    public function index()
    {
        $this->load->view('petugas/v_header');
        $this->load->view('petugas/v_index');
        $this->load->view('petugas/v_footer');
    }
    public function logout()
{
    $this->session->sess_destroy();
    redirect(base_url('login'));
}
public function ganti_password()
{
    $this->load->view('petugas/v_header');
    $this->load->view('petugas/v_ganti_password');
    $this->load->view('petugas/v_footer');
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

    if ($this->form_validation->run() != false) {

        // ID petugas yang sedang login
        $id = $this->session->userdata('ID');

        $where = array(
            'ID' => $id
        );

        $data = array(
            'PASSWORD' => md5($baru)
        );

        // Update password di tabel users
        $this->m_data->update_data($where, $data, 'users');

        redirect(base_url('petugas/ganti_password?alert=sukses'));

    } else {

        $this->load->view('petugas/v_header');
        $this->load->view('petugas/v_ganti_password');
        $this->load->view('petugas/v_footer');
    }
}
public function anggota()
{
    // Ambil semua data anggota
    $data['anggota'] = $this->m_data->get_data('anggota')->result();

    $this->load->view('petugas/v_header');
    $this->load->view('petugas/v_anggota', $data);
    $this->load->view('petugas/v_footer');
}
public function anggota_tambah()
{
    $this->load->view('petugas/v_header');
    $this->load->view('petugas/v_anggota_tambah');
    $this->load->view('petugas/v_footer');
}
public function anggota_tambah_aksi()
{
    $nama   = $this->input->post('nama');
    $nis    = $this->input->post('nis');
    $kelas  = $this->input->post('kelas');
    $jk     = $this->input->post('jenis_kelamin');
    $alamat = $this->input->post('alamat');
    $no_hp  = $this->input->post('no_hp');

    $data = array(
        'nama'          => $nama,
        'nis'           => $nis,
        'kelas'         => $kelas,
        'jenis_kelamin' => $jk,
        'alamat'        => $alamat,
        'no_hp'         => $no_hp
    );

    $this->m_data->insert_data($data, 'anggota');

    redirect('petugas/anggota');
}
public function anggota_edit($id)
{
    $where = array('ID' => $id);

    $data['anggota'] = $this->m_data
        ->edit_data($where, 'anggota')
        ->result();

    $this->load->view('petugas/v_header');
    $this->load->view('petugas/v_anggota_edit', $data);
    $this->load->view('petugas/v_footer');
}
public function anggota_update()
{
    $id = $this->input->post('id');
    $nama = $this->input->post('nama');
    $nis = $this->input->post('nis');
    $kelas = $this->input->post('kelas');
    $jenis_kelamin = $this->input->post('jenis_kelamin');
    $alamat = $this->input->post('alamat');
    $no_hp = $this->input->post('no_hp');

    $where = array(
        'id' => $id
    );

    $data = array(
        'nama' => $nama,
        'nis' => $nis,
        'kelas' => $kelas,
        'jenis_kelamin' => $jenis_kelamin,
        'alamat' => $alamat,
        'no_hp' => $no_hp
    );

    $this->m_data->update_data($where, $data, 'anggota');

    redirect(base_url('petugas/anggota'));
}
public function anggota_hapus($id)
{
    $where = array(
        'id' => $id
    );

    // Menghapus data anggota dari database sesuai id
    $this->m_data->delete_data($where, 'anggota');

    // Mengalihkan halaman ke halaman data anggota
    redirect(base_url().'petugas/anggota');
}
public function anggota_kartu($id)
{
    $where = array(
        'ID' => $id
    );

    // Mengambil data anggota berdasarkan id
    $data['anggota'] = $this->m_data->edit_data($where, 'anggota')->result();

    // Menampilkan kartu anggota
    $this->load->view('petugas/v_anggota_kartu', $data);
}
public function buku()
{
    // Mengambil data buku dari database
    $data['buku'] = $this->m_data->get_data('buku')->result();

    // Menampilkan halaman buku
    $this->load->view('petugas/v_header');
    $this->load->view('petugas/v_buku', $data);
    $this->load->view('petugas/v_footer');
}
public function buku_tambah()
{
    // Ambil data kategori
    $data['kategori'] = $this->m_data->get_data('kategori')->result();

    $this->load->view('petugas/v_header');
    $this->load->view('petugas/v_buku_tambah', $data);
    $this->load->view('petugas/v_footer');
}
public function buku_tambah_aksi()
{
    $id_kategori = $this->input->post('id_kategori');
    $kode_buku = $this->input->post('kode_buku');
    $judul = $this->input->post('judul');
    $pengarang = $this->input->post('pengarang');
    $penerbit = $this->input->post('penerbit');
    $tahun_terbit = $this->input->post('tahun_terbit');
    $stok = $this->input->post('stok');

    $data = array(
        'ID_KATEGORI' => $id_kategori,
        'KODE_BUKU' => $kode_buku,
        'JUDUL' => $judul,
        'PENGARANG' => $pengarang,
        'PENERBIT' => $penerbit,
        'TAHUN_TERBIT' => $tahun_terbit,
        'STOK' => $stok
    );

    $this->m_data->insert_data($data, 'buku');

    redirect(base_url('petugas/buku'));
}
public function buku_edit($id)
{
    $where = array('ID' => $id);

    // Ambil data buku berdasarkan ID
    $data['buku'] = $this->m_data->edit_data($where, 'buku')->result();

    // Ambil semua kategori untuk dropdown
    $data['kategori'] = $this->m_data->get_data('kategori')->result();

    $this->load->view('petugas/v_header');
    $this->load->view('petugas/v_buku_edit', $data);
    $this->load->view('petugas/v_footer');
}
public function buku_update()
{
    $id = $this->input->post('id');

    $id_kategori = $this->input->post('id_kategori');
    $kode_buku = $this->input->post('kode_buku');
    $judul = $this->input->post('judul');
    $pengarang = $this->input->post('pengarang');
    $penerbit = $this->input->post('penerbit');
    $tahun_terbit = $this->input->post('tahun_terbit');
    $stok = $this->input->post('stok');

    $where = array(
        'ID' => $id
    );

    $data = array(
        'ID_KATEGORI' => $id_kategori,
        'KODE_BUKU' => $kode_buku,
        'JUDUL' => $judul,
        'PENGARANG' => $pengarang,
        'PENERBIT' => $penerbit,
        'TAHUN_TERBIT' => $tahun_terbit,
        'STOK' => $stok
    );

    // Update data buku
    $this->m_data->update_data($where, $data, 'buku');

    // Kembali ke halaman data buku
    redirect(base_url('petugas/buku'));
}
public function buku_hapus($id)
{
    $where = array(
        'ID' => $id
    );

    // Menghapus data buku berdasarkan ID
    $this->m_data->delete_data($where, 'buku');

    // Kembali ke halaman data buku
    redirect(base_url('petugas/buku'));
}
public function peminjaman()
{
    $data['peminjaman'] = $this->db->query("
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

        GROUP BY
            peminjaman.ID,
            peminjaman.TGL_PINJAM,
            peminjaman.TGL_KEMBALI,
            peminjaman.STATUS,
            anggota.NIS,
            anggota.NAMA

        ORDER BY peminjaman.ID DESC
    ")->result();

    $this->load->view('petugas/v_header');
    $this->load->view('petugas/v_peminjaman', $data);
    $this->load->view('petugas/v_footer');
}
public function peminjaman_tambah()
{
    // mengambil data buku yang masih tersedia
    $where = array(
        'STOK >' => 0
    );

    $data['buku'] = $this->m_data->edit_data($where, 'buku')->result();

    // mengambil semua data anggota
    $data['anggota'] = $this->m_data->get_data('anggota')->result();

    // menampilkan halaman
    $this->load->view('petugas/v_header');
    $this->load->view('petugas/v_peminjaman_tambah', $data);
    $this->load->view('petugas/v_footer');
}
public function peminjaman_aksi()
{
    $anggota = $this->input->post('anggota');
    $buku = $this->input->post('buku');
    $jumlah = $this->input->post('jumlah');

    $tanggal_mulai = $this->input->post('tanggal_mulai');
    $tanggal_sampai = $this->input->post('tanggal_sampai');

    // ID petugas yang sedang login
    $user = $this->session->userdata('ID');

    
    // 1. SIMPAN DATA PEMINJAMAN
    $data_peminjaman = array(
        'ID_ANGGOTA' => $anggota,
        'ID_USER' => $user,
        'TGL_PINJAM' => $tanggal_mulai,
        'TGL_KEMBALI' => $tanggal_sampai,
        'STATUS' => 'Dipinjam'
    );

    $this->m_data->insert_data($data_peminjaman, 'peminjaman');

    // Ambil ID peminjaman yang baru dibuat
    $id_peminjaman = $this->db->insert_id();


    
    // 2. SIMPAN DETAIL BUKU
    foreach ($buku as $key => $id_buku) {

        // Jumlah buku
        $qty = isset($jumlah[$key]) ? $jumlah[$key] : 1;

        $data_detail = array(
            'ID_PEMINJAMAN' => $id_peminjaman,
            'ID_BUKU' => $id_buku,
            'JUMLAH' => $qty
        );

        $this->m_data->insert_data(
            $data_detail,
            'detail_peminjaman'
        );


        
        // 3. KURANGI STOK BUKU
        $this->db->set('STOK', 'STOK - ' . (int)$qty, FALSE);
        $this->db->where('ID', $id_buku);
        $this->db->update('buku');
    }

    
    // 4. KEMBALI KE DATA PEMINJAMAN
    redirect(base_url('petugas/peminjaman'));
}
public function peminjaman_batalkan($id)
{
    // Ambil semua detail buku dari peminjaman
    $where_detail = array(
        'ID_PEMINJAMAN' => $id
    );

    $detail = $this->m_data
        ->edit_data($where_detail, 'detail_peminjaman')
        ->result();

    // Kalau tidak ada detail, langsung kembali
    if (empty($detail)) {
        redirect(base_url('petugas/peminjaman'));
        return;
    }

    // Kembalikan stok setiap buku
    foreach ($detail as $d) {

        $this->db->set(
            'STOK',
            'STOK + ' . (int)$d->JUMLAH,
            FALSE
        );

        $this->db->where('ID', $d->ID_BUKU);
        $this->db->update('buku');
    }

    // Hapus detail peminjaman
    $this->m_data->delete_data(
        $where_detail,
        'detail_peminjaman'
    );

    // Hapus peminjaman utama
    $where_peminjaman = array(
        'ID' => $id
    );

    $this->m_data->delete_data(
        $where_peminjaman,
        'peminjaman'
    );

    // Kembali ke halaman peminjaman
    redirect(base_url('petugas/peminjaman'));
}
public function peminjaman_selesai($id)
{
    // Ambil semua detail buku dari peminjaman
    $where_detail = array(
        'ID_PEMINJAMAN' => $id
    );

    $detail = $this->m_data
        ->edit_data($where_detail, 'detail_peminjaman')
        ->result();

    // Kalau data tidak ditemukan
    if (empty($detail)) {
        redirect(base_url('petugas/peminjaman'));
        return;
    }

    // Kembalikan stok semua buku
    foreach ($detail as $d) {

        $this->db->set(
            'STOK',
            'STOK + ' . (int)$d->JUMLAH,
            FALSE
        );

        $this->db->where('ID', $d->ID_BUKU);
        $this->db->update('buku');
    }

    // Ubah status peminjaman menjadi Dikembalikan
    $where_peminjaman = array(
        'ID' => $id
    );

    $data_peminjaman = array(
        'STATUS' => 'Dikembalikan'
    );

    $this->m_data->update_data(
        $where_peminjaman,
        $data_peminjaman,
        'peminjaman'
    );

    // Kembali ke halaman peminjaman
    redirect(base_url('petugas/peminjaman'));
}
public function peminjaman_laporan()
{
    // Jika ada filter tanggal
    if ($this->input->get('tanggal_mulai') && $this->input->get('tanggal_sampai')) {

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

            WHERE DATE(peminjaman.TGL_PINJAM) >= ?
              AND DATE(peminjaman.TGL_PINJAM) <= ?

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
            ->query($sql, array($mulai, $sampai))
            ->result();

    } else {

        // Jika tidak menggunakan filter tanggal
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
    }

    // Tampilkan halaman laporan
    $this->load->view('petugas/v_header');
    $this->load->view('petugas/v_peminjaman_laporan', $data);
    $this->load->view('petugas/v_footer');
}
public function peminjaman_cetak()
{
    // Ambil filter tanggal dari URL
    $mulai = $this->input->get('tanggal_mulai');
    $sampai = $this->input->get('tanggal_sampai');

    // Query data peminjaman
    $this->db->select('
        peminjaman.ID,
        peminjaman.TGL_PINJAM,
        peminjaman.TGL_KEMBALI,
        peminjaman.STATUS,
        anggota.NIS,
        anggota.NAMA AS NAMA_ANGGOTA,
        buku.JUDUL,
        detail_peminjaman.JUMLAH
    ');

    $this->db->from('peminjaman');

    $this->db->join(
        'anggota',
        'peminjaman.ID_ANGGOTA = anggota.ID'
    );

    $this->db->join(
        'detail_peminjaman',
        'peminjaman.ID = detail_peminjaman.ID_PEMINJAMAN'
    );

    $this->db->join(
        'buku',
        'detail_peminjaman.ID_BUKU = buku.ID'
    );

    // Filter tanggal jika ada
    if (!empty($mulai) && !empty($sampai)) {
        $this->db->where('DATE(peminjaman.TGL_PINJAM) >=', $mulai);
        $this->db->where('DATE(peminjaman.TGL_PINJAM) <=', $sampai);
    }

    $this->db->order_by('peminjaman.ID', 'DESC');

    $data['peminjaman'] = $this->db->get()->result();

    // Data tanggal untuk ditampilkan di laporan
    $data['tanggal_mulai'] = $mulai;
    $data['tanggal_sampai'] = $sampai;

    // Tampilkan halaman cetak
    $this->load->view(
        'petugas/v_peminjaman_cetak',
        $data
    );
}
    
}