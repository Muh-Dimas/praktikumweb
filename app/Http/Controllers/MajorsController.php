<?php

namespace App\Http\Controllers;

use App\Http\Requests\MajorsRequest;
use App\Models\Majors;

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
            'name' => $request->name,
            'code' => $request->code,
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
            'name' => $request->name,
            'code' => $request->code,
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
}
