<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showForm() { return view('auth.register'); }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:users',
            'password'       => 'required|min:8|confirmed',
            'school'         => 'required|string|max:255',
            'course'         => 'required|string|max:255',
            'contact_number' => 'nullable|string|max:20',
        ]);
        $user = User::create([
            'name'           => $data['name'],
            'email'          => $data['email'],
            'password'       => Hash::make($data['password']),
            'role'           => 'student',
            'school'         => $data['school'],
            'course'         => $data['course'],
            'contact_number' => $data['contact_number'] ?? null,
        ]);
        auth()->login($user);
        return redirect()->route('student.scholarships.index')
            ->with('success', 'Welcome, ' . $user->name . '!');
    }
}
