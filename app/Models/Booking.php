<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_no',
        'user_id',
        'hike_date',
        'visitors',
        'contact_number',
        'notes',
        'status',
        'admin_remarks',
    ];

    protected $casts = [
        'hike_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'pending' => 'bg-amber-100 text-amber-800 ring-amber-200',
            'approved' => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
            'rejected' => 'bg-rose-100 text-rose-800 ring-rose-200',
            'cancelled' => 'bg-slate-100 text-slate-700 ring-slate-200',
            'completed' => 'bg-sky-100 text-sky-800 ring-sky-200',
            default => 'bg-slate-100 text-slate-700 ring-slate-200',
        };
    }
}
