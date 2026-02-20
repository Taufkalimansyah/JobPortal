<?php
namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobApplication;
use App\Models\User;

class AdminController extends Controller
{
    public function stats()
    {
        return response()->json([
            'total_users'        => User::count(),
            'total_companies'    => User::where('role', 'company')->count(),
            'total_jobs'         => Job::count(),
            'total_applications' => JobApplication::count(),
            'pending_jobs'       => Job::where('status', 'pending')->count(),
        ]);
    }

    public function getPendingJobs()
    {
        $jobs = Job::where('status', 'pending')->with('company')->orderBy('created_at', 'desc')->get();
        return response()->json(['data' => $jobs]);
    }

    public function approveJob($id)
    {
        $job = Job::find($id);
        if (! $job) {
            return response()->json(['message' => 'Job not found'], 404);
        }

        $job->status = 'active';
        $job->save();

        return response()->json(['message' => 'Lowongan berhasil disetujui!']);
    }

    public function getAllUsers()
    {
        $users = User::where('role', '!=', 'admin')->orderBy('created_at', 'desc')->get();
        return response()->json(['data' => $users]);
    }

    public function deleteUser($id)
    {
        $user = User::find($id);
        if ($user) {
            $user->delete();
            return response()->json(['message' => 'User berhasil di-Banned!']);
        }
        return response()->json(['message' => 'User tidak ditemukan'], 404);
    }

    public function getAllJobs()
    {
        $jobs = Job::with('company')->orderBy('created_at', 'desc')->get();
        return response()->json(['data' => $jobs]);
    }

    public function deleteJob($id)
    {
        $job = Job::find($id);
        if ($job) {
            $job->delete();
            return response()->json(['message' => 'Lowongan berhasil dihapus Admin!']);
        }
        return response()->json(['message' => 'Job tidak ditemukan'], 404);
    }
}
