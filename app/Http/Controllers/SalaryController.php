<?php

namespace App\Http\Controllers;

use App\Http\Requests\SalaryRequest;
use App\Models\Employee;
use App\Models\Salary;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    public function index()
    {
        $salaries = Salary::with('employee')->orderBy('tahun', 'desc')->orderBy('bulan', 'desc')->get();
        return view('salary.index', compact('salaries'));
        
    }

    public function create($employeeId)
    {
        $employee = Employee::findOrFail($employeeId);
        return view('salary.create', compact('employee'));
    }

    public function store(SalaryRequest $request)
    {
        $sudahAda = Salary::where('employee_id', $request->employee_id)
                        ->where('bulan', $request->bulan)
                        ->where('tahun', $request->tahun)
                        ->exists();

        if ($sudahAda) {
            return back()
                ->withInput()
                ->with('error', 'Slip gaji karyawan ini untuk bulan dan tahun tersebut sudah ada.');
        }

        Salary::create([
            'employee_id'            => $request->employee_id,
            'bulan'                  => $request->bulan,
            'tahun'                  => $request->tahun,
            'gaji_pokok'             => $request->gaji_pokok,
            'tunjangan_makan'        => $request->tunjangan_makan ?? 0,
            'tunjangan_transportasi' => $request->tunjangan_transportasi ?? 0,
            'potongan'               => $request->potongan ?? 0,
            'gaji_bersih'            => $request->gaji_bersih,
        ]);

        return redirect()->route('gaji.index')->with('success', 'Data gaji berhasil disimpan.');
    }

    public function show($id)
        {
            $salary = Salary::with('employee')->findOrFail($id);
            return view('salary.show', compact('salary'));
        }

    public function download($id)
    {
        $salary = Salary::with('employee')->findOrFail($id);

        $pdf = Pdf::loadView('salary.pdf', compact('salary'))
                ->setPaper('a4', 'portrait');

        $filename = 'slip-gaji-' . $salary->employee->name . '-' .
                    $salary->bulan . '-' . $salary->tahun . '.pdf';

        return $pdf->download($filename);
    }

    public function delete($id)
    {
        $salary = Salary::findOrFail($id);
        $salary->delete();

        return redirect()->route('gaji.index')->with('success', 'Data gaji berhasil dihapus.');
    }

}
