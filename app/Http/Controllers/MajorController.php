<?php

namespace App\Http\Controllers;

use App\Ai\Agents\AcademicAgent;
use App\Http\Requests\MajorsRequest;
use App\Models\Majors;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class MajorController extends Controller
{
    public function index()
    {
        $majors = Majors::paginate(10);
        return view('majors.index', compact('majors'));
    }

    public function create()
    {
        return view('majors.create');
    }

    public function store(MajorsRequest $request)
    {
        Majors::create([
            'name'        => $request->name,
            'code'        => $request->code,
            'description' => $request->description,
        ]);
        return redirect()->route('majors.index')->with('success', 'Data jurusan berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        $major = Majors::findOrFail($id);
        return view('majors.show', compact('major'));
    }

    public function edit(string $id)
    {
        $major = Majors::findOrFail($id);
        return view('majors.edit', compact('major'));
    }

    public function update(MajorsRequest $request, string $id)
    {
        $major = Majors::findOrFail($id);
        $major->update([
            'name'        => $request->name,
            'code'        => $request->code,
            'description' => $request->description,
        ]);
        return redirect()->route('majors.index')->with('success', 'Data jurusan berhasil diupdate!');
    }

    public function destroy(string $id)
    {
        $major = Majors::findOrFail($id);
        $major->delete();
        return redirect()->route('majors.index')->with('success', 'Data jurusan berhasil dihapus!');
    }

    public function majorInsights()
    {
        $stats = Student::with('major')
            ->select('major_id', 'status', DB::raw('count(*) as total'))
            ->groupBy('major_id', 'status')
            ->get();

        $dataTeks = $stats->map(function ($item) {
            return "Jurusan {$item->major->name} Status {$item->status}: {$item->total} orang";
        })->implode(', ');

        $insight = AcademicAgent::make()->prompt(
            "Berikut adalah data statistik pada {$dataTeks}.
            Tolong berikan:
            1. Deskripsi singkat kondisi jurusan.
            2. Evaluasi akademik.
            3. Kritik dan saran untuk dosen.",
            provider: 'gemini',
        );

        return view('majors.insight', compact('insight', 'stats'));
    }
}