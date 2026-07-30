   <!-- ================= LEFT COLUMN: CATALOG & BARCODE SEARCH ================= -->
    <div class="col-lg-7 col-xl-8">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body p-3">
                <div class="row g-2 align-items-center">
                    <!-- Barcode / Search Input -->
                    <div class="col-md-7">
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary text-gold">
                                <i class="fas fa-barcode"></i>
                            </span>
                            <input type="text" id="searchInput" class="form-control form-control-lg bg-dark border-secondary text-light" placeholder="Scan Barcode / Cari Liquid, Pod, Coil..." autofocus>
                            <button class="btn btn-gold" type="button" id="btnSearch">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                    <!-- Quick Customer Select -->
                    <div class="col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary text-muted">
                                <i class="fas fa-user"></i>
                            </span>
                            <select class="form-select form-select-lg bg-dark border-secondary text-light" id="pelangganSelect">
                                <option value="1">Pelanggan Umum (Walk-in)</option>
                                <option value="2">Member VIP AM2</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Category Pills Filter -->
                <div class="d-flex gap-2 mt-3 overflow-auto pb-1" id="categoryFilter">
                    <button class="btn btn-gold btn-sm active px-3 rounded-pill filter-btn" data-category="all">
                        <i class="fas fa-th-large me-1"></i> Semua
                    </button>
                    <button class="btn btn-outline-secondary text-light btn-sm px-3 rounded-pill filter-btn" data-category="liquid-freebase">
                        <i class="fas fa-flask me-1"></i> Liquid Freebase
                    </button>
                    <button class="btn btn-outline-secondary text-light btn-sm px-3 rounded-pill filter-btn" data-category="liquid-salt">
                        <i class="fas fa-tint me-1"></i> Liquid Saltnic
                    </button>
                    <button class="btn btn-outline-secondary text-light btn-sm px-3 rounded-pill filter-btn" data-category="device">
                        <i class="fas fa-charging-station me-1"></i> Pod / Mod
                    </button>
                    <button class="btn btn-outline-secondary text-light btn-sm px-3 rounded-pill filter-btn" data-category="atomizer">
                        <i class="fas fa-cog me-1"></i> RDA / Tank
                    </button>
                    <button class="btn btn-outline-secondary text-light btn-sm px-3 rounded-pill filter-btn" data-category="accessories">
                        <i class="fas fa-tools me-1"></i> Coil, Cotton & Accs
                    </button>
                </div>
            </div>
        </div>

        <!-- Product Grid Catalog -->
        <div class="row g-3" id="productGrid">
            
            <!-- Sample Product 1 -->
            <div class="col-6 col-md-4 col-xl-3 product-item" data-category="liquid-freebase" data-name="Oat Drips V1 60ml" data-price="140000" data-code="LQD-001">
                <div class="card h-100 product-card border-secondary text-center p-2 position-relative" style="cursor: pointer; transition: transform 0.2s, border-color 0.2s;" onclick="addToCart('LQD-001', 'Oat Drips V1 60ml 3mg', 140000)">
                    <span class="badge bg-gold text-dark position-absolute top-0 end-0 m-2 font-weight-bold">Stok: 18</span>
                    <div class="card-img-top py-3 text-gold">
                        <i class="fas fa-flask fa-3x"></i>
                    </div>
                    <div class="card-body p-2 d-flex flex-column justify-content-between">
                        <div>
                            <small class="text-muted d-block text-uppercase">Freebase</small>
                            <h6 class="card-title text-light font-weight-bold text-truncate mb-1" title="Oat Drips V1 60ml 3mg">Oat Drips V1 60ml</h6>
                        </div>
                        <div class="mt-2">
                            <span class="text-gold font-weight-bold">Rp 140.000</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sample Product 2 -->
            <div class="col-6 col-md-4 col-xl-3 product-item" data-category="liquid-salt" data-name="Fruity Salt OAT 30ml" data-price="110000" data-code="LQD-002">
                <div class="card h-100 product-card border-secondary text-center p-2 position-relative" style="cursor: pointer;" onclick="addToCart('LQD-002', 'Fruity Salt Mango 30ml', 110000)">
                    <span class="badge bg-gold text-dark position-absolute top-0 end-0 m-2">Stok: 24</span>
                    <div class="card-img-top py-3 text-gold">
                        <i class="fas fa-tint fa-3x"></i>
                    </div>
                    <div class="card-body p-2 d-flex flex-column justify-content-between">
                        <div>
                            <small class="text-muted d-block text-uppercase">Saltnic</small>
                            <h6 class="card-title text-light font-weight-bold text-truncate mb-1">Fruity Salt Mango 30ml</h6>
                        </div>
                        <div class="mt-2">
                            <span class="text-gold font-weight-bold">Rp 110.000</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sample Product 3 -->
            <div class="col-6 col-md-4 col-xl-3 product-item" data-category="device" data-name="XROS 3 Pod Kit" data-price="320000" data-code="DEV-001">
                <div class="card h-100 product-card border-secondary text-center p-2 position-relative" style="cursor: pointer;" onclick="addToCart('DEV-001', 'XROS 3 Pod Kit Black', 320000)">
                    <span class="badge bg-gold text-dark position-absolute top-0 end-0 m-2">Stok: 8</span>
                    <div class="card-img-top py-3 text-gold">
                        <i class="fas fa-charging-station fa-3x"></i>
                    </div>
                    <div class="card-body p-2 d-flex flex-column justify-content-between">
                        <div>
                            <small class="text-muted d-block text-uppercase">Pod Device</small>
                            <h6 class="card-title text-light font-weight-bold text-truncate mb-1">XROS 3 Pod Kit</h6>
                        </div>
                        <div class="mt-2">
                            <span class="text-gold font-weight-bold">Rp 320.000</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sample Product 4 -->
            <div class="col-6 col-md-4 col-xl-3 product-item" data-category="accessories" data-name="OCC Cartridge 0.6 Ohm" data-price="40000" data-code="ACC-001">
                <div class="card h-100 product-card border-secondary text-center p-2 position-relative" style="cursor: pointer;" onclick="addToCart('ACC-001', 'OCC Cartridge 0.6 Ohm', 40000)">
                    <span class="badge bg-gold text-dark position-absolute top-0 end-0 m-2">Stok: 50</span>
                    <div class="card-img-top py-3 text-gold">
                        <i class="fas fa-cog fa-3x"></i>
                    </div>
                    <div class="card-body p-2 d-flex flex-column justify-content-between">
                        <div>
                            <small class="text-muted d-block text-uppercase">Coil / Cartridge</small>
                            <h6 class="card-title text-light font-weight-bold text-truncate mb-1">OCC Cartridge 0.6 Ohm</h6>
                        </div>
                        <div class="mt-2">
                            <span class="text-gold font-weight-bold">Rp 40.000</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sample Product 5 -->
            <div class="col-6 col-md-4 col-xl-3 product-item" data-category="accessories" data-name="Holy Fiber Cotton" data-price="45000" data-code="ACC-002">
                <div class="card h-100 product-card border-secondary text-center p-2 position-relative" style="cursor: pointer;" onclick="addToCart('ACC-002', 'Holy Fiber Cotton Organic', 45000)">
                    <span class="badge bg-gold text-dark position-absolute top-0 end-0 m-2">Stok: 15</span>
                    <div class="card-img-top py-3 text-gold">
                        <i class="fas fa-box-open fa-3x"></i>
                    </div>
                    <div class="card-body p-2 d-flex flex-column justify-content-between">
                        <div>
                            <small class="text-muted d-block text-uppercase">Cotton</small>
                            <h6 class="card-title text-light font-weight-bold text-truncate mb-1">Holy Fiber Cotton</h6>
                        </div>
                        <div class="mt-2">
                            <span class="text-gold font-weight-bold">Rp 45.000</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- ================= RIGHT COLUMN: CART & PAYMENT SUMMARY ================= -->
    <div class="col-lg-5 col-xl-4">
        <div class="card border-0 shadow border-gold-top h-100">
            <div class="card-header bg-dark d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 text-gold font-weight-bold"><i class="fas fa-shopping-cart me-2"></i> Keranjang Kasir</h5>
                <button class="btn btn-sm btn-outline-danger" onclick="clearCart()" title="Bersihkan Keranjang">
                    <i class="fas fa-trash-alt me-1"></i> Reset
                </button>
            </div>

            <!-- Cart Items List Table -->
            <div class="card-body p-0 overflow-auto" style="max-height: 380px; min-height: 280px;">
                <table class="table table-dark table-hover mb-0 align-middle" id="cartTable">
                    <thead class="bg-secondary text-gold sticky-top">
                        <tr class="small text-uppercase">
                            <th>Item</th>
                            <th class="text-center" style="width: 100px;">Qty</th>
                            <th class="text-end">Subtotal</th>
                            <th class="text-center" style="width: 35px;"></th>
                        </tr>
                    </thead>
                    <tbody id="cartItems">
                        <!-- Empty State Cart -->
                        <tr id="emptyCartRow">
                            <td colspan="4" class="text-center text-muted py-5">
                                <i class="fas fa-shopping-basket fa-3x mb-2 d-block opacity-50"></i>
                                Keranjang masih kosong.<br>Klik produk untuk menambahkan.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Total & Payment Calculation Section -->
            <div class="card-footer bg-dark border-top border-secondary p-3">
                <div class="d-flex justify-content-between mb-2 text-muted">
                    <span>Subtotal</span>
                    <span id="subtotalText" class="text-light font-weight-bold">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-3 text-muted">
                    <span>Diskon / Potongan</span>
                    <span class="text-light">Rp 0</span>
                </div>

                <!-- Display Total Highlight -->
                <div class="p-3 mb-3 bg-black border border-warning rounded d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-gold text-uppercase font-weight-bold d-block">Total Bayar</small>
                        <h2 class="text-gold font-weight-bold mb-0" id="totalText">Rp 0</h2>
                    </div>
                    <i class="fas fa-receipt fa-2x text-gold opacity-50"></i>
                </div>

                <!-- Payment Action Button -->
                <button class="btn btn-gold w-100 btn-lg font-weight-bold py-3 shadow" id="btnPay" onclick="openPaymentModal()" disabled>
                    <i class="fas fa-cash-register me-2"></i> PROSES PEMBAYARAN
                </button>
            </div>
        </div>
    </div>

