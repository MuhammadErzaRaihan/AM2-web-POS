<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProdukModel;
use App\Models\PenjualanModel;
use App\Models\DetailPenjualanModel;
use App\Models\KeuanganModel;
use App\Models\PelangganModel;
use App\Models\KategoriModel;
use App\Models\SupplierModel;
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

    /**
     * Menampilkan riwayat transaksi penjualan.
     */
    public function riwayat_penjualan()
    {
        $penjualanModel = new PenjualanModel();

        $data = [
            'title'     => 'Riwayat Transaksi Penjualan',
            'penjualan' => $penjualanModel->getRiwayatPenjualan()
        ];

        return view('penjualan/riwayat_penjualan', $data);
    }

    /**
     * Menampilkan Halaman POS Kasir dengan data Produk & Kategori lengkap.
     */
    public function input_penjualan()
    {
        $produkModel   = new ProdukModel();
        $kategoriModel = new KategoriModel();

        $data = [
            'title'    => 'Input Transaksi Penjualan',
            'produk'   => $produkModel->where('stok >', 0)->orderBy('nama_produk', 'ASC')->findAll(),
            'kategori' => $kategoriModel->orderBy('nama_kategori', 'ASC')->findAll()
        ];

        return view('penjualan/input_transaksi', $data);
    }

    /**
     * Memproses dan menyimpan transaksi penjualan dari POS Kasir.
     */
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

                $produkModel->kurangiStok($item['id'], $qty);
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

    /**
     * Menampilkan form edit transaksi penjualan.
     */
    public function edit_penjualan(int $id_penjualan)
    {
        $penjualanModel = new PenjualanModel();
        $detailModel    = new DetailPenjualanModel();
        $produkModel    = new ProdukModel();
        $pelangganModel = new PelangganModel();

        $penjualan = $penjualanModel->find($id_penjualan);

        if (!$penjualan) {
            return redirect()->to('karyawan/riwayat_penjualan')->with('error', 'Transaksi tidak ditemukan.');
        }
        if ($penjualan['status_pembayaran'] == 'Lunas') {
            return redirect()->to('karyawan/riwayat_penjualan')->with('error', 'Transaksi lunas tidak dapat diedit.');
        }

        $total_tagihan = (float) $penjualan['total'];
        $sudah_dibayar = (float) $penjualan['jumlah_dp']; 
        $sisa_tagihan  = $total_tagihan - $sudah_dibayar;

        $produk = $produkModel->findAll();
        $detail_penjualan = $detailModel
            ->select('detail_penjualan.id_produk, detail_penjualan.qty, produk.nama_produk, produk.harga, produk.stok')
            ->join('produk', 'produk.id_produk = detail_penjualan.id_produk')
            ->where('detail_penjualan.id_penjualan', $id_penjualan)
            ->findAll();

        $cart_items_json = [];
        foreach ($detail_penjualan as $item) {
            $cart_items_json[] = [
                'id'    => $item['id_produk'],
                'nama'  => $item['nama_produk'],
                'harga' => (float) $item['harga'],
                'stok'  => (int) $item['stok'],
                'qty'   => (int) $item['qty'],
            ];
        }

        $pelanggan_terpilih = null;
        if ($penjualan['id_pelanggan']) {
            $pelanggan_terpilih = $pelangganModel->find($penjualan['id_pelanggan']);
        }

        $data = [
            'title'                 => 'Edit Transaksi Penjualan',
            'produk'                => $produk,
            'penjualan'             => $penjualan,
            'detail_penjualan_json' => json_encode($cart_items_json),
            'pelanggan_terpilih'    => $pelanggan_terpilih,
            'sisa_tagihan'          => $sisa_tagihan,
            'sudah_dibayar'         => $sudah_dibayar
        ];

        return view('penjualan/edit_transaksi', $data);
    }

    /**
     * Memperbarui transaksi penjualan.
     */
    public function update_penjualan($id_penjualan)
    {
        $db = \Config\Database::connect();
        $penjualanModel = new PenjualanModel();
        $detailModel    = new DetailPenjualanModel();
        $produkModel    = new ProdukModel();
        $keuanganModel  = new KeuanganModel();

        $penjualan = $penjualanModel->find($id_penjualan);
        if (!$penjualan) {
            return redirect()->to('karyawan/riwayat_penjualan')->with('error', 'Transaksi tidak ditemukan.');
        }

        $cart_items_json       = $this->request->getPost('cart_items');
        $cart_items            = json_decode($cart_items_json, true);
        $total_belanja_baru    = (float) $this->request->getPost('total'); 
        $jumlah_pelunasan_baru = (float) ($this->request->getPost('jumlah_dp') ?? 0);
        $metode_bayar_form     = $this->request->getPost('metode_pembayaran');
        $tanggal_form          = $this->request->getPost('tanggal');
        $id_pelanggan_form     = $this->request->getPost('id_pelanggan');

        $rulesUpdate = [
            'jumlah_dp' => [
                'label'  => 'Jumlah Bayar/Pelunasan',
                'rules'  => 'permit_empty|integer|less_than_equal_to[1000000000]|greater_than_equal_to[0]',
                'errors' => [
                    'integer' => 'Jumlah bayar harus angka bulat.',
                ]
            ]
        ];

        if (!$this->validate($rulesUpdate)) {
            return redirect()->back()->withInput()->with('error', $this->validator->listErrors());
        }

        $sudah_dibayar_sebelumnya = (float) $penjualan['jumlah_dp'];
        $total_dibayar_sekarang   = $sudah_dibayar_sebelumnya + $jumlah_pelunasan_baru;
        $statusBayarEnum          = 'Belum Lunas';
        $sisa_tagihan_baru        = $total_belanja_baru - $total_dibayar_sekarang;

        if ($sisa_tagihan_baru <= 1) { 
            $statusBayarEnum = 'Lunas';
            $sisa_seharusnya = $total_belanja_baru - $sudah_dibayar_sebelumnya;
            if ($jumlah_pelunasan_baru > $sisa_seharusnya) {
                $jumlah_pelunasan_baru = $sisa_seharusnya;
            }
            $total_dibayar_sekarang = $total_belanja_baru;
        }

        if (empty($cart_items) || $cart_items == '[]') {
            return redirect()->back()->withInput()->with('error', 'Keranjang tidak boleh kosong.');
        }

        $db->transStart();

        try {
            $old_details = $detailModel->where('id_penjualan', $id_penjualan)->findAll();
            foreach ($old_details as $item) {
                $produkModel->tambahStok($item['id_produk'], $item['qty']);
            }

            $detailModel->where('id_penjualan', $id_penjualan)->delete();

            $dataDetailBatch = [];
            foreach ($cart_items as $item) {
                $qty          = (int)($item['qty'] ?? 0);
                $subtotal     = (float)($item['subtotal'] ?? 0);
                $harga_satuan = ($qty > 0) ? $subtotal / $qty : 0;

                $dataDetailBatch[] = [
                    'id_penjualan' => $id_penjualan,
                    'id_produk'    => $item['id'],
                    'qty'          => $qty,
                    'harga_satuan' => $harga_satuan,
                ];
                $produkModel->kurangiStok($item['id'], $qty);
            }

            if (!empty($dataDetailBatch)) {
                $detailModel->insertBatch($dataDetailBatch);
            }

            $penjualanModel->update($id_penjualan, [
                'tanggal'           => $tanggal_form,
                'id_pelanggan'      => $id_pelanggan_form,
                'total'             => $total_belanja_baru,
                'status_pembayaran' => $statusBayarEnum,
                'metode_pembayaran' => $metode_bayar_form,
                'jumlah_dp'         => ($statusBayarEnum == 'Lunas') ? 0 : $total_dibayar_sekarang, 
            ]);

            if ($jumlah_pelunasan_baru > 0) {
                $tipeKeuangan = 'Pelunasan';
                if ($statusBayarEnum == 'Lunas') {
                    $tipeKeuangan = ($sudah_dibayar_sebelumnya > 0) ? 'Pelunasan' : 'Pemasukan';
                }

                $keuanganModel->insert([
                    'tanggal'     => $tanggal_form,
                    'keterangan'  => 'Pelunasan Transaksi #' . $id_penjualan, 
                    'pemasukan'   => $jumlah_pelunasan_baru,
                    'pengeluaran' => 0,
                    'tipe'        => $tipeKeuangan,
                    'id_user'     => session()->get('user_id')
                ]);
            }

            $db->transComplete();

            return redirect()->to('karyawan/riwayat_penjualan')->with('success', 'Transaksi #' . $id_penjualan . ' berhasil diperbarui.');
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->to('karyawan/riwayat_penjualan')->with('error', 'Gagal memperbarui transaksi: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan detail transaksi.
     */
    public function detail_penjualan($id_penjualan)
    {
        $penjualanModel = new PenjualanModel();
        $detailModel    = new DetailPenjualanModel();

        $data['title']        = 'Detail Transaksi';
        $data['penjualan']    = $penjualanModel->getPenjualanById($id_penjualan);
        $data['detail_items'] = $detailModel->getDetailItems($id_penjualan);

        if (empty($data['penjualan'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data penjualan tidak ditemukan: ' . $id_penjualan);
        }

        return view('penjualan/detail_penjualan', $data);
    }

    /**
     * Menghapus transaksi penjualan dan mengembalikan stok.
     */
    public function delete_penjualan($id_penjualan)
    {
        $penjualanModel = new PenjualanModel();
        $detailModel    = new DetailPenjualanModel();
        $produkModel    = new ProdukModel();
        $keuanganModel  = new KeuanganModel();

        $penjualan = $penjualanModel->find($id_penjualan);
        if (!$penjualan) {
            return redirect()->to('karyawan/riwayat_penjualan')->with('error', 'Transaksi tidak ditemukan.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $old_details = $detailModel->where('id_penjualan', $id_penjualan)->findAll();

            foreach ($old_details as $item) {
                $produkModel->tambahStok($item['id_produk'], $item['qty']);
            }

            $detailModel->where('id_penjualan', $id_penjualan)->delete();
            $keuanganModel->like('keterangan', '#' . $id_penjualan)->delete();
            $penjualanModel->delete($id_penjualan);

            $db->transComplete();

            return redirect()->to('karyawan/riwayat_penjualan')->with('success', 'Transaksi #' . $id_penjualan . ' berhasil dihapus.');
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', '[DELETE_PENJUALAN] ' . $e->getMessage());
            return redirect()->to('karyawan/riwayat_penjualan')->with('error', 'Gagal menghapus transaksi.');
        }
    }

    // --- METODE INPUT RESTOK BARANG MASUK DARI KASIR ---

    /**
     * Halaman Input Stok Barang Masuk oleh Kasir.
     * Mengatasi Error 404 pada Rute input_restok!
     */
    public function input_restok()
    {
        $produkModel   = new ProdukModel();
        $supplierModel = new SupplierModel();
        $kategoriModel = new KategoriModel();

        $data = [
            'title'     => 'Input Stok Barang Masuk (Kasir)',
            'produk'    => $produkModel->orderBy('nama_produk', 'ASC')->findAll(),
            'suppliers' => $supplierModel->orderBy('nama_supplier', 'ASC')->findAll(),
            'kategori'  => $kategoriModel->orderBy('nama_kategori', 'ASC')->findAll()
        ];

        return view('inventaris/input_inventaris', $data);
    }

    /**
     * Memproses tambah stok produk oleh kasir.
     */
    public function store_restok()
    {
        $restokModel = new RestokModel();
        $produkModel = new ProdukModel();

        $id_produk   = $this->request->getPost('id_produk');
        $jumlah      = (int) $this->request->getPost('jumlah');
        $id_supplier = $this->request->getPost('id_supplier');

        if ($jumlah <= 0) {
            return redirect()->back()->with('error', 'Jumlah stok masuk harus lebih dari 0.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $restokModel->insert([
            'id_produk'   => $id_produk,
            'jumlah'      => $jumlah,
            'id_supplier' => $id_supplier,
            'tanggal'     => date('Y-m-d H:i:s'),
            'id_user'     => session()->get('user_id'),
            'status'      => 'Selesai'
        ]);

        $produkModel->tambahStok($id_produk, $jumlah);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Gagal menambah stok produk.');
        }

        return redirect()->back()->with('success', 'Stok produk berhasil ditambahkan!');
    }

    /**
     * Memproses tambah produk baru langsung dari kasir.
     */
    public function store_produk_kasir()
    {
        $produkModel = new ProdukModel();

        $fileGambar = $this->request->getFile('gambar_produk');
        $namaGambar = 'default.jpg';

        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('uploads/produk', $namaGambar);
        }

        $data = [
            'kode_produk'   => strtoupper($this->request->getPost('kode_produk')),
            'nama_produk'   => $this->request->getPost('nama_produk'),
            'id_kategori'   => $this->request->getPost('id_kategori'),
            'id_supplier'   => $this->request->getPost('id_supplier'),
            'harga'         => $this->request->getPost('harga'),
            'stok'          => $this->request->getPost('stok'),
            'tanggal_masuk' => $this->request->getPost('tanggal_masuk'),
            'gambar_produk' => $namaGambar,
        ];

        if ($produkModel->insert($data)) {
            return redirect()->back()->with('success', 'Produk baru berhasil ditambahkan!');
        }

        return redirect()->back()->with('error', 'Gagal menambahkan produk baru.');
    }

    // --- FUNGSI AJAX ---

    /**
     * Pencarian Produk AJAX untuk Select2 Kasir.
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
     * Pencarian Pelanggan AJAX untuk Select2 Kasir.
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
     * Tambah Pelanggan Baru via AJAX Modal.
     */
    public function addPelanggan()
    {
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