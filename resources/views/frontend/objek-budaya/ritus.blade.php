@extends('frontend.layouts.app')

@section('title', 'Ritus - Warisan Budaya Desa Langagedha')
@section('description', 'Jelajahi kekayaan ritus dan upacara adat masyarakat Ngada di Desa Langagedha. Ritual panen, upacara adat, dan tradisi spiritual yang menjadi bagian tak terpisahkan dari kehidupan masyarakat Nusa Tenggara Timur.')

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
    
    .ritual-showcase {
        background: linear-gradient(135deg, rgba(242, 227, 187, 0.1), rgba(212, 175, 55, 0.1));
        border-radius: 15px;
        padding: 2rem;
        margin: 2rem 0;
        text-align: center;
        border: 2px dashed #F2E3BB;
    }
    
    .ritual-quote {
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
        
        .ritual-showcase {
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
        
        .ritual-quote {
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
                    Ritus Desa Langagedha
                </h1>
                <p class="lead mb-4 wow fadeInUp" data-wow-delay=".4s">
                    Upacara sakral yang menghubungkan manusia dengan alam dan leluhur. 
                    Dari ritual panen hingga upacara adat, setiap ritus di Langagedha 
                    membawa makna spiritual mendalam dalam kehidupan masyarakat Ngada.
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
                <h2 class="fw-bold mb-4 wow fadeInUp">Apa Itu Ritus Tradisional?</h2>
                <p class="lead wow fadeInUp" data-wow-delay=".3s">
                    Ritus adalah upacara sakral yang dilakukan secara turun-temurun untuk menghubungkan 
                    manusia dengan kekuatan spiritual, alam, dan leluhur. Di Desa Langagedha, ritus 
                    menjadi bagian penting dalam menjaga keharmonisan hidup dan keseimbangan alam.
                </p>
            </div>
        </div>

        <div class="row align-items-center mb-5">
            <div class="col-lg-6 wow fadeInLeft">
                <h3 class="fw-bold mb-4">Tradisi Spiritual Ngada</h3>
                <p class="mb-4">
                    Ritus di Langagedha telah dilakukan sejak ratusan tahun lalu sebagai bentuk 
                    penghormatan kepada Dewi Sri, roh leluhur, dan kekuatan alam. Setiap ritual 
                    memiliki makna spiritual yang mendalam dan dilakukan pada waktu-waktu tertentu.
                </p>
                <p class="mb-4">
                    Pelaksanaan ritus dipimpin oleh mosalaki (pemimpin adat) dan ata rewa (ahli ritual) 
                    yang memahami tata cara dan doa-doa sakral. Setiap tahapan ritual memiliki 
                    simbolisme yang berkaitan dengan kehidupan, kematian, dan kelahiran kembali.
                </p>
                <div class="ritual-showcase wow fadeInUp" data-wow-delay=".4s">
                    <div class="ritual-quote">
                        "Nitu Nua, Nggae Tana"<br>
                        <small class="text-muted">(Roh dari atas, ciptakan bumi - filosofi ritus Ngada)</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight">
                <img src="{{ asset('assets/images/template/temp1.jpg') }}" 
                     alt="Ritus Langagedha" 
                     class="img-fluid rounded shadow"
                     style="max-height: 400px; width: 100%; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Jenis-jenis Ritus -->
<section class="content-section bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="fw-bold mb-4 wow fadeInUp">Jenis-jenis Ritus</h2>
                <p class="wow fadeInUp" data-wow-delay=".3s">
                    Ritus di Desa Langagedha terbagi dalam berbagai kategori berdasarkan 
                    tujuan, waktu pelaksanaan, dan tingkat kesakralannya.
                </p>
            </div>
        </div>

        <div class="row">
            <!-- Ritus Panen -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Ritus Panen (Reba)</h4>
                            <p class="mb-3">
                                Upacara syukuran atas hasil panen yang dilakukan setiap tahun. 
                                Reba adalah ritual terpenting masyarakat Ngada sebagai bentuk 
                                penghormatan kepada Dewi Sri dan roh leluhur atas berkah panen.
                            </p>
                            <h6>Tahapan Ritus:</h6>
                            <ul class="list-unstyled small">
                                <li>• Persiapan sesajen dan hasil panen</li>
                                <li>• Doa-doa syukuran di ngadhu dan bhaga</li>
                                <li>• Pembagian makanan kepada seluruh warga</li>
                                <li>• Tarian dan nyanyian tradisional</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ritus Kematian -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".2s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-praying-hands"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Ritus Kematian (Mate)</h4>
                            <p class="mb-3">
                                Upacara penguburan dan pelepasan arwah menuju alam baka. 
                                Ritual ini berlangsung beberapa hari dengan berbagai tahapan 
                                untuk memastikan arwah mencapai tempat peristirahatan terakhir.
                            </p>
                            <h6>Prosesi Utama:</h6>
                            <ul class="list-unstyled small">
                                <li>• <strong>Ngaza Ae:</strong> Pembersihan dan persiapan jenazah</li>
                                <li>• <strong>Kaju Woe:</strong> Upacara penguburan</li>
                                <li>• <strong>Penti Ae:</strong> Ritual pelepasan arwah</li>
                                <li>• <strong>Sura Kaju:</strong> Doa-doa penutup</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ritus Perkawinan -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".4s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-heart"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Ritus Perkawinan (Gawi)</h4>
                            <p class="mb-3">
                                Upacara penyatuan dua keluarga yang melibatkan ritual tukar 
                                mas kawin berupa gading gajah, emas, dan kain tenun. 
                                Prosesi ini memperkuat ikatan sosial antar klan.
                            </p>
                            <h6>Unsur Ritual:</h6>
                            <ul class="list-unstyled small">
                                <li>• Negosiasi belis (mas kawin)</li>
                                <li>• Penyerahan gading dan emas</li>
                                <li>• Upacara di ngadhu kedua keluarga</li>
                                <li>• Pesta adat dan tarian caci</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ritus Pengobatan -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".6s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Ritus Pengobatan (Wula)</h4>
                            <p class="mb-3">
                                Ritual penyembuhan yang menggabungkan pengobatan herbal 
                                dengan doa-doa sakral. Dipimpin oleh dukun (ata wula) 
                                yang memiliki kemampuan spiritual khusus.
                            </p>
                            <h6>Metode Penyembuhan:</h6>
                            <ul class="list-unstyled small">
                                <li>• Diagnosis spiritual penyebab sakit</li>
                                <li>• Ramuan dari tanaman obat lokal</li>
                                <li>• Mantra-mantra penyembuhan</li>
                                <li>• Ritual pembersihan energi negatif</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Proses Pelaksanaan -->
<section class="content-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 wow fadeInLeft">
                <h3 class="fw-bold mb-4">Proses Pelaksanaan Ritus</h3>
                <p class="mb-4">
                    Setiap ritus di Desa Langagedha mengikuti tahapan yang telah ditetapkan 
                    secara adat dan tidak boleh diubah. Pelaksanaan ritual memerlukan persiapan 
                    matang dan keterlibatan seluruh anggota masyarakat.
                </p>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".2s">
                    <h5>Persiapan (Ngaza Sura)</h5>
                    <p>Persiapan sesajen, pemilihan waktu yang tepat berdasarkan perhitungan 
                    adat, dan pembersihan tempat upacara secara spiritual.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".4s">
                    <h5>Pembukaan (Tuke Woe)</h5>
                    <p>Ritual pembukaan dengan doa-doa pembuka, penyalaan api suci, 
                    dan pemanggilan roh leluhur untuk menghadiri upacara.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".6s">
                    <h5>Inti Ritual (Sura Nua)</h5>
                    <p>Pelaksanaan ritual utama sesuai dengan jenis dan tujuan upacara, 
                    dipimpin oleh mosalaki dengan bantuan ata rewa.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".8s">
                    <h5>Penutupan (Kaju Ae)</h5>
                    <p>Doa penutup, pembagian makanan kepada peserta, dan penyimpanan 
                    benda-benda sakral kembali ke tempat yang suci.</p>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight">
                <img src="{{ asset('assets/images/template/temp3.jpg') }}" 
                     alt="Pelaksanaan Ritus" 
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