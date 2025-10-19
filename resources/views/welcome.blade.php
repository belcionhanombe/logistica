@extends('layouts.app')

@section('content')

{{-- SUBMENU IMPORTAÇÃO --}}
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
    .submenu-actions a:hover {
        text-decoration: underline;
    }
    .submenu-form input,
    .submenu-form button {
        font-size: 14px;
    }
    a:hover{
        text-decoration: none !important;
        color: black;
    }
</style>

<div class="submenu">
    <!-- Ações -->
    <div class="submenu-actions">
        <a href="{{ route('importacao.registar') }}">➕ Registar</a>
        <a href="{{ route('importacao.excel') }}">⬇️ Baixar</a>
    </div>

    <!-- Pesquisa -->
    <form action="{{ route('importacao.pesquisar') }}" method="GET" class="submenu-form d-flex align-items-center gap-2">
        <input type="date" name="data_inicio" class="form-control" placeholder="Data início">
        <input type="date" name="data_fim" class="form-control" placeholder="Data fim">
        <input type="text" name="cliente" class="form-control" placeholder="Nome do cliente">
        <button type="submit" class="btn btn-primary">🔍</button>
    </form>
</div>

  <div class="container mt-4">

    {{-- Apenas a tabela terá rolagem horizontal --}}
    <div class="table-responsive">
      <table class="table table-bordered table-striped table-hover text-nowrap">
        <thead class="table-primary">
          <tr>
            <th>CLIENT</th>
            <th>JOB NUMBER</th>
            <th>Consignee</th>
            <th>B/L NO.</th>
            <th>S/L</th>
            <th>Current Status</th>
            <th>Container No.</th>
            <th>Container Type</th>
            <th>ETA BEIRA</th>
            <th>Vessel/Voyage</th>
            <th>INV & P/L Received Date</th>
            <th>OBL Received Date</th>
            <th>Type of B/L</th>
            <th>Special Requirement</th>
            <th>Weight</th>
            <th>Border</th>
            <th>Destination</th>
            <th>Shipping Line Received Invoice</th>
            <th>Shipping Line Paid Invoice</th>
            <th>Shipping Line Release Date</th>
            <th>ATA Discharge Beira Port</th>
            <th>Last Free Day In Port</th>
            <th>Demurrage Expired Date</th>
            <th>DESPACHANTE</th>
            <th>Cutstoms Seal Paid Date</th>
            <th>Customs Declaration Date</th>
            <th>Customs Release Date</th>
            <th>Truck Details Received Date</th>
            <th>Loading Docs Delivery To Transporter Date</th>
            <th>TRANSPORTER</th>
            <th>TRUCK HORSE NO.</th>
            <th>TRUCK TRAILER NO.1</th>
            <th>Loading Date</th>
            <th>Dispatch from Beira Date</th>
            <th>Arrive Border Date</th>
            <th>Left Border Date</th>
            <th>Arrive Jobsite Date</th>
            <th>Finish Offloading Date</th>
            <th>Empty Drop Date</th>
            <th>Empty Depot</th>
            <th>POD Date</th>
            <th>EIR Date</th>
            <th>Modified By</th>
            <th>Remark</th>
          </tr>
        </thead>
        <tbody>
          @forelse($clientes as $c)
            <tr>
              <td>{{ $c->client }}</td>
              <td>{{ $c->job_number }}</td>
              <td>{{ $c->consignee }}</td>
              <td>{{ $c->bl_no }}</td>
              <td>{{ $c->sl }}</td>
              <td>{{ $c->current_status }}</td>
              <td>{{ $c->container_no }}</td>
              <td>{{ $c->container_type }}</td>
              <td>{{ $c->eta_beira }}</td>
              <td>{{ $c->vessel_voyage }}</td>
              <td>{{ $c->inv_pl_received }}</td>
              <td>{{ $c->inv_pl_received_date }}</td>
              <td>{{ $c->bl_type_bl }}</td>
              <td>{{ $c->special_requirement }}</td>
              <td>{{ $c->weight }}</td>
              <td>{{ $c->border }}</td>
              <td>{{ $c->destination }}</td>
              <td>{{ $c->shipping_line_received_invoice }}</td>
              <td>{{ $c->shipping_line_paid_invoice }}</td>
              <td>{{ $c->shipping_line_release_date }}</td>
              <td>{{ $c->ata_discharge_beira_port }}</td>
              <td>{{ $c->last_free_day_in_port }}</td>
              <td>{{ $c->demurrage_expired_date }}</td>
              <td>{{ $c->despachante }}</td>
              <td>{{ $c->customs_seal_paid_date }}</td>
              <td>{{ $c->customs_declaration_date }}</td>
              <td>{{ $c->customs_release_date }}</td>
              <td>{{ $c->truck_details_received_date }}</td>
              <td>{{ $c->loading_docs_delivery_to_transporter_date }}</td>
              <td>{{ $c->transporter }}</td>
              <td>{{ $c->truck_horse_no }}</td>
              <td>{{ $c->truck_trailer_no_1 }}</td>
              <td>{{ $c->loading_date }}</td>
              <td>{{ $c->dispatch_from_beira_date }}</td>
              <td>{{ $c->arrive_border_date }}</td>
              <td>{{ $c->left_border_date }}</td>
              <td>{{ $c->arrive_jobsite_date }}</td>
              <td>{{ $c->finish_offloading_date }}</td>
              <td>{{ $c->empty_drop_date }}</td>
              <td>{{ $c->empty_depot }}</td>
              <td>{{ $c->pod_date }}</td>
              <td>{{ $c->eir_date }}</td>
              <td>{{ $c->modified_by }}</td>
              <td>{{ $c->remark }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="46" class="text-center">Nenhum cliente registrado.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
