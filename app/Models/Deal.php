<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Deal extends Model
{
    use HasFactory, BelongsToTenant;

    protected $guarded = ['id'];

    protected $casts = [
        'estimated_value' => 'decimal:2',
        'estimated_commission' => 'decimal:2',
        'deposit_amount' => 'decimal:2',
        'arras_amount' => 'decimal:2',
        'expected_close_date' => 'date',
    ];

    public static array $stages = [
        'nueva_solicitud' => ['label' => 'Nueva Solicitud', 'color' => 'slate', 'order' => 1],
        'contactado' => ['label' => 'Contactado', 'color' => 'blue', 'order' => 2],
        'calificado' => ['label' => 'Calificado', 'color' => 'indigo', 'order' => 3],
        'visita_concertada' => ['label' => 'Visita Concertada', 'color' => 'purple', 'order' => 4],
        'propuesta_reserva' => ['label' => 'Propuesta / Reserva', 'color' => 'amber', 'order' => 5],
        'contrato_arras' => ['label' => 'Contrato de Arras', 'color' => 'emerald', 'order' => 6],
        'firma_notarial' => ['label' => 'Firma Notarial', 'color' => 'teal', 'order' => 7],
        'cerrado_ganado' => ['label' => 'Cerrado Ganado', 'color' => 'green', 'order' => 8],
        'cerrado_perdido' => ['label' => 'Cerrado Perdido', 'color' => 'rose', 'order' => 9],
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_agent_id');
    }

    public function getStageLabelAttribute(): string
    {
        return self::$stages[$this->stage]['label'] ?? ucfirst($this->stage);
    }
}

