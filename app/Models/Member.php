<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $primaryKey = 'member_id';

    protected $fillable = [
        'member_code',
        'name',
        'email',
        'phone',
        'joined_date',
    ];

    protected function casts(): array
    {
        return [
            'joined_date' => 'date',
        ];
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'member_id', 'member_id');
    }

    /** Next code in the MEM-0001 sequence. */
    public static function nextCode(): string
    {
        $last = static::where('member_code', 'like', 'MEM-%')->max('member_code');
        $number = $last ? ((int) substr($last, 4)) + 1 : 1;

        return 'MEM-'.str_pad((string) $number, 4, '0', STR_PAD_LEFT);
    }
}
