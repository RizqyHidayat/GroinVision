<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inspection extends Model
{
    protected $fillable = [
        'location_name', 'image_path', 'status', 'damaged_count',
        'intact_count', 'inference_ms', 'image_width', 'image_height', 'detections',
    ];

    protected $casts = [
        'detections' => 'array',
    ];
}