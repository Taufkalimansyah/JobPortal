<?php
namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyController extends Controller
{
    public function store(Request $request)
    {
        $existingCompany = Company::where('user_id', Auth::id())->first();
        if ($existingCompany) {
            return response()->json(['message' => 'Anda sudah memiliki profil perusahaan!'], 400);
        }

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $company = Company::create([
            'user_id'     => Auth::id(), 
            'name'        => $validated['name'],
            'description' => $validated['description'],
            'status'      => 'pending', 
        ]);

        return response()->json([
            'message' => 'Profil perusahaan berhasil dibuat!',
            'data'    => $company,
        ], 201);
    }

    public function show()
    {
        $company = Company::where('user_id', Auth::id())->first();

        if (! $company) {
            return response()->json(['message' => 'Profil perusahaan belum dibuat.'], 404);
        }

        return response()->json(['data' => $company]);
    }
}
