<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProdukModel;
use App\Models\PenjualanModel;
use App\Models\DetailPenjualanModel;
use App\Models\KeuanganModel;
use App\Models\PelangganModel;
use App\Models\KategoriModel;
use App\Models\RestokModel;

class PenjualanController extends BaseController
{
    /**
     * Dashboard khusus untuk role Penjualan.
     */
    public function dashboard()
    {
        $penjualanModel = new PenjualanModel();

        $data = [
            'username' => session()->get('username')
        ];

        $salesData = $penjualanModel->getDashboardData();
        $data = array_merge($data, $salesData);
        $data['title'] = 'Dashboard Penjualan';

        return view('dashboard_staff/dashboard_penjualan', $data);
    }

    public function index()
    {
        return redirect()->to('karyawan/input_penjualan');
    }

    public function riwayat_penjualan()
    {
        $penjualanModel = new PenjualanModel();

        $data = [
            'title' => 'Riwayat Transaksi Penjualan',
            'penjualan' => $penjualanModel
                ->select('penjualan.*, pelanggan.nama_pelanggan')
                ->join('pelanggan', 'pelanggan.id_pelanggan = penjualan.id_pelanggan', 'left')
                ->orderBy('penjualan.tanggal', 'DESC')
                ->orderBy('penjualan.id_penjualan', 'DESC')
                ->findAll()
        ];

        return view('penjualan/riwayat_penjualan', $data);
    }

    /**
     * [FIXED] Menampilkan Halaman POS Kasir dengan data Produk & Kategori lengkap
     */
    public function input_penjualan()
    {
        $produkModel   = new ProdukModel();
        $kategoriModel = new KategoriModel();

        $data = [
            'title'    => 'Input Transaksi Penjualan',
            'produk'   => $produkModel->where('stok >', 0)->orderBy('nama_produk', 'ASC')->findAll(),
            'kategori' => $kategoriModel->orderBy('nama_kategori', 'ASC')->findAll() // 🔹 DIKIRIMKAN KE VIEW AGAR PILLS FILTER KATEGORI MUNCUL
        ];

        return view('penjualan/input_transaksi', $data);
    }

    public function store_penjualan()
    {
        $db = \Config\Database::connect();

        $statusBayar = $this->request->getPost('status_bayar');
        $jumlahDP    = $this->request->getPost('jumlah_dp') ?: null;
        $cartItems   = $this->request->getPost('cart_items');
        $idPelanggan = $this->request->getPost('id_pelanggan');
        $tanggal     = $this->request->getPost('tanggal');
        $note        = $this->request->getPost('note'); 

        $rules = [
            'tanggal'      => 'required|valid_date',
            'id_pelanggan' => 'required|numeric|greater_than[0]',
            'status_bayar' => 'required|in_list[lunas,belum_lunas]',
            'cart_items'   => 'required|min_length[3]',
            'note' => [
                'label'  => 'Catatan',
                'rules'  => 'permit_empty|regex_match[/^[a-zA-Z0-9 ]+$/]',
                'errors' => [
                    'regex_match' => 'Catatan tidak boleh mengandung karakter spesial (simbol).'
                ]
            ],
            'jumlah_dp' => [
                'label'  => 'Jumlah DP',
                'rules'  => 'permit_empty|integer|greater_than_equal_to[0]|less_than_equal_to[1000000000]',
                'errors' => [
                    'integer'               => 'Jumlah DP harus berupa angka bulat tanpa titik atau koma.',
                    'less_than_equal_to'    => 'Jumlah DP maksimal Rp 1.000.000.000.',
                    'greater_than_equal_to' => 'Jumlah DP tidak boleh negatif.'
                ]
            ]
        ];

        $messages = [
            'tanggal.required'      => 'Tanggal transaksi wajib diisi.',
            'id_pelanggan.required' => 'Pelanggan wajib dipilih.',
            'cart_items.min_length' => 'Keranjang belanja tidak boleh kosong.',
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('error', $this->validator->listErrors());
        }

        $jumlahDP = (float) ($jumlahDP ?? 0);

        if (empty($cartItems) || $cartItems == '[]') {
            return redirect()->back()->with('error', 'Keranjang belanja tidak boleh kosong.');
        }

        $db->transStart();

        try {
            $penjualanModel = new PenjualanModel();
            $detailModel    = new DetailPenjualanModel();
            $produkModel    = new ProdukModel();
            $keuanganModel  = new KeuanganModel();

            $totalHarga      = $this->request->getPost('total_belanja');
            $metodeBayar     = $this->request->getPost('metode_pembayaran');
            $statusBayarEnum = ($statusBayar == 'lunas') ? 'Lunas' : 'Belum Lunas';

            $dataPenjualan = [
                'tanggal'           => $tanggal,
                'total'             => $totalHarga,
                'status_pembayaran' => $statusBayarEnum,
                'metode_pembayaran' => $metodeBayar,
                'jumlah_dp'         => ($statusBayarEnum == 'Lunas') ? 0 : $jumlahDP,
                'id_user'           => session()->get('user_id'),
                'id_pelanggan'      => $idPelanggan,
            ];

            $penjualanModel->insert($dataPenjualan);
            $idPenjualanBaru = $penjualanModel->getInsertID();

            $items = json_decode($cartItems, true);
            $dataDetailBatch = [];

            foreach ($items as $item) {
                $qty = (int)($item['qty'] ?? 0);
                $subtotal = (float)($item['subtotal'] ?? 0);
                $harga_satuan = ($qty > 0) ? $subtotal / $qty : 0;

                $dataDetailBatch[] = [
                    'id_penjualan' => $idPenjualanBaru,
                    'id_produk'    => $item['id'],
                    'qty'          => $qty,
                    'harga_satuan' => $harga_satuan
                ];

                $produkModel->where('id_produk', $item['id'])
                    ->set('stok', 'stok - ' . $qty, false)
                    ->update();
            }

            if (!empty($dataDetailBatch)) {
                $detailModel->insertBatch($dataDetailBatch);
            }

            $jumlah_dibayar = ($statusBayarEnum == 'Lunas') ? $totalHarga : $jumlahDP;

            if ($jumlah_dibayar > 0) {
                $keuanganModel->insert([
                    'tanggal'     => $tanggal,
                    'keterangan'  => 'Penjualan #' . $idPenjualanBaru,
                    'pemasukan'   => $jumlah_dibayar,
                    'pengeluaran' => 0,
                    'tipe'        => ($statusBayarEnum == 'Lunas') ? 'Pemasukan' : 'DP',
                    'id_user'     => session()->get('user_id')
                ]);
            }

            $db->transComplete();

            return redirect()->to('/karyawan/input_penjualan')->with('success', 'Transaksi berhasil disimpan!');
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Error di store_penjualan: ' . $e->getMessage());
            return redirect()->to('/karyawan/input_penjualan')->with('error', 'Error: ' . $e->getMessage());
        }
    }

