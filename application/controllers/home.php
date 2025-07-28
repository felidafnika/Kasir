<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class home extends CI_Controller {
	// public function __construct(){
    //     parent::__construct();
    //     if($this->session->userdata('level')==NULL){
    //         redirect('auth');
    //     }
    // }
	public function index()
	{
		date_default_timezone_set("Asia/Jakarta");

		// Ambil data total penjualan hari ini
		$tanggal_hari_ini = date('Y-m-d'); // Format: YYYY-MM-DD
		$tanggal = date("Y-m"); // Format: YYYY-MM

		$this->db->select('SUM(total_harga) AS total');
		$this->db->from('penjualan')->where("DATE(tanggal) =", $tanggal_hari_ini);
		$hari_ini = $this->db->get()->row()->total;

		// Ambil data total transaksi bulan ini
		$this->db->from('penjualan')->where("DATE_FORMAT(tanggal, '%Y-%m') =", $tanggal);
		$transaksi = $this->db->count_all_results();

		$produk = $this->db->from('produk')->count_all_results();

		// Ambil data total penjualan bulan ini
		$this->db->select('SUM(total_harga) AS total');
		$this->db->from('penjualan')->where("DATE_FORMAT(tanggal, '%Y-%m') =", $tanggal);
		$bulan_ini = $this->db->get()->row()->total;

		// Pastikan NULL diubah jadi 0 agar tidak ada error tampilan
		if($hari_ini == NULL) {$hari_ini = 0;}
		if($bulan_ini == NULL) {$bulan_ini = 0;}
		if($transaksi == NULL)  {$transaksi = 0;}

		// Kirim data ke tampilan
		$data = array(
			'judul_halaman' => 'Aplikasi Kasir | Dashboard',
			'hari_ini'      => $hari_ini,
			'transaksi'     => $transaksi,
			'bulan_ini'     => $bulan_ini,
			'produk'        => $produk,
		);

		$this->template->load('template', 'beranda', $data);
	}
	
}