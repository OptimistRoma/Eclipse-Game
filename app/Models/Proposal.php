<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proposal extends Model
{
    public const STATUSES = [
        'pending' => 'На рассмотрении',
        'in_progress' => 'В работе редакции',
        'approved' => 'Одобрена',
        'rejected' => 'Отклонена',
    ];

    protected $fillable = [
        'user_id', 'reviewer_id', 'title', 'summary', 'body',
        'status', 'moderation_note', 'reviewed_at',
    ];

    protected $casts = ['reviewed_at' => 'datetime'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function votes(): HasMany
    {
        return $this->hasMany(ProposalVote::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? 'Неизвестно';
    }
}
