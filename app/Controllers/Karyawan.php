<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Karyawan extends BaseController
{
    /**
     * Mengarahkan user ke dashboard/halaman utama sesuai role di session
     */
    public function dashboard()
    {
        // Ambil role dari session dan ubah ke huruf kecil
        $role = strtolower(session()->get('role') ?? '');

        switch ($role) {
            // --- Role Owner / Pemilik / Admin ---
            case 'owner':
            case 'pemilik':
            case 'superadmin':
            case 'admin':
                return redirect()->to('/owner/dashboard');

            // --- Role Keuangan ---
            case 'keuangan':
                return redirect()->to('/karyawan/keuangan/dashboard');

            // --- Role Inventaris ---
            case 'inventaris':
                return redirect()->to('/karyawan/inventaris');

            // --- Role Penjualan / Kasir / Staf ---
            case 'penjualan':
            case 'kasir':
            case 'staff':
            case 'karyawan':
            default:
                return redirect()->to('/karyawan/input_penjualan');
        }
    }

    /**
     * Index default untuk karyawan, arahkan ke dashboard.
     */
    public function index()
    {
        return redirect()->to('/karyawan/dashboard');
    }
}