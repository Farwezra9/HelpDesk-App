<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SetupController extends Controller
{
    public function index()
    {
        return Inertia::render('Auth/Setup', [
            'departments' => Department::all(['id', 'name'])
        ]);
    }

    public function update(Request $request)
{
    $request->validate([
        'department_id' => 'required|exists:departments,id',
        'job_title' => 'required|string|max:100',
    ]);

    $user = $request->user();
    
    $user->update([
        'department_id' => $request->department_id,
        'job_title' => $request->job_title,
    ]);

    auth()->setUser($user->fresh());
    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'user'  => redirect()->route('user.dashboard'),
        default => redirect('/'),
    };
}
}