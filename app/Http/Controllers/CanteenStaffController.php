<?php

namespace App\Http\Controllers;

use App\Models\CanteenStaff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class CanteenStaffController extends Controller
{
    /**
     * LIST STAFF (FILTER BY CANTEEN_ID)
     */
    public function index()
    {
        $canteenId = auth('kantin')->user()->canteen_id;

        $staff = CanteenStaff::where('canteen_id', $canteenId)
                    ->orderBy('nama_staf')
                    ->get();

        return view('canteen.staff.index', compact('staff'));
    }

    /**
     * FORM TAMBAH STAFF
     */
    public function create()
    {
        return view('canteen.staff.create');
    }

    /**
     * SIMPAN STAFF BARU
     */
    public function store(Request $request)
    {
        $canteenId = auth('kantin')->user()->canteen_id;

        $request->validate([
            'nama_staf'  => 'required|string|max:100',
            'email'      => 'required|email|unique:canteen_staff,email',
            'telepon'    => 'nullable|string|max:30',
            'jabatan'    => 'required|string',
            'password'   => 'required|string|min(6)',
            'foto'       => 'nullable|image|max:2048',
        ]);

        $foto = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('canteen_staff', 'public');
        }

        CanteenStaff::create([
            'canteen_id' => $canteenId,
            'nama_staf'  => $request->nama_staf,
            'email'      => $request->email,
            'telepon'    => $request->telepon,
            'jabatan'    => $request->jabatan,
            'foto'       => $foto,
            'password'   => Hash::make($request->password),
        ]);

        return redirect()->route('kantin.staff.index')
            ->with('success', 'Staf berhasil ditambahkan.');
    }

    /**
     * FORM EDIT STAFF
     */
    public function edit($id)
    {
        $canteenId = auth('kantin')->user()->canteen_id;

        $staff = CanteenStaff::where('canteen_id', $canteenId)->findOrFail($id);

        return view('canteen.staff.edit', compact('staff'));
    }

    /**
     * UPDATE STAFF
     */
    public function update(Request $request, $id)
    {
        $canteenId = auth('kantin')->user()->canteen_id;

        $staff = CanteenStaff::where('canteen_id', $canteenId)->findOrFail($id);

        $request->validate([
            'nama_staf'  => 'required|string|max:100',
            'email'      => 'required|email|unique:canteen_staff,email,' . $staff->id,
            'telepon'    => 'nullable|string|max:30',
            'jabatan'    => 'required|string',
            'password'   => 'nullable|string|min(6)',
            'foto'       => 'nullable|image|max:2048',
        ]);

        // Foto baru
        if ($request->hasFile('foto')) {

            if ($staff->foto && Storage::disk('public')->exists($staff->foto)) {
                Storage::disk('public')->delete($staff->foto);
            }

            $staff->foto = $request->file('foto')->store('canteen_staff', 'public');
        }

        // Update password jika diisi
        if (!empty($request->password)) {
            $staff->password = Hash::make($request->password);
        }

        // Update data staff
        $staff->nama_staf = $request->nama_staf;
        $staff->email     = $request->email;
        $staff->telepon   = $request->telepon;
        $staff->jabatan   = $request->jabatan;
        $staff->save();

        return redirect()->route('kantin.staff.index')
            ->with('success', 'Staf berhasil diperbarui.');
    }

    /**
     * HAPUS STAFF
     */
    public function destroy($id)
    {
        $canteenId = auth('kantin')->user()->canteen_id;

        $staff = CanteenStaff::where('canteen_id', $canteenId)->findOrFail($id);

        if ($staff->foto && Storage::disk('public')->exists($staff->foto)) {
            Storage::disk('public')->delete($staff->foto);
        }

        $staff->delete();

        return back()->with('success', 'Staf berhasil dihapus.');
    }
}
