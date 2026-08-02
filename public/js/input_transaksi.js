let cart = []; 

const daftarProduk = document.getElementById('daftar-produk');
const cartList = document.getElementById('cart-items-list');
const totalDisplay = document.getElementById('total-belanja-display');
const totalHidden = document.getElementById('total_belanja_hidden');
const cartHidden = document.getElementById('cart_items_hidden');
const btnBayar = document.getElementById('btn-bayar');
const btnReset = document.getElementById('btn-reset');
const statusBayar = document.getElementById('status_bayar');

const inputDPDiv = document.getElementById('input-dp'); 
const inputDP = document.getElementById('jumlah_dp'); 

if (inputDP) {
    inputDP.addEventListener('keydown', function(event) {
        const forbiddenKeys = ['-', '+', '.', 'e', 'E', ',', 'ArrowDown']; 
        if (forbiddenKeys.includes(event.key)) {
            event.preventDefault();
        }
    });

    inputDP.addEventListener('input', function() {
        const maxLimit = 1000000000;
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value === '') return;
        if (parseInt(this.value) > maxLimit) {
            this.value = maxLimit; 
        }
    });
}

const inputTanggal = document.getElementById('tanggal');
const selectPelanggan = $('#cari-pelanggan');
const selectBarang = $('#cari-barang');
const modalPelanggan = $('#modalTambahPelanggan');
const btnSimpanPelanggan = $('#btn-simpan-pelanggan');
const formAddPelanggan = $('#form-add-pelanggan');
const modalErrors = $('#modal-errors');

// =======================================================
// Validasi Cek Form dan Aktifkan Tombol Simpan
// =======================================================
function validateForm() {
    let isValid = true;

    if (cart.length === 0) {
        isValid = false;
    }

    if (inputTanggal && inputTanggal.value === '') {
        isValid = false;
    }

    if (selectPelanggan && (selectPelanggan.val() === null || selectPelanggan.val() === '')) {
        isValid = false;
    }

    if (statusBayar && statusBayar.value === 'belum_lunas') {
        const dpValue = parseFloat(inputDP.value);
        if (!inputDP || inputDP.value === '' || isNaN(dpValue) || dpValue <= 0) {
            isValid = false;
        }
    }

    if (btnBayar) {
        btnBayar.disabled = !isValid;
    }
}

