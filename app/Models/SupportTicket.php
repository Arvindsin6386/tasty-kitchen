<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     * (Optional — Laravel auto-detects 'support_tickets' from
     * the class name, but stated explicitly for clarity.)
     */
    protected $table = 'support_tickets';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'customer_name',
        'order_id',
        'subject',
        'message',
        'priority',
        'status',
        'admin_reply',
    ];
}