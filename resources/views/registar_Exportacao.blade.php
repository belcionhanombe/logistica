@extends('layouts.app')

@section('title', 'Registar Importação')

@section('content')
<div class="container my-4">
  <h6 class="mb-3">Registando Exportação</h6>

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
    .wizard-tabs-wrapper{overflow-x:auto;-webkit-overflow-scrolling:touch;background:#f7f9fc;border:1px solid #e6e9ef;border-radius:12px;padding:8px;margin-bottom:16px}
    .wizard-tabs{display:flex;gap:8px;min-width:max-content}
    .wizard-tabs .nav-link{display:flex;align-items:center;gap:8px;border:1px solid #dbe1ea;background:#fff;padding:10px 14px;border-radius:10px;font-weight:600;color:#334155}
    .wizard-tabs .nav-link.active{background:#0d6efd;color:#fff;border-color:#0d6efd}
    .ico{font-size:18px;line-height:1}
  </style>

  <div class="wizard-tabs-wrapper">
    <ul class="nav wizard-tabs" id="importTabs" role="tablist">
      <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#p1" type="button"><span class="ico">👤</span> Cliente & BL</button></li>
      <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#p2" type="button"><span class="ico">🚢</span> Contentor & Navio</button></li>
      <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#p3" type="button"><span class="ico">📄</span> Documentos & Datas</button></li>
      <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#p4" type="button"><span class="ico">🛃</span> Alfândega</button></li>
      <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#p5" type="button"><span class="ico">🚚</span> Transporte</button></li>
      <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#p6" type="button"><span class="ico">📝</span> Metadados</button></li>
    </ul>
  </div>

  <form action="{{ route('exportacao.store') }}" method="POST">
    @csrf
    <div class="tab-content">

      {{-- P1: Cliente & BL --}}
      <div class="tab-pane fade show active" id="p1">
        <div class="card mb-3"><div class="card-body">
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

            <div class="col-md-4">
              <label class="form-label">Booking Number</label>
              <input type="text" name="booking_number" class="form-control" value="{{ old('booking_number') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">S/L</label>
              <input type="text" name="sl" class="form-control" value="{{ old('sl') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Current Status</label>
              <input type="text" name="current_status" class="form-control" value="{{ old('current_status') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Vessel/Voyage</label>
              <input type="text" name="vessel_voyage" class="form-control" value="{{ old('vessel_voyage') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Received Pre Alert</label>
              <input type="date" name="received_pre_alert" class="form-control" value="{{ old('received_pre_alert') }}">
            </div>
          </div>
        </div></div>
      </div>

      {{-- P2: Contentor & Navio --}}
      <div class="tab-pane fade" id="p2">
        <div class="card mb-3"><div class="card-body">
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
              <label class="form-label">Seal</label>
              <input type="text" name="seal" class="form-control" value="{{ old('seal') }}">
            </div>
            <div class="col-md-3">
              <label class="form-label">Special Requirement</label>
              <input type="text" name="special_requirement" class="form-control" value="{{ old('special_requirement') }}">
            </div>
            <div class="col-md-3">
              <label class="form-label">Weight</label>
              <input type="number" step="0.01" name="weight" class="form-control" value="{{ old('weight') }}">
            </div>
            <div class="col-md-9">
              <label class="form-label">Goods Description</label>
              <input type="text" name="good_description" class="form-control" value="{{ old('good_description') }}">
            </div>
            <div class="col-md-3">
              <label class="form-label">Border</label>
              <input type="text" name="border" class="form-control" value="{{ old('border') }}">
            </div>
            <div class="col-md-3">
              <label class="form-label">Destination</label>
              <input type="text" name="destination" class="form-control" value="{{ old('destination') }}">
            </div>
          </div>
        </div></div>
      </div>

      {{-- P3: Documentos & Datas (linha do tempo/porto) --}}
      <div class="tab-pane fade" id="p3">
        <div class="card mb-3"><div class="card-body">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Stack Order Submited Date</label>
              <input type="date" name="stack_order_submited_date" class="form-control" value="{{ old('stack_order_submited_date') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Request Quotation Submited Date</label>
              <input type="date" name="request_quotation_submited_date" class="form-control" value="{{ old('request_quotation_submited_date') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">NDE Submited Date</label>
              <input type="date" name="nde_submited_date" class="form-control" value="{{ old('nde_submited_date') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Truck Gate In Port</label>
              <input type="date" name="truck_gate_in_port" class="form-control" value="{{ old('truck_gate_in_port') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Vessel Departure Date</label>
              <input type="date" name="vessel_departure_date" class="form-control" value="{{ old('vessel_departure_date') }}">
            </div>
          </div>
        </div></div>
      </div>

      {{-- P4: Alfândega --}}
      <div class="tab-pane fade" id="p4">
        <div class="card mb-3"><div class="card-body">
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
        </div></div>
      </div>

      {{-- P5: Transporte --}}
      <div class="tab-pane fade" id="p5">
        <div class="card mb-3"><div class="card-body">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">TRANSPORTER</label>
              <input type="text" name="transporter" class="form-control" value="{{ old('transporter') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Truck Details Received Date</label>
              <input type="date" name="truck_details_received_date" class="form-control" value="{{ old('truck_details_received_date') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Driver Name</label>
              <input type="text" name="driver_name" class="form-control" value="{{ old('driver_name') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Driver Contact</label>
              <input type="text" name="driver_contact" class="form-control" value="{{ old('driver_contact') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">TRUCK HORSE NO.</label>
              <input type="text" name="truck_horse_no" class="form-control" value="{{ old('truck_horse_no') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">TRUCK TRAILER NO.</label>
              <input type="text" name="truck_trailer_no" class="form-control" value="{{ old('truck_trailer_no') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label">Loading Docs Delivery To Transporter Date</label>
              <input type="date" name="loading_docs_delivery_to_transporter_date" class="form-control" value="{{ old('loading_docs_delivery_to_transporter_date') }}">
            </div>
            <div class="col-md-3">
              <label class="form-label">POD Date</label>
              <input type="date" name="pod_date" class="form-control" value="{{ old('pod_date') }}">
            </div>
          </div>
        </div></div>
      </div>

      {{-- P6: Metadados (Empty/POD/EIR + meta) --}}
      <div class="tab-pane fade" id="p6">
        <div class="card mb-3"><div class="card-body">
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
        </div></div>
      </div>

    </div><!-- tab-content -->

    <div class="d-flex gap-2 mt-3">
      <a href="{{ route('importacao') }}" class="btn btn-outline-secondary">Cancelar</a>
      <button type="submit" class="btn btn-primary">Guardar</button>
    </div>
  </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
  const hash = window.location.hash;
  if(hash){
    const trigger = document.querySelector(`[data-bs-target="${hash}"]`);
    if(trigger){ new bootstrap.Tab(trigger).show(); }
  }
  document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(btn=>{
    btn.addEventListener('shown.bs.tab', e=>{
      history.replaceState(null,'', e.target.getAttribute('data-bs-target'));
    });
  });
});
</script>
@endsection
