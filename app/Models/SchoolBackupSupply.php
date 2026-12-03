<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolBackupSupply extends Model
{
    protected $table = 'b0384_supply';

    protected $fillable = ['contact_name', 'min_order', 'contract_until', 'supply_note', 'tax_number', 'pack_qty'];

    protected $casts = ['contract_until' => 'date'];
}
