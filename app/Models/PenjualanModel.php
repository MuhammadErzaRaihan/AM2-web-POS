<?php

namespace App\Models;

use CodeIgniter\Model;

class PenjualanModel extends Model
{
    protected $table            = 'penjualan';
    protected $primaryKey       = 'id_penjualan';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'tanggal',
        'total',
        'status_pembayaran',
        'jumlah_dp',
        'id_user',
        'id_pelanggan',
        'metode_pembayaran'
    ];

    protected $useTimestamps = false;

    /*
     * --------------------------------------------------------------------
     * FUNGSI KUSTOM UNTUK JOIN & DASHBOARD
     * --------------------------------------------------------------------
     */

    /**
     * Mengambil semua riwayat penjualan dengan data pelanggan dan user.
     * Menggunakan groupBy untuk mencegah duplikasi jika ada join tambahan.
     */
    public function getRiwayatPenjualan()
    {
        return $this->db->table('penjualan')
            ->select('penjualan.*, pelanggan.nama_pelanggan, user.username')
            ->join('pelanggan', 'pelanggan.id_pelanggan = penjualan.id_pelanggan', 'left')
            ->join('user', 'user.id_user = penjualan.id_user', 'left')
            ->groupBy('penjualan.id_penjualan')
            ->orderBy('penjualan.tanggal', 'DESC') 
            ->orderBy('penjualan.id_penjualan', 'DESC')
            ->get()
            ->getResultArray(); 
    }

    /**
     * Mengambil SATU data penjualan spesifik dengan data pelanggan dan user.
     */
    public function getPenjualanById($id_penjualan)
    {
        return $this->db->table('penjualan')
            ->select('penjualan.*, pelanggan.nama_pelanggan, user.username')
            ->join('pelanggan', 'pelanggan.id_pelanggan = penjualan.id_pelanggan', 'left')
            ->join('user', 'user.id_user = penjualan.id_user', 'left')
            ->where('penjualan.id_penjualan', $id_penjualan) 
            ->get()
            ->getRowArray(); 
    }

    /**
     * Mengambil data ringkasan untuk Dashboard Karyawan / Kasir.
     */
    public function getDashboardData()
    {
        $today   = date('Y-m-d');
        $id_user = session()->get('user_id');

        // 1. Transaksi Hari Ini
        $penjualan_hari_ini = $this->where('tanggal', $today)
            ->where('id_user', $id_user)
            ->countAllResults();

        // 2. Omzet Hari Ini
        $omzet_hari_ini = $this->selectSum('total', 'total_omzet')
            ->where('tanggal', $today)
            ->where('id_user', $id_user)
            ->get()
            ->getRow()
            ->total_omzet;

        // 3. Produk Terjual Hari Ini (Total Qty dari detail)
        $db = \Config\Database::connect();
        $produk_terjual_hari_ini = $db->table('detail_penjualan as dp')
            ->join('penjualan as p', 'p.id_penjualan = dp.id_penjualan')
            ->where('p.tanggal', $today)
            ->where('p.id_user', $id_user)
            ->selectSum('dp.qty', 'total_qty')
            ->get()
            ->getRow()
            ->total_qty;

        // 4. 5 Transaksi Terakhir (Memastikan unik dengan groupBy)
        $transaksi_terakhir = $this
            ->select('penjualan.*, pelanggan.nama_pelanggan')
            ->join('pelanggan', 'pelanggan.id_pelanggan = penjualan.id_pelanggan', 'left')
            ->where('penjualan.id_user', $id_user)
            ->groupBy('penjualan.id_penjualan')
            ->orderBy('penjualan.id_penjualan', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        // 5. Data Chart 7 Hari Terakhir
        $chart_data = $this->getChartDataLast7Days();

        return [
            'penjualan_hari_ini'      => $penjualan_hari_ini,
            'omzet_hari_ini'          => $omzet_hari_ini ?? 0,
            'produk_terjual_hari_ini' => $produk_terjual_hari_ini ?? 0,
            'transaksi_terakhir'      => $transaksi_terakhir,
            'chart_labels'            => json_encode($chart_data['labels']), 
            'chart_data'              => json_encode($chart_data['data'])    
        ];
    }

    /**
     * Mendapatkan data omzet 7 hari terakhir untuk grafik.
     */
    public function getChartDataLast7Days()
    {
        $id_user = session()->get('user_id');
        $labels  = [];
        $data    = [];

        for ($i = 6; $i >= 0; $i--) {
            $date     = date('Y-m-d', strtotime("-$i days"));
            $labels[] = date('d M', strtotime($date)); 

            $query = $this->selectSum('total', 'total_omzet')
                ->where('tanggal', $date)
                ->where('id_user', $id_user)
                ->get()
                ->getRow();

            $data[] = ($query && $query->total_omzet) ? (float)$query->total_omzet : 0;
        }

        return [
            'labels' => $labels,
            'data'   => $data
        ];
    }
}
