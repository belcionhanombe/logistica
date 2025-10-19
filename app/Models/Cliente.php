<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    // Nome da tabela
    protected $table = 'cliente';

    // Chave primária
    protected $primaryKey = 'id';

    // Campos que podem ser preenchidos em massa
    protected $fillable = [
        'client',
        'job_number',
        'consignee',
        'bl_no',
        'sl',
        'current_status',
        'container_no',
        'container_type',
        'eta_beira',
        'vessel_voyage',
        'inv_pl_received',
        'inv_pl_received_date',
        'bl_type_bl',
        'special_requirement',
        'weight',
        'border',
        'destination',
        'shipping_line_received_invoice',
        'shipping_line_paid_invoice',
        'shipping_line_release_date',
        'ata_discharge_beira_port',
        'last_free_day_in_port',
        'demurrage_expired_date',
        'despachante',
        'customs_seal_paid_date',
        'customs_declaration_date',
        'customs_release_date',
        'truck_details_received_date',
        'loading_docs_delivery_to_transporter_date',
        'transporter',
        'truck_horse_no',
        'truck_trailer_no_1',
        'loading_date',
        'dispatch_from_beira_date',
        'arrive_border_date',
        'left_border_date',
        'arrive_jobsite_date',
        'finish_offloading_date',
        'empty_drop_date',
        'empty_depot',
        'pod_date',
        'eir_date',
        'modified_by',
        'remark',
    ];
}

