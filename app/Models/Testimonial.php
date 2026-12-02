<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name_ar',
        'customer_name_en',
        'avatar',
        'review_ar',
        'review_en',
        'rating',
        'is_active',
    ];

    // استخراج الحرف الأول تلقائياً إذا لم يُكتب
    public function getAvatarLetterAttribute(): string
    {
        if (!empty($this->avatar)) {
            return $this->avatar;
        }

        return mb_substr(trim($this->customer_name_ar ?: 'ع'), 0, 1);
    }
}
