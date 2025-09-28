<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subcategory extends Model
{
    protected $fillable = [
        'name',
        'category_id',
        'start_reading',
        'end_reading',
        'consumption',
        'fee_per_unit',
        'final_usage'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Auto-calculate consumption and final usage
    public function calculateUsage()
    {
        if ($this->start_reading !== null && $this->end_reading !== null) {
            $this->consumption = $this->end_reading - $this->start_reading;
        }

        if ($this->consumption !== null && $this->fee_per_unit !== null) {
            $this->final_usage = $this->consumption * $this->fee_per_unit;
        }

        $this->save();
    }
}
