@extends('layouts.app')

@section('content')

{{-- SUBMENU / AÇÕES / PESQUISA --}}
<style>
  .submenu {
      background: #fff;
      border-bottom: 2px solid #ddd;
      padding: 12px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 15px;
  }
  .submenu-actions a {
      text-decoration: none;
      margin-right: 12px;
      font-weight: 500;
      color: #007bff;
      transition: all .2s ease;
  }
  .submenu-actions a:hover { text-decoration: underline; }
  .submenu-form input, .submenu-form button { font-size: 14px; }
  a:hover{ text-decoration: none !important; color: black; }
</style>

<div class="submenu">
  <!-- Ações -->
  <div class="submenu-actions">
      <a href="{{ route('exportacao.registar') }}">➕ Registar</a>
      <a href="{{ route('exportacao.excel') }}">⬇️ Baixar</a>
  </div>

  <!-- Pesquisa -->
  <form action="{{ route('exportacao.pesquisar') }}" method="GET" class="submenu-form d-flex align-items-center gap-2">
      <input type="date" name="data_inicio" class="form-control" placeholder="Data início">
      <input type="date" name="data_fim" class="form-control" placeholder="Data fim">
      <input type="text" name="cliente" class="form-control" placeholder="Nome do cliente">
      <button type="submit" class="btn btn-primary">🔍</button>
  </form>
</div>

<div class="container mt-4">

  {{-- Apenas a tabela rola na horizontal --}}
  <div class="table-responsive">
<table class="table table-bordered table-striped table-hover text-nowrap">
  <thead class="table-primary">
    <tr>
      <th>Job Number</th>
      <th>Client</th>
      <th>Consignee</th>
      <th>Booking Number</th>
      <th>Shipping Line</th>
      <th>Current Status</th>
      <th>Vessel / Voyage</th>
      <th>Container No.</th>
      <th>Container Type</th>
      <th>Seal</th>
      <th>Weight</th>
      <th>Goods Description</th>
      <th>Border</th>
      <th>Destination</th>
      <th>Despachante</th>
      <th>Stack Order Submited Date</th>
      <th>Request Quotation Submited Date</th>
      <th>NDE Submited Date</th>
      <th>Truck Gate In - Port</th>
      <th>Vessel Departure Date</th>
      <th>POD Received</th>
      <th>Truck Details Received</th>
      <th>Transporter</th>
      <th>Driver Name</th>
      <th>Truck Horse No.</th>
      <th>Truck Trailer No.</th>
      <th>Driver Contact</th>
      <th>Customs Seal Paid</th>
      <th>Customs Declaration</th>
      <th>Customs Release</th>
      <th>Received Pre-Alert</th>
      <th>Special Requirement</th>
      <th>POD Date</th>
      <th>Modified By</th>
      <th>Remark</th>
    </tr>
  </thead>
  <tbody>
    @forelse($trankings as $c)
      <tr>
        <td>{{ $c->job_number }}</td>
        <td>{{ $c->client }}</td>
        <td>{{ $c->consignee }}</td>
        <td>{{ $c->booking_number }}</td>
        <td>{{ $c->shipping_line }}</td>
        <td>{{ $c->current_status }}</td>
        <td>{{ $c->vessel_voyage }}</td>
        <td>{{ $c->container_no }}</td>
        <td>{{ $c->container_type }}</td>
        <td>{{ $c->seal }}</td>
        <td>{{ $c->weight }}</td>
        <td>{{ $c->good_description }}</td>
        <td>{{ $c->border }}</td>
        <td>{{ $c->destination }}</td>
        <td>{{ $c->despachante }}</td>
        <td>{{ $c->stack_order_submited_date }}</td>
        <td>{{ $c->request_quotation_submited_date }}</td>
        <td>{{ $c->nde_submited_date }}</td>
        <td>{{ $c->truck_gate_in_port }}</td>
        <td>{{ $c->vessel_departure_date }}</td>
        <td>{{ $c->pod_received }}</td>
        <td>{{ $c->truck_details_received_date }}</td>
        <td>{{ $c->transporter }}</td>
        <td>{{ $c->driver_name }}</td>
        <td>{{ $c->truck_horse_no }}</td>
        <td>{{ $c->truck_trailer_no }}</td>
        <td>{{ $c->driver_contact }}</td>
        <td>{{ $c->customs_seal_paid_date }}</td>
        <td>{{ $c->customs_declaration_date }}</td>
        <td>{{ $c->customs_release_date }}</td>
        <td>{{ $c->received_pre_alert }}</td>
        <td>{{ $c->special_requirement }}</td>
        <td>{{ $c->pod_date }}</td>
        <td>{{ $c->modified_by }}</td>
        <td>{{ $c->remark }}</td>
      </tr>
    @empty
      <tr>
        <td colspan="35" class="text-center">Nenhum registro encontrado.</td>
      </tr>
    @endforelse
  </tbody>
</table>
  </div>
</div>
@endsection
