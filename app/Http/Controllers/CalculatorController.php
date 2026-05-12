<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    public function form()
    {
        return view('calculator');
    }

    public function hitungForm(Request $request)
    {
        $data = $request->validate([
            'angka1' => ['required', 'numeric'],
            'angka2' => ['required', 'numeric'],
            'operasi' => ['required', 'in:tambah,kurang,kali,bagi'],
        ]);

        $calculation = $this->compute($data['angka1'], $data['angka2'], $data['operasi']);

        if (isset($calculation['error'])) {
            return back()->withInput()->withErrors(['operasi' => $calculation['error']]);
        }

        return view('calculator', [
            'angka1' => $data['angka1'],
            'angka2' => $data['angka2'],
            'operasi' => $data['operasi'],
            'hasil' => $calculation['hasil'],
            'keterangan' => $calculation['keterangan'],
        ]);
    }

    public function hitung($angka1, $angka2, $operasi)
    {
        $calculation = $this->compute($angka1, $angka2, $operasi);

        if (isset($calculation['error'])) {
            return response()->json([
                'error' => $calculation['error'],
            ], 400);
        }

        return response()->json([
            'angka1' => $angka1,
            'operasi' => $operasi,
            'simbol' => $calculation['simbol'],
            'angka2' => $angka2,
            'hasil' => $calculation['hasil'],
            'keterangan' => $calculation['keterangan'],
        ]);
    }

    private function compute($angka1, $angka2, $operasi)
    {
        switch ($operasi) {
            case 'tambah':
                $hasil = $angka1 + $angka2;
                $simbol = '+';
                break;
            case 'kurang':
                $hasil = $angka1 - $angka2;
                $simbol = '-';
                break;
            case 'kali':
                $hasil = $angka1 * $angka2;
                $simbol = 'x';
                break;
            case 'bagi':
                if ($angka2 == 0) {
                    return ['error' => 'Pembagi tidak boleh nol'];
                }
                $hasil = $angka1 / $angka2;
                $simbol = ':';
                break;
            default:
                return ['error' => 'Operasi tidak valid! Gunakan: tambah, kurang, kali, atau bagi.'];
        }

        return [
            'hasil' => $hasil,
            'simbol' => $simbol,
            'keterangan' => "$angka1 $simbol $angka2 = $hasil",
        ];
    }
}
