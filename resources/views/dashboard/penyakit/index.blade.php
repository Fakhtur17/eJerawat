@extends('layouts.dashboard')

@section('content')
<h1 class="display-6 mb-3">Penyakit</h1>

<div class="d-flex justify-content-between align-items-center mb-3">
  <button data-bs-toggle="modal" data-bs-target="#exampleModal" class="btn" style="background-color: #6C5B7B; color: #ffffff">
    <i class="bi bi-calendar2-plus"></i> Tambah jenis penyakit
  </button>
  <a href="/export-penyakit" class="btn" style="background-color: #6C5B7B; color: white;">
    <i class="bi bi-file-earmark-pdf"></i> Export PDF
  </a>
</div>

<div class="card shadow-sm">
  <div class="card-body p-3">
    <table class="table table-hover align-middle mb-0">
        <thead class="text-white" style="background-color: #6C5B7B; ">
          <tr>
            <th scope="col">No.</th>
            <th scope="col">Nama Penyakit</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($data as $item)
              <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$item->nama}}</td>
                <td>
                  <div data-bs-toggle="modal" data-bs-target="#exampleModal" data-bs-content="{{$item}}" class="badge bg-primary me-1">
                    <i class="bi bi-pencil-square"></i>
                  </div>
                  <div data-id="{{$item->id}}" class="delete-data badge bg-danger">
                    <i class="bi bi-trash3"></i>
                  </div>
                </td>
              </tr>
          @endforeach
        </tbody>
    </table>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header text-white" style="background-color: #6C5B7B;">
        <h5 class="modal-title" id="exampleModalLabel">Tambah Jenis Jerawat</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <form method="POST" id="form_upload" enctype="multipart/form-data">
              @csrf
              <input type="hidden" name="id">
              <div class="row g-3">
                  <div class="col-md-6">
                      <label class="form-label">Nama Penyakit</label>
                      <input type="text" class="form-control" name="nama">
                      <small id="error_nama" class="text-danger"></small>
                  </div>
                  <div class="col-md-6">
                      <label class="form-label">Foto</label>
                      <input type="file" class="form-control" name="foto">
                      <small id="error_foto" class="text-danger"></small>
                  </div>
              </div>
              <div class="mb-3 mt-3">
                  <label class="form-label">Penjelasan</label>
                  <textarea class="form-control" name="penjelasan" rows="3"></textarea>
                  <small id="error_penjelasan" class="text-danger"></small>
              </div>
              <div class="mb-3">
                <label class="form-label">Tindakan</label>
                <textarea class="form-control" name="tindakan" rows="2"></textarea>
                <small id="error_tindakan" class="text-danger"></small>
              </div>
              
              <button type="submit" class="btn" style="background-color: #6C5B7B; color: white;"><i class="bi bi-save"></i> Submit</button>
          </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('script')
<script>
  const modal = document.getElementById('exampleModal')
  modal.addEventListener('show.bs.modal', event => {
    const form = modal.querySelector('.modal-body form')
    const modalTitle = modal.querySelector('.modal-title')
    const button = event.relatedTarget
    let data = button.getAttribute('data-bs-content')
    
    modalTitle.textContent = `Tambah Penyakit`
    form.id.value = null
    form.reset();

    if(data){ // tombol edit
      data = JSON.parse(data)
      modalTitle.textContent = `Edit Penyakit`
      form.nama.value = data.nama
      form.id.value = data.id
      form.penjelasan.value = data.penjelasan
      form.tindakan.value = data.tindakan
    }
  })

  document.querySelector("#form_upload").addEventListener('submit',function(e){
    e.preventDefault()
    let formData = new FormData(this)
    if(formData.get('id')) formData.append('_method','PUT')

    axios.post('/penyakit', formData)
    .then(res => { if(res.status==200) location.reload() })
    .catch(err => {
      if(err.response.status === 422){
        const errors = err.response.data.errors;
        for(const key in errors){
          document.getElementById(`error_${key}`).innerHTML = errors[key][0]
        }
      }
    })
  })

  document.querySelectorAll(".delete-data").forEach(btn=>{
    btn.addEventListener('click',function(){
      const id = this.getAttribute('data-id')
      swal({
        title: "Ingin menghapus data ini?",
        text: "Klik OK untuk konfirmasi",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      }).then(willDelete=>{
        if(willDelete){
          axios.post(`/penyakit/${id}`, {_method:'DELETE'})
          .then(res=>{ if(res.status==200) location.reload() })
        }
      })
    })
  })
</script>
@endpush