    // --- FUNGSI AJAX ---

    /**
     * [FIXED] Pencarian Produk AJAX untuk Select2 Kasir
     */
    public function searchProduk()
    {
        $produkModel = new ProdukModel();
        $term = $this->request->getGet('term');

        if ($term) {
            $data = $produkModel
                ->groupStart()
                    ->like('nama_produk', $term)
                    ->orLike('kode_produk', $term)
                ->groupEnd()
                ->where('stok >', 0)
                ->findAll(20);
        } else {
            $data = $produkModel
                ->where('stok >', 0)
                ->orderBy('nama_produk', 'ASC')
                ->findAll(20);
        }

        $results = [];
        foreach ($data as $item) {
            $results[] = [
                'id'   => $item['id_produk'],
                'text' => $item['nama_produk'] . ' [' . $item['kode_produk'] . '] (Stok: ' . $item['stok'] . ')',
                'data' => $item
            ];
        }

        return $this->response->setJSON(['results' => $results]);
    }

    /**
     * [FIXED] Pencarian Pelanggan AJAX untuk Select2 Kasir
     */
    public function searchPelanggan()
    {
        $pelangganModel = new PelangganModel();
        $term = $this->request->getGet('term');

        if ($term) {
            $data = $pelangganModel
                ->groupStart()
                    ->like('nama_pelanggan', $term)
                    ->orLike('no_hp', $term)
                ->groupEnd()
                ->findAll(15);
        } else {
            $data = $pelangganModel->orderBy('nama_pelanggan', 'ASC')->findAll(15);
        }

        $results = [];
        foreach ($data as $item) {
            $results[] = [
                'id'   => $item['id_pelanggan'],
                'text' => $item['nama_pelanggan'] . ' (' . $item['no_hp'] . ')',
            ];
        }

        return $this->response->setJSON(['results' => $results]);
    }

    /**
     * [FIXED] Tambah Pelanggan Baru via AJAX Modal
     */
    public function addPelanggan()
    {
        // 🔹 Validasi diperlonggar agar menerima nama/alamat bertanda baca (seperti Jl., No., RT/RW)
        $rules = [
            'nama_pelanggan' => [
                'label'  => 'Nama Pelanggan',
                'rules'  => 'required|min_length[2]|max_length[50]',
                'errors' => [
                    'required'   => 'Nama pelanggan wajib diisi.',
                    'min_length' => 'Nama pelanggan minimal 2 karakter.'
                ]
            ],
            'no_hp' => [
                'label'  => 'No. HP',
                'rules'  => 'required|min_length[8]|max_length[15]|numeric',
                'errors' => [
                    'required' => 'Nomor HP wajib diisi.',
                    'numeric'  => 'Nomor HP hanya boleh berisi angka.'
                ]
            ],
            'alamat' => [
                'label'  => 'Alamat',
                'rules'  => 'required|max_length[100]',
                'errors' => [
                    'required' => 'Alamat wajib diisi.'
                ]
            ],
        ];

        if (!$this->validate($rules)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $pelangganModel = new PelangganModel();

        $data = [
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
            'no_hp'          => $this->request->getPost('no_hp'),
            'alamat'         => $this->request->getPost('alamat'),
        ];

        $idPelangganBaru = $pelangganModel->insert($data);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Pelanggan baru berhasil ditambahkan!',
            'data'    => [
                'id'   => $idPelangganBaru,
                'text' => $data['nama_pelanggan'] . ' (' . $data['no_hp'] . ')'
            ]
        ]);
    }
}