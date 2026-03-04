<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = [
            [
            'nama' => 'Qorina Qisthi Kamal',
            'npm' => '2407051023',
            'jurusan' => 'Ilmu Komputer',
            'prodi' => 'Manajemen Informatika'
            ],
        [
            'nama' => 'Rosida Purnala Sari',
            'npm' => '2407051022',
            'jurusan' => 'Ilmu Komputer',
            'prodi' => 'Manajemen Informatika'
        ],
        [
            'nama' => 'Ella Karina Anindita',
            'npm' => '2407051021',
            'jurusan' => 'Ilmu Komputer',
            'prodi' => 'Manajemen Informatika'
        ],
        [
            'nama' => 'Zulfa Riana',
            'npm' => '2407051020',
            'jurusan' => 'Ilmu Komputer',
            'prodi' => 'Manajemen Informatika'
        ],
            ];
            return view ('user-management', compact('users'));
    }
}
