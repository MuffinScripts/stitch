<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use Illuminate\Routing\Controller; // ✅ ensures middleware() works

class BranchController extends Controller
{
    public function __construct()
    {
        // ✅ Admin-only protection inside controller
        $this->middleware(function ($request, $next) {
            if (auth()->check() && auth()->user()->role === 'admin') {
                return $next($request);
            }

            abort(403, 'Access denied. Only admins can manage branches.');
        });
    }

    // ✅ List all branches (users with role 'branch')
    public function index()
    {
        $branches = User::where('role', 'branch')->get();
        return view('branches.index', compact('branches'));
    }

    // ✅ Show form to create new branch
    public function create()
    {
        return view('branches.create');
    }

    // ✅ Store a new branch user
    public function store(Request $request)
    {
        $data = $request->validate([
            'branch_name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'branch',
            'branch_name' => $data['branch_name'],
        ]);

        return redirect()->route('branches.index')->with('success', 'Branch created successfully.');
    }

    // ✅ Edit form
    public function edit(User $branch)
    {
        return view('branches.edit', compact('branch'));
    }

    // ✅ Update branch details
    public function update(Request $request, User $branch)
    {
        $data = $request->validate([
            'branch_name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $branch->id,
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $branch->update(array_merge($data, ['role' => 'branch']));

        return redirect()->route('branches.index')->with('success', 'Branch updated successfully.');
    }

    // ✅ Delete branch
    public function destroy(User $branch)
    {
        $branch->delete();

        return redirect()->route('branches.index')->with('success', 'Branch deleted successfully.');
    }
}
