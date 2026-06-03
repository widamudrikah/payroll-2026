<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{

    protected $fillable = [
        'employee_id',
        'bulan',
        'tahun',
        'gaji_pokok',
        'tunjangan_makan',
        'tunjangan_transportasi',
        'potongan',
        'gaji_bersih',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
