// State global keranjang belanja POS Kasir
let cart = [];

/**
 * Format angka ke format mata uang Rupiah Indonesia
 */
function number_format(number) {
    return new Intl.NumberFormat('id-ID').format(number || 0);
}

/**
 * Memeriksa kelengkapan form dan mengaktifkan/menonaktifkan tombol Simpan Transaksi
 */
function validateForm() {
    let isValid = true;

    // 1. Cek isi keranjang belanja
    if (!cart || cart.length === 0) {
        isValid = false;
    }

    // 2. Cek tanggal
    const tglVal = jQuery('#tanggal').val();
    if (!tglVal) {
        isValid = false;
    }

    // 3. Cek pelanggan
    let pelangganVal = jQuery('#cari-pelanggan').val();
    if (!pelangganVal) {
        // Auto select pilihan pertama jika belum terpilih
        const $firstOpt = jQuery('#cari-pelanggan option:nth-child(2)');
        if ($firstOpt.length && $firstOpt.val()) {
            jQuery('#cari-pelanggan').val($firstOpt.val()).trigger('change.select2');
            pelangganVal = $firstOpt.val();
        } else {
            isValid = false;
        }
    }

    // 4. Cek nominal DP jika status pembayaran Belum Lunas
    if (jQuery('#status_bayar').val() === 'belum_lunas') {
        const dpVal = parseFloat(jQuery('#jumlah_dp').val());
        if (isNaN(dpVal) || dpVal <= 0) {
            isValid = false;
        }
    }

    // Switch disabled state tombol simpan
    jQuery('#btn-bayar').prop('disabled', !isValid);
}

/**
 * Kalkulasi total belanja dan perbarui input hidden untuk controller
 */
function hitungTotal() {
    let total = 0;
    cart.forEach(item => {
        item.subtotal = item.harga * item.qty;
        total += item.subtotal;
    });

    jQuery('#total-belanja-display').text('Rp ' + number_format(total));
    jQuery('#total_belanja_hidden').val(total);
    jQuery('#cart_items_hidden').val(JSON.stringify(cart));

    validateForm();
}

/**
 * Merender daftar produk di keranjang kanan
 */
function updateKeranjang() {
    const $cartList = jQuery('#cart-items-list');
    if (!$cartList.length) return;

    $cartList.empty();

    if (!cart || cart.length === 0) {
        $cartList.html(`
            <div class="text-center py-5" id="cart-empty-state">
                <i class="fas fa-shopping-basket fa-3x mb-2 text-gold opacity-50"></i>
                <p class="text-muted mb-0">Keranjang masih kosong</p>
                <small class="text-muted">Klik produk di kiri atau ketik nama/SKU</small>
            </div>
        `);
    } else {
        cart.forEach(item => {
            const subtotal = item.harga * item.qty;
            const itemHtml = `
                <div class="p-2 mb-2 border border-secondary rounded bg-dark cart-item-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="flex-grow-1">
                            <h6 class="mb-1 fw-bold text-light" style="font-size: 0.88rem;">
                                <i class="fas fa-box me-1 text-gold"></i>
                                ${item.nama}
                            </h6>
                            <small class="text-muted d-block mb-1">
                                @ Rp ${number_format(item.harga)}
                            </small>
                            <small class="fw-bold text-gold">
                                Subtotal: Rp ${number_format(subtotal)}
                            </small>
                        </div>
                        <button type="button" class="btn btn-link text-danger p-0 border-0 ms-2 btn-hapus-item" onclick="hapusItemKeranjang('${item.id}')" title="Hapus">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pt-1 border-top border-secondary">
                        <label class="mb-0 text-muted small">Kuantitas:</label>
                        <div class="input-group input-group-sm" style="width: 110px;">
                            <button class="btn btn-outline-warning btn-sm" type="button" onclick="ubahQtyItem('${item.id}', 'kurang')">-</button>
                            <input type="text" class="form-control form-control-sm text-center bg-black text-gold fw-bold border-secondary px-1" value="${item.qty}" readonly>
                            <button class="btn btn-outline-warning btn-sm" type="button" onclick="ubahQtyItem('${item.id}', 'tambah')">+</button>
                        </div>
                    </div>
                </div>
            `;
            $cartList.append(itemHtml);
        });
    }

    hitungTotal();
}

/**
 * Menambahkan produk ke array keranjang
 */
