<?php
namespace App\Http\Controllers;

use App\Models\JobApplication; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobApplicationController extends Controller
{
    public function apply(Request $request, $jobId)
    {
        $request->validate([
            'cv' => 'required|mimes:pdf,doc,docx|max:10240',
        ]);

        $user = Auth::user();

        if ($user->role !== 'job_seeker') {
            return response()->json(['message' => 'Hanya pencari kerja yang boleh melamar!'], 403);
        }

        $existing = JobApplication::where('job_id', $jobId)->where('user_id', $user->id)->first();
        if ($existing) {
            return response()->json(['message' => 'Anda sudah melamar posisi ini.'], 400);
        }

        $cvPath = null;
        if ($request->hasFile('cv')) {
            $cvPath = $request->file('cv')->store('cvs', 'public');
        }

        // 3. SIMPAN KE DATABASE
        JobApplication::create([
            'job_id'  => $jobId,
            'user_id' => $user->id,
            'status'  => 'applied',
            'cv_path' => $cvPath, 
        ]);

        return response()->json(['message' => 'Lamaran + CV berhasil dikirim!'], 201);
    }

    public function myApplications()
    {
        $userId = Auth::id();
        $applications = JobApplication::with(['job.company'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['data' => $applications]);
    }
    public function getCompanyApplicants()
    {
        $user = Auth::user();

        // Cek dulu, dia punya PT gak?
        if (! $user->company) {
            return response()->json(['data' => []]);
        }
        $applications = JobApplication::with(['user', 'job']) 
            ->whereHas('job', function ($query) use ($user) {
                $query->where('company_id', $user->company->id);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['data' => $applications]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:applied,interview,hired,rejected',
        ]);

        $application = JobApplication::findOrFail($id);
        $application->status = $request->status;
        $application->save();

        return response()->json(['message' => 'Status pelamar berhasil diperbarui!']);
    }
}
