<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
    protected $table="payment_t";
    protected $primarykey = "payment_id";
   /* protected $fillable = [
        'payment_id',
        'patient_treatment_id',
        'patient_date_time',
        'amount',
        'payment_method',
        'is_upi',
        'upi_name',
        'upi_id',
        'transaction_id',
        'is_card',
        'card_amt',
        'card_holdername',
        'card_no',
        'card_type',
        'bank',
        'is_cash',
        'cash_amt',
    ];*/
}
