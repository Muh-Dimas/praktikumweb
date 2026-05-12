<?php

namespace App\Http\Controllers;

use App\Ai\Agents\AcademicAgent;
use App\Http\Requests\StudentRequest;
use App\Models\Majors;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('major')->paginate(10);
        return view('students.index', compact('students'));
    }

    public function create()
    {
        $majors = Majors::all();
        return view('students.create', compact('majors'));
    }

    public function store(StudentRequest $request)
    {
        Student::create([
            'name'              => $request->name,
            'student_id_number' => $request->student_id_number,
            'email'             => $request->email,
            'phone_number'      => $request->phone_number,
            'birth_date'        => $request->birth_date,
            'gender'            => $request->gender,
            'major_id'          => $request->majors,
            'status'            => $request->status,
        ]);
        return redirect()->route('students.index')->with('success', 'Data student berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        $student = Student::with('major')->findOrFail($id);
        return view('students.show', compact('student'));
    }

    public function edit(string $id)
    {
        $student = Student::findOrFail($id);
        $majors  = Majors::all();
        return view('students.edit', compact('student', 'majors'));
    }

    public function update(StudentRequest $request, string $id)
    {
        $student = Student::findOrFail($id);
        $student->update([
            'name'              => $request->name,
            'student_id_number' => $request->student_id_number,
            'email'             => $request->email,
            'phone_number'      => $request->phone_number,
            'birth_date'        => $request->birth_date,
            'gender'            => $request->gender,
            'major_id'          => $request->majors,
            'status'            => $request->status,
        ]);
        return redirect()->route('students.index')->with('success', 'Data student berhasil diupdate!');
    }

    public function destroy(string $id)
    {
        $student = Student::findOrFail($id);
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Data student berhasil dihapus!');
    }

    public function analyzeCareer(string $id)
    {
        $student = Student::with('major')->findOrFail($id);

        $response = AcademicAgent::make()->prompt(
            "Berikan analisis terkait peluang karir
            dan saran akademik untuk mahasiswa bernama
            {$student->name} dari jurusan {$student->major->name}.
            tidak perlu berikan pertanyaan lain, hanya berikan
            analisis berdasarkan data yang saya berikan.",
            provider: 'gemini',
        );

        return view('students.analysis', [
            'student'  => $student,
            'analysis' => (string) $response,
        ]);
    }
}