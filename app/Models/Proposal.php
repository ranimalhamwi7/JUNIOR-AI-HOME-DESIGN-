<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proposal extends Model
{
    protected $table = 'proposals';

    protected $primaryKey = 'proposal_id';

    protected $fillable = [
        'title',
        'description',
        'publish_date',
        'status',
        'project_id',
        'company_id',
        'offered_price',
        'execution_duration',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(
            Project::class,
            'project_id',
            'project_id'
        );
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(
            Company::class,
            'company_id',
            'company_id'
        );
    }

    public function companyOffers(): HasMany
    {
        return $this->hasMany(
            Proposal::class,
            'project_id',
            'project_id'
        )->whereNotNull('company_id');
    }
}