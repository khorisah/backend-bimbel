<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student; // Ini wajib ada untuk memanggil tabel Student

class StudentController extends Controller
{
    public function index()
    {
        // Mengambil semua data siswa dari tabel
        $students = Student::all();
        
        // Mengubah dan mengirim data menjadi format JSON
        return response()->json($students);
    }
    public function store(Request $request)
    {
        // 1. Menerima data yang dikirim dari aplikasi HP
        $student = new Student;
        $student->nama_lengkap = $request->nama_lengkap;
        $student->asal_sekolah = $request->asal_sekolah;
        $student->nomor_hp = $request->nomor_hp;
        
        // 2. Menyimpannya ke database
        $student->save();
        
        // 3. Mengembalikan pesan sukses ke aplikasi HP
        return response()->json([
            'pesan' => 'Hore! Pendaftaran Siswa Berhasil.',
            'data' => $student
        ]);
    }
}