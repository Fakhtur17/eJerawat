@extends('layouts.main')

@section('content')
    <div class="container mt-4 mb-5">
        <div class="row g-4">
            <!-- No Acne Section -->
            <div class="col-lg-8 d-flex align-items-center flex-column d-none" id="no_jerawat">
                <div class="text-center" style="animation: fadeInUp 0.6s ease-out;">
                    <div class="mb-4">
                        <img style="width: 280px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);" 
                             src="https://img.freepik.com/premium-vector/young-happy-beautiful-female-smiling-wearing-towel-showing-healthy-facial-skin-beauty_603056-18.jpg" alt="">
                    </div>
                    <div class="card border-0 shadow-sm" style="border-radius: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                </svg>
                            </div>
                            <h4 class="mb-3">Yeayy! Kulit Wajahmu Sehat</h4>
                            <p class="mb-0">Sepertinya kamu tidak memiliki masalah pada kulit wajahmu. Tetap rajin skincare ya agar wajahmu tetap sehat dan glowing!</p>
                        </div>
                    </div>
                    <button onclick="tesulang()" class="btn btn-lg px-5 mt-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; color: white; border-radius: 50px; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4); transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 8px; vertical-align: middle;">
                            <polyline points="1 4 1 10 7 10"></polyline>
                            <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path>
                        </svg>
                        Tes Ulang
                    </button>
                </div>
            </div>

            <!-- Has Acne Section -->
            <div id="ada_jerawat" class="col-lg-8 d-none">
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px; overflow: hidden; animation: fadeInUp 0.6s ease-out;">
                    <div class="card-body p-4">
                        <h4 class="mb-4" style="color: #667eea; font-weight: 600;">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 10px; vertical-align: middle;">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="16" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12.01" y2="8"></line>
                            </svg>
                            Kenali Jenis Jerawatmu
                        </h4>
                        <div class="deskripsi">
                            <img id="foto_jerawat" class="img-fluid float-start me-4 mb-3" 
                                 style="width: 250px; height: 250px; object-fit: cover; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.1);" 
                                 src="" alt="">
                            <h5 class="mb-3" style="color: #333;">Kamu mempunyai jenis jerawat <span style="color: #667eea; font-weight: 700;" id="jerawat"></span></h5>
                            <p id="deskripsi" style="color: #666; line-height: 1.8; text-align: justify;"></p>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; animation: fadeInUp 0.8s ease-out;">
                    <div class="card-body p-4">
                        <h4 class="mb-3">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 10px; vertical-align: middle;">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                            Solusi untuk Jerawatmu
                        </h4>
                        <p id="solusi" style="line-height: 1.8; margin-bottom: 0;"></p>
                    </div>
                </div>

                <div >
                    <button onclick="tesulang()" class="btn btn-lg px-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; color: white; border-radius: 50px; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4); transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 8px; vertical-align: middle;">
                            <polyline points="1 4 1 10 7 10"></polyline>
                            <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path>
                        </svg>
                        Tes Ulang
                    </button>
                </div>
            </div>

            <!-- History Section -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm sticky-top" style="border-radius: 20px; top: 20px;">
                    <div class="card-body p-4">
                        <h6 class="mb-4" style="color: #667eea; font-weight: 600; font-size: 1.1rem;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 8px; vertical-align: middle;">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            Riwayat Tes
                        </h6>
                        <div id="riwayat_tes" style="max-height: 500px; overflow-y: auto;">
                            <!-- History items will be inserted here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Skincare Products Section -->
        <div class="mt-5">
            <h4 id="title_obat" class="mt-2 d-none mb-4" style="color: #667eea; font-weight: 600;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 10px; vertical-align: middle;">
                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                </svg>
                Produk Skincare untuk Membantumu
            </h4>
            <div id="container_obat" class="mt-3 d-none mb-5 row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                <!-- Product cards will be inserted here -->
            </div>
        </div>
    </div>

    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.15) !important;
        }

        #riwayat_tes::-webkit-scrollbar {
            width: 6px;
        }

        #riwayat_tes::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        #riwayat_tes::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 10px;
        }

        #riwayat_tes::-webkit-scrollbar-thumb:hover {
            background: #764ba2;
        }

        .history-card {
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
        }

        .history-card:hover {
            border-color: #667eea;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
        }

        .product-card {
            border-radius: 15px;
            overflow: hidden;
            border: none;
        }

        .product-card img {
            transition: transform 0.3s ease;
        }

        .product-card:hover img {
            transform: scale(1.05);
        }
    </style>
@endsection

@push('script')
    <script>
        localStorage.setItem('isDone',"done")
        axios.get('/get-report/'+localStorage.getItem('no_telp')).then(({data})=>{
            console.log(data)
            data.forEach(e=>{
                document.querySelector("#riwayat_tes").innerHTML += `<div class="card history-card mb-3" style="width: 100%;">
                    <div class="row g-0">
                      <div class="col-4">
                        <img src="${e.foto ? '/uploads/'+e.foto : 'https://img.freepik.com/premium-vector/young-happy-beautiful-female-smiling-wearing-towel-showing-healthy-facial-skin-beauty_603056-18.jpg'}" 
                             class="img-fluid h-100" 
                             style="object-fit: cover;" alt="...">
                      </div>
                      <div class="col-8">
                        <div class="card-body">
                          <p class="card-title mb-1" style="font-weight: 600; color: #333;">${e.nama ?? "Tidak ada gejala"}</p>
                          <p class="card-text mb-0"><small class="text-muted">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 4px; vertical-align: middle;">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            ${e.tanggal}
                          </small></p>
                        </div>
                      </div>
                    </div>
                  </div>`
            })
            if(data[0].id === null){
                document.querySelector('#no_jerawat').classList.remove('d-none')
            }else{
                document.querySelector('#jerawat').innerHTML = data[0].nama
                document.querySelector('#deskripsi').innerHTML = data[0].penjelasan
                document.querySelector('#solusi').innerHTML = data[0].tindakan
                document.querySelector('#foto_jerawat').setAttribute('src','/uploads/'+data[0].foto)
                document.querySelector('#ada_jerawat').classList.remove('d-none')
                axios.get('/get-obat-penyakit-relation/'+data[0].penyakit_id).then(({data})=>{
                    data.forEach(obat=>{
                        document.querySelector("#container_obat").classList.remove('d-none')
                        document.querySelector("#title_obat").classList.remove('d-none')
                        document.querySelector("#container_obat").innerHTML += `<div class="col">
                          <div class="card product-card h-100 shadow-sm">
                            <div style="height: 200px; overflow: hidden;">
                              <img style="height: 100%; width: 100%; object-fit: cover;" src="/uploads/${obat.foto}" class="card-img-top" alt="${obat.nama}">
                            </div>
                            <div class="card-body">
                              <h6 class="card-title mb-2" style="color: #333; font-weight: 600;">${obat.nama}</h6>
                              <small class="card-text" style="color: #666; line-height: 1.6;">${obat.deskripsi}</small>
                            </div>
                          </div>
                        </div>`
                    })
                })
            }
        })

        function tesulang(){
            localStorage.removeItem('jawaban')
            localStorage.removeItem('index')
            localStorage.removeItem('isDone')
            window.location = '/tes-online'
        }
    </script>
@endpush