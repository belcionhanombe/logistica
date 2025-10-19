@extends('layouts.app')

@section('title', 'Registar Importação')

@section('content')
<div class="container my-4">
  <h6 class="mb-3">Registando Importação</h6>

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
    /* NAV TABS – horizontais, ocupam toda a largura com scroll suave se precisar */
    .wizard-tabs-wrapper{
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
      background:#f7f9fc;
      border:1px solid #e6e9ef;
      border-radius:12px;
      padding:8px;
      margin-bottom:16px;
    }
    .wizard-tabs{
      display:flex; gap:8px; min-width:max-content;
    }
    .wizard-tabs .nav-link{
      display:flex; align-items:center; gap:8px;
      border:1px solid #dbe1ea; background:#fff;
      padding:10px 14px; border-radius:10px; font-weight:600;
      color:#334155;
    }
    .wizard-tabs .nav-link .ico{font-size:18px; line-height:1}
    .wizard-tabs .nav-link.active{
      background:#0d6efd; color:#fff; border-color:#0d6efd;
    }
    /* em telas grandes, ícones menores pra não ocupar espaço */
    @media (min-width: 992px){
      .wizard-tabs .nav-link .ico{font-size:16px}
    }
  </style>

  {{-- NAV HORIZONTAL (ABAS) --}}
  <br>
  <div class="wizard-tabs-wrapper">
    <ul class="nav wizard-tabs" id="importTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="t1" data-bs-toggle="tab" data-bs-target="#p1" type="button" role="tab">
          <span class="ico">👤</span> Cliente & BL
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="t2" data-bs-toggle="tab" data-bs-target="#p2" type="button" role="tab">
          <span class="ico">🚢</span> Contentor & Navio
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="t3" data-bs-toggle="tab" data-bs-target="#p3" type="button" role="tab">
          <span class="ico">📄</span> Shipping Line & Docs
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="t4" data-bs-toggle="tab" data-bs-target="#p4" type="button" role="tab">
          <span class="ico">🛃</span> Alfândega
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="t5" data-bs-toggle="tab" data-bs-target="#p5" type="button" role="tab">
          <span class="ico">🚚</span> Transporte
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="t6" data-bs-toggle="tab" data-bs-target="#p6" type="button" role="tab">
          <span class="ico">🗓️</span> Linha do Tempo
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="t7" data-bs-toggle="tab" data-bs-target="#p7" type="button" role="tab">
          <span class="ico">📦</span> Devolução & POD/EIR
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="t8" data-bs-toggle="tab" data-bs-target="#p8" type="button" role="tab">
          <span class="ico">📝</span> Metadados
        </button>
      </li>
    </ul>
  </div>
