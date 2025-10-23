<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class KaryawanController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','role:admin']);
    }

    public function index()
    {
        $karyawans = User::where('role','karyawan')->paginate(10);
        return view('karyawan.index', compact('karyawans'));
    }

    public function create()
    {
        return view('karyawan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nik' => 'required|unique:users,nik',
            'name' => 'required',
            'jabatan' => 'nullable',
            'email' => 'nullable|email|unique:users,email',
            'password' => 'required|min:6|confirmed'
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['role'] = 'karyawan';

        User::create($data);
        return redirect()->route('karyawan.index')->with('success','Karyawan ditambahkan.');
    }

    public function edit(User $karyawan)
    {
        return view('karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, User $karyawan)
    {
        $data = $request->validate([
            'nik' => ['required', Rule::unique('users','nik')->ignore($karyawan->id)],
            'name' => 'required',
            'jabatan' => 'nullable',
            'email' => ['nullable','email', Rule::unique('users','email')->ignore($karyawan->id)],
            'password' => 'nullable|min:6|confirmed'
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $karyawan->update($data);
        return redirect()->route('karyawan.index')->with('success','Karyawan diperbarui.');
    }

    public function destroy(User $karyawan)
    {
        $karyawan->delete();
        return back()->with('success','Karyawan dihapus.');
    }
}
