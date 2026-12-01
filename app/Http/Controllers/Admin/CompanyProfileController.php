<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    public function edit()
    {
        $profile = CompanyProfile::firstOrCreate([], [
            'company_name' => 'Geely Jiwo Tangerang',
            'tagline' => 'Inovasi Mobilitas Masa Depan Bersama Kendaraan Listrik & Premium Geely',
            'sales_name' => 'Yohan',
            'sales_title' => 'Sales Executive / Konsultan Resmi Geely Jiwo Tangerang',
        ]);

        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'sales_name' => 'required|string|max:255',
            'sales_title' => 'nullable|string|max:255',
            'sales_message' => 'nullable|string',
            'whatsapp' => 'nullable|string|max:50',
            'address' => 'nullable|string',
        ]);

        $profile = CompanyProfile::first();
        if ($profile) {
            $profile->update($validated);
        } else {
            CompanyProfile::create($validated);
        }

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Profil perusahaan berhasil diperbarui!');
    }
}