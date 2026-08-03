<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AM2 Vapestore & Relaxing Place | Premium Vape Store & Chill Lounge</title>

    <!-- Google Fonts (Inter & Montserrat) -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Montserrat:wght@700;800&display=swap">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        :root {
            --am2-bg-dark: #0f0f11;
            --am2-bg-card: #18181b;
            --am2-bg-surface: #202024;
            --am2-gold: #e5a93c;
            --am2-gold-hover: #f3b955;
            --am2-gold-glow: rgba(229, 169, 60, 0.25);
            --am2-text-light: #ffffff;
            --am2-text-sub: #d1d5db; /* Warna terang untuk sub-teks */
            --am2-border: #27272a;
        }

        body {
            background-color: var(--am2-bg-dark);
            color: var(--am2-text-light);
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        /* Override Khusus Teks Subtitle/Deskripsi Paragraf agar Terbaca Terang */
        p, .text-subtext {
            color: var(--am2-text-sub) !important;
        }

        .text-gold {
            color: var(--am2-gold) !important;
        }

        .bg-gold {
            background-color: var(--am2-gold) !important;
            color: #000 !important;
        }

        .btn-gold {
            background-color: var(--am2-gold);
            color: #000;
            font-weight: 700;
            border: none;
            border-radius: 50px;
            padding: 12px 30px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px var(--am2-gold-glow);
        }

        .btn-gold:hover {
            background-color: var(--am2-gold-hover);
            color: #000;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(229, 169, 60, 0.4);
        }

        .btn-outline-gold {
            border: 2px solid var(--am2-gold);
            color: var(--am2-gold);
            font-weight: 600;
            border-radius: 50px;
            padding: 10px 28px;
            background: transparent;
            transition: all 0.3s ease;
        }

        .btn-outline-gold:hover {
            background-color: var(--am2-gold);
            color: #000;
            box-shadow: 0 4px 15px var(--am2-gold-glow);
        }

        .navbar-custom {
            background-color: rgba(15, 15, 17, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--am2-border);
        }

        .hero-section {
            padding: 140px 0 90px;
            background: radial-gradient(circle at 80% 20%, rgba(229, 169, 60, 0.12) 0%, rgba(15, 15, 17, 0.95) 60%),
                        url('https://images.unsplash.com/photo-1539185441755-769473a23570?q=80&w=1600&auto=format&fit=crop') center/cover no-repeat;
            position: relative;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 15, 17, 0.85);
        }

        .card-custom {
            background-color: var(--am2-bg-card);
            border: 1px solid var(--am2-border);
            border-radius: 16px;
            transition: all 0.3s ease;
        }

        .card-custom:hover {
            border-color: var(--am2-gold);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: rgba(229, 169, 60, 0.1);
            color: var(--am2-gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            border: 1px solid rgba(229, 169, 60, 0.3);
        }

        .nav-pills-custom .nav-link {
            color: var(--am2-text-sub);
            border-radius: 30px;
            padding: 10px 24px;
            font-weight: 600;
            border: 1px solid var(--am2-border);
            background: var(--am2-bg-surface);
            margin: 0 4px;
            transition: all 0.3s ease;
        }

        .nav-pills-custom .nav-link.active {
            background-color: var(--am2-gold);
            color: #000;
            border-color: var(--am2-gold);
            box-shadow: 0 4px 15px var(--am2-gold-glow);
        }

        .badge-stock {
            background: rgba(34, 197, 94, 0.15);
            color: #4ade80;
            border: 1px solid rgba(34, 197, 94, 0.3);
            font-size: 0.75rem;
            padding: 4px 10px;
            border-radius: 20px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top navbar-custom py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <div class="bg-gold rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    <i class="fas fa-smoking fa-lg text-dark"></i>
                </div>
                <div>
                    <span class="brand-font fw-bold fs-5 text-gold d-block lh-1">AM2 VAPESTORE</span>
                    <small class="text-light opacity-75 d-block lh-1" style="font-size: 0.68rem; letter-spacing: 1px;">& RELAXING PLACE</small>
                </div>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-lg-3 my-3 my-lg-0">
                    <li class="nav-item"><a class="nav-link text-light fw-medium" href="#about">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link text-light fw-medium" href="#catalog">Katalog Vape</a></li>
                    <li class="nav-item"><a class="nav-link text-light fw-medium" href="#lounge">Relaxing Place</a></li>
                    <li class="nav-item"><a class="nav-link text-light fw-medium" href="#location">Lokasi & Kontak</a></li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-outline-gold btn-sm px-3" href="<?= base_url('login'); ?>">
                            <i class="fas fa-lock me-1"></i> Login POS Admin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section text-light">
        <div class="container position-relative z-1">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7 text-center text-lg-start">
                    <span class="badge bg-gold bg-opacity-20 text-gold px-3 py-2 rounded-pill fw-semibold mb-3 border border-warning" style="font-size: 0.85rem;">
                        <i class="fas fa-gem me-1"></i> Official Vape Store & Premium Lounge
                    </span>
                    <h1 class="display-4 fw-bold mb-3 text-light">
                        Tempat Terbaik Nikmati <span class="text-gold">Vape & Chill</span> Suasana Nyaman.
                    </h1>
                    <p class="lead text-light opacity-90 mb-4 pe-lg-5">
                        Menyediakan 100% Produk Vape Authentic (Liquid Freebase, Saltnic, Device Pod/Mod, Coils & Accessories) dilengkapi lounge santai dengan racikan kopi dan suasana tempat nongkrong terbaik.
                    </p>
                    <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
                        <a href="#catalog" class="btn btn-gold btn-lg">
                            <i class="fas fa-fire me-2"></i> Lihat Katalog Produk
                        </a>
                        <a href="https://wa.me/6281234567890?text=Halo%20AM2%20Vapestore,%20saya%20ingin%20tanya%20stok%20produk" target="_blank" class="btn btn-outline-gold btn-lg">
                            <i class="fab fa-whatsapp me-2"></i> Chat WhatsApp Order
                        </a>
                    </div>

                    <!-- Counter Badges -->
                    <div class="row g-3 mt-4 pt-3 border-top border-secondary text-center text-lg-start">
                        <div class="col-4">
                            <h3 class="fw-bold text-gold mb-0">100%</h3>
                            <small class="text-light opacity-75">Produk Authentic</small>
                        </div>
                        <div class="col-4">
                            <h3 class="fw-bold text-gold mb-0">140+</h3>
                            <small class="text-light opacity-75">Varian Liquid & Device</small>
                        </div>
                        <div class="col-4">
                            <h3 class="fw-bold text-gold mb-0">Coil</h3>
                            <small class="text-light opacity-75">Free Wicking Service</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 text-center">
                    <div class="position-relative d-inline-block">
                        <img src="https://images.unsplash.com/photo-1527661591475-527312dd65f5?q=80&w=800&auto=format&fit=crop" class="img-fluid rounded-4 shadow-lg border border-secondary" alt="AM2 Vapestore Lounge">
                        <div class="position-absolute bottom-0 start-0 m-3 p-3 bg-dark bg-opacity-95 border border-warning rounded-3 text-start shadow">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fas fa-coffee text-gold fa-2x"></i>
                                <div>
                                    <h6 class="fw-bold mb-0 text-gold">Relaxing Place Lounge</h6>
                                    <small class="text-light opacity-75">AC Lounge, Free WiFi & Specialty Coffee</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="py-5 bg-black">
        <div class="container py-4">
            <div class="text-center max-w-2xl mx-auto mb-5">
                <span class="text-gold text-uppercase fw-bold small">Mengapa Memilih AM2 Vapestore?</span>
                <h2 class="fw-bold text-light mt-1">Layanan Lengkap Untuk Para Vapers</h2>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card-custom p-4 h-100 text-center text-md-start">
                        <div class="feature-icon mb-3 mx-auto mx-md-0">
                            <i class="fas fa-shield-halved"></i>
                        </div>
                        <h5 class="fw-bold text-light mb-2">100% Authentic Products</h5>
                        <p class="text-light opacity-75 small mb-0">Jaminan garansi originalitas untuk semua liquid, pod, mod, dan aksesoris vape dari distributor resmi.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card-custom p-4 h-100 text-center text-md-start">
                        <div class="feature-icon mb-3 mx-auto mx-md-0">
                            <i class="fas fa-wrench"></i>
                        </div>
                        <h5 class="fw-bold text-light mb-2">Coiling & Wicking Service</h5>
                        <p class="text-light opacity-75 small mb-0">Juiceologist berpengalaman siap merawat device RDA/RTA Anda untuk flavor terbaik.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card-custom p-4 h-100 text-center text-md-start">
                        <div class="feature-icon mb-3 mx-auto mx-md-0">
                            <i class="fas fa-couch"></i>
                        </div>
                        <h5 class="fw-bold text-light mb-2">Cozy Chill Lounge</h5>
                        <p class="text-light opacity-75 small mb-0">Suasana tempat bersantai dilengkapi fasilitas AC, meja luas, WiFi cepat, dan hidangan kopi.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card-custom p-4 h-100 text-center text-md-start">
                        <div class="feature-icon mb-3 mx-auto mx-md-0">
                            <i class="fas fa-crown"></i>
                        </div>
                        <h5 class="fw-bold text-light mb-2">VIP Member Program</h5>
                        <p class="text-light opacity-75 small mb-0">Dapatkan akumulasi poin belanja, diskon spesial member, serta promo birthday reward.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="catalog" class="py-5">
        <div class="container py-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
                <div>
                    <span class="text-gold text-uppercase fw-bold small">Katalog Produk Terpopuler</span>
                    <h2 class="fw-bold text-light mb-0">Cek Produk & Stok Terbaru</h2>
                </div>

                <ul class="nav nav-pills nav-pills-custom" id="catalogPills">
                    <li class="nav-item">
                        <button class="nav-link active" onclick="filterCatalog('all', event)">Semua Produk</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" onclick="filterCatalog('freebase', event)">Liquid Freebase</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" onclick="filterCatalog('salt', event)">Liquid Saltnic</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" onclick="filterCatalog('pod', event)">Pod System</button>
                    </li>
                </ul>
            </div>

            <!-- Product Cards Grid -->
            <div class="row g-4" id="catalogGrid">
                <div class="col-6 col-md-4 col-lg-3 catalog-card" data-cat="freebase">
                    <div class="card-custom p-3 h-100 position-relative d-flex flex-column justify-content-between">
                        <span class="badge-stock position-absolute top-0 end-0 m-3"><i class="fas fa-check-circle me-1"></i> Ready Stock</span>
                        <div class="text-center py-4 bg-black bg-opacity-50 rounded-3 mb-3">
                            <i class="fas fa-flask fa-4x text-gold"></i>
                        </div>
                        <div>
                            <span class="badge bg-secondary text-light small mb-1">Liquid Freebase</span>
                            <h6 class="fw-bold text-light mb-1">Oat Drips V1 60ml</h6>
                            <small class="text-light opacity-75 d-block mb-2">Nicotine: 3mg / 6mg • Oats Milk</small>
                            <h5 class="fw-bold text-gold mb-3">Rp 140.000</h5>
                        </div>
                        <a href="https://wa.me/6281234567890?text=Halo%20AM2,%20apakah%20Oat%20Drips%20V1%20ready?" target="_blank" class="btn btn-outline-gold btn-sm w-100">
                            <i class="fab fa-whatsapp me-1"></i> Tanya / Order
                        </a>
                    </div>
                </div>

                <div class="col-6 col-md-4 col-lg-3 catalog-card" data-cat="salt">
                    <div class="card-custom p-3 h-100 position-relative d-flex flex-column justify-content-between">
                        <span class="badge-stock position-absolute top-0 end-0 m-3"><i class="fas fa-check-circle me-1"></i> Ready Stock</span>
                        <div class="text-center py-4 bg-black bg-opacity-50 rounded-3 mb-3">
                            <i class="fas fa-droplet fa-4x text-gold"></i>
                        </div>
                        <div>
                            <span class="badge bg-secondary text-light small mb-1">Liquid Saltnic</span>
                            <h6 class="fw-bold text-light mb-1">Fruity Salt Mango 30ml</h6>
                            <small class="text-light opacity-75 d-block mb-2">Nicotine: 30mg • Sweet Mango</small>
                            <h5 class="fw-bold text-gold mb-3">Rp 110.000</h5>
                        </div>
                        <a href="https://wa.me/6281234567890?text=Halo%20AM2,%20apakah%20Fruity%20Salt%20Mango%20ready?" target="_blank" class="btn btn-outline-gold btn-sm w-100">
                            <i class="fab fa-whatsapp me-1"></i> Tanya / Order
                        </a>
                    </div>
                </div>

                <div class="col-6 col-md-4 col-lg-3 catalog-card" data-cat="pod">
                    <div class="card-custom p-3 h-100 position-relative d-flex flex-column justify-content-between">
                        <span class="badge-stock position-absolute top-0 end-0 m-3"><i class="fas fa-check-circle me-1"></i> Ready Stock</span>
                        <div class="text-center py-4 bg-black bg-opacity-50 rounded-3 mb-3">
                            <i class="fas fa-bolt fa-4x text-gold"></i>
                        </div>
                        <div>
                            <span class="badge bg-secondary text-light small mb-1">Pod Device</span>
                            <h6 class="fw-bold text-light mb-1">XROS 3 Pod Kit</h6>
                            <small class="text-light opacity-75 d-block mb-2">Vaporesso • 1000mAh Battery</small>
                            <h5 class="fw-bold text-gold mb-3">Rp 320.000</h5>
                        </div>
                        <a href="https://wa.me/6281234567890?text=Halo%20AM2,%20apakah%20XROS%203%20Pod%20Kit%20ready?" target="_blank" class="btn btn-outline-gold btn-sm w-100">
                            <i class="fab fa-whatsapp me-1"></i> Tanya / Order
                        </a>
                    </div>
                </div>

                <div class="col-6 col-md-4 col-lg-3 catalog-card" data-cat="pod">
                    <div class="card-custom p-3 h-100 position-relative d-flex flex-column justify-content-between">
                        <span class="badge-stock position-absolute top-0 end-0 m-3"><i class="fas fa-check-circle me-1"></i> Ready Stock</span>
                        <div class="text-center py-4 bg-black bg-opacity-50 rounded-3 mb-3">
                            <i class="fas fa-gear fa-4x text-gold"></i>
                        </div>
                        <div>
                            <span class="badge bg-secondary text-light small mb-1">Coil & Cartridge</span>
                            <h6 class="fw-bold text-light mb-1">OCC Cartridge 0.6 Ohm</h6>
                            <small class="text-light opacity-75 d-block mb-2">Replacement Pod Cartridge</small>
                            <h5 class="fw-bold text-gold mb-3">Rp 40.000</h5>
                        </div>
                        <a href="https://wa.me/6281234567890?text=Halo%20AM2,%20apakah%20OCC%20Cartridge%20ready?" target="_blank" class="btn btn-outline-gold btn-sm w-100">
                            <i class="fab fa-whatsapp me-1"></i> Tanya / Order
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="lounge" class="py-5 bg-black">
        <div class="container py-4">
            <div class="row align-items-center gy-4">
                <div class="col-lg-6">
                    <span class="text-gold text-uppercase fw-bold small">Relaxing Place & Lounge</span>
                    <h2 class="fw-bold text-light mb-3">Tempat Nongkrong Santai Sambil Ngevape</h2>
                    <!-- Teks dibuat putih terang (text-light opacity-90) agar terbaca jelas -->
                    <p class="text-light opacity-90 fs-6 leading-relaxed mb-4">
                        Nikmati racikan kopi arabika pilihan, cold drinks, serta snack ringan sambil bersantai, coiling, atau ngobrol bareng komunitas vape di area lounge ber-AC kami.
                    </p>

                    <div class="row g-3">
                        <div class="col-6">
                            <div class="p-3 bg-dark border border-secondary rounded-3">
                                <i class="fas fa-mug-hot text-gold fa-2x mb-2"></i>
                                <h6 class="fw-bold text-light mb-1">Specialty Coffee</h6>
                                <small class="text-light opacity-75">Es Kopi Susu AM2, Espresso, Cold Brew</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-dark border border-secondary rounded-3">
                                <i class="fas fa-wifi text-gold fa-2x mb-2"></i>
                                <h6 class="fw-bold text-light mb-1">High-Speed WiFi</h6>
                                <small class="text-light opacity-75">Nyaman untuk kerja / main game online</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 text-center">
                    <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?q=80&w=800&auto=format&fit=crop" class="img-fluid rounded-4 border border-secondary shadow" alt="Chill Lounge Cafe AM2">
                </div>
            </div>
        </div>
    </section>

    <section id="location" class="py-5">
        <div class="container py-4">
            <div class="row gy-4">
                <div class="col-lg-5">
                    <span class="text-gold text-uppercase fw-bold small">Kunjungi Toko Kami</span>
                    <h2 class="fw-bold text-light mb-3">Lokasi & Jam Operasional</h2>
                    <p class="text-light opacity-75 mb-4">Mampir ke toko kami untuk diskusi flavor, cek stok teranyar, atau sekadar bersantai bersama teman-teman.</p>

                    <ul class="list-unstyled text-light gap-3 d-flex flex-column mb-4">
                        <li class="d-flex align-items-start gap-3">
                            <i class="fas fa-location-dot text-gold fa-lg mt-1"></i>
                            <div>
                                <strong class="d-block text-light">Alamat Toko:</strong>
                                <span class="text-light opacity-75">Jl. Vape Enthusiast No. 88, Kota Indonesia</span>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-3">
                            <i class="fas fa-clock text-gold fa-lg mt-1"></i>
                            <div>
                                <strong class="d-block text-light">Jam Buka Kasir & Lounge:</strong>
                                <span class="text-light opacity-75">Setiap Hari: 10.00 WIB – 23.00 WIB</span>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-3">
                            <i class="fab fa-whatsapp text-gold fa-lg mt-1"></i>
                            <div>
                                <strong class="d-block text-light">Customer Care & WA Order:</strong>
                                <span class="text-light opacity-75">0812-3456-7890</span>
                            </div>
                        </li>
                    </ul>

                    <a href="https://maps.google.com" target="_blank" class="btn btn-gold w-100 text-center">
                        <i class="fas fa-directions me-2"></i> Buka Google Maps
                    </a>
                </div>

                <div class="col-lg-7">
                    <div class="card-custom p-2 h-100 overflow-hidden" style="min-height: 350px;">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126748.56347862248!2d107.57311705!3d-6.9034443!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e6398252477f%3A0x146a0649f2d1172e!2sBandung%2C%20West%20Java!5e0!3m2!1sen!2sid!4v1689000000000!5m2!1sen!2sid" width="100%" height="100%" style="border:0; min-height: 350px; border-radius: 12px;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-4 bg-black border-top border-secondary">
        <div class="container text-center">
            <p class="text-light opacity-75 small mb-0">&copy; <?= date('Y'); ?> AM2 Vapestore & Relaxing Place. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/bootstrap.bundle.min.js"></script>

    <script>
        function filterCatalog(category, event) {
            const cards = document.querySelectorAll('.catalog-card');
            const buttons = document.querySelectorAll('#catalogPills .nav-link');

            buttons.forEach(btn => btn.classList.remove('active'));
            if(event && event.target) {
                event.target.classList.add('active');
            }

            cards.forEach(card => {
                if (category === 'all' || card.getAttribute('data-cat') === category) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>