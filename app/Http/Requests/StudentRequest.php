<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $studentId = $this->route('id');

        return [
            'name' => 'required|string|max:255',
            'student_id_number' => [
                'required',
                'string',
                'max:50',
                'unique:students,student_id_number' . ($studentId ? ",{$studentId}" : ''),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:students,email' . ($studentId ? ",{$studentId}" : ''),
            ],
            'phone_number' => 'required|string|max:25',
            'birth_date' => 'required|date',
            'gender' => 'required|in:Male,Female',
            'majors' => 'required|exists:majors,id',
            'status' => 'required|in:Active,Inactive,Graduated,Dropped Out',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama student wajib diisi.',
            'student_id_number.required' => 'Nomor induk student wajib diisi.',
            'student_id_number.unique' => 'Nomor induk student sudah terdaftar.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'phone_number.required' => 'Nomor telepon wajib diisi.',
            'birth_date.required' => 'Tanggal lahir wajib diisi.',
            'birth_date.date' => 'Tanggal lahir tidak valid.',
            'gender.required' => 'Jenis kelamin wajib dipilih.',
            'gender.in' => 'Jenis kelamin tidak valid.',
            'majors.required' => 'Jurusan wajib dipilih.',
            'majors.exists' => 'Jurusan yang dipilih tidak ditemukan.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ];
    }
}
