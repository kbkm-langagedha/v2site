@extends('frontend.layouts.app')

@section('title', 'Pengetahuan Tradisional - Warisan Budaya Desa Langagedha')
@section('description', 'Jelajahi kekayaan pengetahuan tradisional masyarakat Ngada di Desa Langagedha. Sistem pengetahuan lokal tentang pertanian, pengobatan, astronomi, dan kehidupan sehari-hari yang diwariskan turun-temurun.')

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
        hyphens: auto;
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
    
    .btn-explore::before,
    .btn-explore::after {
        display: none !important;
    }
    
    .btn-explore .ripple-wave {
        display: none !important;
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
                    Pengetahuan Tradisional Desa Langagedha
                </h1>
                <p class="lead mb-4 wow fadeInUp" data-wow-delay=".4s">
                    Sistem pengetahuan lokal yang telah teruji waktu dalam mengelola kehidupan sehari-hari. 
                    Dari pertanian hingga pengobatan, dari astronomi hingga ekologi, 
                    pengetahuan leluhur menjadi panduan hidup masyarakat Ngada.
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
                <h2 class="fw-bold mb-4 wow fadeInUp">Apa Itu Pengetahuan Tradisional?</h2>
                <p class="lead wow fadeInUp" data-wow-delay=".3s">
                    Pengetahuan tradisional adalah sistem pengetahuan, keterampilan, dan praktik yang dikembangkan 
                    dan diwariskan oleh masyarakat lokal melalui generasi. Di Desa Langagedha, pengetahuan ini 
                    mencakup berbagai aspek kehidupan yang membantu masyarakat hidup harmonis dengan alam.
                </p>
            </div>
        </div>

        <div class="row align-items-center mb-5">
            <div class="col-lg-6 wow fadeInLeft">
                <h3 class="fw-bold mb-4">Warisan Kebijaksanaan Leluhur</h3>
                <p class="mb-4">
                    Selama berabad-abad, masyarakat Ngada di Langagedha telah mengembangkan sistem pengetahuan 
                    yang praktis dan efektif. Pengetahuan ini lahir dari pengamatan langsung terhadap alam, 
                    percobaan berulang, dan pengalaman hidup yang mendalam.
                </p>
                <p class="mb-4">
                    Pengetahuan tradisional tidak hanya bersifat teknis, tetapi juga spiritual. Setiap praktik 
                    didasari oleh pemahaman bahwa manusia, alam, dan roh leluhur saling terhubung. 
                    Keseimbangan antara ketiganya menjadi kunci kehidupan yang harmonis dan berkelanjutan.
                </p>
            </div>
            <div class="col-lg-6 wow fadeInRight">
                <img src="{{ asset('assets/images/template/temp1.jpg') }}" 
                     alt="Pengetahuan Tradisional Langagedha" 
                     class="img-fluid rounded shadow"
                     style="max-height: 400px; width: 100%; object-fit: cover;">
            </div>
        </div>
    </div>
</section>


<!-- Bidang Pengetahuan Tradisional -->
<section class="content-section bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="fw-bold mb-4 wow fadeInUp">Bidang Pengetahuan Tradisional</h2>
                <p class="wow fadeInUp" data-wow-delay=".3s">
                    Pengetahuan tradisional masyarakat Langagedha mencakup berbagai aspek kehidupan 
                    yang sangat penting untuk kelangsungan hidup dan kesejahteraan komunitas.
                </p>
            </div>
        </div>

        <div class="row">
            <!-- Pertanian & Pangan -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Pertanian & Pangan (Nua Kalo)</h4>
                            <p class="mb-3">
                                Sistem pertanian tradisional yang berkelanjutan, termasuk teknik bercocok tanam, 
                                rotasi tanaman, dan kalender pertanian berdasarkan pengamatan alam. 
                                Pengetahuan ini memastikan ketahanan pangan sepanjang tahun.
                            </p>
                            <h6>Contoh Praktik:</h6>
                            <ul class="list-unstyled small">
                                <li>• Sistem tumpang sari jagung, padi, dan kacang-kacangan</li>
                                <li>• Kalender tanam berdasarkan posisi bintang</li>
                                <li>• Teknik pengolahan dan penyimpanan pangan</li>
                                <li>• Pemilihan benih lokal yang tahan iklim</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pengobatan Tradisional -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".2s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Pengobatan Tradisional (Deki Wula)</h4>
                            <p class="mb-3">
                                Sistem pengobatan menggunakan tanaman herbal, pijat tradisional, dan terapi spiritual. 
                                Pengetahuan ini mencakup diagnosa penyakit, ramuan obat, dan cara penyembuhan 
                                yang holistik untuk tubuh dan jiwa.
                            </p>
                            <h6>Jenis Pengobatan:</h6>
                            <ul class="list-unstyled small">
                                <li>• <strong>Ura Ae:</strong> Ramuan dari akar dan daun hutan</li>
                                <li>• <strong>Piga Wula:</strong> Terapi pijat tradisional</li>
                                <li>• <strong>Koba Nitu:</strong> Pengobatan spiritual</li>
                                <li>• <strong>Wawi Meze:</strong> Terapi dengan minyak tradisional</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Astronomi & Kalender -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".4s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Astronomi & Kalender (Wula Ngene)</h4>
                            <p class="mb-3">
                                Sistem penanggalan dan navigasi berdasarkan pengamatan benda langit. 
                                Pengetahuan ini digunakan untuk menentukan waktu tanam, upacara adat, 
                                dan aktivitas penting lainnya dalam kehidupan masyarakat.
                            </p>
                            <h6>Sistem Penanggalan:</h6>
                            <ul class="list-unstyled small">
                                <li>• <strong>Wula Telu:</strong> Bulan ketiga (musim tanam)</li>
                                <li>• <strong>Wula Nggua:</strong> Bulan kelima (musim hujan)</li>
                                <li>• <strong>Wula Wolu:</strong> Bulan kedelapan (musim kemarau)</li>
                                <li>• <strong>Wula Sio:</strong> Bulan kesembilan (musim panen)</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pengelolaan Sumber Daya Alam -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".6s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-tree"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Pengelolaan Alam (Tana Enga)</h4>
                            <p class="mb-3">
                                Sistem pengelolaan hutan, air, dan tanah yang berkelanjutan. 
                                Termasuk aturan adat dalam pemanfaatan sumber daya alam, 
                                konservasi, dan menjaga keseimbangan ekosistem.
                            </p>
                            <h6>Praktik Konservasi:</h6>
                            <ul class="list-unstyled small">
                                <li>• <strong>Tana Pu'u:</strong> Hutan keramat yang tidak boleh ditebang</li>
                                <li>• <strong>Wae Rebo:</strong> Sistem irigasi tradisional</li>
                                <li>• <strong>Nata Tana:</strong> Aturan pembagian lahan</li>
                                <li>• <strong>Sura Tana:</strong> Ritual penjagaan tanah</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Proses Pembelajaran -->
<section class="content-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 wow fadeInLeft">
                <h3 class="fw-bold mb-4">Proses Pembelajaran Pengetahuan</h3>
                <p class="mb-4">
                    Pengetahuan tradisional di Desa Langagedha diajarkan melalui sistem pembelajaran yang 
                    bertahap dan berkesinambungan. Setiap tahap disesuaikan dengan usia dan kapasitas 
                    individu untuk memastikan pemahaman yang mendalam.
                </p>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".2s">
                    <h5>Pengamatan (Ngindu)</h5>
                    <p>Anak-anak mulai mengamati aktivitas orang dewasa dalam kehidupan sehari-hari. 
                    Mereka belajar mengenali tanda-tanda alam dan pola-pola kehidupan.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".4s">
                    <h5>Peniruan (Tiru)</h5>
                    <p>Remaja mulai meniru dan mencoba praktik sederhana di bawah bimbingan orang tua. 
                    Tahap ini fokus pada pembentukan keterampilan dasar.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".6s">
                    <h5>Praktik Terbimbing (Ngaza Rona)</h5>
                    <p>Dewasa muda mulai praktik mandiri dengan pengawasan tetua. 
                    Mereka belajar membuat keputusan berdasarkan pengetahuan yang dimiliki.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".8s">
                    <h5>Penguasaan (Nau Ena)</h5>
                    <p>Setelah bertahun-tahun berlatih, mereka menjadi ahli dan mulai mengajarkan 
                    pengetahuan kepada generasi berikutnya.</p>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight">
                <img src="{{ asset('assets/images/template/temp3.jpg') }}" 
                     alt="Pembelajaran Pengetahuan Tradisional" 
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