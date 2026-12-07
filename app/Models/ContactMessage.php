<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'full_name',
        'email',
        'company',
        'phone',
        'project_types',
        'budget_range',
        'message',
        'read_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'project_types' => 'array',
            'read_at' => 'datetime',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toAdminPayload(): array
    {
        return [
            'id' => $this->id,
            'full_name' => $this->full_name,
            'email' => $this->email,
            'company' => $this->company,
            'phone' => $this->phone,
            'project_types' => $this->project_types ?? [],
            'budget_range' => $this->budget_range,
            'message' => $this->message,
            'is_read' => $this->read_at !== null,
            'read_at' => $this->read_at?->format('d/m/Y à H:i'),
            'created_at' => $this->created_at?->format('d/m/Y à H:i'),
        ];
    }
}

