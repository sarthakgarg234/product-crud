<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->search, fn ($q, $s) => $q->where(fn ($w) => $w
            ->where('name', 'like', "%{$s}%")
            ->orWhere('email', 'like', "%{$s}%")))
            ->when($request->role === 'admin', fn ($q) => $q->where('is_admin', true))
            ->when($request->role === 'user', fn ($q) => $q->where('is_admin', false))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // 'owner' scope hatana zaroori hai, warna sirf admin ke apne products ginte
        $productCounts = Product::withoutGlobalScope('owner')
            ->whereIn('user_id', $users->pluck('id'))
            ->selectRaw('user_id, count(*) as total')
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        return view('users.index', compact('users', 'productCounts'));
    }

    public function show(User $user)
    {
        $stats = [
            'products'   => Product::withoutGlobalScope('owner')->where('user_id', $user->id)->count(),
            'trashed'    => Product::withoutGlobalScope('owner')->onlyTrashed()->where('user_id', $user->id)->count(),
            'categories' => Category::withoutGlobalScope('owner')->where('user_id', $user->id)->count(),
        ];

        $activities = Activity::withoutGlobalScope('owner')->where('user_id', $user->id)->latest('created_at')->latest('id')->limit(8)->get();

        return view('users.show', compact('user', 'stats', 'activities'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $user = new User();
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->password = $data['password']; // model apne aap hash kar deta hai
        $user->is_admin = $request->boolean('is_admin');
        $user->email_verified_at = $request->boolean('verified') ? now() : null;
        $user->save();

        // Verified nahi mark kiya to user ko verification email bhej do
        $mailFailed = false;
        if ($user->email_verified_at === null) {
            try {
                $user->sendEmailVerificationNotification();
            } catch (\Throwable $e) {
                report($e);
                $mailFailed = true;
            }
        }

        Activity::log('user.created', null, [
            'new' => [
                'name'  => $user->name,
                'email' => $user->email,
                'role'  => $user->is_admin ? 'Admin' : 'User',
            ],
        ], 'Created user "' . $user->name . '"');

        return redirect()->route('users.index')->with(
            $mailFailed ? 'error' : 'success',
            $mailFailed
                ? __('User created, but the verification email could not be sent.')
                : __('User created successfully.')
        );
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $makeAdmin = $request->boolean('is_admin');

        // Apna admin access khud hata kar lockout na ho
        if ($user->is($request->user()) && ! $makeAdmin) {
            return back()
                ->withErrors(['is_admin' => __('You cannot remove your own administrator access.')])
                ->withInput();
        }

        $snapshot = fn (User $u) => [
            'name'     => $u->name,
            'email'    => $u->email,
            'role'     => $u->is_admin ? 'Admin' : 'User',
            'verified' => $u->email_verified_at ? 'Yes' : 'No',
        ];

        $before = $snapshot($user);

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->is_admin = $makeAdmin;
        $user->email_verified_at = $request->boolean('verified')
            ? ($user->email_verified_at ?? now())
            : null;

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        $changed = array_diff_assoc($snapshot($user), $before);
        if (! empty($data['password'])) {
            $changed['password'] = 'changed';
        }

        if ($changed) {
            Activity::log('user.updated', null, [
                'old' => Arr::only($before, array_keys($changed)),
                'new' => $changed,
            ], 'Updated user "' . $user->name . '"');
        }

        return redirect()->route('users.index')->with('success', __('User updated successfully.'));
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->with('error', __('You cannot delete your own account here.'));
        }

        // Product images disk se hatao (DB rows cascade se apne aap jayengi)
        Product::withoutGlobalScope('owner')->withTrashed()
            ->where('user_id', $user->id)
            ->get()
            ->each(function ($product) {
                $paths = $product->images()->pluck('path')->push($product->image)->filter()->unique();
                foreach ($paths as $path) {
                Storage::disk('public')->delete($path);
            }
        });

        $name = $user->name;
        $user->delete();

        Activity::log('user.deleted', null, [], 'Deleted user "' . $name . '"');

        return redirect()->route('users.index')->with('success', __('User deleted.'));
    }
}