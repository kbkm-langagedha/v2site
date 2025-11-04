@extends('frontend.layouts.app')

@section('title', 'Seni - Warisan Budaya Desa Langagedha')
@section('description', 'Mengenal kekayaan seni dan ekspresi kreatif masyarakat Ngada di Desa Langagedha. Seni tari, musik, ukir, dan tenun yang menjadi identitas budaya dan warisan artistik Nusa Tenggara Timur.')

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
    
    .art-showcase {
        background: linear-gradient(135deg, rgba(242, 227, 187, 0.1), rgba(212, 175, 55, 0.1));
        border-radius: 15px;
        padding: 2rem;
        margin: 2rem 0;
        text-align: center;
        border: 2px dashed #F2E3BB;
    }
    
    .art-quote {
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
    
    .art-element {
        background: #F8F9FA;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 0.5rem;
        border-left: 3px solid #F2E3BB;
    }
    
    .art-element .element-name {
        font-weight: bold;
        color: #D4AF37;
        font-size: 1rem;
    }
    
    .art-element .element-desc {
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
        
        .art-showcase {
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
        
        .art-quote {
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
                    Seni Desa Langagedha
                </h1>
                <p class="lead mb-4 wow fadeInUp" data-wow-delay=".4s">
                    Ekspresi kreatif dan keindahan dalam setiap karya seni masyarakat Ngada. 
                    Dari tarian sakral hingga tenun bermotif, dari ukiran kayu hingga musik tradisional, 
                    seni Langagedha merupakan manifestasi jiwa dan identitas budaya yang mendalam.
                </p>
                <div class="wow fadeInUp" data-wow-delay=".6s">
                    <a href="#content" class="btn-explore">
                        <i class="fa fa-palette me-2"></i>Jelajahi Seni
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
                <h2 class="fw-bold mb-4 wow fadeInUp">Filosofi Seni Ngada</h2>
                <p class="lead wow fadeInUp" data-wow-delay=".3s">
                    Seni di Desa Langagedha bukan sekadar keindahan visual atau auditori, melainkan 
                    media komunikasi spiritual, ekspresi nilai-nilai budaya, dan jembatan penghubung 
                    antara dunia manusia dengan alam semesta dan roh leluhur.
                </p>
            </div>
        </div>

        <div class="row align-items-center mb-5">
            <div class="col-lg-6 wow fadeInLeft">
                <h3 class="fw-bold mb-4">Ekspresi Jiwa Ngada</h3>
                <p class="mb-4">
                    Setiap karya seni di Langagedha mengandung makna simbolis yang berkaitan 
                    dengan kehidupan, kematian, kesuburan, dan hubungan dengan alam. 
                    Seni menjadi cara masyarakat mengekspresikan rasa syukur, doa, dan harapan.
                </p>
                <p class="mb-4">
                    Proses penciptaan seni selalu diiringi dengan ritual dan doa khusus. 
                    Setiap seniman dianggap sebagai medium yang menyalurkan inspirasi dari 
                    roh leluhur untuk menciptakan karya yang bermakna dan berenergi positif.
                </p>
                <div class="art-showcase wow fadeInUp" data-wow-delay=".4s">
                    <div class="art-quote">
                        "Seni Ngua, Bhara Nitu"<br>
                        <small class="text-muted">(Seni hidup, jiwa roh - filosofi seni sebagai ungkapan spiritual)</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight">
                <img src="{{ asset('assets/images/template/temp1.jpg') }}" 
                     alt="Seni Langagedha" 
                     class="img-fluid rounded shadow"
                     style="max-height: 400px; width: 100%; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Jenis-jenis Seni -->
<section class="content-section bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="fw-bold mb-4 wow fadeInUp">Jenis-jenis Seni Tradisional</h2>
                <p class="wow fadeInUp" data-wow-delay=".3s">
                    Seni tradisional di Desa Langagedha mencakup berbagai bentuk ekspresi 
                    yang mencerminkan kekayaan budaya dan kreativitas masyarakat Ngada.
                </p>
            </div>
        </div>

        <div class="row">
            <!-- Seni Tari -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-running"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Seni Tari (Deki Bhara)</h4>
                            <p class="mb-3">
                                Tarian yang menggabungkan gerakan spiritual dengan keindahan artistik. 
                                Setiap gerakan memiliki makna simbolis yang berkaitan dengan 
                                siklus kehidupan, ritual adat, dan hubungan dengan alam.
                            </p>
                            <h6>Jenis Tarian:</h6>
                            <div class="art-element">
                                <div class="element-name">Tari Caci (Deki Caci)</div>
                                <div class="element-desc">Tarian perang dengan cambuk dan perisai</div>
                            </div>
                            <div class="art-element">
                                <div class="element-name">Tari Reba (Deki Reba)</div>
                                <div class="element-desc">Tarian syukuran panen dan ritual</div>
                            </div>
                            <div class="art-element">
                                <div class="element-name">Tari Wo'a (Deki Wo'a)</div>
                                <div class="element-desc">Tarian lingkaran persatuan dan kebersamaan</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seni Musik -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".2s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-music"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Seni Musik (Gong Woe)</h4>
                            <p class="mb-3">
                                Musik tradisional yang menggunakan instrumen dari bahan alami 
                                dengan irama dan melodi yang mencerminkan suasana hati dan 
                                kepercayaan spiritual masyarakat Ngada.
                            </p>
                            <h6>Instrumen Tradisional:</h6>
                            <div class="art-element">
                                <div class="element-name">Gong Waning</div>
                                <div class="element-desc">Gong besar untuk upacara adat dan ritual</div>
                            </div>
                            <div class="art-element">
                                <div class="element-name">Dhadha</div>
                                <div class="element-desc">Gendang kayu dengan kulit kerbau</div>
                            </div>
                            <div class="art-element">
                                <div class="element-name">Mbei Helu</div>
                                <div class="element-desc">Seruling bambu dengan nada melankolis</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seni Ukir -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".4s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-cut"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Seni Ukir (Kaju Keta)</h4>
                            <p class="mb-3">
                                Seni pahat dan ukir pada kayu, batu, dan bambu yang menghasilkan 
                                ornamen dan patung dengan motif-motif simbolis. Setiap ukiran 
                                menceritakan nilai-nilai budaya dan spiritual.
                            </p>
                            <h6>Jenis Ukiran:</h6>
                            <div class="art-element">
                                <div class="element-name">Arca Ngadhu</div>
                                <div class="element-desc">Patung leluhur di rumah adat laki-laki</div>
                            </div>
                            <div class="art-element">
                                <div class="element-name">Ornamen Bhaga</div>
                                <div class="element-desc">Ukiran kesuburan di rumah adat perempuan</div>
                            </div>
                            <div class="art-element">
                                <div class="element-name">Motif Kuda</div>
                                <div class="element-desc">Simbol kehormatan dan kekuatan</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seni Tenun -->
            <div class="col-lg-6 mb-4">
                <div class="tradition-card wow fadeInUp" data-wow-delay=".6s">
                    <div class="d-flex align-items-start">
                        <div class="tradition-icon me-3">
                            <i class="fas fa-tshirt"></i>
                        </div>
                        <div class="tradition-content">
                            <h4 class="mb-3">Seni Tenun (Lawo Tena)</h4>
                            <p class="mb-3">
                                Seni menenun kain dengan motif ikat yang khas menggunakan pewarna 
                                alami. Setiap motif dan warna memiliki makna filosofis yang 
                                berkaitan dengan status sosial dan spiritual.
                            </p>
                            <h6>Motif Tenun:</h6>
                            <div class="art-element">
                                <div class="element-name">Motif Pari (Lawo Pari)</div>
                                <div class="element-desc">Simbol kesuburan dan kemakmuran</div>
                            </div>
                            <div class="art-element">
                                <div class="element-name">Motif Ular (Lawo Nipa)</div>
                                <div class="element-desc">Perlindungan dan kekuatan spiritual</div>
                            </div>
                            <div class="art-element">
                                <div class="element-name">Motif Bintang (Lawo Etu)</div>
                                <div class="element-desc">Petunjuk arah dan harapan masa depan</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Makna dan Fungsi Seni -->
<section class="content-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 wow fadeInLeft">
                <h3 class="fw-bold mb-4">Makna dan Fungsi Seni</h3>
                <p class="mb-4">
                    Seni di Desa Langagedha memiliki fungsi yang melampaui estetika. 
                    Setiap karya seni menjadi media komunikasi spiritual, pendidikan moral, 
                    dan pelestarian identitas budaya masyarakat Ngada.
                </p>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".2s">
                    <h5>Komunikasi Spiritual (Ena Nitu)</h5>
                    <p>Seni sebagai media berkomunikasi dengan dunia roh, penyampaian 
                    doa, dan ekspresi rasa syukur kepada leluhur.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".4s">
                    <h5>Pendidikan Budaya (Wuli Kalo)</h5>
                    <p>Melalui seni, nilai-nilai budaya dan sejarah disampaikan kepada 
                    generasi muda dengan cara yang menarik dan mudah diingat.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".6s">
                    <h5>Identitas Sosial (Tanda Woe)</h5>
                    <p>Karya seni menunjukkan status sosial, asal klan, dan posisi 
                    seseorang dalam struktur masyarakat adat.</p>
                </div>
                
                <div class="timeline-item wow fadeInUp" data-wow-delay=".8s">
                    <h5>Hiburan Sakral (Suka Kalo)</h5>
                    <p>Memberikan hiburan yang sekaligus memperkuat ikatan sosial 
                    dan spiritual dalam kehidupan bermasyarakat.</p>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight">
                <img src="{{ asset('assets/images/template/temp3.jpg') }}" 
                     alt="Makna Seni Ngada" 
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