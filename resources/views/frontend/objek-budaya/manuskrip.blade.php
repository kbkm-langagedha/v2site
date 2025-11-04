@extends('frontend.layouts.app')

@section('title', 'Manuskrip - Warisan Budaya Desa Langagedha')
@section('description', 'Jelajahi kekayaan manuskrip dan naskah kuno masyarakat Ngada di Desa Langagedha. Lontar, prasasti, catatan sejarah, dan dokumen bersejarah yang menjadi bukti peradaban dan sistem penulisan tradisional Nusa Tenggara Timur.')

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
    
    .manuscript-showcase {
        background: linear-gradient(135deg, rgba(242, 227, 187, 0.1), rgba(212, 175, 55, 0.1));
        border-radius: 15px;
        padding: 2rem;
        margin: 2rem 0;
        text-align: center;
        border: 2px dashed #F2E3BB;
    }
    
    .manuscript-sample {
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
        
        .manuscript-showcase {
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
        
        .manuscript-sample {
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
                    Manuskrip Desa Langagedha
                </h1>
                <p class="lead mb-4 wow fadeInUp" data-wow-delay=".4s">
                    Warisan tertulis yang menjadi bukti peradaban tinggi masyarakat Ngada. 
                    Dari lontar hingga prasasti batu, dari catatan genealogi hingga naskah ritual, 
                    manuskrip Langagedha menyimpan khazanah pengetahuan yang tak ternilai.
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
                <h2 class="fw-bold mb-4 wow fadeInUp">Apa Itu Manuskrip Tradisional?</h2>
                <p class="lead wow fadeInUp" data-wow-delay=".3s">
                    Manuskrip adalah dokumen tertulis yang dibuat dengan tangan menggunakan bahan dan teknik tradisional. 
                    Di Desa Langagedha, manuskrip merupakan media penyimpanan pengetahuan, sejarah, dan ajaran spiritual 
                    yang telah berusia ratusan tahun dan menjadi saksi bisu peradaban masyarakat Ngada.
                </p>
            </div>
        </div>

        <div class="row align-items-center mb-5">
            <div class="col-lg-6 wow fadeInLeft">
                <h3 class="fw-bold mb-4">Jejak Peradaban Tertulis</h3>
                <p class="mb-4">
                    Tradisi menulis di Langagedha telah ada sejak abad ke-16, ketika para leluhur mulai mencatat 
                    hal-hal penting menggunakan aksara lokal pada daun lontar dan batu. Manuskrip ini bukan sekadar 
                    catatan biasa, melainkan dokumen sakral yang memiliki kekuatan spiritual dan nilai historis tinggi.
                </p>
                <p class="mb-4">
                    Setiap manuskrip diciptakan dengan ritual khusus dan disimpan di tempat-tempat suci seperti 
                    sa'o (rumah adat) atau bhaga (rumah untuk perempuan). Hanya orang-orang tertentu yang memiliki 
                    kemampuan membaca dan menulis aksara tradisional yang dapat mengakses dan merawat manuskrip ini.
                </p>
                <div class="manuscript-showcase wow fadeInUp" data-wow-delay=".4s">
                    <div class="manuscript-sample">
                        "Weki Beo Nua, Dhake Lobo Tana"<br>
                        <small class="text-muted">(Contoh tulisan lontar: "Nasihat dari Atas, Aturan untuk Bumi")</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight">
                <img src="{{ asset('assets/images/template/temp1.jpg') }}" 
                     alt="Manuskrip Langagedha" 
                     class="img-fluid rounded shadow"
                     style="max-height: 400px; width: 100%; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Jenis-jenis Manuskrip -->
<section class="content-section bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="fw-bold mb-4 wow fadeInUp">Jenis-jenis Manuskrip</h2>
                <p class="wow fadeInUp" data-wow-delay=".3s">
                    Manuskrip di Desa Langagedha terbagi dalam berbagai kategori berdasarkan 
                    fungsi, bahan, dan tingkat kesakralannya dalam kehidupan masyarakat.
                </p>
            </div>
        </div>

        <div class="row">
            <!-- Lontar Sejarah -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-scroll"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Lontar Sejarah (Lonto Lisana)</h4>
                            <p class="mb-3">
                                Manuskrip pada daun lontar yang mencatat sejarah kampung, silsilah keluarga, 
                                dan peristiwa penting. Ditulis dengan aksara Ngada menggunakan pisau 
                                khusus dan tinta dari arang bambu yang dicampur getah pohon.
                            </p>
                            <h6>Isi Utama:</h6>
                            <ul class="list-unstyled small">
                                <li>• Silsilah klan dan keturunan para tetua</li>
                                <li>• Sejarah pembentukan kampung dan perpindahan</li>
                                <li>• Catatan peristiwa alam dan bencana</li>
                                <li>• Daftar nama-nama pemimpin adat</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Prasasti Batu -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".2s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-monument"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Prasasti Batu (Watu Keta)</h4>
                            <p class="mb-3">
                                Tulisan yang dipahat pada batu-batu besar di sekitar ngadhu dan bhaga. 
                                Berisi aturan adat, peringatan, dan catatan tentang peristiwa penting 
                                yang harus diingat oleh seluruh masyarakat sepanjang masa.
                            </p>
                            <h6>Jenis Prasasti:</h6>
                            <ul class="list-unstyled small">
                                <li>• <strong>Watu Nipa:</strong> Batu aturan adat dan hukum</li>
                                <li>• <strong>Watu Peto:</strong> Batu peringatan peristiwa</li>
                                <li>• <strong>Watu Sura:</strong> Batu pembatas wilayah</li>
                                <li>• <strong>Watu Ngaza:</strong> Batu penanda tempat suci</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Naskah Ritual -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".4s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-fire"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Naskah Ritual (Sura Reba)</h4>
                            <p class="mb-3">
                                Dokumen yang berisi tata cara pelaksanaan upacara adat, doa-doa, 
                                dan mantra-mantra sakral. Hanya boleh dibaca dan disimpan oleh 
                                mosalaki (pemimpin adat) dan ata rewa (orang yang memahami ritual).
                            </p>
                            <h6>Kategori Naskah:</h6>
                            <ul class="list-unstyled small">
                                <li>• <strong>Sura Reba Nua:</strong> Ritual panen dan syukuran</li>
                                <li>• <strong>Sura Mate:</strong> Upacara kematian dan penguburan</li>
                                <li>• <strong>Sura Gawi:</strong> Upacara perkawinan adat</li>
                                <li>• <strong>Sura Wula:</strong> Ritual pengobatan tradisional</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Catatan Genealogi -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".6s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-sitemap"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Catatan Genealogi (Woe Tubu)</h4>
                            <p class="mb-3">
                                Manuskrip yang mencatat garis keturunan dan hubungan kekerabatan 
                                antar keluarga. Sangat penting untuk menentukan hak dan kewajiban 
                                dalam adat, serta mencegah perkawinan sesama kerabat dekat.
                            </p>
                            <h6>Informasi yang Dicatat:</h6>
                            <ul class="list-unstyled small">
                                <li>• Silsilah keturunan dari nenek moyang</li>
                                <li>• Hubungan antar klan dan sub-klan</li>
                                <li>• Catatan perkawinan dan keturunannya</li>
                                <li>• Hak-hak adat berdasarkan garis keturunan</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Proses Pembuatan -->
<section class="content-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 wow fadeInLeft">
                <h3 class="fw-bold mb-4">Proses Pembuatan Manuskrip</h3>
                <p class="mb-4">
                    Pembuatan manuskrip di Desa Langagedha mengikuti tradisi yang telah turun-temurun 
                    dan melibatkan ritual khusus. Setiap tahap dilakukan dengan penuh kehati-hatian 
                    dan kesucian untuk memastikan kualitas dan kekuatan spiritual manuskrip.
                </p>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".2s">
                    <h5>Persiapan Bahan (Ngaza Ae)</h5>
                    <p>Pemilihan daun lontar yang tepat, persiapan batu tulis, atau bahan lain 
                    yang akan digunakan. Prosesnya melibatkan ritual pemurnian dan doa-doa khusus.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".4s">
                    <h5>Pengolahan Media (Saji Ae)</h5>
                    <p>Lontar dikeringkan dan dihaluskan, batu dibersihkan dan diratakan. 
                    Tinta dibuat dari bahan alami seperti arang bambu dan getah pohon tertentu.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".6s">
                    <h5>Proses Penulisan (Keta Sura)</h5>
                    <p>Penulisan dilakukan oleh ahli tulis yang memahami aksara tradisional. 
                    Setiap huruf ditulis dengan penuh konsentrasi dan diiringi mantra-mantra.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".8s">
                    <h5>Ritual Penyelesaian (Sura Kaju)</h5>
                    <p>Setelah selesai, manuskrip disucikan melalui ritual khusus dan disimpan 
                    di tempat yang aman serta suci sesuai dengan tingkat kesakralan isinya.</p>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight">
                <img src="{{ asset('assets/images/template/temp3.jpg') }}" 
                     alt="Pembuatan Manuskrip" 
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