</div>


            <!-- Payment Method Selection -->
            <div class="mb-3">
                <label class="form-label text-muted">Metode Pembayaran</label>
                <div class="row g-2">
                    <div class="col-4">
                        <input type="radio" class="btn-check" name="paymentMethod" id="payCash" value="cash" checked onclick="togglePaymentMethod('cash')">
                        <label class="btn btn-outline-warning w-100 py-2" for="payCash">
                            <i class="fas fa-money-bill-wave d-block mb-1"></i> Tunai
                        </label>
                    </div>
                    <div class="col-4">
                        <input type="radio" class="btn-check" name="paymentMethod" id="payQRIS" value="qris" onclick="togglePaymentMethod('qris')">
                        <label class="btn btn-outline-warning w-100 py-2" for="payQRIS">
                            <i class="fas fa-qrcode d-block mb-1"></i> QRIS
                        </label>
                    </div>
                    <div class="col-4">
                        <input type="radio" class="btn-check" name="paymentMethod" id="payTransfer" value="transfer" onclick="togglePaymentMethod('transfer')">
                        <label class="btn btn-outline-warning w-100 py-2" for="payTransfer">
                            <i class="fas fa-university d-block mb-1"></i> Transfer
                        </label>
                    </div>
                </div>
            </div>

            <!-- Cash Nominal Input Field -->
            <div id="cashPaymentGroup">
                <div class="mb-3">
                    <label for="cashAmount" class="form-label text-muted">Nominal Uang Diterima</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-secondary border-secondary text-gold font-weight-bold">Rp</span>
                        <input type="number" class="form-control bg-black border-secondary text-gold font-weight-bold" id="cashAmount" placeholder="0" oninput="calculateChange()">
                    </div>
                </div>

                <!-- Quick Cash Preset Buttons -->
                <div class="d-flex gap-2 mb-3">
                    <button type="button" class="btn btn-sm btn-outline-secondary text-light flex-fill" onclick="setPresetCash('exact')">Uang Pas</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary text-light flex-fill" onclick="setPresetCash(50000)">50rb</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary text-light flex-fill" onclick="setPresetCash(100000)">100rb</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary text-light flex-fill" onclick="setPresetCash(200000)">200rb</button>
                </div>

                <!-- Change / Kembalian Calculation -->
                <div class="p-3 bg-black border border-secondary rounded d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Uang Kembalian:</span>
                    <h4 class="text-success font-weight-bold mb-0" id="changeText">Rp 0</h4>
                </div>
            </div>

            <!-- Non-Cash Info (QRIS / Transfer) -->
            <div id="nonCashPaymentGroup" class="d-none text-center py-3 bg-black rounded border border-secondary mb-3">
                <i class="fas fa-check-circle fa-2x text-gold mb-2"></i>
                <p class="mb-0 text-muted">Pastikan konfirmasi pembayaran digital telah berhasil di EDC / QRIS sebelum memproses.</p>
            </div>
        </div>

        <div class="modal-footer border-secondary">
            <button type="button" class="btn btn-outline-secondary text-light" data-bs-dismiss="modal">Batal</button>
            <button type="button" class="btn btn-gold font-weight-bold px-4" id="btnFinishTransaction" onclick="submitTransaction()" disabled>
                <i class="fas fa-print me-2"></i> CETAK STRUK & SELESAI
            </button>
        </div>
    </div>
</div>
