@extends('layouts.app')

@section('title', 'Admin – Utilizadores & Licenças')

@section('content')
<div class="container my-4">
  <h5 class="fw-bold mb-3">Administração</h5>

  {{-- SUBMENU (tabs) --}}
  <style>
    .admin-tabs-wrap{overflow-x:auto; -webkit-overflow-scrolling:touch; background:#f7f9fc; border:1px solid #e6e9ef; border-radius:12px; padding:8px; margin-bottom:16px;}
    .admin-tabs{display:flex; gap:8px; min-width:max-content;}
    .admin-tabs .nav-link{display:flex; align-items:center; gap:8px; border:1px solid #dbe1ea; background:#fff; padding:10px 14px; border-radius:10px; font-weight:600; color:#334155;}
    .admin-tabs .nav-link.active{background:#0d6efd; color:#fff; border-color:#0d6efd;}
    .ico{font-size:18px; line-height:1}
  </style>

  <div class="admin-tabs-wrap">
    <ul class="nav admin-tabs" id="adminTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="tab-users" data-bs-toggle="tab" data-bs-target="#pane-users" type="button" role="tab">
          <span class="ico">👥</span> Listar Utilizadores
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-create" data-bs-toggle="tab" data-bs-target="#pane-create" type="button" role="tab">
          <span class="ico">➕</span> Registar Utilizador
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-license" data-bs-toggle="tab" data-bs-target="#pane-license" type="button" role="tab">
          <span class="ico">🔑</span> Aumentar Licença
        </button>
      </li>
    </ul>
  </div>

  <div class="tab-content" id="adminTabContent">
    {{-- ===================== LISTAR UTILIZADORES ===================== --}}
    <div class="tab-pane fade show active" id="pane-users" role="tabpanel" aria-labelledby="tab-users">
      <div class="card shadow-sm">
        <div class="card-body table-responsive">
          <div class="d-flex justify-content-between mb-3">
            <div>
              <span class="badge bg-primary">Total: 5</span>
            </div>
            <div class="input-group" style="max-width:320px;">
              <span class="input-group-text">🔎</span>
              <input type="search" class="form-control" placeholder="Pesquisar utilizador">
            </div>
          </div>
          <table class="table table-bordered align-middle">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Perfil</th>
                <th>Estado</th>
                <th>Criado em</th>
                <th>Ações</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>1</td><td>Ana Mendes</td><td>ana@empresa.co.mz</td><td>Admin</td><td><span class="badge bg-success">Ativo</span></td><td>12/08/2025</td>
                <td>
                  <button class="btn btn-sm btn-outline-danger">Remover</button>
                </td>
              </tr>
              <tr>
                <td>2</td><td>Belcio Nanombe</td><td>belcio@empresa.co.mz</td><td>Gestor</td><td><span class="badge bg-success">Ativo</span></td><td>14/08/2025</td>
                <td>
                  <button class="btn btn-sm btn-outline-danger">Remover</button>
                </td>
              </tr>
              <tr>
                <td>3</td><td>Carla João</td><td>carla@empresa.co.mz</td><td>Operador</td><td><span class="badge bg-secondary">Pendente</span></td><td>19/08/2025</td>
                <td>
                  <button class="btn btn-sm btn-outline-danger">Remover</button>
                </td>
              </tr>
              <tr>
                <td>4</td><td>Daniel Mário</td><td>daniel@empresa.co.mz</td><td>Operador</td><td><span class="badge bg-success">Ativo</span></td><td>21/08/2025</td>
                <td>
                  <button class="btn btn-sm btn-outline-danger">Remover</button>
                </td>
              </tr>
              <tr>
                <td>5</td><td>Eva Chissano</td><td>eva@empresa.co.mz</td><td>Gestor</td><td><span class="badge bg-danger">Bloqueado</span></td><td>01/09/2025</td>
                <td>
                  <button class="btn btn-sm btn-outline-danger">Remover</button>
                </td>
              </tr>
            </tbody>
          </table>

          <nav aria-label="Paginação fictícia">
            <ul class="pagination pagination-sm mb-0">
              <li class="page-item disabled"><a class="page-link" href="#">Anterior</a></li>
              <li class="page-item active"><a class="page-link" href="#">1</a></li>
              <li class="page-item"><a class="page-link" href="#">2</a></li>
              <li class="page-item"><a class="page-link" href="#">3</a></li>
              <li class="page-item"><a class="page-link" href="#">Seguinte</a></li>
            </ul>
          </nav>
        </div>
      </div>
    </div>

    {{-- ===================== REGISTAR UTILIZADOR ===================== --}}
    <div class="tab-pane fade" id="pane-create" role="tabpanel" aria-labelledby="tab-create">
      <div class="card shadow-sm">
        <div class="card-header fw-semibold">Registar Utilizador</div>
        <div class="card-body">
          <form action="#" method="POST">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Nome Completo</label>
                <input type="text" class="form-control" placeholder="Ex.: João Matola">
              </div>
              <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" placeholder="nome@empresa.co.mz">
              </div>
              <div class="col-md-4">
                <label class="form-label">Palavra-passe</label>
                <input type="password" class="form-control" placeholder="••••••••">
              </div>
              <div class="col-md-4">
                <label class="form-label">Confirmar Palavra-passe</label>
                <input type="password" class="form-control" placeholder="••••••••">
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    {{-- ===================== AUMENTAR LICENÇA ===================== --}}
    <div class="tab-pane fade" id="pane-license" role="tabpanel" aria-labelledby="tab-license">
      <div class="card shadow-sm">
        <div class="card-header fw-semibold">Aumentar Licença</div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-4">
              <div class="border rounded p-3 h-100">
                <div class="fw-semibold mb-2">Plano Atual</div>
                <ul class="list-unstyled mb-0">
                  <li><strong>Válido até:</strong> 31/12/2025</li>
                </ul>
              </div>
            </div>
            <div class="col-md-8">
              <form action="#" method="POST">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label">Total de utilizadores</label>
                    <input type="number" class="form-control" min="5" value="10">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Extender validade até</label>
                    <input type="date" class="form-control" value="2026-12-31">
                  </div>
                </div>
                <div class="mt-3 d-flex gap-2">
                  <button class="btn btn-success" type="submit">Aplicar</button>
                </div>
              </form>
            </div>
          </div>

          <hr class="my-4">

          <div>
            <div class="fw-semibold mb-2">Histórico</div>
            <ul class="list-group">
              <li class="list-group-item d-flex justify-content-between">
                <span>12/09/2025 — Upgrade para 10 usuários / Plano Pro</span>
                <span class="badge bg-success">Concluído</span>
              </li>
              <li class="list-group-item d-flex justify-content-between">
                <span>03/07/2025 — Renovação anual</span>
                <span class="badge bg-success">Concluído</span>
              </li>
              <li class="list-group-item d-flex justify-content-between">
                <span>10/05/2025 — Pedido de avaliação Enterprise</span>
                <span class="badge bg-secondary">Pendente</span>
              </li>
            </ul>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

{{-- Guardar/restaurar aba via hash #pane --}}
<script>
  document.addEventListener('DOMContentLoaded', function(){
    const hash = window.location.hash;
    if(hash){
      const trigger = document.querySelector(`[data-bs-target="${hash}"]`);
      if(trigger){ new bootstrap.Tab(trigger).show(); }
    }
    document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(btn=>{
      btn.addEventListener('shown.bs.tab', e=>{
        history.replaceState(null, '', e.target.getAttribute('data-bs-target'));
      });
    });
  });
</script>
@endsection