function tambahKeKeranjang(product) {
    if (!product || !product.id || product.id === 'undefined') return;

    const productIdStr = String(product.id);
    const itemAda = cart.find(item => String(item.id) === productIdStr);

    if (itemAda) {
        if (itemAda.qty < product.stok) {
            itemAda.qty++;
        } else {
            if (typeof Swal === 'function') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Stok Tidak Cukup',
                    text: 'Stok produk ' + product.nama + ' tersisa ' + product.stok + ' pcs!',
                    timer: 2000,
                    showConfirmButton: false
                });
            } else {
                alert('Stok produk ' + product.nama + ' tersisa ' + product.stok + ' pcs!');
            }
            return;
        }
    } else {
        if (product.stok > 0) {
            cart.push({
                id: productIdStr,
                nama: product.nama,
                harga: parseFloat(product.harga || 0),
                stok: parseInt(product.stok || 0),
                qty: 1
            });
        } else {
            if (typeof Swal === 'function') {
                Swal.fire({
                    icon: 'error',
                    title: 'Stok Habis',
                    text: 'Stok produk ' + product.nama + ' telah habis!',
                    timer: 2000,
                    showConfirmButton: false
                });
            } else {
                alert('Stok produk ' + product.nama + ' telah habis!');
            }
            return;
        }
    }
    updateKeranjang();
}

/**
 * Function dipanggil saat produk diklik di grid
 */
window.pilihProduk = function (el) {
    const $el = jQuery(el).hasClass('produk-item') ? jQuery(el) : jQuery(el).closest('.produk-item');
    if (!$el.length) return;

    const product = {
        id: String($el.attr('data-id')),
        kode: String($el.attr('data-kode') || ''),
        nama: String($el.attr('data-nama') || ''),
        harga: parseFloat($el.attr('data-harga') || 0),
        stok: parseInt($el.attr('data-stok') || 0),
        qty: 1
    };
    
    tambahKeKeranjang(product);
};

window.filterKategori = function (el, catId) {
    jQuery('.filter-btn').removeClass('btn-gold active').addClass('btn-outline-gold');
    jQuery(el).removeClass('btn-outline-gold').addClass('btn-gold active');

    const selectedCat = String(catId);
    const $productItems = jQuery('.product-item');

    $productItems.each(function () {
        const itemCat = String(jQuery(this).attr('data-category'));

        if (selectedCat === 'all' || itemCat === selectedCat) {
            jQuery(this).removeClass('d-none').show();
        } else {
            jQuery(this).addClass('d-none').hide();
        }
    });
};

window.ubahQtyItem = function (id, aksi) {
    const item = cart.find(i => String(i.id) === String(id));
    if (!item) return;

    const $produkEl = jQuery('.produk-item[data-id="' + id + '"]');
    const stokAsli = $produkEl.length ? parseInt($produkEl.attr('data-stok')) : item.stok;

    if (aksi === 'tambah') {
        if (item.qty < stokAsli) {
            item.qty++;
            updateKeranjang();
        } else {
            if (typeof Swal === 'function') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Stok Tidak Cukup',
                    text: 'Stok tersisa hanya: ' + stokAsli,
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        }
    } else if (aksi === 'kurang') {
        if (item.qty > 1) {
            item.qty--;
            updateKeranjang();
        } else {
            hapusItemKeranjang(id);
        }
    }
};

window.hapusItemKeranjang = function (id) {
    cart = cart.filter(i => String(i.id) !== String(id));
    updateKeranjang();
};

function resetTransaksi() {
    cart = [];
    updateKeranjang();

    jQuery('#tanggal').val(new Date().toISOString().split('T')[0]);
    jQuery('#cari-barang').val(null).trigger('change');
    jQuery('#status_bayar').val('lunas').trigger('change');
    jQuery('#metode_bayar').val('Tunai');
    jQuery('#jumlah_dp').val('');

    validateForm();
}

window.triggerResetTransaksi = function () {
    if (typeof Swal === 'function') {
        Swal.fire({
            title: 'Reset Transaksi?',
            text: "Anda yakin ingin menghapus semua isi keranjang?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#606060',
            confirmButtonText: 'Ya, Reset!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                resetTransaksi();
            }
        });
    } else {
        if (confirm('Anda yakin ingin mereset transaksi?')) {
            resetTransaksi();
        }
    }
};

