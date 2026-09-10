<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Menu User Management - List Users & Filter by Role / Department
     */
    public function index(Request $request)
    {
        $query = User::with('department')->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->input('department_id'));
        }

        $users = $query->paginate(15)->withQueryString();
        $departments = Department::where('is_active', true)->get();

        $roleStats = [
            'superadmin' => User::where('role', 'superadmin')->count(),
            'admin' => User::where('role', 'admin')->count(),
            'dinas' => User::where('role', 'dinas')->count(),
            'operator' => User::where('role', 'operator')->count(),
            'pimpinan' => User::where('role', 'pimpinan')->count(),
            'auditor' => User::where('role', 'auditor')->count(),
        ];

        return view('users.index', compact('users', 'departments', 'roleStats'));
    }

    /**
     * Store new User / Officer account
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:superadmin,admin,dinas,operator,pimpinan,auditor',
            'department_id' => 'nullable|exists:departments,id',
            'phone' => 'nullable|string|max:30',
            'telegram_chat_id' => 'nullable|string|max:50',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'department_id' => $validated['role'] === 'dinas' ? $validated['department_id'] : null,
            'phone' => $validated['phone'] ?? null,
            'telegram_chat_id' => $validated['telegram_chat_id'] ?? null,
            'is_active' => true,
        ]);

        return redirect()->back()->with('success', "Akun pengguna [{$validated['name']}] berhasil ditambahkan.");
    }

    /**
     * Update existing User account & Role
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:superadmin,admin,dinas,operator,pimpinan,auditor',
            'department_id' => 'nullable|exists:departments,id',
            'phone' => 'nullable|string|max:30',
            'telegram_chat_id' => 'nullable|string|max:50',
            'is_active' => 'boolean',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'department_id' => $validated['role'] === 'dinas' ? $validated['department_id'] : null,
            'phone' => $validated['phone'] ?? null,
            'telegram_chat_id' => $validated['telegram_chat_id'] ?? null,
            'is_active' => $request->has('is_active') ? true : false,
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->back()->with('success', "Data akun pengguna [{$user->name}] berhasil diperbarui.");
    }

    /**
     * Toggle Active Status of User
     */
    public function toggleActive(User $user)
    {
        $user->is_active = ! $user->is_active;
        $user->save();

        $statusText = $user->is_active ? 'Diaktifkan' : 'Dinonaktifkan';

        return redirect()->back()->with('success', "Status akun [{$user->name}] berhasil {$statusText}.");
    }
}
