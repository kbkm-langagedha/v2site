@extends('frontend.layouts.app')

@section('title', 'Peta 3D Interaktif - Desa Langagedha')
@section('description', 'Jelajahi peta 3D interaktif Desa Langagedha untuk melihat detail geografis dan budaya secara mendalam')

@push('styles')
    <style>
        #map-canvas {
            width: 100%;
            height: 600px;
            border-radius: 8px;
            overflow: hidden;
            background: #eee9da;
        }

        @media (max-width: 768px) {
            #map-canvas {
                height: 400px;
            }
        }

        .map-controls {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
        }

        .control-button {
            background: #2D2D2D;
            color: #F2E3BB;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            margin: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .control-button:hover {
            background: #F2E3BB;
            color: #2D2D2D;
        }

        .info-panel {
            background: rgba(45, 45, 45, 0.9);
            color: #F2E3BB;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .legend-color {
            width: 20px;
            height: 20px;
            border-radius: 3px;
            margin-right: 10px;
        }
    </style>
@endpush

@section('content')

<section id="subheader" class="relative jarallax text-light">
    <img src="{{ asset('assets/images/background/bg9.JPG') }}" class="jarallax-img" alt="">
    <div class="container relative z-index-1000">
        <div class="row">
            <div class="col-lg-6">
                <ul class="crumb">
                    <li><a href="{{ route('welcome') }}">Home</a></li>
                    <li class="active">Peta 3D</li>
                </ul>
                <h1 class="text-uppercase">Peta 3D Interaktif</h1>
                <p class="col-lg-10 lead">Jelajahi tata ruang kampung adat Langagedha melalui peta interaktif 3D yang menampilkan lokasi rumah adat, megalit, dan situs budaya penting di desa.</p>
            </div>
        </div>
    </div>
    <div class="de-gradient-edge-top dark"></div>
    <div class="de-overlay"></div>
</section>

<section>
    <div class="container">
        <div class="row g-4">
            <!-- Peta 3D -->
            <div class="col-lg-8">
                <h3 class="wow fadeInUp mb-4">Eksplorasi 3D Desa Langagedha</h3>
                
                <div class="wow fadeInUp" data-wow-delay=".2s">
                    <canvas id="map-canvas"></canvas>
                </div>

                <!-- Kontrol Peta -->
                <div class="map-controls wow fadeInUp" data-wow-delay=".4s">
                    <h5 class="mb-3">Kontrol Navigasi</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <button class="control-button w-100" onclick="resetView()">
                                <i class="fa fa-home me-2"></i>Reset View
                            </button>
                        </div>
                        <div class="col-md-6">
                            <button class="control-button w-100" onclick="toggleWireframe()">
                                <i class="fa fa-cube me-2"></i>Toggle Wireframe
                            </button>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <h6>Petunjuk Navigasi:</h6>
                        <ul class="list-unstyled small">
                            <li><i class="fa fa-mouse-pointer me-2 id-color-2"></i>Klik dan drag untuk memutar view</li>
                            <li><i class="fa fa-arrows-alt me-2 id-color-2"></i>Scroll mouse untuk zoom in/out</li>
                            <li><i class="fa fa-hand-paper me-2 id-color-2"></i>Klik kanan dan drag untuk memindahkan posisi</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Panel Informasi -->
            <div class="col-lg-4">
                <div class="info-panel wow fadeInUp" data-wow-delay=".6s">
                    <h4 class="mb-4">Informasi Peta</h4>
                    
                    <div class="mb-4">
                        <h6>Tentang Peta 3D</h6>
                        <p class="small">Peta 3D ini menampilkan topografi dan tata ruang Desa Langagedha dengan detail geografis yang akurat. Anda dapat menjelajahi berbagai lokasi penting dalam kampung adat ini.</p>
                    </div>

                    <div class="mb-4">
                        <h6>Legenda</h6>
                        <div class="legend-item">
                            <div class="legend-color" style="background: #8B4513;"></div>
                            <span class="small">Rumah Adat</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color" style="background: #696969;"></div>
                            <span class="small">Megalit & Batu Adat</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color" style="background: #228B22;"></div>
                            <span class="small">Area Hijau</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color" style="background: #D2691E;"></div>
                            <span class="small">Jalan & Path</span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6>Fitur Peta</h6>
                        <ul class="list-unstyled small">
                            <li><i class="fa fa-check me-2 id-color-2"></i>Navigasi 360 derajat</li>
                            <li><i class="fa fa-check me-2 id-color-2"></i>Zoom hingga detail bangunan</li>
                            <li><i class="fa fa-check me-2 id-color-2"></i>Model 3D akurat</li>
                            <li><i class="fa fa-check me-2 id-color-2"></i>Kompatibel mobile & desktop</li>
                        </ul>
                    </div>

                    <div class="border-top pt-3">
                        <h6>Lokasi Penting</h6>
                        <div class="mb-2">
                            <strong>Ngadhu & Bhaga</strong>
                            <p class="small mb-1">Megalit suci pusat kampung adat</p>
                        </div>
                        <div class="mb-2">
                            <strong>Sa'o Pu'u</strong>
                            <p class="small mb-1">Rumah adat tertua di kampung</p>
                        </div>
                        <div class="mb-2">
                            <strong>Kompang</strong>
                            <p class="small mb-1">Arena upacara dan pertemuan adat</p>
                        </div>
                    </div>
                </div>

                <!-- Statistik -->
                <div class="rounded-1 bg-light p-4 mt-4 wow fadeInUp" data-wow-delay=".8s">
                    <h5 class="text-dark mb-3">Data Geografis</h5>
                    <div class="row g-3">
                        <div class="col-6 text-center">
                            <div class="text-dark">
                                <h4 class="id-color-2 mb-1">1,245m</h4>
                                <small>Ketinggian</small>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="text-dark">
                                <h4 class="id-color-2 mb-1">~500ha</h4>
                                <small>Luas Wilayah</small>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="text-dark">
                                <h4 class="id-color-2 mb-1">6</h4>
                                <small>Klan</small>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="text-dark">
                                <h4 class="id-color-2 mb-1">45</h4>
                                <small>Rumah Adat</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tips Navigasi -->