window.simpanPelangganBaru = function (e) {
    if (e) e.preventDefault();

    const $formTransaksi   = jQuery('#form-transaksi');
    const addPelangganUrl  = $formTransaksi.attr('data-url-add-pelanggan') || '/karyawan/add_pelanggan';
    const $formAdd         = jQuery('#form-add-pelanggan');
    const $modalErrors     = jQuery('#modal-errors');
    const $selectPelanggan = jQuery('#cari-pelanggan');

    $modalErrors.hide().empty();

    jQuery.ajax({
        url: addPelangganUrl,
        method: "POST",
        data: $formAdd.serialize(),
        dataType: "json",
        success: function (response) {
            if (response.status === 'success') {
                if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    const modalElem = document.getElementById('modalTambahPelanggan');
                    const modalInst = bootstrap.Modal.getInstance(modalElem) || new bootstrap.Modal(modalElem);
                    modalInst.hide();
                } else {
                    jQuery('#modalTambahPelanggan').modal('hide');
                }

                jQuery('.modal-backdrop').remove();

                if (typeof Swal === 'function') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                }

                const newOption = new Option(response.data.text, response.data.id, true, true);
                $selectPelanggan.append(newOption).trigger('change');

                $formAdd[0].reset();
                validateForm();
            }
        },
        error: function (xhr) {
            if (xhr.status === 400 && xhr.responseJSON && xhr.responseJSON.errors) {
                let errors = xhr.responseJSON.errors;
                let errorHtml = '<ul class="mb-0 text-start">';
                jQuery.each(errors, function (key, value) {
                    errorHtml += '<li>' + value + '</li>';
                });
                errorHtml += '</ul>';
                $modalErrors.html(errorHtml).show();
            } else {
                if (typeof Swal === 'function') {
                    Swal.fire('Gagal!', 'Terjadi kesalahan sistem saat menyimpan pelanggan.', 'error');
                } else {
                    alert('Terjadi kesalahan sistem saat menyimpan pelanggan.');
                }
            }
        }
    });
};

jQuery(document).ready(function ($) {
    const $formTransaksi     = $('#form-transaksi');
    const $selectPelanggan   = $('#cari-pelanggan');
    const $selectBarang      = $('#cari-barang');

    const searchProdukUrl    = $formTransaksi.attr('data-url-search-produk') || '/karyawan/search_produk';

    // 1. Inisialisasi Select2 Pelanggan (Searchable Dropdown dari HTML Options)
    if ($selectPelanggan.length && $.fn.select2) {
        $selectPelanggan.select2({
            theme: "bootstrap-5",
            placeholder: 'Cari pelanggan...',
            allowClear: false
        }).on('change', validateForm);
    }

    // 2. Inisialisasi Select2 Cari Barang / Scan SKU via AJAX
    if ($selectBarang.length && $.fn.select2) {
        $selectBarang.select2({
            theme: "bootstrap-5",
            placeholder: 'Ketik nama barang / scan SKU...',
            allowClear: true,
            ajax: {
                url: searchProdukUrl,
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term,
                        term: params.term
                    };
                },
                processResults: function (data) {
                    return { results: data.results || [] };
                },
                cache: true
            }
        }).on('select2:select', function (e) {
            const selectedData = e.params.data;
            const itemData = selectedData.data || selectedData;

            if (itemData) {
                const product = {
                    id: String(itemData.id_produk || itemData.id),
                    nama: itemData.nama_produk || itemData.text,
                    harga: parseFloat(itemData.harga || 0),
                    stok: parseInt(itemData.stok || 0),
                    qty: 1
                };
                tambahKeKeranjang(product);
            }
            $(this).val(null).trigger('change');
        });
    }

    // 3. Toggle Input DP
    $(document).on('change', '#status_bayar', function () {
        if ($(this).val() === 'belum_lunas') {
            $('#input-dp').show();
            $('#jumlah_dp').attr('required', 'required');
        } else {
            $('#input-dp').hide();
            $('#jumlah_dp').removeAttr('required').val('');
        }
        validateForm();
    });

    $(document).on('input change', '#jumlah_dp, #tanggal', validateForm);

    // 4. Mencegah submit jika payload kosong
    $formTransaksi.on('submit', function (e) {
        if (cart.length === 0) {
            e.preventDefault();
            if (typeof Swal === 'function') {
                Swal.fire('Keranjang Kosong', 'Pilih minimal satu produk sebelum memproses transaksi.', 'warning');
            } else {
                alert('Pilih minimal satu produk sebelum memproses transaksi.');
            }
            return false;
        }
        $('#cart_items_hidden').val(JSON.stringify(cart));
    });

    // Inisialisasi awal
    validateForm();
});