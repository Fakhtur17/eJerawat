@extends('layouts.main')

@section('content')
<div class="jumbotron mb-5">
  <div class="container">
      <div class="row">
          <div class="col-6 position-relative">
              <div class="position-absolute" style="top:30%;">
                  <h1>eJerawat</h1>
              <h6>Temukan solusi untuk permasalahan jerawat <br> wajah yang anda alami</h6>
              <a href="/#form-tes" class="shadow btn mt-4" style="background-color: #6C5B7B; color: white;">Coba Sekarang</a>
              </div>
              
          </div>
          <div class="col-6">
              <img class="img-fluid" src="https://img.freepik.com/free-vector/acne-treatment-concept-illustration_114360-9105.jpg" alt="">
          </div>
      </div>
  </div>
</div>
<div class="container my-4">
    <div class="row">
        <div class="col-md-4 pt-5">
            <h3>Kenali beberapa jenis jerawat</h3>
            <p>Kondisi ini berhubungan dengan produksi minyak (sebum) yang terjadi secara berlebihan.</p>
        </div>
        <div class="col">
            <div class="row">
            @foreach ($penyakit as $item)
            <div class="col-3 my-2 text-center">
                <img style="width: 80px; height: 80px; object-fit:cover; border-radius: 15px;" src="/uploads/{{$item->foto}}" alt="">
                <div>{{$item->nama}}</div>
            </div>
                
            @endforeach
        </div>
        </div>
    </div>
</div>
<div id="form-tes" style="background-color: rgb(238, 236, 233);border-radius: 15px;" class="container w-100 d-flex justify-content-center mt-5 text-center">
    <form id="form_start" class="p-4 w-75 my-4">
        <h3>Tes Online</h3>
        <p>Hanya isi data diri, dan langsung mulai tes</p>
        <div class="mb-3">
          <label for="exampleInputEmail1" class="form-label">Nama</label>
          <input type="text" class="form-control" name="nama" id="exampleInputEmail1" aria-describedby="emailHelp">
        </div>
        <div class="mb-3">
          <label for="exampleInputPassword1" class="form-label">No. Telepon</label>
          <input type="text" class="form-control" name="no_telp" id="exampleInputPassword1">
        </div>
        <button onclick="start()" type="button" class="shadow-sm w-100 btn" style="background-color: #6C5B7B; color: white;"><i class="bi bi-pencil-square"></i> Mulai</button>
      </form>
</div>