<section class="bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h3 class="wow fadeInUp">Tips Eksplorasi Peta 3D</h3>
                <p class="wow fadeInUp" data-wow-delay=".2s">Manfaatkan fitur-fitur peta 3D untuk pengalaman eksplorasi yang optimal</p>
                
                <div class="row g-4 mt-4">
                    <div class="col-md-4 wow fadeInUp" data-wow-delay=".3s">
                        <div class="p-4">
                            <i class="fa fa-search-plus fa-2x mb-3 id-color-2"></i>
                            <h5>Zoom Detail</h5>
                            <p class="small">Gunakan scroll mouse untuk melihat detail arsitektur rumah adat dan ornamen megalit</p>
                        </div>
                    </div>
                    
                    <div class="col-md-4 wow fadeInUp" data-wow-delay=".5s">
                        <div class="p-4">
                            <i class="fa fa-compass fa-2x mb-3 id-color-2"></i>
                            <h5>Navigasi 360°</h5>
                            <p class="small">Putar peta dari berbagai sudut untuk memahami tata ruang kampung adat secara keseluruhan</p>
                        </div>
                    </div>
                    
                    <div class="col-md-4 wow fadeInUp" data-wow-delay=".7s">
                        <div class="p-4">
                            <i class="fa fa-mobile-alt fa-2x mb-3 id-color-2"></i>
                            <h5>Mobile Friendly</h5>
                            <p class="small">Akses peta 3D melalui perangkat mobile dengan kontrol touch yang responsif</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
    <!-- Three.js and GLTFLoader -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/GLTFLoader.js"></script>
    
    <!-- 3D Map Script -->
    <script>
        // Global variables
        let scene, camera, renderer, controls, model;
        let wireframeMode = false;
        let originalMaterials = {};

        // Initialize Three.js scene
        function initializeMap() {
            const canvas = document.getElementById('map-canvas');
            scene = new THREE.Scene();
            camera = new THREE.PerspectiveCamera(75, canvas.clientWidth / canvas.clientHeight, 0.1, 1000);
            renderer = new THREE.WebGLRenderer({
                canvas: canvas,
                antialias: true,
                alpha: true
            });
            renderer.setSize(canvas.clientWidth, canvas.clientHeight);
            renderer.setPixelRatio(window.devicePixelRatio);
            renderer.setClearColor(0xeee9da, 1);

            // Enhanced lighting setup
            const ambientLight = new THREE.AmbientLight(0xffffff, 1.0);
            scene.add(ambientLight);

            const directionalLight1 = new THREE.DirectionalLight(0xffffff, 0.9);
            directionalLight1.position.set(10, 30, 10);
            scene.add(directionalLight1);

            const directionalLight2 = new THREE.DirectionalLight(0xffffff, 0.7);
            directionalLight2.position.set(-10, 30, -10);
            scene.add(directionalLight2);

            const hemiLight = new THREE.HemisphereLight(0xffffff, 0xaaaaaa, 0.9);
            hemiLight.position.set(0, 30, 0);
            scene.add(hemiLight);

            // Load GLB model
            loadModel();

            // Setup controls
            setupControls();

            // Start animation
            animate();
        }

        function loadModel() {
            const loader = new THREE.GLTFLoader();
            loader.load(
                '{{ asset('assets/map/3D-Map.glb') }}',
                (gltf) => {
                    console.log('GLB loaded successfully:', gltf);
                    model = gltf.scene;

                    // Store original materials and process model
                    model.traverse((child) => {
                        if (child.isMesh && child.material) {
                            // Store original material
                            originalMaterials[child.uuid] = child.material.clone();
                            
                            // Apply material fixes
                            if (!child.material.isMaterial || child.material.opacity === 0) {
                                child.material = new THREE.MeshStandardMaterial({
                                    color: 0xcccccc,
                                    metalness: 0.5,
                                    roughness: 0.5
                                });
                            } else if (child.material.map) {
                                child.material.map.needsUpdate = true;
                            }

                            // Brighten ground materials
                            if (child.name.toLowerCase().includes('ground') || 
                                child.name.toLowerCase().includes('terrain')) {
                                if (child.material.color) {
                                    child.material.color.multiplyScalar(1.2);
                                }
                            }
                        }
                    });

                    scene.add(model);

                    // Center and scale the model
                    const box = new THREE.Box3().setFromObject(model);
                    const center = box.getCenter(new THREE.Vector3());
                    const size = box.getSize(new THREE.Vector3());
                    const maxDim = Math.max(size.x, size.y, size.z);
                    const scale = 10 / maxDim;
                    model.scale.set(scale, scale, scale);
                    model.position.sub(center.multiplyScalar(scale));

                    // Set initial camera position
                    camera.position.set(0, maxDim * scale * 0.5, maxDim * scale * 0.8);
                    controls.target.set(0, 0, 0);
                    controls.update();
                },
                (xhr) => {
                    console.log((xhr.loaded / xhr.total * 100) + '% loaded');
                },
                (error) => {
                    console.error('Error loading GLB:', error);
                }
            );
        }

        function setupControls() {
            controls = new THREE.OrbitControls(camera, renderer.domElement);
            controls.enableDamping = true;
            controls.dampingFactor = 0.05;
            controls.screenSpacePanning = false;
            controls.minDistance = 0.5;
            controls.maxDistance = 50;
            controls.target.set(0, 0, 0);
        }

        // Control functions
        function resetView() {
            if (model) {
                const box = new THREE.Box3().setFromObject(model);
                const size = box.getSize(new THREE.Vector3());
                const maxDim = Math.max(size.x, size.y, size.z);
                const scale = 10 / maxDim;
                
                camera.position.set(0, maxDim * scale * 0.5, maxDim * scale * 0.8);
                controls.target.set(0, 0, 0);
                controls.update();
            }
        }

        function toggleWireframe() {
            if (!model) return;

            wireframeMode = !wireframeMode;
            
            model.traverse((child) => {
                if (child.isMesh && child.material) {
                    if (wireframeMode) {
                        child.material.wireframe = true;
                    } else {
                        child.material.wireframe = false;
                    }
                }
            });
        }

        // Handle window resize
        function handleResize() {
            const canvas = document.getElementById('map-canvas');
            camera.aspect = canvas.clientWidth / canvas.clientHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(canvas.clientWidth, canvas.clientHeight);
        }

        // Animation loop
        function animate() {
            requestAnimationFrame(animate);
            if (controls) controls.update();
            if (renderer && scene && camera) {
                renderer.render(scene, camera);
            }
        }

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', function() {
            initializeMap();
            window.addEventListener('resize', handleResize);
        });
    </script>
@endpush