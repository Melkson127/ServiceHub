<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'project_id',
    ];
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
    public function detail()
    {
        return $this->hasOne(TicketDetail::class, 'ticket_id');
    }
}
