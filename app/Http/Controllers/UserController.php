<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class UserController extends Controller
{
    use AuthorizesRequests;

    /**
     * Apply middleware to controller methods
     */
    public function __construct()
    {
        // Require authentication for all methods
        $this->middleware('auth');
        
        // Admin-only methods
        $this->middleware('can:manage-users')->except(['profile', 'updateProfile', 'show']);
    }

    /**
     * Display a listing of users
     */
    public function index(Request $request)
    {
        $request->validate([
            'role' => 'nullable|in:admin,dosen,mahasiswa',
            'search' => 'nullable|string|max:255'
        ]);

        $query = User::query();
        
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nim_nip', 'like', "%{$search}%");
            });
        }
        
        $users = $query->orderBy('created_at', 'desc')
                       ->paginate(20)
                       ->withQueryString();
        
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|max:255',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,dosen,mahasiswa',
            'nim_nip' => 'required|string|max:50|unique:users,nim_nip'
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'nim_nip' => $validated['nim_nip']
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'User created successfully');
    }

    /**
     * Display the specified user
     */
    public function show($id)
    {
        $user = User::findOrFail($id);
        
        // Allow viewing own profile or admin viewing any
        if (Auth::id() !== $user->id && Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        
        // Load relationships based on role
        $relationships = $this->getUserRelationships($user);
        if (!empty($relationships)) {
            $user->load($relationships);
        }
        
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the user
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id)
            ],
            'role' => 'required|in:admin,dosen,mahasiswa',
            'nim_nip' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users')->ignore($user->id)
            ],
            'password' => 'nullable|string|min:8|confirmed'
        ]);

        // Update user data
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        $user->nim_nip = $validated['nim_nip'];

        // Only update password if provided
        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('users.index')
            ->with('success', 'User updated successfully');
    }

    /**
     * Remove the specified user
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Prevent deleting yourself
        if ($user->id === Auth::id()) {
            return redirect()
                ->route('users.index')
                ->with('error', 'You cannot delete your own account');
        }
        
        $user->delete();
        
        return redirect()
            ->route('users.index')
            ->with('success', 'User deleted successfully');
    }

    /**
     * Display the user's profile
     */
    public function profile()
    {
        /** @var User $user */
        $user = Auth::user();
        
        // Load relationships based on role
        $relationships = $this->getUserRelationships($user);
        if (!empty($relationships)) {
            $user->load($relationships);
        }
        
        return view('users.profile', compact('user'));
    }

    /**
     * Update the user's profile
     */
    public function updateProfile(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id)
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'current_password' => 'required_with:password'
        ]);

        // Verify current password if changing password
        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()
                    ->withErrors(['current_password' => 'Current password is incorrect'])
                    ->withInput();
            }
        }

        // Update user data
        $user->name = $validated['name'];
        $user->email = $validated['email'];

        // Update password if provided
        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('profile')
            ->with('success', 'Profile updated successfully');
    }

    /**
     * Change user status (activate/deactivate)
     */
    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        
        // Prevent deactivating yourself
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot deactivate your own account');
        }
        
        // Toggle status (uncomment when is_active column exists)
        // $user->is_active = !$user->is_active;
        // $user->save();
        
        return back()->with('success', 'User status updated successfully');
    }

    /**
     * Get relationships to load based on user role
     */
    private function getUserRelationships(User $user): array
    {
        return match($user->role) {
            'dosen' => ['coursesAsInstructor'],
            'mahasiswa' => ['enrollments.course'],
            default => []
        };
    }
}