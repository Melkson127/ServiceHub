<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TicketDetail extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'ticket_id';
    public $incrementing = false;

    protected $fillable = [
        'ticket_id',
        'description',
        'environment',
        'system_version',
        'attachments',
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }
}
