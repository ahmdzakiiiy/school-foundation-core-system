<?php

namespace App\Models;

/**
 * School Model
 */
class SchoolModel extends BaseModel
{
    protected string $table = 'schools';
    protected bool $hasTenant = false; // Schools don't filter by school_id
    protected array $fillable = [
        'name',
        'code',
        'address',
        'phone',
        'email',
        'logo_path',
        'is_active',
    ];

    public function findByCode(string $code): ?array
    {
        return $this->where('code', $code)[0] ?? null;
    }

    public function getActive(): array
    {
        return $this->all(['is_active' => 1], 'name ASC');
    }
}
