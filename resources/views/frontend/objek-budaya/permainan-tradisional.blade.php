@extends('frontend.layouts.app')

@section('title', 'Permainan Tradisional - Warisan Budaya Desa Langagedha')
@section('description', 'Temukan keunikan permainan tradisional masyarakat Ngada di Desa Langagedha. Dari ego, caci, hingga permainan anak-anak yang sarat makna budaya dan nilai-nilai luhur tradisional Nusa Tenggara Timur.')

@push('styles')
<style>
    .tradition-hero {
        background: linear-gradient(135deg, rgba(45, 45, 45, 0.8) 0%, rgba(26, 26, 26, 0.8) 100%), 
                    url('{{ asset('assets/images/opk/opk2.png') }}') center/cover;
        min-height: 70vh;
        display: flex;
        align-items: center;
        position: relative;
    }
    
    .tradition-card {
        background: #fff;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
        transition: all 0.3s ease;
        border-left: 4px solid #F2E3BB;
        word-wrap: break-word;
        overflow-wrap: break-word;
        overflow: hidden;
        width: 100%;
    }
    
    .tradition-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }
    
    .tradition-card p {
        word-break: break-word;
        overflow-wrap: break-word;
        line-height: 1.6;
        max-width: 100%;
        white-space: normal;
    }
    
    .tradition-card strong {
        word-break: break-word;
        overflow-wrap: break-word;
        display: inline;
        max-width: 100%;
        white-space: normal;
    }
    
    .tradition-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #F2E3BB, #D4AF37);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
        flex-shrink: 0;
    }
    
    .tradition-icon i {
        font-size: 1.8rem;
        color: #2D2D2D;
    }
    
    .timeline-item {
        position: relative;
        padding-left: 3rem;
        margin-bottom: 2rem;
    }
    
    .timeline-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        width: 12px;
        height: 12px;
        background: #F2E3BB;
        border-radius: 50%;
        border: 3px solid #2D2D2D;
    }
    
    .timeline-item::after {
        content: '';
        position: absolute;
        left: 5px;
        top: 12px;
        width: 2px;
        height: calc(100% + 1rem);
        background: #F2E3BB;
    }
    
    .timeline-item:last-child::after {
        display: none;
    }
    
    .content-section {
        padding: 4rem 0;
    }

    .btn-explore {
        background: transparent;
        border: 2px solid #F2E3BB;
        color: #F2E3BB;
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .btn-explore:hover {
        background: #F2E3BB;
        color: #2D2D2D;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(242, 227, 187, 0.3);
    }
    
    .btn-explore:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(242, 227, 187, 0.3);
    }
    
    .btn-explore:active {
        transform: translateY(0);
    }
    
    .tradition-content {
        flex: 1;
        min-width: 0;
        max-width: 100%;
        overflow: hidden;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }
    
    .tradition-content p {
        word-break: break-word;
        overflow-wrap: break-word;
        white-space: normal;
        max-width: 100%;
    }
    
    .tradition-content strong {
        word-break: break-word;
        overflow-wrap: break-word;
        white-space: normal;
        display: inline;
    }
    
    .tradition-card .d-flex {
        flex-wrap: wrap;
        gap: 1rem;
        width: 100%;
        max-width: 100%;
    }
    
    .tradition-card .tradition-icon {
        margin-bottom: 1rem;
    }
    
    .game-showcase {
        background: linear-gradient(135deg, rgba(242, 227, 187, 0.1), rgba(212, 175, 55, 0.1));
        border-radius: 15px;
        padding: 2rem;
        margin: 2rem 0;
        text-align: center;
        border: 2px dashed #F2E3BB;
    }
    
    .game-rule {
        background: #FFF8DC;
        padding: 1.5rem;
        border-radius: 10px;
        margin: 1rem 0;
        border-left: 4px solid #D4AF37;
        font-style: italic;
    }
    
    .value-badge {
        display: inline-block;
        background: #F2E3BB;
        color: #2D2D2D;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        margin: 0.25rem;
    }
    
    @media (max-width: 768px) {
        .tradition-hero {
            min-height: 50vh;
        }
        
        .tradition-card {
            padding: 1.5rem;
        }
        
        .tradition-card .d-flex {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        
        .tradition-card .tradition-icon {
            margin-bottom: 1.5rem;
        }
        
        .timeline-item {
            padding-left: 2rem;
        }
        
        .btn-explore {
            padding: 10px 25px;
            font-size: 0.9rem;
        }
        
        .game-showcase {
            padding: 1.5rem;
        }
    }
    
    @media (max-width: 576px) {
        .tradition-card {
            padding: 1rem;
        }
        
        .tradition-card h4 {
            font-size: 1.1rem;
        }
        
        .tradition-card p {
            font-size: 0.9rem;
        }
        
        .game-rule {
            font-size: 1rem;
            padding: 1rem;
        }
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="tradition-hero">
    <div class="container">
        <div class="row justify-content-center text-center text-light">
            <div class="col-lg-10">
                <div class="subtitle wow fadeInUp" style="color: #F2E3BB;">Objek Pemajuan Kebudayaan</div>
                <h1 class="display-4 fw-bold mb-4 wow fadeInUp" data-wow-delay=".2s" style="color: #F2E3BB;">
                    Permainan Tradisional Desa Langagedha
                </h1>
                <p class="lead mb-4 wow fadeInUp" data-wow-delay=".4s">
                    Kegembiraan dan kearifan lokal yang terpancar dalam setiap permainan tradisional masyarakat Ngada. 
                    Dari ego yang menguji kekuatan hingga caci yang memamerkan ketangkasan, 
                    setiap permainan membawa pesan mendalam tentang nilai-nilai kehidupan dan persatuan.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Pengertian dan Makna -->
<section id="content" class="content-section">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="fw-bold mb-4 wow fadeInUp">Makna Permainan Tradisional</h2>
                <p class="lead wow fadeInUp" data-wow-delay=".3s">
                    Permainan tradisional di Desa Langagedha bukan sekadar hiburan, melainkan media pembelajaran 
                    nilai-nilai sosial, ketangkasan fisik, dan kearifan lokal. Setiap permainan mengandung filosofi 
                    mendalam tentang kehidupan, persatuan, dan hubungan harmonis antar manusia serta alam.
                </p>
            </div>
        </div>

        <div class="row align-items-center mb-5">
            <div class="col-lg-6 wow fadeInLeft">
                <h3 class="fw-bold mb-4">Warisan Bermain yang Mendidik</h3>
                <p class="mb-4">
                    Sejak dahulu kala, anak-anak dan orang dewasa di Langagedha tumbuh dengan permainan 
                    yang tidak hanya menyenangkan tetapi juga mendidik karakter. Permainan-permainan ini 
                    mengajarkan nilai sportivitas, kerjasama, keberanian, dan rasa hormat kepada sesama.
                </p>
                <p class="mb-4">
                    Setiap permainan memiliki aturan yang jelas dan makna simbolis yang berkaitan dengan 
                    kehidupan sehari-hari masyarakat Ngada. Melalui permainan, generasi muda belajar tentang 
                    tradisi, norma sosial, dan cara berinteraksi yang baik dalam masyarakat.
                </p>
                <div class="game-showcase wow fadeInUp" data-wow-delay=".4s">
                    <div class="game-rule">
                        <strong>Filosofi Permainan Ngada:</strong><br>
                        "Lako Tua, Naru Modo" - Bermain dengan bijak, belajar dengan gembira
                    </div>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight">
                <img src="{{ asset('assets/images/template/temp1.jpg') }}" 
                     alt="Permainan Tradisional Langagedha" 
                     class="img-fluid rounded shadow"
                     style="max-height: 400px; width: 100%; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Jenis-jenis Permainan -->
<section class="content-section bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="fw-bold mb-4 wow fadeInUp">Jenis-jenis Permainan Tradisional</h2>
                <p class="wow fadeInUp" data-wow-delay=".3s">
                    Permainan tradisional di Desa Langagedha terbagi dalam berbagai kategori 
                    berdasarkan tujuan, peserta, dan tingkat kesulitannya.
                </p>
            </div>
        </div>

        <div class="row">
            <!-- Ego -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-fist-raised"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Ego (Adu Kekuatan)</h4>
                            <p class="mb-3">
                                Permainan adu kekuatan menggunakan rotan atau tongkat kayu yang dimainkan 
                                oleh pemuda sebagai simbol keberanian dan kekuatan. Ego tidak hanya menguji 
                                fisik tetapi juga mental dan strategi dalam bertarung.
                            </p>
                            <h6>Nilai-nilai yang Diajarkan:</h6>
                            <div class="mb-3">
                                <span class="value-badge">Keberanian</span>
                                <span class="value-badge">Sportivitas</span>
                                <span class="value-badge">Kekuatan Mental</span>
                                <span class="value-badge">Strategi</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Caci -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".2s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Caci (Tarian Perang)</h4>
                            <p class="mb-3">
                                Permainan sekaligus tarian yang menggabungkan seni bela diri dengan gerakan 
                                artistik. Menggunakan cambuk (larik) dan perisai (nggiling), caci 
                                menampilkan ketangkasan dan keindahan gerakan para penari.
                            </p>
                            <h6>Nilai-nilai yang Diajarkan:</h6>
                            <div class="mb-3">
                                <span class="value-badge">Ketangkasan</span>
                                <span class="value-badge">Seni Gerak</span>
                                <span class="value-badge">Kedisiplinan</span>
                                <span class="value-badge">Keindahan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Permainan Anak-anak -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".4s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-child"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Lako Ana (Permainan Anak)</h4>
                            <p class="mb-3">
                                Berbagai permainan khusus anak-anak yang mengajarkan keterampilan dasar, 
                                kerjasama, dan kreativitas. Dimainkan dengan alat-alat sederhana dari 
                                bahan alam seperti batu, kayu, dan daun.
                            </p>
                            <h6>Jenis Permainan:</h6>
                            <ul class="list-unstyled small">
                                <li>• <strong>Ga'e Kaju:</strong> Lempar tongkat kayu</li>
                                <li>• <strong>Siki Watu:</strong> Lempar batu kecil</li>
                                <li>• <strong>Tuke Bhara:</strong> Petak umpet tradisional</li>
                                <li>• <strong>Lako Udu:</strong> Bermain dengan boneka jerami</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Permainan Kelompok -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".6s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Lako Ngua (Permainan Kelompok)</h4>
                            <p class="mb-3">
                                Permainan yang melibatkan banyak orang dan dimainkan saat acara-acara 
                                khusus atau hari raya. Menekankan pada kerjasama tim, strategi kelompok, 
                                dan kegembiraan bersama.
                            </p>
                            <h6>Contoh Permainan:</h6>
                            <ul class="list-unstyled small">
                                <li>• <strong>Tarik Tambang Rotan:</strong> Uji kekuatan tim</li>
                                <li>• <strong>Lari Estafet Bambu:</strong> Kecepatan dan kerjasama</li>
                                <li>• <strong>Lomba Memanjat Pinang:</strong> Ketangkasan dan keberanian</li>
                                <li>• <strong>Permainan Air:</strong> Menyiram air saat musim kemarau</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Makna dan Fungsi -->
<section class="content-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 wow fadeInLeft">
                <h3 class="fw-bold mb-4">Makna dan Fungsi dalam Kehidupan</h3>
                <p class="mb-4">
                    Setiap permainan tradisional di Desa Langagedha memiliki fungsi yang melampaui 
                    sekadar hiburan. Permainan-permainan ini menjadi media sosialisasi, pendidikan 
                    karakter, dan pelestarian nilai-nilai budaya yang telah diwariskan turun-temurun.
                </p>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".2s">
                    <h5>Pendidikan Karakter (Ana Ngaza)</h5>
                    <p>Mengajarkan nilai-nilai kejujuran, sportivitas, keberanian, dan rasa hormat 
                    kepada sesama melalui aturan permainan yang jelas dan tegas.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".4s">
                    <h5>Sosialisasi Budaya (Lako Ngua)</h5>
                    <p>Menjadi media untuk memperkenalkan anak-anak pada norma-norma sosial, 
                    adat istiadat, dan cara berinteraksi yang baik dalam masyarakat.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".6s">
                    <h5>Pengembangan Fisik (Kuat Bhara)</h5>
                    <p>Melatih kekuatan, ketangkasan, koordinasi, dan kebugaran fisik sejak 
                    usia dini melalui gerakan-gerakan yang menyenangkan.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".8s">
                    <h5>Kohesi Sosial (Rona Ngua)</h5>
                    <p>Memperkuat ikatan antar warga, membangun rasa kebersamaan, dan 
                    menciptakan harmoni dalam kehidupan bermasyarakat.</p>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight">
                <img src="{{ asset('assets/images/template/temp3.jpg') }}" 
                     alt="Permainan Kelompok Tradisional" 
                     class="img-fluid rounded shadow"
                     style="max-height: 400px; width: 100%; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Initialize WOW.js animations
    new WOW().init();
    
    // Smooth scroll for anchor links
    document.addEventListener('DOMContentLoaded', function() {
        const links = document.querySelectorAll('a[href^="#"]');
        links.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                const target = document.querySelector(targetId);
                if (target) {
                    const offsetTop = target.offsetTop - 80;
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        const buttons = document.querySelectorAll('.btn-explore');
        buttons.forEach(button => {
            button.classList.remove('ripple-wave', 'active');
            
            button.addEventListener('click', function(e) {
                setTimeout(() => {
                    this.classList.remove('ripple-wave', 'active');
                }, 100);
            });
        });
    });
</script>
@endpush