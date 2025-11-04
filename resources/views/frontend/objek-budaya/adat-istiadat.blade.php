@extends('frontend.layouts.app')

@section('title', 'Adat Istiadat - Warisan Budaya Desa Langagedha')
@section('description', 'Mengenal adat istiadat dan sistem kearifan lokal masyarakat Ngada di Desa Langagedha. Aturan adat, norma sosial, dan tata cara kehidupan yang mengatur harmoni masyarakat Nusa Tenggara Timur.')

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
    
    .adat-showcase {
        background: linear-gradient(135deg, rgba(242, 227, 187, 0.1), rgba(212, 175, 55, 0.1));
        border-radius: 15px;
        padding: 2rem;
        margin: 2rem 0;
        text-align: center;
        border: 2px dashed #F2E3BB;
    }
    
    .adat-quote {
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
        
        .adat-showcase {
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
        
        .adat-quote {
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
                    Adat Istiadat Desa Langagedha
                </h1>
                <p class="lead mb-4 wow fadeInUp" data-wow-delay=".4s">
                    Sistem aturan dan norma yang mengatur kehidupan harmonis masyarakat Ngada. 
                    Dari tata cara pergaulan hingga hukum adat, setiap aspek kehidupan 
                    diatur dengan bijaksana untuk menjaga keseimbangan sosial dan spiritual.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Pengertian dan Filosofi -->
<section id="content" class="content-section">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="fw-bold mb-4 wow fadeInUp">Filosofi Adat Istiadat</h2>
                <p class="lead wow fadeInUp" data-wow-delay=".3s">
                    Adat istiadat adalah sistem aturan yang mengatur perilaku, hubungan sosial, 
                    dan kehidupan spiritual masyarakat Ngada. Setiap aturan memiliki filosofi 
                    mendalam untuk menjaga harmoni antara manusia, alam, dan roh leluhur.
                </p>
            </div>
        </div>

        <div class="row align-items-center mb-5">
            <div class="col-lg-6 wow fadeInLeft">
                <h3 class="fw-bold mb-4">Dasar Kearifan Lokal</h3>
                <p class="mb-4">
                    Adat istiadat Langagedha dibangun atas prinsip keseimbangan dan keharmonisan. 
                    Setiap aturan bertujuan untuk menjaga perdamaian, keadilan, dan kesejahteraan 
                    bersama dalam kehidupan bermasyarakat.
                </p>
                <p class="mb-4">
                    Sistem adat ini mengatur segala aspek kehidupan, mulai dari tata cara 
                    bercocok tanam, hubungan kekerabatan, hingga penyelesaian konflik. 
                    Mosalaki sebagai pemimpin adat memastikan setiap aturan ditaati dengan baik.
                </p>
                <div class="adat-showcase wow fadeInUp" data-wow-delay=".4s">
                    <div class="adat-quote">
                        "Kalo Ngaza, Dhake Tana"<br>
                        <small class="text-muted">(Aturan yang baik, bumi yang damai - filosofi adat Ngada)</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight">
                <img src="{{ asset('assets/images/template/temp1.jpg') }}" 
                     alt="Adat Istiadat Langagedha" 
                     class="img-fluid rounded shadow"
                     style="max-height: 400px; width: 100%; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Jenis-jenis Adat -->
<section class="content-section bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="fw-bold mb-4 wow fadeInUp">Jenis-jenis Adat Istiadat</h2>
                <p class="wow fadeInUp" data-wow-delay=".3s">
                    Adat istiadat di Desa Langagedha mencakup berbagai aspek kehidupan 
                    yang diatur secara sistematis dan komprehensif.
                </p>
            </div>
        </div>

        <div class="row">
            <!-- Adat Kekerabatan -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Adat Kekerabatan (Woe Ngua)</h4>
                            <p class="mb-3">
                                Sistem kekerabatan yang mengatur hubungan antar keluarga dan klan. 
                                Menentukan hak dan kewajiban berdasarkan garis keturunan, 
                                aturan perkawinan, dan warisan adat.
                            </p>
                            <h6>Unsur Utama:</h6>
                            <ul class="list-unstyled small">
                                <li>• Sistem patrilineal (garis keturunan ayah)</li>
                                <li>• Aturan exogami (menikah di luar klan)</li>
                                <li>• Hak waris tanah dan harta pusaka</li>
                                <li>• Kewajiban sosial antar kerabat</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Adat Pertanian -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".2s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Adat Pertanian (Nggua Tana)</h4>
                            <p class="mb-3">
                                Aturan yang mengatur aktivitas bercocok tanam, pembagian lahan, 
                                dan sistem gotong royong dalam pertanian. Menjaga kelestarian 
                                alam dan hasil panen yang berkelanjutan.
                            </p>
                            <h6>Ketentuan Adat:</h6>
                            <ul class="list-unstyled small">
                                <li>• <strong>Tana Kalo:</strong> Pembagian lahan berdasarkan klan</li>
                                <li>• <strong>Kerja Bhanga:</strong> Gotong royong pertanian</li>
                                <li>• <strong>Pantang Musim:</strong> Larangan di waktu tertentu</li>
                                <li>• <strong>Reba Nggua:</strong> Ritual syukuran panen</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Adat Peradilan -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".4s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-gavel"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Adat Peradilan (Sura Kalo)</h4>
                            <p class="mb-3">
                                Sistem penyelesaian konflik dan penegakan hukum adat yang 
                                dipimpin oleh mosalaki. Menekankan pada keadilan restoratif 
                                dan pemulihan hubungan sosial.
                            </p>
                            <h6>Proses Peradilan:</h6>
                            <ul class="list-unstyled small">
                                <li>• Pelaporan kepada mosalaki</li>
                                <li>• Investigasi dan mediasi</li>
                                <li>• Sidang adat di ngadhu</li>
                                <li>• Sanksi dan rekonsiliasi</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Adat Sopan Santun -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".6s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Adat Sopan Santun (Ngalu Kalo)</h4>
                            <p class="mb-3">
                                Tata cara pergaulan dan etika sosial dalam kehidupan sehari-hari. 
                                Mengatur cara berbicara, berpakaian, dan berperilaku sesuai 
                                dengan status dan situasi sosial.
                            </p>
                            <h6>Norma Pergaulan:</h6>
                            <ul class="list-unstyled small">
                                <li>• Penghormatan kepada tetua dan mosalaki</li>
                                <li>• Tata cara berbicara yang santun</li>
                                <li>• Aturan berpakaian dalam acara adat</li>
                                <li>• Etika bertamu dan menerima tamu</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Struktur Kepemimpinan -->
<section class="content-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 wow fadeInLeft">
                <h3 class="fw-bold mb-4">Struktur Kepemimpinan Adat</h3>
                <p class="mb-4">
                    Sistem kepemimpinan adat di Desa Langagedha diatur secara hierarkis 
                    dengan pembagian tugas yang jelas. Setiap pemimpin memiliki wewenang 
                    dan tanggung jawab spesifik dalam menjaga kelestarian adat.
                </p>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".2s">
                    <h5>Mosalaki (Pemimpin Tertinggi)</h5>
                    <p>Pemimpin adat tertinggi yang memimpin sidang adat, mengambil keputusan 
                    penting, dan menjadi penghubung dengan roh leluhur.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".4s">
                    <h5>Ata Rewa (Ahli Ritual)</h5>
                    <p>Orang yang memahami ritual dan upacara adat, membantu mosalaki 
                    dalam pelaksanaan upacara dan penafsiran tradisi.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".6s">
                    <h5>Ata Meze (Juru Bicara)</h5>
                    <p>Bertugas sebagai penghubung antara mosalaki dengan masyarakat, 
                    menyampaikan keputusan adat dan mengorganisir kegiatan.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".8s">
                    <h5>Ana Kalo (Pemuda Adat)</h5>
                    <p>Generasi muda yang belajar dan membantu pelaksanaan adat, 
                    menjadi penerus tradisi untuk generasi mendatang.</p>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight">
                <img src="{{ asset('assets/images/template/temp3.jpg') }}" 
                     alt="Kepemimpinan Adat" 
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