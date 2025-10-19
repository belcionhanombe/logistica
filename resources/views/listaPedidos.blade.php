@extends('layouts.app')

@section('title', 'Lista de Pedidos de Fundos')

@section('content')
<div class="container my-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold">Pedidos de Fundos</h5>
  </div>

  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if ($pedidos->count() > 0)
  <div class="card shadow-sm">
    <div class="card-body table-responsive">
      <table class="table table-bordered align-middle">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Sector Requisitante</th>
            <th>Fonte de Financiamento</th>
            <th>Cliente</th>
            <th>Valor (Mt)</th>
            <th>Data do Pedido</th>
            <th>Autorizado Por</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($pedidos as $p)
          <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->sector_requisitante }}</td>
            <td>{{ $p->fonte_financiamento }}</td>
            <td>{{ $p->cliente ?? '-' }}</td>
            <td>{{ number_format($p->valor_requisitado, 2, ',', '.') }}</td>
            <td>{{ \Carbon\Carbon::parse($p->data_pedido)->format('d/m/Y') }}</td>
            <td>{{ $p->autorizado_por ?? '-' }}</td>
            <td>
                <a href="{{ route('pedidos-fundos', $p->id) }}" class="btn btn-sm btn-outline-primary" target="_blank">
                Ver (PDF)
                </a>
              {{-- <a href="{{ route('pedidos-fundos', $p->id) }}" class="btn btn-sm btn-outline-secondary">Editar</a> --}}
              <form action="{{ route('pedidos-fundos.destroy', $p->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Eliminar este pedido?')">Apagar</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-3">
    {{ $pedidos->links() }}
  </div>

  @else
    <div class="alert alert-warning">Ainda não existem pedidos registados.</div>
  @endif
</div>
@endsection
