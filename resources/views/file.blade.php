@extends('layouts.app')

@section('title', 'Carregar Ficheiro')

@section('content')
<div class="container my-4">
  <div class="d-flex justify-content-between align-items-center mb-2">
    <h6 class="mb-0">Carregar Imagem</h6>

    {{-- Submenu --}}
    <div class="subnav d-flex gap-2">
      <a href="{{ route('files.lista') }}" class="btn btn-sm btn-outline-secondary">
        Listar Ficheiros
      </a>
    </div>
  </div>

  {{-- Mensagens --}}
  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if ($errors->any())
    <div class="alert alert-danger">
      <strong>Verifica os campos:</strong>
      <ul class="mb-0">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <style>
    .dropzone {
      border: 2px dashed #9aa4b2; border-radius: 12px;
      padding: 20px; text-align: center; background: #f8fafc;
    }
    .dropzone.dragover { background: #eef6ff; border-color: #0d6efd; }
    .hint { font-size: 12px; color: #64748b; }
    .preview-wrap { margin-top: 12px; display: none; }
    .preview-wrap.active { display: block; }
    img { max-width: 100%; border-radius: 10px; }
    .file-list { font-size: 14px; }

    /* opcional: estilo do submenu */
    .subnav .btn {
      border-radius: 999px;
      padding-inline: 14px;
    }
  </style>

  <form action="{{ route('file.store') }}" method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    <div class="card mb-3">
      <div class="card-body">
        <div class="row g-3">
          {{-- Título --}}
          <div class="col-md-8">
            <label class="form-label">Título <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control"
                   value="{{ old('title') }}" required>
          </div>

          {{-- Tipo (envia o ID) --}}
          <div class="col-md-4">
            <label class="form-label">Tipo de Documento <span class="text-danger">*</span></label>
            <select name="tipo_id" id="tipo_id" class="form-select" required>
              <option value="" disabled {{ old('tipo_id') ? '' : 'selected' }}>— Seleciona —</option>
              @foreach ($tipos as $tipo)
                <option value="{{ $tipo->id }}" {{ old('tipo_id') == $tipo->id ? 'selected' : '' }}>
                  {{ $tipo->nome }}
                </option>
              @endforeach
            </select>
          </div>

          {{-- Upload (1 imagem apenas) --}}
          <div class="col-12">
            <label class="form-label">File <span class="text-danger">*</span></label>
            <div id="dropzone" class="dropzone">
              <p class="mb-1">Arraste e largue aqui ou</p>
              <button type="button" class="btn btn-outline-primary btn-sm" id="btnPick">Escolher imagem</button>
              <div class="hint mt-2"></div>

              {{-- IMPORTANTE: sem "multiple" e nome singular "file" --}}
              <input class="d-none" type="file" id="file" name="file"
                     accept="image/jpeg,image/png,image/webp" required>
              <div class="file-list mt-2" id="fileList"></div>
            </div>

            {{-- Pré-visualização --}}
            <div class="preview-wrap" id="previewWrap">
              <div id="imgPreview" class="mb-2"></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="d-flex gap-2">
      <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">Cancelar</a>
      <button type="submit" class="btn btn-primary">Guardar</button>
    </div>
  </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
  const inputFile    = document.getElementById('file');
  const dropzone     = document.getElementById('dropzone');
  const btnPick      = document.getElementById('btnPick');
  const fileList     = document.getElementById('fileList');
  const previewWrap  = document.getElementById('previewWrap');
  const imgPreview   = document.getElementById('imgPreview');

  function clearPreview() {
    imgPreview.innerHTML = '';
    previewWrap.classList.remove('active');
    fileList.innerHTML = '';
  }

  function renderPreview(file){
    clearPreview();
    if(!file) return;

    fileList.textContent = `• ${file.name} (${Math.round(file.size/1024)} KB)`;

    if(file.type && file.type.startsWith('image/')){
      const url = URL.createObjectURL(file);
      imgPreview.innerHTML = `<img src="${url}" alt="preview" />`;
      previewWrap.classList.add('active');
    }
  }

  inputFile.addEventListener('change', function(){
    const first = this.files && this.files[0] ? this.files[0] : null;
    renderPreview(first);
  });

  btnPick.addEventListener('click', () => inputFile.click());

  dropzone.addEventListener('dragover', e => { e.preventDefault(); dropzone.classList.add('dragover'); });
  dropzone.addEventListener('dragleave', () => dropzone.classList.remove('dragover'));
  dropzone.addEventListener('drop', e => {
    e.preventDefault(); dropzone.classList.remove('dragover');
    const files = e.dataTransfer.files;
    if(!files || !files.length) return;

    inputFile.files = files;
    const event = new Event('change'); inputFile.dispatchEvent(event);
  });
});
</script>
@endsection
