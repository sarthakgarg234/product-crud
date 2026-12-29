@extends('layouts.app')

@section('title', __('Users'))

@section('content')
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-0">{{ __('Users') }}</h2>
        <p class="text-muted mb-0">{{ __('Everyone who can log in to this app') }}</p>
    </div>

    <div class="d-flex flex-column flex-sm-row gap-2">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control" placeholder="{{ __('Search name or email...') }}">
            <select name="role" class="form-select" style="max-width: 140px;" onchange="this.form.submit()">
                <option value="">{{ __('All roles') }}</option>
                <option value="admin" @selected(request('role') === 'admin')>{{ __('Admins') }}</option>
                <option value="user"  @selected(request('role') === 'user')>{{ __('Users') }}</option>
            </select>
            <button class="btn btn-primary"><i class="bi bi-search"></i></button>
        </form>

        <a href="{{ route('users.create') }}" class="btn btn-primary text-nowrap">
            <i class="bi bi-person-plus"></i> {{ __('Add User') }}
        </a>
    </div>
</div>

<div class="card app-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">{{ __('User') }}</th>
                    <th>{{ __('Role') }}</th>
                    <th class="d-none d-md-table-cell">{{ __('Status') }}</th>
                    <th class="d-none d-md-table-cell">{{ __('Products') }}</th>
                    <th class="d-none d-lg-table-cell">{{ __('Joined') }}</th>
                    <th class="text-end pe-4">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($users as $user)
                <tr>
                    <td class="ps-4">
                        <div class="d-flex align-items-center gap-3">
                            <span class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            <div>
                                <div class="fw-semibold">
                                    {{ $user->name }}
                                    @if ($user->is(auth()->user()))
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis ms-1">{{ __('You') }}</span>
                                    @endif
                                </div>
                                <small class="text-muted">{{ $user->email }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if ($user->is_admin)
                            <span class="badge bg-primary-subtle text-primary-emphasis">{{ __('Admin') }}</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary-emphasis">{{ __('User') }}</span>
                        @endif
                    </td>
                    <td class="d-none d-md-table-cell">
                        @if ($user->email_verified_at)
                            <span class="badge bg-success-subtle text-success-emphasis">{{ __('Verified') }}</span>
                        @else
                            <span class="badge bg-warning-subtle text-warning-emphasis">{{ __('Unverified') }}</span>
                        @endif
                    </td>
                    <td class="d-none d-md-table-cell">
                        <a href="{{ route('products.index', ['owner' => $user->id]) }}" class="fw-semibold" style="text-decoration: none;">
                            {{ $productCounts[$user->id] ?? 0 }}
                        </a>
                    </td>
                    <td class="d-none d-lg-table-cell text-muted">{{ $user->created_at->translatedFormat('d M Y') }}</td>
                    <td class="text-end pe-4 text-nowrap">
                        <a href="{{ route('users.show', $user) }}" class="btn btn-sm btn-outline-secondary" title="{{ __('View') }}">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary" title="{{ __('Edit') }}">
                            <i class="bi bi-pencil"></i>
                        </a>

                        @if ($user->is(auth()->user()))
                            <button class="btn btn-sm btn-outline-danger" disabled title="{{ __('You can\'t delete yourself') }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        @else
                            <form action="{{ route('users.destroy', $user) }}" method="POST"
                                  class="js-confirm-delete d-inline"
                                  data-text="{{ __('":p0" and all their products and categories will be permanently deleted.', ['p0' => $user->name]) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-people fs-1 d-block mb-2"></i>
                        {{ __('No users found.') }}
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 mt-4">
    <small class="text-muted">
        @if ($users->total() > 0)
            {{ __('Showing :p0-:p1 of :p2 users', ['p0' => $users->firstItem(), 'p1' => $users->lastItem(), 'p2' => $users->total()]) }}
        @endif
    </small>
    {{ $users->links() }}
</div>
@endsection