<br><br>
  <form action="{{ route('importacao.store') }}" method="POST">
    @csrf

    <div class="tab-content" id="importTabContent">
      {{-- P1: Cliente & BL --}}
      <div class="tab-pane fade show active" id="p1" role="tabpanel" aria-labelledby="t1">
        <div class="card mb-3">
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label">CLIENT</label>
                <input type="text" name="client" class="form-control" value="{{ old('client') }}" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">JOB NUMBER</label>
                <input type="text" name="job_number" class="form-control" value="{{ old('job_number') }}" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Consignee</label>
                <input type="text" name="consignee" class="form-control" value="{{ old('consignee') }}">
              </div>

              <div class="col-md-3">
                <label class="form-label">B/L NO.</label>
                <input type="text" name="bl_no" class="form-control" value="{{ old('bl_no') }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">S/L</label>
                <input type="text" name="sl" class="form-control" value="{{ old('sl') }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">Current Status</label>
                <input type="text" name="current_status" class="form-control" value="{{ old('current_status') }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">Type of B/L</label>
                <input type="text" name="bl_type_bl" class="form-control" value="{{ old('bl_type_bl') }}">
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- P2: Contentor & Navio --}}
      <div class="tab-pane fade" id="p2" role="tabpanel" aria-labelledby="t2">
        <div class="card mb-3">
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-3">
                <label class="form-label">Container No.</label>
                <input type="text" name="container_no" class="form-control" value="{{ old('container_no') }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">Container Type</label>
                <input type="text" name="container_type" class="form-control" value="{{ old('container_type') }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">Weight</label>
                <input type="number" step="0.01" name="weight" class="form-control" value="{{ old('weight') }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">Vessel/Voyage</label>
                <input type="text" name="vessel_voyage" class="form-control" value="{{ old('vessel_voyage') }}">
              </div>

              <div class="col-md-3">
                <label class="form-label">ETA BEIRA</label>
                <input type="date" name="eta_beira" class="form-control" value="{{ old('eta_beira') }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">Border</label>
                <input type="text" name="border" class="form-control" value="{{ old('border') }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">Destination</label>
                <input type="text" name="destination" class="form-control" value="{{ old('destination') }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">Special Requirement</label>
                <input type="text" name="special_requirement" class="form-control" value="{{ old('special_requirement') }}">
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- P3: Shipping Line & Documentos --}}
      <div class="tab-pane fade" id="p3" role="tabpanel" aria-labelledby="t3">
        <div class="card mb-3">
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label">INV & P/L Received Date</label>
                <input type="date" name="inv_pl_received_date" class="form-control" value="{{ old('inv_pl_received_date') }}">
              </div>
              <div class="col-md-4">
                <label class="form-label">OBL Received Date</label>
                <input type="date" name="inv_pl_received" class="form-control" value="{{ old('inv_pl_received') }}">
              </div>
              <div class="col-md-4">
                <label class="form-label">Shipping Line Received Invoice</label>
                <input type="date" name="shipping_line_received_invoice" class="form-control" value="{{ old('shipping_line_received_invoice') }}">
              </div>

              <div class="col-md-4">
                <label class="form-label">Shipping Line Paid Invoice</label>
                <input type="date" name="shipping_line_paid_invoice" class="form-control" value="{{ old('shipping_line_paid_invoice') }}">
              </div>
              <div class="col-md-4">
                <label class="form-label">Shipping Line Release Date</label>
                <input type="date" name="shipping_line_release_date" class="form-control" value="{{ old('shipping_line_release_date') }}">
              </div>
              <div class="col-md-4">
                <label class="form-label">ATA Discharge Beira Port</label>
                <input type="date" name="ata_discharge_beira_port" class="form-control" value="{{ old('ata_discharge_beira_port') }}">
              </div>

              <div class="col-md-4">
                <label class="form-label">Last Free Day In Port</label>
                <input type="date" name="last_free_day_in_port" class="form-control" value="{{ old('last_free_day_in_port') }}">
              </div>
              <div class="col-md-4">
                <label class="form-label">Demurrage Expired Date</label>
                <input type="date" name="demurrage_expired_date" class="form-control" value="{{ old('demurrage_expired_date') }}">
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- P4: Alfândega --}}
      <div class="tab-pane fade" id="p4" role="tabpanel" aria-labelledby="t4">
        <div class="card mb-3">
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-3">
                <label class="form-label">DESPACHANTE</label>
                <input type="text" name="despachante" class="form-control" value="{{ old('despachante') }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">Customs Seal Paid Date</label>
                <input type="date" name="customs_seal_paid_date" class="form-control" value="{{ old('customs_seal_paid_date') }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">Customs Declaration Date</label>
                <input type="date" name="customs_declaration_date" class="form-control" value="{{ old('customs_declaration_date') }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">Customs Release Date</label>
                <input type="date" name="customs_release_date" class="form-control" value="{{ old('customs_release_date') }}">
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- P5: Transporte --}}
      <div class="tab-pane fade" id="p5" role="tabpanel" aria-labelledby="t5">
        <div class="card mb-3">
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-3">
                <label class="form-label">TRANSPORTER</label>
                <input type="text" name="transporter" class="form-control" value="{{ old('transporter') }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">Truck Details Received Date</label>
                <input type="date" name="truck_details_received_date" class="form-control" value="{{ old('truck_details_received_date') }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">TRUCK HORSE NO.</label>
                <input type="text" name="truck_horse_no" class="form-control" value="{{ old('truck_horse_no') }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">TRUCK TRAILER NO.1</label>
                <input type="text" name="truck_trailer_no_1" class="form-control" value="{{ old('truck_trailer_no_1') }}">
              </div>

              <div class="col-md-4">
                <label class="form-label">Loading Docs Delivery To Transporter Date</label>
                <input type="date" name="loading_docs_delivery_to_transporter_date" class="form-control" value="{{ old('loading_docs_delivery_to_transporter_date') }}">
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- P6: Linha do Tempo --}}
      <div class="tab-pane fade" id="p6" role="tabpanel" aria-labelledby="t6">
        <div class="card mb-3">
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-3">
                <label class="form-label">Loading Date</label>
                <input type="date" name="loading_date" class="form-control" value="{{ old('loading_date') }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">Dispatch from Beira Date</label>
                <input type="date" name="dispatch_from_beira_date" class="form-control" value="{{ old('dispatch_from_beira_date') }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">Arrive Border Date</label>
                <input type="date" name="arrive_border_date" class="form-control" value="{{ old('arrive_border_date') }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">Left Border Date</label>
                <input type="date" name="left_border_date" class="form-control" value="{{ old('left_border_date') }}">
              </div>

              <div class="col-md-3">
                <label class="form-label">Arrive Jobsite Date</label>
                <input type="date" name="arrive_jobsite_date" class="form-control" value="{{ old('arrive_jobsite_date') }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">Finish Offloading Date</label>
                <input type="date" name="finish_offloading_date" class="form-control" value="{{ old('finish_offloading_date') }}">
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- P7: Devolução & POD/EIR --}}
      <div class="tab-pane fade" id="p7" role="tabpanel" aria-labelledby="t7">
        <div class="card mb-3">
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-3">
                <label class="form-label">Empty Drop Date</label>
                <input type="date" name="empty_drop_date" class="form-control" value="{{ old('empty_drop_date') }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">Empty Depot</label>
                <input type="text" name="empty_depot" class="form-control" value="{{ old('empty_depot') }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">POD Date</label>
                <input type="date" name="pod_date" class="form-control" value="{{ old('pod_date') }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">EIR Date</label>
                <input type="date" name="eir_date" class="form-control" value="{{ old('eir_date') }}">
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- P8: Metadados --}}
      <div class="tab-pane fade" id="p8" role="tabpanel" aria-labelledby="t8">
        <div class="card mb-3">
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label">Modified By</label>
                <input type="text" name="modified_by" class="form-control" value="{{ old('modified_by') }}">
              </div>
              <div class="col-md-8">
                <label class="form-label">Remark</label>
                <input type="text" name="remark" class="form-control" value="{{ old('remark') }}">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div><!-- /tab-content -->

    <div class="d-flex gap-2 mt-3">
      <a href="{{ route('importacao') }}" class="btn btn-outline-secondary">Cancelar</a>
      <button type="submit" class="btn btn-primary">Guardar</button>
    </div>
  </form>
</div>

{{-- Guardar/restaurar aba via hash (opcional) --}}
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
