@extends('layouts.admin')

@section('title', 'Manage Featured Artisans')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Featured Artisans Management</h1>
                    <p class="text-muted">Manage the artisans featured on the homepage</p>
                </div>
                <a href="{{ route('admin.artisans.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add New Artisan
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Artisans Table -->
            <div class="card shadow">
                <div class="card-body">
                    @if($artisans->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th style="width: 80px;">Photo</th>
                                        <th>Name</th>
                                        <th>Specialty</th>
                                        <th>Location</th>
                                        <th>Experience</th>
                                        <th>Products</th>
                                        <th>Status</th>
                                        <th>Order</th>
                                        <th style="width: 120px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($artisans as $artisan)
                                    <tr>
                                        <td>
                                            <img src="{{ $artisan->profile_photo_url }}" 
                                                 alt="{{ $artisan->name }}"
                                                 class="rounded-circle" 
                                                 style="width: 50px; height: 50px; object-fit: cover;">
                                        </td>
                                        <td>
                                            <div class="fw-bold">{{ $artisan->name }}</div>
                                            <small class="text-muted">{{ $artisan->slug }}</small>
                                        </td>
                                        <td>{{ $artisan->specialty }}</td>
                                        <td>{{ $artisan->location }}</td>
                                        <td>{{ $artisan->experience }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ $artisan->product_count }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $artisan->is_active ? 'success' : 'secondary' }}">
                                                {{ $artisan->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>{{ $artisan->sort_order }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('artisan.profile', $artisan->slug) }}" 
                                                   class="btn btn-sm btn-outline-primary"
                                                   title="View Profile"
                                                   target="_blank">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.artisans.edit', $artisan) }}" 
                                                   class="btn btn-sm btn-outline-warning"
                                                   title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.artisans.destroy', $artisan) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Are you sure you want to delete this artisan?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-outline-danger"
                                                            title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-users fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">No Featured Artisans</h4>
                            <p class="text-muted">Add artisans to showcase on the homepage</p>
                            <a href="{{ route('admin.artisans.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Add First Artisan
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection