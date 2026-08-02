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
        const maxLimit = 1000000000; // limit 1 miliar
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value === '') return;
        if (parseInt(this.value) > maxLimit) {
            this.value = maxLimit; 
        }
    });
}

const inputTanggal = document.getElementById('tanggal');
const selectPelanggan = $('#cari-pelanggan');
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
        if (inputDP.value === '' || isNaN(dpValue) || dpValue <= 0) {
            isValid = false;
        }
    }

    if (btnBayar) {
        btnBayar.disabled = !isValid;
    }
}

// =======================================================
// Inisialisasi Select2
// =======================================================
$(document).ready(function () {

    const formTransaksi = $('#form-transaksi');
    const searchPelangganUrl = formTransaksi.data('url-search-pelanggan');
    const addPelangganUrl = formTransaksi.data('url-add-pelanggan');

    if (selectPelanggan.length) {
        selectPelanggan.select2({
            theme: "bootstrap-5",
            placeholder: 'Cari nama atau No. HP pelanggan...',
            allowClear: false,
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

    // Event handler untuk tombol Simpan Pelanggan Baru
    if (btnSimpanPelanggan.length) {
        btnSimpanPelanggan.on('click', function () {
            $.ajax({
                url: addPelangganUrl,
                method: "POST",
                data: formAddPelanggan.serialize(),
                dataType: "json",
                success: function (response) {
                    if (response.status === 'success') {
                        // Tutup modal kompatibel Bootstrap 4 & 5
                        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                            var modalInstance = bootstrap.Modal.getInstance(document.getElementById('modalTambahPelanggan'));
                            if (modalInstance) modalInstance.hide();
                        } else {
                            modalPelanggan.modal('hide');
                        }

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        });
                        var newOption = new Option(response.data.text, response.data.id, true, true);
                        selectPelanggan.append(newOption).trigger('change');
                        formAddPelanggan[0].reset();
                        modalErrors.hide();
                        validateForm(); 
                    }
                },
                error: function (xhr) {
                    if (xhr.status === 400) {
                        var errors = xhr.responseJSON.errors;
                        var errorHtml = '<ul>';
                        $.each(errors, function (key, value) {
                            errorHtml += '<li>' + value + '</li>';
                        });
                        errorHtml += '</ul>';
                        modalErrors.html(errorHtml).show();
                    } else {
                        Swal.fire('Error!', 'Terjadi kesalahan, silakan coba lagi.', 'error');
                    }
                }
            });
        });
    }

    modalPelanggan.on('hidden.bs.modal', function () {
        modalErrors.hide().html('');
        formAddPelanggan[0].reset();
    });

    if (inputTanggal) inputTanggal.addEventListener('change', validateForm);
    if (selectPelanggan.length) selectPelanggan.on('change', validateForm);
    if (statusBayar) statusBayar.addEventListener('change', validateForm);
    if (inputDP) inputDP.addEventListener('input', validateForm); 

    validateForm(); 
}); 


// =======================================================
// Fungsi-fungsi Keranjang (AM2 Soft Gold Styling)
// =======================================================

// Klik produk di GRID KIRI
if (daftarProduk) {
    daftarProduk.addEventListener('click', function (e) {
        let item = e.target.closest('.produk-item');
        if (item) {
            const product = {
                id: item.dataset.id,
                nama: item.dataset.nama,
                harga: parseFloat(item.dataset.harga),
                stok: parseInt(item.dataset.stok),
                qty: 1
            };
            tambahKeKeranjang(product);
        }
    });
}

// Tombol Reset
if (btnReset) {
    btnReset.addEventListener('click', function () {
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
                cart = [];
                updateKeranjang();

                if (inputTanggal) inputTanggal.value = new Date().toISOString().split('T')[0];
                if (selectPelanggan.length) selectPelanggan.val(null).trigger('change');

                const selectMetodeBayar = document.getElementById('metode_bayar');
                if (selectMetodeBayar) {
                    selectMetodeBayar.value = selectMetodeBayar.options[0].value;
                }

                if (statusBayar) {
                    statusBayar.value = statusBayar.options[0].value; 
                    statusBayar.dispatchEvent(new Event('change'));
                }

                validateForm();
                Swal.fire('Direset!', 'Semua inputan transaksi telah dikosongkan.', 'success');
            }
        });
    });
}

// Status Bayar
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
            Swal.fire({
                icon: 'error',
                title: 'Stok Tidak Cukup',
                text: 'Stok produk ' + product.nama + ' tersisa ' + product.stok + ' pcs!'
            });
        }
    } else {
        if (product.stok > 0) {
            cart.push(product);
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Stok Habis',
                text: 'Stok produk ' + product.nama + ' telah habis!'
            });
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
                <small class="text-muted">Klik produk di kiri atau scan SKU</small>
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
                        <h6 class="mb-1 fw-bold text-light" style="font-size: 0.9rem;">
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
            Swal.fire({
                icon: 'error',
                title: 'Stok Tidak Cukup',
                text: 'Stok tersisa hanya: ' + stokAsli,
                timer: 1500,
                showConfirmButton: false
            });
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