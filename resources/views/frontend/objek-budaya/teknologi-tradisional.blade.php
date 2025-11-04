@extends('frontend.layouts.app')

@section('title', 'Teknologi Tradisional - Warisan Budaya Desa Langagedha')
@section('description', 'Mengenal teknologi tradisional dan kearifan teknis masyarakat Ngada di Desa Langagedha. Teknik pertanian, kerajinan, arsitektur, dan inovasi lokal yang berkelanjutan di Nusa Tenggara Timur.')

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
    
    .tech-showcase {
        background: linear-gradient(135deg, rgba(242, 227, 187, 0.1), rgba(212, 175, 55, 0.1));
        border-radius: 15px;
        padding: 2rem;
        margin: 2rem 0;
        text-align: center;
        border: 2px dashed #F2E3BB;
    }
    
    .tech-principle {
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
    
    .technique-item {
        background: #F8F9FA;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 0.5rem;
        border-left: 3px solid #F2E3BB;
    }
    
    .technique-item .tech-name {
        font-weight: bold;
        color: #D4AF37;
        font-size: 1rem;
    }
    
    .technique-item .tech-desc {
        color: #666;
        font-size: 0.9rem;
        margin-top: 0.25rem;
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
        
        .tech-showcase {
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
        
        .tech-principle {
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
                    Teknologi Tradisional Desa Langagedha
                </h1>
                <p class="lead mb-4 wow fadeInUp" data-wow-delay=".4s">
                    Kearifan teknis dan inovasi lokal masyarakat Ngada yang berkelanjutan. 
                    Dari teknik pertanian hingga kerajinan tangan, teknologi tradisional 
                    Langagedha menunjukkan harmoni antara manusia dan alam.
                </p>
                <div class="wow fadeInUp" data-wow-delay=".6s">
                    <a href="#content" class="btn-explore">
                        <i class="fa fa-cogs me-2"></i>Jelajahi Teknologi
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pengertian dan Filosofi -->
<section id="content" class="content-section">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="fw-bold mb-4 wow fadeInUp">Teknologi Berkelanjutan Ngada</h2>
                <p class="lead wow fadeInUp" data-wow-delay=".3s">
                    Teknologi tradisional adalah sistem pengetahuan dan keterampilan teknis yang 
                    dikembangkan masyarakat Ngada untuk memenuhi kebutuhan hidup dengan memanfaatkan 
                    sumber daya alam secara bijaksana dan berkelanjutan.
                </p>
            </div>
        </div>

        <div class="row align-items-center mb-5">
            <div class="col-lg-6 wow fadeInLeft">
                <h3 class="fw-bold mb-4">Prinsip Kearifan Teknis</h3>
                <p class="mb-4">
                    Teknologi tradisional Langagedha didasarkan pada pemahaman mendalam tentang 
                    alam dan lingkungan. Setiap teknik yang dikembangkan selalu mempertimbangkan 
                    keseimbangan ekologi dan keberlanjutan jangka panjang.
                </p>
                <p class="mb-4">
                    Pengetahuan teknis ini diturunkan secara turun-temurun melalui praktik langsung 
                    dan pengamatan. Setiap generasi berkontribusi dalam penyempurnaan dan adaptasi 
                    teknologi sesuai dengan kondisi lingkungan yang berubah.
                </p>
                <div class="tech-showcase wow fadeInUp" data-wow-delay=".4s">
                    <div class="tech-principle">
                        "Teki Nua, Ngaza Tana"<br>
                        <small class="text-muted">(Teknik yang baik, menjaga bumi - filosofi teknologi berkelanjutan)</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight">
                <img src="{{ asset('assets/images/template/temp1.jpg') }}" 
                     alt="Teknologi Tradisional Langagedha" 
                     class="img-fluid rounded shadow"
                     style="max-height: 400px; width: 100%; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Jenis-jenis Teknologi -->
<section class="content-section bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="fw-bold mb-4 wow fadeInUp">Jenis-jenis Teknologi Tradisional</h2>
                <p class="wow fadeInUp" data-wow-delay=".3s">
                    Teknologi tradisional di Desa Langagedha mencakup berbagai bidang 
                    yang mendukung kehidupan sehari-hari masyarakat.
                </p>
            </div>
        </div>

        <div class="row">
            <!-- Teknologi Pertanian -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Teknologi Pertanian (Teki Nggua)</h4>
                            <p class="mb-3">
                                Sistem pertanian berkelanjutan dengan teknik tradisional yang 
                                mempertahankan kesuburan tanah dan mengoptimalkan hasil panen 
                                tanpa merusak ekosistem alami.
                            </p>
                            <h6>Teknik Utama:</h6>
                            <div class="technique-item">
                                <div class="tech-name">Sistem Tumpang Sari (Lodho Wawi)</div>
                                <div class="tech-desc">Penanaman beragam jenis tanaman dalam satu lahan</div>
                            </div>
                            <div class="technique-item">
                                <div class="tech-name">Terasering (Bhanga Watu)</div>
                                <div class="tech-desc">Pembuatan teras untuk mencegah erosi di lereng</div>
                            </div>
                            <div class="technique-item">
                                <div class="tech-name">Irigasi Tradisional (Wae Kaju)</div>
                                <div class="tech-desc">Sistem pengairan menggunakan bambu dan kayu</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Teknologi Bangunan -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".2s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-home"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Teknologi Bangunan (Teki Sa'o)</h4>
                            <p class="mb-3">
                                Teknik konstruksi rumah tradisional yang tahan gempa dan sesuai 
                                dengan iklim tropis. Menggunakan material lokal dengan metode 
                                sambungan tanpa paku yang sangat kuat.
                            </p>
                            <h6>Inovasi Konstruksi:</h6>
                            <div class="technique-item">
                                <div class="tech-name">Sambungan Kayu (Kaju Ngalu)</div>
                                <div class="tech-desc">Teknik penyambungan tanpa paku yang fleksibel</div>
                            </div>
                            <div class="technique-item">
                                <div class="tech-name">Atap Ijuk (Ae Bhuru)</div>
                                <div class="tech-desc">Penutup atap alami yang tahan air dan panas</div>
                            </div>
                            <div class="technique-item">
                                <div class="tech-name">Pondasi Batu (Watu Kaki)</div>
                                <div class="tech-desc">Fondasi batu koral yang kuat dan drainase baik</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Teknologi Kerajinan -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".4s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-tools"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Teknologi Kerajinan (Teki Gau)</h4>
                            <p class="mb-3">
                                Teknik pembuatan berbagai peralatan dan kerajinan dari bahan 
                                alami seperti bambu, rotan, dan pandan. Menghasilkan produk 
                                yang fungsional dan bernilai estetika tinggi.
                            </p>
                            <h6>Jenis Kerajinan:</h6>
                            <div class="technique-item">
                                <div class="tech-name">Anyaman Rotan (Ue Beto)</div>
                                <div class="tech-desc">Keranjang, bakul, dan peralatan rumah tangga</div>
                            </div>
                            <div class="technique-item">
                                <div class="tech-name">Tenun Ikat (Lawo Tena)</div>
                                <div class="tech-desc">Kain tradisional dengan motif khas Ngada</div>
                            </div>
                            <div class="technique-item">
                                <div class="tech-name">Ukiran Kayu (Kaju Keta)</div>
                                <div class="tech-desc">Ornamen dan patung dengan makna simbolis</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Teknologi Pengolahan -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".6s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-mortar-pestle"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Teknologi Pengolahan (Teki Seru)</h4>
                            <p class="mb-3">
                                Teknik pengolahan pangan dan pengawetan makanan menggunakan 
                                metode alami tanpa bahan kimia. Menghasilkan makanan sehat 
                                dengan cita rasa yang khas dan tahan lama.
                            </p>
                            <h6>Metode Pengolahan:</h6>
                            <div class="technique-item">
                                <div class="tech-name">Fermentasi Jagung (Batar Mesa)</div>
                                <div class="tech-desc">Pengolahan jagung menjadi makanan pokok</div>
                            </div>
                            <div class="technique-item">
                                <div class="tech-name">Pengasapan Daging (Jawa Asu)</div>
                                <div class="tech-desc">Pengawetan daging dengan asap alami</div>
                            </div>
                            <div class="technique-item">
                                <div class="tech-name">Penyulingan Arak (Moke Tua)</div>
                                <div class="tech-desc">Pembuatan minuman tradisional dari lontar</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Proses Pengembangan -->
<section class="content-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 wow fadeInLeft">
                <h3 class="fw-bold mb-4">Proses Pengembangan Teknologi</h3>
                <p class="mb-4">
                    Pengembangan teknologi tradisional di Langagedha melalui proses yang 
                    panjang dengan observasi, eksperimen, dan penyempurnaan secara 
                    berkelanjutan dari generasi ke generasi.
                </p>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".2s">
                    <h5>Observasi Alam (Ita Bhara)</h5>
                    <p>Pengamatan terhadap fenomena alam, pola cuaca, dan perilaku 
                    hewan untuk memahami prinsip-prinsip dasar.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".4s">
                    <h5>Eksperimen Praktis (Coba Gau)</h5>
                    <p>Percobaan dan pengujian berbagai teknik untuk menemukan 
                    metode yang paling efektif dan efisien.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".6s">
                    <h5>Penyempurnaan (Ngaza Teki)</h5>
                    <p>Perbaikan dan adaptasi teknologi berdasarkan pengalaman 
                    dan perubahan kondisi lingkungan.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".8s">
                    <h5>Transmisi Pengetahuan (Wuli Ana)</h5>
                    <p>Pewarisan pengetahuan kepada generasi muda melalui 
                    praktik langsung dan pendampingan.</p>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight">
                <img src="{{ asset('assets/images/template/temp3.jpg') }}" 
                     alt="Pengembangan Teknologi" 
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