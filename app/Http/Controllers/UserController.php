<?php 
namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{
public function index()
{
    $users = User::where('role', 'branch')->get(); // show only branches
    return view('users.index', compact('users'));
}

public function create()
{
    return view('users.create');
}

public function store(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:6|confirmed',
        'branch_name' => 'required|string|max:255',
    ]);

    User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
        'role' => 'branch',
        'branch_name' => $data['branch_name'],
    ]);

    return redirect()->route('users.index')->with('success', 'Branch manager created.');
}

public function edit(User $user)
{
    return view('users.edit', compact('user'));
}

public function update(Request $request, User $user)
{
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'password' => 'nullable|string|min:6|confirmed',
        'branch_name' => 'required|string|max:255',
    ]);

    if (!empty($data['password'])) {
        $data['password'] = Hash::make($data['password']);
    } else {
        unset($data['password']);
    }

    $user->update($data);

    return redirect()->route('users.index')->with('success', 'Branch manager updated.');
}

public function destroy(User $user)
{
    $user->delete();

    return redirect()->route('users.index')->with('success', 'Branch manager deleted.');
}
}