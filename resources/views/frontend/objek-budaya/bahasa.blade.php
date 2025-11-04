@extends('frontend.layouts.app')

@section('title', 'Bahasa - Warisan Budaya Desa Langagedha')
@section('description', 'Mengenal bahasa Ngada dan kekayaan linguistik masyarakat Desa Langagedha. Dialek lokal, ungkapan tradisional, dan sistem komunikasi yang menjadi identitas budaya Nusa Tenggara Timur.')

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
    
    .language-showcase {
        background: linear-gradient(135deg, rgba(242, 227, 187, 0.1), rgba(212, 175, 55, 0.1));
        border-radius: 15px;
        padding: 2rem;
        margin: 2rem 0;
        text-align: center;
        border: 2px dashed #F2E3BB;
    }
    
    .language-example {
        font-family: 'Times New Roman', serif;
        font-size: 1.1rem;
        color: #8B4513;
        background: #FFF8DC;
        padding: 1.5rem;
        border-radius: 10px;
        margin: 1rem 0;
        border-left: 4px solid #D4AF37;
        font-style: italic;
    }
    
    .vocabulary-item {
        background: #F8F9FA;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 0.5rem;
        border-left: 3px solid #F2E3BB;
    }
    
    .vocabulary-item .ngada-word {
        font-weight: bold;
        color: #D4AF37;
        font-size: 1.1rem;
    }
    
    .vocabulary-item .meaning {
        color: #666;
        font-style: italic;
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
        
        .language-showcase {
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
        
        .language-example {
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
                    Bahasa Desa Langagedha
                </h1>
                <p class="lead mb-4 wow fadeInUp" data-wow-delay=".4s">
                    Bahasa Ngada sebagai jendela budaya dan identitas masyarakat Langagedha. 
                    Kekayaan kosakata, ungkapan tradisional, dan dialek lokal yang menjadi 
                    media komunikasi sekaligus penjaga nilai-nilai leluhur.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Pengertian dan Sejarah -->
<section id="content" class="content-section">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="fw-bold mb-4 wow fadeInUp">Bahasa Ngada Langagedha</h2>
                <p class="lead wow fadeInUp" data-wow-delay=".3s">
                    Bahasa Ngada adalah bahasa Austronesia yang digunakan oleh masyarakat di Kabupaten Ngada. 
                    Di Desa Langagedha, bahasa ini berkembang dengan dialek dan kosakata khas 
                    yang mencerminkan kearifan lokal dan pengalaman hidup masyarakat setempat.
                </p>
            </div>
        </div>

        <div class="row align-items-center mb-5">
            <div class="col-lg-6 wow fadeInLeft">
                <h3 class="fw-bold mb-4">Identitas Linguistik Ngada</h3>
                <p class="mb-4">
                    Bahasa Ngada di Langagedha memiliki keunikan dalam struktur tata bahasa, 
                    sistem kekerabatan linguistik, dan kosakata yang berkaitan erat dengan 
                    aktivitas pertanian, ritual adat, dan kehidupan sosial masyarakat.
                </p>
                <p class="mb-4">
                    Setiap kata dalam bahasa Ngada mengandung makna filosofis yang mendalam. 
                    Bahasa ini tidak hanya berfungsi sebagai alat komunikasi, tetapi juga 
                    sebagai medium pelestarian pengetahuan tradisional dan nilai-nilai budaya.
                </p>
                <div class="language-showcase wow fadeInUp" data-wow-delay=".4s">
                    <div class="language-example">
                        "Bhasa Ngada, Ine Woe Ana"<br>
                        <small class="text-muted">(Bahasa Ngada, Ibu dari Anak-anak - kebanggaan identitas)</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight">
                <img src="{{ asset('assets/images/template/temp1.jpg') }}" 
                     alt="Bahasa Ngada Langagedha" 
                     class="img-fluid rounded shadow"
                     style="max-height: 400px; width: 100%; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Aspek Kebahasaan -->
<section class="content-section bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="fw-bold mb-4 wow fadeInUp">Aspek Kebahasaan</h2>
                <p class="wow fadeInUp" data-wow-delay=".3s">
                    Bahasa Ngada memiliki struktur dan karakteristik linguistik yang khas 
                    dalam berbagai aspek kebahasaan.
                </p>
            </div>
        </div>

        <div class="row">
            <!-- Kosakata Adat -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Kosakata Adat (Sura Kalo)</h4>
                            <p class="mb-3">
                                Kumpulan kata dan istilah khusus yang berkaitan dengan sistem adat, 
                                ritual, dan kehidupan spiritual. Setiap kata memiliki makna sakral 
                                yang tidak dapat diterjemahkan secara harfiah.
                            </p>
                            <h6>Contoh Kosakata:</h6>
                            <div class="vocabulary-item">
                                <div class="ngada-word">Ngadhu</div>
                                <div class="meaning">Rumah adat laki-laki, simbol leluhur</div>
                            </div>
                            <div class="vocabulary-item">
                                <div class="ngada-word">Bhaga</div>
                                <div class="meaning">Rumah adat perempuan, simbol kesuburan</div>
                            </div>
                            <div class="vocabulary-item">
                                <div class="ngada-word">Mosalaki</div>
                                <div class="meaning">Pemimpin adat, kepala suku</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bahasa Ritual -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".2s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-fire"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Bahasa Ritual (Bhasa Reba)</h4>
                            <p class="mb-3">
                                Ragam bahasa khusus yang digunakan dalam upacara adat dan ritual. 
                                Memiliki struktur dan kosakata yang berbeda dari bahasa sehari-hari, 
                                hanya dikuasai oleh ata rewa dan mosalaki.
                            </p>
                            <h6>Karakteristik:</h6>
                            <ul class="list-unstyled small">
                                <li>• Menggunakan bahasa arkais dan kuno</li>
                                <li>• Struktur paralel dan repetitif</li>
                                <li>• Kaya akan simbolisme dan metafora</li>
                                <li>• Intonasi dan irama khusus</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ungkapan Tradisional -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".4s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Ungkapan Tradisional (Ena Koda)</h4>
                            <p class="mb-3">
                                Peribahasa, pepatah, dan ungkapan bijak yang mengandung nilai-nilai 
                                filosofis dan moral. Digunakan sebagai media pendidikan karakter 
                                dan penyampaian nasihat hidup.
                            </p>
                            <h6>Contoh Ungkapan:</h6>
                            <div class="vocabulary-item">
                                <div class="ngada-word">Weki beo nua, dhake lobo tana</div>
                                <div class="meaning">Nasihat dari atas, aturan untuk bumi</div>
                            </div>
                            <div class="vocabulary-item">
                                <div class="ngada-word">Lako tua, naru modo</div>
                                <div class="meaning">Bermain dengan bijak, belajar dengan gembira</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dialek Lokal -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".6s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Dialek Langagedha (Bhasa Nua)</h4>
                            <p class="mb-3">
                                Variasi bahasa Ngada yang khas daerah Langagedha dengan 
                                perbedaan pelafalan, kosakata, dan struktur kalimat 
                                yang dipengaruhi oleh kondisi geografis dan sejarah lokal.
                            </p>
                            <h6>Ciri Khas Dialek:</h6>
                            <ul class="list-unstyled small">
                                <li>• Pelafalan vokal yang lebih terbuka</li>
                                <li>• Kosakata pertanian yang spesifik</li>
                                <li>• Istilah-istilah geografis lokal</li>
                                <li>• Intonasi yang lebih melodis</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Fungsi dan Penggunaan -->
<section class="content-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 wow fadeInLeft">
                <h3 class="fw-bold mb-4">Fungsi Bahasa dalam Kehidupan</h3>
                <p class="mb-4">
                    Bahasa Ngada di Langagedha memiliki fungsi yang sangat vital dalam 
                    berbagai aspek kehidupan masyarakat, mulai dari komunikasi sehari-hari 
                    hingga pelestarian warisan budaya leluhur.
                </p>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".2s">
                    <h5>Komunikasi Sehari-hari (Ena Lodho)</h5>
                    <p>Bahasa utama dalam interaksi sosial, perdagangan, dan kegiatan 
                    kemasyarakatan yang mempererat ikatan antar warga.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".4s">
                    <h5>Pelestarian Budaya (Ngaza Ena)</h5>
                    <p>Media penyampaian cerita rakyat, sejarah leluhur, dan pengetahuan 
                    tradisional dari generasi ke generasi.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".6s">
                    <h5>Identitas Kelompok (Woe Kalo)</h5>
                    <p>Penanda identitas etnis dan budaya yang membedakan masyarakat 
                    Ngada dari kelompok etnis lain di Nusa Tenggara Timur.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".8s">
                    <h5>Ekspresi Spiritual (Sura Nitu)</h5>
                    <p>Bahasa komunikasi dengan dunia spiritual, roh leluhur, dan 
                    dalam pelaksanaan ritual-ritual keagamaan tradisional.</p>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight">
                <img src="{{ asset('assets/images/template/temp3.jpg') }}" 
                     alt="Penggunaan Bahasa Ngada" 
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