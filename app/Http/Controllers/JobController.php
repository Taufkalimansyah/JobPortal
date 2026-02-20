<?php
namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    public function store(Request $request)
    {
        $company = Company::where('user_id', Auth::id())->first();

        if (!$company) {
            return response()->json(['message' => 'Eits! Buat profil perusahaan dulu sebelum posting job.'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string',
            'salary' => 'nullable|numeric',

        ]);

        $job = Job::create([
            'company_id' => $company->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'location' => $validated['location'],
            'salary' => $validated['salary'],
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Lowongan berhasil dibuat! Menunggu verifikasi admin.',
            'data' => $job,
        ], 201);
    }

    public function index(Request $request)
    {
        $query = Job::with('company');
        if ($request->has('search')) {
            $keyword = $request->search;
            $query->whereNested(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('location', 'like', "%{$keyword}%");
            });
        }
        $jobs = $query->where('status', 'active')->get();
        return response()->json(['data' => $jobs]);
    }
    public function myJobs()
    {
        $user = Auth::user();
        if (!$user->company) {
            return response()->json(['data' => []]);
        }
        $jobs = Job::where('company_id', $user->company->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['data' => $jobs]);
    }
    public function update(Request $request, $id)
    {
        $job = Job::find($id);
        $user = Auth::user();
        if ($job->company_id !== $user->company->id) {
            return response()->json(['message' => 'Anda bukan pemilik lowongan ini!'], 403);
        }

        $job->update($request->all());

        return response()->json(['message' => 'Lowongan berhasil diupdate!', 'data' => $job]);
    }
    public function destroy($id)
    {
        $job = Job::find($id);
        $user = Auth::user();
        if (!$job || $job->company_id !== $user->company->id) {
            return response()->json(['message' => 'Gagal menghapus.'], 403);
        }

        $job->delete();

        return response()->json(['message' => 'Lowongan berhasil dihapus!']);
    }
}
