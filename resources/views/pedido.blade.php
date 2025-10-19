@extends('layouts.app')

@section('title', 'Registar Pedido de Fundos')

@section('content')
<div class="container my-4">

  {{-- Submenu / ações rápidas --}}
  <div class="d-flex justify-content-between align-items-center mb-2">
    <h5 class="mb-0">Pedido de Fundos</h5>
    <div class="d-flex gap-2">
      <a href="{{ route('pedidos-fundos.index') }}" class="btn btn-sm btn-outline-secondary">
        Listar Pedidos
      </a>
    </div>
  </div>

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

  <form action="{{ route('pedidos-fundos.store') }}" method="POST" class="needs-validation" novalidate>
    @csrf

    {{-- Identificação --}}
    <div class="card mb-3">
      <div class="card-header fw-semibold">Identificação</div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Sector requisitante <span class="text-danger">*</span></label>
            <input type="text" name="sector_requisitante" class="form-control @error('sector_requisitante') is-invalid @enderror" value="{{ old('sector_requisitante') }}" required>
            @error('sector_requisitante')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-4">
            <label class="form-label">Fonte de financiamento <span class="text-danger">*</span></label>
            <input type="text" name="fonte_financiamento" class="form-control @error('fonte_financiamento') is-invalid @enderror" value="{{ old('fonte_financiamento') }}" required>
            @error('fonte_financiamento')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-2">
            <label class="form-label">Data <span class="text-danger">*</span></label>
            <input type="date" name="data_pedido" class="form-control @error('data_pedido') is-invalid @enderror" value="{{ old('data_pedido') }}">
            @error('data_pedido')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-6">
            <label class="form-label">Receitas Próprias</label>
            <input type="text" name="receitas_proprias" class="form-control" value="{{ old('receitas_proprias') }}">
          </div>
          <div class="col-md-6">
            <label class="form-label">Cliente / Beneficiário</label>
            <input type="text" name="cliente" class="form-control" value="{{ old('cliente') }}">
          </div>
        </div>
      </div>
    </div>

    {{-- Valores --}}
    <div class="card mb-3">
      <div class="card-header fw-semibold">Valores</div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Valor requisitado (Mt) <span class="text-danger">*</span></label>
            <input type="number" step="0.01" name="valor_requisitado" class="form-control @error('valor_requisitado') is-invalid @enderror" value="{{ old('valor_requisitado') }}" required>
            @error('valor_requisitado')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-8">
            <label class="form-label">Valor por extenso</label>
            <input type="text" name="valor_extenso" class="form-control" value="{{ old('valor_extenso') }}" placeholder="Ex.: Um mil meticais">
          </div>

          <div class="col-12">
            <label class="form-label">Finalidade (despesa/aquisição)</label>
            <textarea name="descricao" class="form-control" rows="3" placeholder="Descreve a finalidade do pedido...">{{ old('descricao') }}</textarea>
          </div>
        </div>
      </div>
    </div>

    {{-- Assinaturas & Datas --}}
    <div class="card mb-3">
      <div class="card-header fw-semibold">Assinaturas & Datas</div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">O Requisitante</label>
            <input type="text" name="requisitante" class="form-control" value="{{ old('requisitante') }}">
          </div>
          <div class="col-md-6">
            <label class="form-label">Autorizado por</label>
            <input type="text" name="autorizado_por" class="form-control" value="{{ old('autorizado_por') }}">
          </div>
          <div class="col-md-6">
            <label class="form-label">Requisitado em</label>
            <input type="date" name="data_requisitado" class="form-control" value="{{ old('data_requisitado') }}">
          </div>
          <div class="col-md-6">
            <label class="form-label">Recebido em</label>
            <input type="date" name="data_recebido" class="form-control" value="{{ old('data_recebido') }}">
          </div>
        </div>
      </div>
    </div>

    {{-- Ações --}}
    <div class="d-flex gap-2">
      <a href="{{ route('pedidos-fundos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
      <button type="submit" class="btn btn-primary">Guardar</button>
    </div>
  </form>
</div>

{{-- (Opcional) JS Bootstrap para validar campos required no front-end --}}
<script>
  (() => {
    'use strict';
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        }
        form.classList.add('was-validated');
      }, false);
    });
  })();
</script>
@endsection