// =======================================================
// Inisialisasi Select2 & Event Handlers
// =======================================================
$(document).ready(function () {

    const formTransaksi = $('#form-transaksi');
    // Ambil URL Route dari data-attribute form
    const searchPelangganUrl = formTransaksi.attr('data-url-search-pelanggan') || '/karyawan/search_pelanggan';
    const searchProdukUrl    = formTransaksi.attr('data-url-search-produk') || '/karyawan/search_produk';
    const addPelangganUrl    = formTransaksi.attr('data-url-add-pelanggan') || '/karyawan/add_pelanggan';

    // 1. Inisialisasi Select2 Pelanggan
    if (selectPelanggan.length) {
        selectPelanggan.select2({
            theme: "bootstrap-5",
            placeholder: 'Cari nama / No. HP pelanggan...',
            allowClear: true,
            ajax: {
                url: searchPelangganUrl, 
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    return {
                        results: data.results
                    };
                },
                cache: true
            }
        });
    }

    // 2. Inisialisasi Select2 Cari Barang / Scan SKU
    if (selectBarang.length) {
        selectBarang.select2({
            theme: "bootstrap-5",
            placeholder: 'Ketik nama barang / scan SKU...',
            allowClear: true,
            ajax: {
                url: searchProdukUrl, 
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    return {
                        results: data.results
                    };
                },
                cache: true
            }
        });

        // Event handler ketika produk dipilih dari PENCARIAN SELECT2
        selectBarang.on('select2:select', function (e) {
            var selectedData = e.params.data;
            var itemData = selectedData.data || selectedData;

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

    // 3. Event Handler Tambah Pelanggan Baru (AJAX)
    if (btnSimpanPelanggan.length) {
        btnSimpanPelanggan.off('click').on('click', function (e) {
            e.preventDefault();

            $.ajax({
                url: addPelangganUrl,
                method: "POST",
                data: formAddPelanggan.serialize(),
                dataType: "json",
                success: function (response) {
                    if (response.status === 'success') {
                        // Tutup Modal
                        modalPelanggan.modal('hide');
                        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                            var modalElem = document.getElementById('modalTambahPelanggan');
                            var modalInstance = bootstrap.Modal.getInstance(modalElem);
                            if (modalInstance) modalInstance.hide();
                        }
                        $('.modal-backdrop').remove();

                        if (typeof Swal === 'function') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            });
                        }

                        // Tambahkan dan pilih pelanggan baru secara otomatis
                        var newOption = new Option(response.data.text, response.data.id, true, true);
                        selectPelanggan.append(newOption).trigger('change');

                        formAddPelanggan[0].reset();
                        modalErrors.hide();
                        validateForm(); 
                    }
                },
                error: function (xhr) {
                    if (xhr.status === 400 && xhr.responseJSON && xhr.responseJSON.errors) {
                        var errors = xhr.responseJSON.errors;
                        var errorHtml = '<ul class="mb-0 text-start">';
                        $.each(errors, function (key, value) {
                            errorHtml += '<li>' + value + '</li>';
                        });
                        errorHtml += '</ul>';
                        modalErrors.html(errorHtml).show();
                    } else {
                        if (typeof Swal === 'function') {
                            Swal.fire('Gagal!', 'Terjadi kesalahan sistem saat menyimpan pelanggan.', 'error');
                        } else {
                            alert('Terjadi kesalahan sistem saat menyimpan pelanggan.');
                        }
                    }
                }
            });
        });
    }

    modalPelanggan.on('hidden.bs.modal', function () {
        modalErrors.hide().html('');
        formAddPelanggan[0].reset();
    });

    // 4. Handler Filter Kategori Pills
    $(document).on('click', '.filter-btn', function (e) {
        e.preventDefault();

        $('.filter-btn').removeClass('btn-gold active').addClass('btn-outline-gold');
        $(this).removeClass('btn-outline-gold').addClass('btn-gold active');

        const selectedCat = String($(this).attr('data-category') || $(this).data('category'));
        const productItems = $('.product-item');

        productItems.each(function () {
            const itemCat = String($(this).attr('data-category') || $(this).data('category'));

            if (selectedCat === 'all' || itemCat === selectedCat) {
                $(this).removeClass('d-none').show();
            } else {
                $(this).addClass('d-none').hide();
            }
        });
    });

    if (inputTanggal) inputTanggal.addEventListener('change', validateForm);
    if (selectPelanggan.length) selectPelanggan.on('change', validateForm);
    if (statusBayar) statusBayar.addEventListener('change', validateForm);
    if (inputDP) inputDP.addEventListener('input', validateForm); 

    validateForm(); 
}); 

// =======================================================
// Fungsi Keranjang POS
// =======================================================

if (daftarProduk) {
    daftarProduk.addEventListener('click', function (e) {
        let item = e.target.closest('.produk-item');
        if (item) {
            const product = {
                id: String(item.dataset.id),
                nama: item.dataset.nama,
                harga: parseFloat(item.dataset.harga),
                stok: parseInt(item.dataset.stok),
                qty: 1
            };
            tambahKeKeranjang(product);
        }
    });
}

