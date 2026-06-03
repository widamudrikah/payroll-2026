<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SalaryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'employee_id'            => 'required|exists:employees,id',
            'bulan'                  => 'required|integer|min:1|max:12',
            'tahun'                  => 'required|integer|min:2020|max:2030',
            'gaji_pokok'             => 'required|numeric|min:0',
            'tunjangan_makan'        => 'nullable|numeric|min:0',
            'tunjangan_transportasi' => 'nullable|numeric|min:0',
            'potongan'               => 'nullable|numeric|min:0',
            'gaji_bersih'            => 'required|numeric',
        ];

    }


    public function messages(): array
    {
        return [
            'employee_id.required'   => 'Karyawan wajib dipilih.',
            'employee_id.exists'     => 'Karyawan tidak ditemukan.',
            'bulan.required'         => 'Bulan wajib dipilih.',
            'bulan.integer'          => 'Bulan tidak valid.',
            'tahun.required'         => 'Tahun wajib diisi.',
            'gaji_pokok.required'    => 'Gaji pokok wajib diisi.',
            'gaji_pokok.numeric'     => 'Gaji pokok harus berupa angka.',
            'gaji_bersih.required'   => 'Gaji bersih wajib diisi.',
        ];
    }
}
