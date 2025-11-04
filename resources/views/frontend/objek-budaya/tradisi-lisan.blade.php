@extends('frontend.layouts.app')

@section('title', 'Tradisi Lisan - Warisan Budaya Desa Langagedha')
@section('description', 'Jelajahi kekayaan tradisi lisan masyarakat Ngada di Desa Langagedha. Sejarah lisan, dongeng, rapalan, pantun, dan cerita rakyat yang diwariskan turun-temurun sebagai pilar budaya Nusa Tenggara Timur.')

@push('styles')
<style>
    .tradition-hero {
        background: linear-gradient(135deg, rgba(45, 45, 45, 0.8) 0%, rgba(26, 26, 26, 0.8) 100%), 
                    url('{{ asset('assets/images/opk/opk1.jpg') }}') center/cover;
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
        /* Perbaikan untuk mengatasi overflow text */
        word-wrap: break-word;
        overflow-wrap: break-word;
        hyphens: auto;
        overflow: hidden;
        width: 100%;
    }
    
    .tradition-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }
    
    .tradition-card p {
        /* Pastikan text dalam paragraf tidak overflow */
        word-break: break-word;
        overflow-wrap: break-word;
        line-height: 1.6;
        max-width: 100%;
        white-space: normal;
    }
    
    .tradition-card strong {
        /* Perbaikan untuk text yang di-bold */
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
    
    .quote-highlight {
        background: linear-gradient(135deg, #F2E3BB 0%, #E6D4A1 100%);
        padding: 3rem 0;
        position: relative;
        margin: 4rem 0;
    }
    
    .blockquote-custom {
        font-size: 1.3rem;
        font-style: italic;
        color: #2D2D2D;
        text-align: center;
        border: none;
        margin: 0;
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
    
    .bg-pattern {
        background: url('{{ asset('assets/images/background/shape3.webp') }}') center/contain no-repeat;
        opacity: 0.05;
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
    }
    
    .stats-box {
        background: linear-gradient(135deg, #2D2D2D, #4A4A4A);
        color: white;
        border-radius: 15px;
        padding: 2rem;
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .stats-number {
        font-size: 2.5rem;
        font-weight: bold;
        color: #F2E3BB;
        line-height: 1;
    }
    
    /* Perbaikan untuk button agar tidak ada efek ripple yang tidak diinginkan */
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
    
    /* Menghilangkan efek ripple yang tidak diinginkan */
    .btn-explore::before,
    .btn-explore::after {
        display: none !important;
    }
    
    .btn-explore .ripple-wave {
        display: none !important;
    }
    
    /* Responsive design improvements */
    .tradition-content {
        flex: 1;
        min-width: 0; /* Allows flex item to shrink below content size */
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
                    Tradisi Lisan Desa Langagedha
                </h1>
                <p class="lead mb-4 wow fadeInUp" data-wow-delay=".4s">
                    Warisan tutur kata leluhur yang menjadi jantung pelestarian budaya masyarakat Ngada. 
                    Melalui cerita, pantun, dan rapalan yang disampaikan dari generasi ke generasi, 
                    nilai-nilai kearifan lokal tetap hidup dan menjadi pedoman kehidupan.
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
                <h2 class="fw-bold mb-4 wow fadeInUp">Apa Itu Tradisi Lisan?</h2>
                <p class="lead wow fadeInUp" data-wow-delay=".3s">
                    Tradisi lisan adalah sistem penyampaian pengetahuan, nilai, dan budaya melalui kata-kata yang diucapkan 
                    dan diturunkan dari generasi ke generasi tanpa menggunakan tulisan. Di Desa Langagedha, 
                    tradisi ini menjadi pondasi utama dalam mempertahankan identitas budaya suku Ngada.
                </p>
            </div>
        </div>

        <div class="row align-items-center mb-5">
            <div class="col-lg-6 wow fadeInLeft">
                <h3 class="fw-bold mb-4">Sejarah dan Makna Mendalam</h3>
                <p class="mb-4">
                    Sejak ratusan tahun yang lalu, masyarakat Ngada di Langagedha telah mengembangkan sistem tradisi lisan 
                    yang kompleks dan terstruktur. Tradisi ini bukan sekadar hiburan, melainkan media pendidikan, 
                    pelestarian sejarah, dan transmisi nilai-nilai spiritual yang sakral.
                </p>
                <p class="mb-4">
                    Dalam kosmologi masyarakat Ngada, kata-kata memiliki kekuatan magis. Setiap tuturan dalam tradisi lisan 
                    dipercaya memiliki energi yang dapat mempengaruhi kehidupan, baik untuk kebaikan maupun sebagai peringatan. 
                    Oleh karena itu, tradisi lisan tidak sembarangan disampaikan dan memiliki aturan serta waktu tertentu.
                </p>
            </div>
            <div class="col-lg-6 wow fadeInRight">
                <img src="{{ asset('assets/images/template/temp1.jpg') }}" 
                     alt="Tradisi Lisan Langagedha" 
                     class="img-fluid rounded shadow"
                     style="max-height: 400px; width: 100%; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Jenis-jenis Tradisi Lisan -->
<section class="content-section bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="fw-bold mb-4 wow fadeInUp">Jenis-jenis Tradisi Lisan</h2>
                <p class="wow fadeInUp" data-wow-delay=".3s">
                    Tradisi lisan di Desa Langagedha terbagi menjadi beberapa kategori, 
                    masing-masing memiliki fungsi dan makna yang berbeda dalam kehidupan masyarakat.
                </p>
            </div>
        </div>

        <div class="row">
            <!-- Sejarah Lisan -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Sejarah Lisan (Lisana)</h4>
                            <p class="mb-3">
                                <strong>Tubu ngadhu ka azi dheku</strong> - cerita asal-usul kampung yang menceritakan 
                                perjalanan nenek moyang dari tanah leluhur hingga menetap di Langagedha. 
                                Termasuk silsilah keluarga, perpindahan kampung, dan peristiwa bersejarah.
                            </p>
                            <h6>Contoh Cerita:</h6>
                            <ul class="list-unstyled small">
                                <li>• Asal-usul berdirinya kampung Langagedha</li>
                                <li>• Silsilah klan Dhae, Kaju, dan klan lainnya</li>
                                <li>• Cerita migrasi dari Tanjung Flores</li>
                                <li>• Sejarah pembangunan Ngadhu dan Bhaga</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dongeng & Cerita Rakyat -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".2s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-magic"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Dongeng & Cerita Rakyat (Tudu)</h4>
                            <p class="mb-3">
                                Kisah-kisah legendaris yang mengajarkan nilai moral dan etika. Biasanya berisi 
                                tokoh-tokoh mistis, hewan yang bisa berbicara, dan pesan-pesan kebijaksanaan 
                                untuk kehidupan sehari-hari.
                            </p>
                            <h6>Contoh Cerita:</h6>
                            <ul class="list-unstyled small">
                                <li>• Cerita Ine Pare (dewi padi) dan Ame Kalo (dewa jagung)</li>
                                <li>• Legenda Watu Mapur dan asal-usul batu kapur</li>
                                <li>• Dongeng tentang roh-roh penjaga hutan</li>
                                <li>• Kisah pembelajaran dari perilaku binatang</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rapalan & Mantra -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".4s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-scroll"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Rapalan & Mantra (Koda)</h4>
                            <p class="mb-3">
                                Ucapan-ucapan sakral yang digunakan dalam ritual adat dan upacara keagamaan. 
                                Hanya boleh diucapkan oleh orang-orang tertentu yang memiliki pengetahuan 
                                dan otoritas spiritual dalam masyarakat.
                            </p>
                            <h6>Jenis-jenis Rapalan:</h6>
                            <ul class="list-unstyled small">
                                <li>• <strong>Koda Reba:</strong> Mantra untuk upacara panen</li>
                                <li>• <strong>Koda Sa'o:</strong> Doa untuk rumah adat</li>
                                <li>• <strong>Koda Nggua:</strong> Rapalan untuk menolak bala</li>
                                <li>• <strong>Koda Wula:</strong> Mantra untuk kesehatan</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pantun & Syair -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".6s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-feather-alt"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Pantun & Syair (Sou)</h4>
                            <p class="mb-3">
                                Bentuk sastra lisan yang menggabungkan keindahan bahasa dengan makna mendalam. 
                                Digunakan dalam berbagai acara, mulai dari upacara adat hingga pergaulan 
                                sehari-hari sebagai media komunikasi yang halus.
                            </p>
                            <h6>Fungsi Pantun:</h6>
                            <ul class="list-unstyled small">
                                <li>• <strong>Sou Rona:</strong> Pantun percintaan dan perjodohan</li>
                                <li>• <strong>Sou Kalo:</strong> Syair untuk upacara adat</li>
                                <li>• <strong>Sou Weki:</strong> Pantun nasihat dan petuah</li>
                                <li>• <strong>Sou Gheo:</strong> Syair untuk hiburan</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Proses Transmisi -->
<section class="content-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 wow fadeInLeft">
                <h3 class="fw-bold mb-4">Proses Transmisi Tradisi Lisan</h3>
                <p class="mb-4">
                    Penyampaian tradisi lisan di Desa Langagedha mengikuti sistem yang terstruktur dan memiliki 
                    tingkatan sesuai dengan usia dan status sosial dalam masyarakat. Proses ini memastikan 
                    keaslian dan kontinuitas tradisi tetap terjaga.
                </p>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".2s">
                    <h5>Masa Kanak-kanak (5-12 tahun)</h5>
                    <p>Mendengarkan dongeng dan cerita rakyat dari orang tua dan kakek nenek. 
                    Tahap pengenalan dasar nilai-nilai moral melalui cerita yang mudah dipahami.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".4s">
                    <h5>Masa Remaja (13-20 tahun)</h5>
                    <p>Mulai mempelajari pantun dan syair sederhana. Dilibatkan dalam acara-acara adat 
                    sebagai pendengar dan mulai memahami makna di balik setiap tuturan.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".6s">
                    <h5>Masa Dewasa (21-40 tahun)</h5>
                    <p>Mempelajari sejarah lisan keluarga dan kampung. Mulai dipercaya untuk menceritakan 
                    kembali tradisi lisan kepada generasi yang lebih muda.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".8s">
                    <h5>Masa Tua (40+ tahun)</h5>
                    <p>Menjadi penjaga dan penyampai utama tradisi lisan. Memiliki otoritas untuk 
                    mengajarkan rapalan dan mantra kepada yang berhak menerimanya.</p>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight">
                <img src="{{ asset('assets/images/template/temp3.jpg') }}" 
                     alt="Transmisi Tradisi Lisan" 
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
                    const offsetTop = target.offsetTop - 80; // Offset untuk navbar
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Menghapus class ripple-wave yang tidak diinginkan
        const buttons = document.querySelectorAll('.btn-explore');
        buttons.forEach(button => {
            // Remove any existing ripple classes
            button.classList.remove('ripple-wave', 'active');
            
            // Prevent ripple effect
            button.addEventListener('click', function(e) {
                // Remove ripple classes if they appear
                setTimeout(() => {
                    this.classList.remove('ripple-wave', 'active');
                }, 100);
            });
        });
    });
</script>
@endpush