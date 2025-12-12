<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Address;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function changePassword(Request $request)
    {
        $user = Auth::user();

        // Jika user login via Google → tolak
        if ($user->google_id !== null) {
            return back()->withErrors(['error' => 'Akun Google tidak dapat mengubah password.']);
        }

        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($request->old_password, $user->password)) {
            return back()->withErrors(['old_password' => 'Password lama salah.']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password berhasil diubah.');
    }

    public function saveAddress(Request $request)
    {
        $request->validate([
            'label' => 'required',
            'provinsi_id' => 'required',
            'provinsi_name' => 'required',
            'kabupaten_id' => 'required',
            'kabupaten_name' => 'required',
            'kecamatan_id' => 'required',
            'kecamatan_name' => 'required',
            'kelurahan_id' => 'required',
            'kelurahan_name' => 'required',
            'kode_pos' => 'required',
            'alamat_lengkap' => 'required',
            'nama_penerima' => 'required',
            'no_hp' => 'required',
        ]);

        $address = Address::create([
            'user_id' => auth()->id(),
            'label' => $request->label,
            'provinsi_id' => $request->provinsi_id,
            'provinsi_name' => $request->provinsi_name,
            'kabupaten_id' => $request->kabupaten_id,
            'kabupaten_name' => $request->kabupaten_name,
            'kecamatan_id' => $request->kecamatan_id,
            'kecamatan_name' => $request->kecamatan_name,
            'kelurahan_id' => $request->kelurahan_id,
            'kelurahan_name' => $request->kelurahan_name,
            'kode_pos' => $request->kode_pos,
            'alamat_lengkap' => $request->alamat_lengkap,
            'nama_penerima' => $request->nama_penerima,
            'no_hp' => $request->no_hp,
        ]);

        return response()->json([
            'success' => true,
            'id' => $address->id]);
    }

    public function updateAddress(Request $request, $id)
    {
            $request->validate([
            'label'          => 'required',
            'provinsi_id'    => 'required',
            'provinsi_name'  => 'required',
            'kabupaten_id'   => 'required',
            'kabupaten_name' => 'required',
            'kecamatan_id'   => 'required',
            'kecamatan_name' => 'required',
            'kelurahan_id'   => 'required',
            'kelurahan_name' => 'required',
            'kode_pos'       => 'required',
            'alamat_lengkap' => 'required',
            'nama_penerima'  => 'required',
            'no_hp'          => 'required',
        ]);

        $address = Address::where('user_id', auth()->id())->findOrFail($id);

        $address->update([
            'label'           => $request->label,
            'provinsi_id'     => $request->provinsi_id,
            'provinsi_name'   => $request->provinsi_name,
            'kabupaten_id'    => $request->kabupaten_id,
            'kabupaten_name'  => $request->kabupaten_name,
            'kecamatan_id'    => $request->kecamatan_id,
            'kecamatan_name'  => $request->kecamatan_name,
            'kelurahan_id'    => $request->kelurahan_id,
            'kelurahan_name'  => $request->kelurahan_name,
            'kode_pos'        => $request->kode_pos,
            'alamat_lengkap'  => $request->alamat_lengkap,
            'nama_penerima'   => $request->nama_penerima,
            'no_hp'           => $request->no_hp,
        ]);

        return response()->json(['success' => true]);
    }


    public function getAddress($id)
    {
        $address = Address::where('user_id', auth()->id())->findOrFail($id);
        return response()->json($address);
    }

    public function deleteAddress($id)
    {
        $address = Address::where('user_id', auth()->id())->findOrFail($id);
        $address->delete();

        return response()->json(['success' => true]);
    }



}