<!-- Section Contact yang diperbaiki -->
<section id="contact" class="contact my-5 py-5">
  <div class="container">
    <!-- Header Section -->
    <div class="text-center mb-5">
        <h2 class="fw-bold">Kontak <span style="color: #000;">Kami</span></h2>
        <div class="mx-auto mt-3" style="width: 60px; height: 4px; background: linear-gradient(90deg, #007bff, #0056b3); border-radius: 2px;"></div>
        <p class="text-muted mt-4 fs-5">Jika Anda membutuhkan bantuan atau memiliki pertanyaan, jangan ragu untuk menghubungi kami</p>
    </div>

    <div class="row g-4">
      <!-- Map & Info Kontak -->
      <div class="col-lg-6">
        <!-- Map Card -->
        <div class="card border-0 shadow-lg h-100" style="border-radius: 20px;">
            <div class="card-body p-0">
                <div class="position-relative" style="border-radius: 20px 20px 0 0; overflow: hidden;">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15826.144731022574!2d109.23971719400178!3d-7.40574983166867!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e655efa9b11331f%3A0x13ecfa29476eb9bb!2sUniversitas%20Jenderal%20Soedirman!5e0!3m2!1sid!2sid!4v1716736793169!5m2!1sid!2sid" 
                        width="100%" height="280" style="border:0;" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>
                
                <!-- Contact Info -->
                <div class="p-4">
                    <h5 class="fw-bold text-dark mb-4 text-center">Hubungi Kami</h5>
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="d-flex align-items-center p-3 rounded-3" style="background-color: #f8f9fa;">
                                <div class="me-3">
                                    <i class="bi bi-geo-alt-fill text-primary fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-semibold">Alamat</h6>
                                    <p class="mb-0 text-muted">Jl. Prof. Dr. H.R. Boenyamin No.708, Purwokerto</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center p-3 rounded-3" style="background-color: #f8f9fa;">
                                <div class="me-3">
                                    <i class="bi bi-envelope-fill text-primary fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-semibold">Email</h6>
                                    <p class="mb-0 text-muted">info@ejerawat.com</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center p-3 rounded-3" style="background-color: #f8f9fa;">
                                <div class="me-3">
                                    <i class="bi bi-telephone-fill text-primary fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-semibold">Telepon</h6>
                                    <p class="mb-0 text-muted">+62 812-3456-7890</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center p-3 rounded-3" style="background-color: #e8f5e8;">
                                <div class="me-3">
                                    <i class="bi bi-whatsapp text-success fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-semibold">WhatsApp</h6>
                                    <a href="#" class="text-success text-decoration-none fw-semibold">Chat WhatsApp</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </div>

      <!-- Form Kontak -->
      <div class="col-lg-6">
        <div class="card border-0 shadow-lg h-100" style="border-radius: 20px;">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <h5 class="fw-bold " style="color: #6c5b7b;">Kirim Pesan</h5>
                    <p class="text-muted">Kami akan merespon pesan Anda dalam 24 jam</p>
                </div>
                
                <form action="/kirim-kontak" method="POST">
                  @csrf
                  <div class="mb-4">
                    <label for="nama_contact" class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" class="form-control form-control-lg shadow-sm" name="nama" id="nama_contact" placeholder="Masukkan nama lengkap" required style="border-radius: 10px;">
                  </div>
                  
                  <div class="mb-4">
                    <label for="email_contact" class="form-label fw-semibold">Email</label>
                    <input type="email" class="form-control form-control-lg shadow-sm" name="email" id="email_contact" placeholder="contoh@email.com" required style="border-radius: 10px;">
                  </div>
                  
                  <div class="mb-4">
                    <label for="no_hp_contact" class="form-label fw-semibold">No. HP</label>
                    <input type="text" class="form-control form-control-lg shadow-sm" name="no_hp" id="no_hp_contact" placeholder="08123456789" required style="border-radius: 10px;">
                  </div>
                  
                  <div class="mb-4">
                    <label for="pesan_contact" class="form-label fw-semibold">Pesan</label>
                    <textarea class="form-control form-control-lg shadow-sm" name="pesan" id="pesan_contact" rows="5" placeholder="Tulis pesan Anda di sini..." required style="border-radius: 10px; resize: none;"></textarea>
                  </div>
                  
                  <button type="submit" class="btn  btn-lg w-100 shadow" style="border-radius: 10px; padding: 12px; background-color: #6C5B7B; color: white;">
                      <i class="bi bi-send me-2"></i>Kirim Pesan
                  </button>
                </form>
            </div>
        </div>
      </div>
    </div>
    
    <!-- Optional: Additional Info Section -->
    <div class="text-center mt-5 pt-4" style="border-top: 1px solid #dee2e6;">
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="p-3">
                    <i class="bi bi-clock-fill text-primary fs-2 mb-3 d-block"></i>
                    <h6 class="fw-semibold">Jam Operasional</h6>
                    <p class="text-muted mb-0">Senin - Jumat: 08:00 - 17:00<br>Sabtu: 08:00 - 12:00</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3">
                    <i class="bi bi-lightning-charge-fill text-primary fs-2 mb-3 d-block"></i>
                    <h6 class="fw-semibold">Respon Cepat</h6>
                    <p class="text-muted mb-0">Kami berkomitmen merespon<br>setiap pertanyaan dalam 24 jam</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3">
                    <i class="bi bi-shield-check text-primary fs-2 mb-3 d-block"></i>
                    <h6 class="fw-semibold">Privasi Terjamin</h6>
                    <p class="text-muted mb-0">Data pribadi Anda aman<br>dan tidak akan dibagikan</p>
                </div>
            </div>
        </div>
    </div>
  </div>
</section>
@endsection

@push('script')
    <script>
        function start(){
            let data = document.querySelector('#form_start')
            if(!data.nama.value || !data.no_telp.value){
                alert('Wajib Diisi!')
                return
            }
            
            localStorage.setItem('nama',data.nama.value)
            localStorage.setItem('no_telp',data.no_telp.value)
            axios.post('/auth-user',{
                nama: data.nama.value,
                no_telp: data.no_telp.value
            }).then(e=>{
                localStorage.removeItem('index')
                localStorage.removeItem('jawaban')
                localStorage.removeItem('isDone')
                window.location = '/tes-online'
            })
            
        }
    </script>
@endpush

    
