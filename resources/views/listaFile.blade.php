@extends('layouts.app')

@section('title', 'Lista de Ficheiros')

@section('content')
<div class="container my-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h5 class="fw-bold mb-0">Ficheiros</h5>

    <div class="btn-group" role="group" aria-label="Filtros">
      <a href="{{ route('files.lista') }}" class="btn btn-sm {{ request('tipo') ? 'btn-outline-secondary' : 'btn-secondary' }}">
        Todos
      </a>
      <a href="{{ route('files.lista', ['tipo' => 'processos']) }}" class="btn btn-sm {{ request('tipo') === 'processos' ? 'btn-secondary' : 'btn-outline-secondary' }}">
        Processos
      </a>
      <a href="{{ route('files.lista', ['tipo' => 'fotos']) }}" class="btn btn-sm {{ request('tipo') === 'fotos' ? 'btn-secondary' : 'btn-outline-secondary' }}">
        Fotos
      </a>
      <a href="{{ route('files.lista', ['tipo' => 'videos']) }}" class="btn btn-sm {{ request('tipo') === 'videos' ? 'btn-secondary' : 'btn-outline-secondary' }}">
        Vídeos
      </a>
    </div>
  </div>

  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if ($files->count() > 0)
    <div class="card shadow-sm">
      <div class="card-body table-responsive">
        <table class="table table-bordered align-middle">
          <thead class="table-light">
            <tr>
              <th style="width: 60px">#</th>
              <th style="width: 90px">Preview</th>
              <th>Nome</th>
              <th style="width: 120px">Tipo</th>
              <th style="width: 160px">Criado Por</th>
              <th style="width: 160px">Data</th>
              <th style="width: 180px">Ações</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($files as $f)
              @php
                // Se "caminho" estiver criptografado, descriptografa:
                try {
                  $url = \Illuminate\Support\Facades\Crypt::decryptString($f->caminho);
                } catch (\Throwable $e) {
                  // Se não estiver criptografado, usa como está
                  $url = $f->caminho;
                }

                // Deduza o "tipo" a partir do tipofile.nome (se vier junto) ou por heurística da extensão/MIME
                $tipoNome = $f->tipo_nome ?? ($f->mime ?? '');
                $isImage  = str_starts_with(strtolower($tipoNome), 'image') ||
                            preg_match('/\.(jpg|jpeg|png|webp)$/i', $url);
                $isVideo  = str_starts_with(strtolower($tipoNome), 'video') ||
                            preg_match('/\.(mp4|mov|webm|mkv)$/i', $url);
                $badge    = $isImage ? 'Fotos' : ($isVideo ? 'Vídeos' : 'Processos');
              @endphp

              <tr>
                <td>{{ $f->id }}</td>

                <td>
                  @if ($isImage)
                    <img src="{{ $url }}" alt="thumb" style="width: 72px; height: 48px; object-fit: cover; border-radius: 6px;">
                  @elseif ($isVideo)
                    <span class="badge text-bg-dark">Vídeo</span>
                  @else
                    <span class="badge text-bg-info">Documento</span>
                  @endif
                </td>

                <td>
                  <div class="fw-semibold">{{ $f->nome_original ?? $f->nome_armazenado }}</div>
                  <div class="text-muted small">{{ $f->nome_armazenado }}</div>
                </td>

                <td>
                  @if ($badge === 'Fotos')
                    <span class="badge text-bg-success">Foto</span>
                  @elseif ($badge === 'Vídeos')
                    <span class="badge text-bg-warning">Vídeo</span>
                  @else
                    <span class="badge text-bg-secondary">Processo</span>
                  @endif
                </td>

                <td>{{ $f->criado_por ?? '-' }}</td>

                <td> {{$f->criado_em}}</td>
                       
                <td class="d-flex gap-2 flex-wrap">
                  <a href="{{ $url }}" target="_blank" class="btn btn-sm btn-outline-primary">Ver</a>
                  <a href="{{ $url }}" download class="btn btn-sm btn-outline-success">Baixar</a>
  
                  {{-- Exemplo de apagar (ajuste a rota/con role) --}}
                  <form action="{{ route('files.destroy', $f->id) }}" method="POST" onsubmit="return confirm('Eliminar este ficheiro?')" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger">Apagar</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    <div class="mt-3">
      {{ $files->withQueryString()->links() }}
    </div>
  @else
    <div class="alert alert-warning">Ainda não existem ficheiros registados.</div>
  @endif
</div>
@endsection
