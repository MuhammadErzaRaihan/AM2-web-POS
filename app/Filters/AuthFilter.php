<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // 1. Cek apakah pengguna sudah login
        if (!$session->get('isLoggedIn')) {
            // Jika request datang dari AJAX (Select2, Modal, Fetch API)
            if ($request->isAJAX()) {
                return response()->setStatusCode(401)->setJSON([
                    'status'  => 'error',
                    'message' => 'Sesi login telah berakhir. Silakan login kembali.'
                ]);
            }
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Ambil role dari session (di-trim dan lowercase untuk konsistensi)
        $userRole = strtolower(trim((string) $session->get('role')));

        // Role Superadmin dan Admin selalu diizinkan mengakses seluruh endpoint
        if (in_array($userRole, ['superadmin', 'admin'], true)) {
            return;
        }

        // 3. Cek jika rute membutuhkan role khusus (arguments dari Routes.php)
        if (!empty($arguments)) {
            $isAllowed = false;

            /**
             * Pemetaan Alias Role:
             * Menyelaraskan variasi penamaan role di database/session agar tidak bentrok dengan argument route.
             */
            $roleAliases = [
                'penjualan' => ['penjualan', 'kasir', 'karyawan', 'staff'],
                'kasir'     => ['penjualan', 'kasir', 'karyawan', 'staff'],
                'karyawan'  => ['penjualan', 'kasir', 'karyawan', 'staff'],
                'staff'     => ['penjualan', 'kasir', 'karyawan', 'staff'],
                'inventaris'=> ['inventaris', 'gudang', 'stok'],
                'keuangan'  => ['keuangan', 'akunting', 'accounting'],
                'owner'     => ['owner', 'pemilik']
            ];

            // Ambil daftar role yang setara dengan role user saat ini
            $userRoleGroup = $roleAliases[$userRole] ?? [$userRole];

            foreach ($arguments as $allowedRole) {
                $allowedRoleLower = strtolower(trim($allowedRole));

                // Cek langsung atau via kelompok alias role
                if (in_array($allowedRoleLower, $userRoleGroup, true) || $userRole === $allowedRoleLower) {
                    $isAllowed = true;
                    break;
                }
            }

            if (!$isAllowed) {
                // Jika request via AJAX (Select2 / Modal / XHR)
                if ($request->isAJAX()) {
                    return response()->setStatusCode(403)->setJSON([
                        'status'  => 'error',
                        'message' => 'Akses ditolak: Role (' . $userRole . ') Anda tidak memiliki hak akses ke endpoint ini.'
                    ]);
                }

                // Tentukan dashboard default untuk redirect HTTP normal
                $redirectURL = '/';
                if (in_array($userRole, ['owner', 'pemilik'], true)) {
                    $redirectURL = '/owner';
                } elseif (in_array($userRole, ['penjualan', 'kasir', 'karyawan', 'staff'], true)) {
                    $redirectURL = '/karyawan/dashboard';
                } elseif (in_array($userRole, ['keuangan', 'akunting'], true)) {
                    $redirectURL = '/karyawan/keuangan/laporan';
                } elseif (in_array($userRole, ['inventaris', 'gudang'], true)) {
                    $redirectURL = '/karyawan/inventaris';
                }

                return redirect()->to(base_url($redirectURL))->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada tindakan pasca-request
    }
}