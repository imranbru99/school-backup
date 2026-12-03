<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolBackupCash extends Model
{
    protected $table = 'b0384_cash';

    protected $fillable = ['reference_code', 'currency_code', 'money_note', 'due_on', 'tax_amount', 'money_state'];

    protected $casts = ['due_on' => 'date', 'tax_amount' => 'decimal:2'];
}
