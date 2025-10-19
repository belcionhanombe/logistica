<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tracking_export extends Model
{
    use HasFactory;

    // Nome da tabela
    protected $table = 'tracking_export';

    // Chave primária
    protected $primaryKey = 'id';

    // Ativar timestamps automáticos (created_at e updated_at)
    public $timestamps = true;

    // Campos que podem ser preenchidos em massa
    protected $fillable = [
        'job_number',
        'client',
        'consignee',
        'booking_number',
        'shipping_line',
        'current_status',
        'vessel_voyage',
        'container_no',
        'container_type',
        'seal',
        'weight',
        'good_description',
        'border',
        'destination',
        'despachante',
        'stack_order_submited_date',
        'request_quotation_submited_date',
        'nde_submited_date',
        'truck_gate_in_port',
        'vessel_departure_date',
        'pod_received',
        'truck_details_received_date',
        'transporter',
        'driver_name',
        'truck_horse_no',
        'truck_trailer_no',
        'driver_contact',
        'customs_seal_paid_date',
        'customs_declaration_date',
        'customs_release_date',
        'received_pre_alert',
        'special_requirement',
        'pod_date',
        'modified_by',
        'remark',
    ];
}
