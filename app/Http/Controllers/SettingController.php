<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::get();
        return view('setting.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_toko'     => 'required|max:100',
            'tagline'       => 'nullable|max:200',
            'biaya_layanan' => 'required|integer|min:0',
            'ongkos_kirim'  => 'required|integer|min:0',
            'no_rekening'   => 'nullable|max:50',
            'nama_rekening' => 'nullable|max:100',
            'nama_bank'     => 'nullable|max:50',
        ]);
        $setting = Setting::get();
        $setting->update($request->only(
            'nama_toko','tagline','biaya_layanan','ongkos_kirim',
            'no_rekening','nama_rekening','nama_bank'
        ));
        return back()->with('success', '✅ Setting berhasil disimpan!');
    }
}