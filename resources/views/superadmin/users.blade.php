@extends('adminlte::page')

@section('title', 'Kelola Role User')

@section('css')
<style>
.sidebar-light-primary .nav-sidebar .nav-link.active {
    background-color: rgba(0, 123, 255, 0.12) !important;
    color: #007bff !important;
    box-shadow: none !important;
}

.sidebar-light-primary .nav-sidebar .nav-item.menu-open > .nav-link {
    background-color: rgba(0, 123, 255, 0.12) !important;
    color: #007bff !important;
    box-shadow: none !important;
}

.sidebar-light-primary .nav-treeview .nav-link.active {
    background-color: rgba(0, 123, 255, 0.08) !important;
    color: #007bff !important;
}

.sidebar-light-primary .nav-sidebar .nav-link:hover,
.sidebar-light-primary .nav-treeview .nav-link:hover {
    background-color: rgba(0, 123, 255, 0.08) !important;
    color: #007bff !important;
}
</style>
@stop

@section('content_header')
    <h1>Kelola Role User</h1>
@stop

@section('content')
<div class="card">

    <div class="card-header">
        <h3 class="card-title">Daftar User</h3>
        <div class="card-tools">
            <span class="badge badge-danger">Super Admin</span>
        </div>
    </div>

    <div class="card-body pb-0">
        <form action="{{ route('superadmin.users') }}" method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control"
                    placeholder="Cari nama atau email..."
                    value="{{ request('search') }}">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
            </div>
        </form>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
        </div>
        @endif
    </div>

    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Bergabung</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $key => $user)
                <tr>
                    <td>{{ $users->firstItem() + $key }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>

                    {{-- ROLE --}}
                    <td>
                        @if($user->hasRole('super_admin'))
                            <span class="badge badge-danger">Super Admin</span>
                        @elseif($user->hasRole('admin'))
                            <span class="badge badge-primary">Admin</span>
                        @else
                            <span class="badge badge-secondary">Customer</span>
                        @endif
                    </td>

                    <td>{{ $user->created_at->format('d M Y') }}</td>

                    {{-- AKSI --}}
                    <td>
                        @if($user->hasRole('super_admin'))
                            <span class="text-muted">—</span>
                        @else

                            {{-- JADIKAN ADMIN --}}
                            @if($user->hasRole('customer'))
                            <form action="{{ route('superadmin.promote', $user->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-primary btn-sm">
                                    Jadikan Admin
                                </button>
                            </form>
                            @endif

                            {{-- TURUNKAN JADI CUSTOMER --}}
                            @if($user->hasRole('admin'))
                            <form action="{{ route('superadmin.demote', $user->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-warning btn-sm">
                                    Jadikan Customer
                                </button>
                            </form>
                            @endif

                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Data tidak ditemukan</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    @if($users->hasPages())
    <div class="card-footer">
        {{ $users->links() }}
    </div>
    @endif

</div>
@stop