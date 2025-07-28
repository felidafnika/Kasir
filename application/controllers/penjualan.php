<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class penjualan extends CI_Controller {
	// public function __construct(){
    //     parent::__construct();
    //     if($this->session->userdata('level')==NULL){
    //         redirect('auth');
    //     }
    // }
	public function index()
	{
		date_default_timezone_set("Asia/Jakarta");
		$tanggal = date('y-m-d');
        $this->db->select('*');
		$this->db->from('penjualan a')->order_by('a.tanggal', 'DESC')->where('a.tanggal', $tanggal);
        $this->db->join('pelanggan b', 'a.id_pelanggan=b.id_pelanggan', 'left');
		$user = $this->db->get()->result_array();
		$this->db->from('pelanggan')->order_by('nama', 'ASC');
		$pelanggan = $this->db->get()->result_array();
		$data = array(
			'judul_halaman' => 'Aplikasi Kasir | Penjualan',
			'user'          => $user,
			'pelanggan'     => $pelanggan, 
		);
		$this->template->load('template','penjualan_index', $data);
	}
	public function transaksi($id_pelanggan)
	{
		date_default_timezone_set("Asia/Jakarta");
		$tanggal = date('Y-m');
		$this->db->from('penjualan');
        $this->db->where("DATE_FORMAT(tanggal,'%Y-%m')", $tanggal);
		$jumlah = $this->db->count_all_results();
		$nota = date('ymd') . ($jumlah + 1);
		$this->db->from('produk')->where('stok >', 0)->order_by('nama', 'ASC');
        $produk = $this->db->get()->result_array();


		$this->db->from('pelanggan')->where('id_pelanggan',$id_pelanggan);
		$namapelanggan = $this->db->get()->row()->nama;

        $this->db->from('detail_penjualan a');
		$this->db->join('produk b', 'a.id_produk=b.id_produk','left');
		$this->db->where('a.kode_penjualan',$nota);
        $detail = $this->db->get()->result_array();

		$this->db->from('keranjang a');
		$this->db->join('produk b', 'a.id_produk=b.id_produk','left');
		// $this->db->where('a.kode_penjualan',$nota);
        $this->db->where('a.id_pelanggan',$id_pelanggan);
        $this->db->where('a.id_user',$this->session->userdata('id_user'));
		$keranjang = $this->db->get()->result_array();
        
		$data = array(
			'judul_halaman' => 'Aplikasi Kasir | Transaksi Penjualan',
			'nota'          => $nota, 
			'produk'        => $produk,
			'id_pelanggan'  => $id_pelanggan,
			'namapelanggan' => $namapelanggan,
            'detail'      	=> $detail,
			'keranjang'      	=> $keranjang,
		);
		$this->template->load('template','penjualan_transaksi', $data);
	}

    public function addtemp() {
        $id_produk = $this->input->post('id_produk');
        $id_user = $this->session->userdata('id_user');
        $id_pelanggan = $this->input->post('id_pelanggan');
        $jumlah = (int) $this->input->post('jumlah');

        
        // Ambil stok lama
        $produk = $this->db->from('produk')->where('id_produk', $id_produk)->get()->row();
        if (!$produk) {
            $this->session->set_flashdata('notifikasi', '
            <div class="alert alert-danger alert-dismissible bg-danger text-white border-0 fade show" role="alert">
            <strong>Error -</strong> Produk tidak ditemukan!
            </div>');
            redirect($_SERVER['HTTP_REFERER']);
            return;
        }
        
        $stoklama = (int) $produk->stok;
        var_dump($jumlah);
        var_dump($stoklama);
    
        // Cek apakah sudah ada di keranjang
        $cek = $this->db->from('keranjang')
                       ->where('id_produk', $id_produk)
                       ->where('id_user', $id_user)
                       ->where('id_pelanggan', $id_pelanggan)
                       ->get()
                       ->result_array();
    
        if ($stoklama < $jumlah) {
            $this->session->set_flashdata('notifikasi', '
            <div class="alert alert-warning alert-dismissible bg-warning text-white border-0 fade show" role="alert">
                <strong>Astaghfirullah -</strong> Stok tidak mencukupi!
            </div>');
        } elseif (!empty($cek)) {
            $this->session->set_flashdata('notifikasi', '
            <div class="alert alert-info alert-dismissible bg-info text-white border-0 fade show" role="alert">
                <strong>Astaghfirullah -</strong> Produk sudah ada di keranjang!
            </div>');
        } else {
            $data = [
                'id_pelanggan' => $id_pelanggan,
                'id_produk' => $id_produk,
                'id_user' => $id_user,
                'jumlah' => $jumlah
            ];
            $this->db->insert('keranjang', $data);
            $this->session->set_flashdata('notifikasi', '
            <div class="alert alert-success alert-dismissible bg-success text-white border-0 fade show" role="alert">
                <strong>Alhamdulillah -</strong> Produk berhasil ditambahkan ke keranjang!
            </div>');
        }
    
        redirect($_SERVER['HTTP_REFERER']);
    }
    
	
    public function tambah_keranjang(){
        $this->db->from('produk')->where('id_produk',$this->input->post('id_produk'));
        $stoklama = $this->db->get()->row()->stock;
        // $s = $this->session->userdata('id_user');
        // var_dump($s);die;


        $this->db->from('detail_penjualan');
        $this->db->where('id_pelanggan', $this->input->post('id_pelanggan'));
        $this->db->where('id_produk', $this->input->post('id_produk'));
        $this->db->where('id_user', $this->session->userdata('id_user'));
        $cek = $this->db->get()->result_array();

        if($stoklama<$this->input->post('jumlah')){
            $this->session->set_flashdata('notifikasi', '
            <div class="alert alert-success alert-dismissible bg-success text-white border-0 fade show" role="alert">
                <strong>Astaghfirullah -</strong> stoknya ga cukup yaa!
            </div>');
        }else if($cek<>NULL){
            $this->session->set_flashdata('notifikasi', '
            <div class="alert alert-success alert-dismissible bg-success text-white border-0 fade show" role="alert">
                <strong>Astaghfirullah -</strong> Produk udah di keranjang!
            </div>');
        }else{
            $data = array(
                'id_pelanggan' => $this->input->post('id_pelanggan'),
                'id_produk' => $this->input->post('id_produk'),
                'id_user' => $this->session->userdata('id_user'),
                'jumlah' => $this->input->post('jumlah'),
            );
            // var_dump($data);die;
            $this->db->insert('detail_penjualan',$data);
            $this->session->set_flashdata('notifikasi', '
            <div class="alert alert-success alert-dismissible bg-success text-white border-0 fade show" role="alert">
                <strong>Allhamdulilah -</strong> Produk berhasil ditambahkan ke keranjang!
            </div>');
        }
        redirect($_SERVER['HTTP_REFERER']);

    }
    public function hapus($id_detail,$id_produk) 
    {
       
        // Hapus data dari detail_penjualan
        $this->db->from('detail_penjualan')->where('id_detail',$id_detail);
        $jumlah = $this->db->get()->row()->jumlah;
        $this->db->from('produk')->where('id_produk', $id_produk);
        $stok_lama = $this->db->get()->row()->stok;
        $stok_sekarang = $jumlah+$stok_lama;
        $data2 = array('stok' => $stok_sekarang);
        $where = array('id_produk' => $id_produk);
        $this->db->update('produk',$data2,$where);
        $where = array('id_detail' => $id_detail);
        $this->db->delete('keranjang',$where);
            
        // Notifikasi sukses
        $this->session->set_flashdata('notifikasi', '
            <div class="alert alert-info alert-dismissible bg-success text-white border-0 fade show" role="alert">
                <strong>Alhamdulillah -</strong> Produk Berhasil Dihapus dari Keranjang!
            </div>');
    
        redirect($_SERVER["HTTP_REFERER"]);
    }

    public function hapus_keranjang($id_keranjang) {
       
        // Hapus data dari detail_penjualan
        
        $where = array('id_keranjang' => $id_keranjang);
        $this->db->delete('keranjang',$where);
            
        // Notifikasi sukses
        $this->session->set_flashdata('notifikasi', '
            <div class="alert alert-info alert-dismissible bg-success text-white border-0 fade show" role="alert">
                <strong>Alhamdulillah -</strong> Produk Berhasil Dihapus dari Keranjang!
            </div>');
    
        redirect($_SERVER["HTTP_REFERER"]);
    }
    public function bayar()
    {
        date_default_timezone_set('Asia/Jakarta');
        // Ambil data dari form
        $kode_penjualan = $this->input->post('kode_penjualan');
        $id_pelanggan = $this->input->post('id_pelanggan');
        $total_harga = $this->input->post('total_harga');
        $tanggal = date('Y-m-d');
        var_dump($tanggal);die;
    
        // Simpan data transaksi ke tabel 'penjualan'
        $data = array(
            'kode_penjualan' => $kode_penjualan,
            'id_pelanggan'   => $id_pelanggan,
            'total_harga'    => $total_harga,
            'tanggal'        => $tanggal,
        );
    
        // $this->db->trans_start(); // Mulai transaksi database
        $this->db->insert('penjualan', $data);
    
        // Simpan detail transaksi dari keranjang ke tabel 'penjualan_detail'
        $this->db->from('keranjang');
        $this->db->where('id_pelanggan', $id_pelanggan);
        $keranjang = $this->db->get()->result_array();
    
        foreach ($keranjang as $item) {
            $data_detail = array(
                'kode_penjualan' => $kode_penjualan,
                'id_produk'      => $item['id_produk'],
                'jumlah'         => $item['jumlah'],
                'sub_total'         => $this->input->post('total_harga'),
            );
            $this->db->insert('detail_penjualan', $data_detail);
    
            // Kurangi stok produk setelah transaksi
            $this->db->set('stok', 'stok-' . $item['jumlah'], FALSE);
            $this->db->where('id_produk', $item['id_produk']);
            $this->db->update('produk');
        }
    
        // Hapus data dari keranjang setelah transaksi berhasil
        $this->db->where('id_pelanggan', $id_pelanggan);
        $this->db->delete('keranjang');
    
        $this->db->trans_complete(); // Selesaikan transaksi database
    
        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('notifikasi', '
                <div class="alert alert-danger alert-dismissible bg-danger text-white border-0 fade show" role="alert">
                    <strong>Oops!</strong> Transaksi gagal, silakan coba lagi.
                </div>');
            redirect('penjualan/transaksi/' . $id_pelanggan);
        } else {
            $this->session->set_flashdata('notifikasi', '
                <div class="alert alert-info alert-dismissible bg-success text-white border-0 fade show" role="alert">
                    <strong>Alhamdulillah -</strong> Penjualan Berhasil!!
                </div>');
            redirect('penjualan/invoice/' . $kode_penjualan);
        }
    }

    public function bayar_2()
    {
        // Ambil data dari form
        $kode_penjualan = $this->input->post('kode_penjualan');
        $id_pelanggan = $this->input->post('id_pelanggan');
        $total_harga = $this->input->post('total_harga');
        $tanggal = date('Y-m-d');

        //bagian pembuatan nota
        date_default_timezone_set("Asia/Jakarta");
		$tanggal = date('Y-m');
		$this->db->from('penjualan')->where("DATE_FORMAT(tanggal,'%Y-%m')", $tanggal);
		$jumlah = $this->db->count_all_results();
		$nota = date('ymd').$jumlah+1;


        $this->db->from('keranjang a');
		$this->db->join('produk b', 'a.id_produk=b.id_produk','left');
		// $this->db->where('a.kode_penjualan',$nota);
        $this->db->where('a.id_pelanggan',$id_pelanggan);
        $this->db->where('a.id_user',$this->session->userdata('id_user'));
		$keranjang = $this->db->get()->result_array();
        $total_harga = 0;

        foreach($keranjang as $row){
            if($row['stok']<$row['jumlah']){
                $this->session->set_flashdata('notifikasi', '
                <div class="alert alert-danger alert-dismissible bg-danger text-white border-0 fade show" role="alert">
                    <strong>Oops!</strong>Produk yang dipilih Tidak mencukupi!!
                </div>');
                redirect($_SERVER["HTTP_REFERER"]);
            }
            $total_harga = $row['jumlah'] * $row['harga_jual'];
            //input ke tabel detail_penjualan
            $data = array(
                'kode_penjualan' => $nota,
                'id_produk'      => $row['id_produk'],
                'jumlah'         => $row['jumlah'],
                'sub_total'      => $row['jumlah']*$row['harga_jual'],
            );
            $this->db->insert('detail_penjualan', $data);
            //update tabel produk stok
            $data2 = array('stok' => $row['stok']-$row['jumlah']);
            $where = array('id_produk' => $row['id_produk']);
            $this->db->update('produk',$data2,$where);

            //hapus dari tabel keranjang
            $where2 = array(
                'id_pelanggan' => $id_pelanggan,
                'id_user' => $this->session->userdata('id_user'),
            );
            $this->db->delete('keranjang',$where2);
        }

        //bagian input ke tabel penjualan
        // Simpan data transaksi ke tabel 'penjualan'
        $tanggal11 = date('Y-m-d');
        $data = array(
            'kode_penjualan' => $nota,
            'id_pelanggan'   => $id_pelanggan,
            'total_harga'    => $total_harga,
            'tanggal'        => $tanggal11,
        );
        $this->db->insert('penjualan', $data);
        $this->session->set_flashdata('notifikasi', '
                <div class="alert alert-info alert-dismissible bg-success text-white border-0 fade show" role="alert">
                    <strong>Alhamdulillah -</strong> Penjualan Berhasil!!
                </div>');
            redirect('penjualan/invoice/' .$nota);
    }
    public function invoice($kode_penjualan){
        $this->db->select('*');
		$this->db->from('penjualan a')->order_by('a.tanggal', 'DESC')->where('a.kode_penjualan', $kode_penjualan);
        $this->db->join('pelanggan b', 'a.id_pelanggan=b.id_pelanggan', 'left');
        $penjualan = $this->db->get()->row();

        $this->db->from('detail_penjualan a');
		$this->db->join('produk b', 'a.id_produk=b.id_produk','left');
		// $this->db->where('a.kode_penjualan',$nota);
        $this->db->where('a.kode_penjualan', $kode_penjualan);
		$detail = $this->db->get()->result_array();
        
        $data = array(
			'judul_halaman' => 'Aplikasi Kasir | Transaksi Penjualan',
			'nota'          => $kode_penjualan, 
            'penjualan'      	=> $penjualan,
			'detail'      	=> $detail,
		);
		$this->template->load('template','invoice', $data);
	}
    public function print($kode_penjualan){
        $this->db->select('*');
		$this->db->from('penjualan a')->order_by('a.tanggal', 'DESC')->where('a.kode_penjualan', $kode_penjualan);
        $this->db->join('pelanggan b', 'a.id_pelanggan=b.id_pelanggan', 'left');
        $penjualan = $this->db->get()->row();

        $this->db->from('detail_penjualan a');
		$this->db->join('produk b', 'a.id_produk=b.id_produk','left');
		// $this->db->where('a.kode_penjualan',$nota);
        $this->db->where('a.kode_penjualan', $kode_penjualan);
		$detail = $this->db->get()->result_array();
        
        $data = array(
			'judul_halaman' => 'Aplikasi Kasir | Transaksi Penjualan',
			'nota'          => $kode_penjualan, 
            'penjualan'      	=> $penjualan,
			'detail'      	=> $detail,
		);
		$this->load->view('struk', $data);
	}
    public function laporan(){
        $tanggal1 = $this->input->get('tanggal1');
        $tanggal2 = $this->input->get('tanggal2');
        date_default_timezone_set("Asia/Jakarta");
        $this->db->select('*');
		$this->db->from('penjualan a')->order_by('a.tanggal', 'DESC');
        $this->db->join('pelanggan b', 'a.id_pelanggan=b.id_pelanggan', 'left');
        $this->db->where('tanggal >=', $tanggal1);
        $this->db->where('tanggal <=', $tanggal2);
        $penjualan = $this->db->get()->result_array();
        $data = array(
            'tanggal1'   => $tanggal1,
            'tanggal2'   => $tanggal2,
            'penjualan'   => $penjualan,
        );
        $this->load->view('laporan', $data);
    }
}