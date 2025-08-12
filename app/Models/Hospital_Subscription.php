<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hospital_Subscription extends Model
{
    use HasFactory;
    protected $table="hospital_subscription_t";
    protected $primarykey = "hospital_subscription_id";
   /* protected $fillable = [
        'subscription_id',
        'hospital_id',
        'subscription_start_date',
        'subscription_end_date',
        'status',
        'price',
    ];*/
}
