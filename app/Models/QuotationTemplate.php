<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['key', 'name', 'description', 'thumbnail_path', 'is_active', 'sort_order'])]
class QuotationTemplate extends Model
{
    /** @use HasFactory<\Database\Factories\QuotationTemplateFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * The Blade view responsible for rendering this template's quotation
     * document (shared by on-screen View, Print, and PDF export).
     */
    public function viewName(): string
    {
        return "quotations.templates.{$this->key}";
    }
}