if (btnReset) {
    btnReset.addEventListener('click', function () {
        if (typeof Swal === 'function') {
            Swal.fire({
                title: 'Reset Transaksi?',
                text: "Anda yakin ingin menghapus semua inputan transaksi?",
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
    });
}

function resetTransaksi() {
    cart = [];
    updateKeranjang();

    if (inputTanggal) inputTanggal.value = new Date().toISOString().split('T')[0];
    if (selectPelanggan.length) selectPelanggan.val(null).trigger('change');
    if (selectBarang.length) selectBarang.val(null).trigger('change');

    const selectMetodeBayar = document.getElementById('metode_bayar');
    if (selectMetodeBayar) {
        selectMetodeBayar.value = selectMetodeBayar.options[0].value;
    }

    if (statusBayar) {
        statusBayar.value = statusBayar.options[0].value; 
        statusBayar.dispatchEvent(new Event('change'));
    }

    validateForm();
}

if (statusBayar) {
    statusBayar.addEventListener('change', function () {
        if (this.value === 'belum_lunas') {
            if (inputDPDiv) inputDPDiv.style.display = 'block';
            if (inputDP) inputDP.setAttribute('required', 'required');
        } else {
            if (inputDPDiv) inputDPDiv.style.display = 'none';
            if (inputDP) {
                inputDP.removeAttribute('required');
                inputDP.value = '';
            }
        }
        validateForm(); 
    });
}

function tambahKeKeranjang(product) {
    const itemAda = cart.find(item => String(item.id) === String(product.id));

    if (itemAda) {
        if (itemAda.qty < product.stok) {
            itemAda.qty++;
        } else {
            if (typeof Swal === 'function') {
                Swal.fire({
                    icon: 'error',
                    title: 'Stok Tidak Cukup',
                    text: 'Stok produk ' + product.nama + ' tersisa ' + product.stok + ' pcs!'
                });
            } else {
                alert('Stok produk ' + product.nama + ' tersisa ' + product.stok + ' pcs!');
            }
        }
    } else {
        if (product.stok > 0) {
            cart.push(product);
        } else {
            if (typeof Swal === 'function') {
                Swal.fire({
                    icon: 'error',
                    title: 'Stok Habis',
                    text: 'Stok produk ' + product.nama + ' telah habis!'
                });
            } else {
                alert('Stok produk ' + product.nama + ' telah habis!');
            }
        }
    }
    updateKeranjang();
}

function updateKeranjang() {
    if (!cartList) return;
    cartList.innerHTML = '';

    if (cart.length === 0) {
        cartList.innerHTML = `
            <div class="text-center py-5" id="cart-empty-state">
                <i class="fas fa-shopping-basket fa-3x mb-2 text-gold opacity-50"></i>
                <p class="text-muted mb-0" id="cart-empty-msg">Keranjang masih kosong</p>
                <small class="text-muted">Klik produk di kiri atau cari barang</small>
            </div>
        `;
    } else {
        cart.forEach(item => {
            const itemDiv = document.createElement('div');
            itemDiv.classList.add('p-2', 'mb-2', 'border', 'border-secondary', 'rounded', 'bg-dark');
            const subtotal = item.harga * item.qty;

            itemDiv.innerHTML = `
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
                    <button type="button" class="btn btn-link text-danger p-0 border-0 ms-2" onclick="hapusDariKeranjang('${item.id}')">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
                <div class="d-flex align-items-center justify-content-between pt-1 border-top border-secondary">
                    <label class="mb-0 text-muted small">Kuantitas:</label>
                    <div class="input-group input-group-sm" style="width: 110px;">
                        <button class="btn btn-outline-warning btn-sm" type="button" onclick="ubahQty('${item.id}', 'kurang')">-</button>
                        <input type="text" class="form-control form-control-sm text-center bg-black text-gold fw-bold border-secondary px-1" value="${item.qty}" readonly>
                        <button class="btn btn-outline-warning btn-sm" type="button" onclick="ubahQty('${item.id}', 'tambah')">+</button>
                    </div>
                </div>
            `;
            cartList.appendChild(itemDiv);
        });
    }
    hitungTotal();
    validateForm(); 
}

function ubahQty(id, aksi) {
    const item = cart.find(item => String(item.id) === String(id));
    if (!item) return;

    const produkEl = daftarProduk ? daftarProduk.querySelector(`.produk-item[data-id="${id}"]`) : null;
    const stokAsli = produkEl ? parseInt(produkEl.dataset.stok) : item.stok;

    if (aksi === 'tambah') {
        if (item.qty < stokAsli) {
            item.qty++;
        } else {
            if (typeof Swal === 'function') {
                Swal.fire({
                    icon: 'error',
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
        } else {
            hapusDariKeranjang(id);
            return;
        }
    }

    updateKeranjang();
}

function hapusDariKeranjang(id) {
    if (typeof Swal === 'function') {
        Swal.fire({
            title: 'Hapus Produk?',
            text: "Hapus produk ini dari keranjang?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#606060',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                cart = cart.filter(item => String(item.id) !== String(id));
                updateKeranjang();
            }
        });
    } else {
        if (confirm('Hapus produk ini dari keranjang?')) {
            cart = cart.filter(item => String(item.id) !== String(id));
            updateKeranjang();
        }
    }
}

function hitungTotal() {
    let total = 0;
    cart.forEach(item => {
        item.subtotal = item.harga * item.qty;
        total += item.subtotal;
    });
    if (totalDisplay) totalDisplay.innerHTML = 'Rp ' + number_format(total);
    if (totalHidden) totalHidden.value = total;
    if (cartHidden) cartHidden.value = JSON.stringify(cart);
}

function number_format(number) {
    return new Intl.NumberFormat('id-ID').format(number);
}