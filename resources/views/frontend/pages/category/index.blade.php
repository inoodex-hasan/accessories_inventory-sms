@extends('frontend.layouts.app')
@section('content')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
            border-color: transparent transparent #888 transparent;
            border-width: 0 !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow b {
            border-color: #888 transparent transparent transparent;
            border-style: solid;
            border-width: 0 !important;
            height: 0;
            left: 50%;
            margin-left: -4px;
            margin-top: -2px;
            position: absolute;
            top: 50%;
            width: 0;
        }
    </style>

    <div class="content container-fluid">

        <div class="row justify-content-center">
            <div class="col-sm-12">
                <!-- Page Header -->
                <div class="page-header">
                    <div class="content-page-header d-flex justify-content-between align-items-center">
                        <h5>Categories</h5>
                        <div class="list-btn">
                            <ul class="filter-list mb-0">
                                <li>
                                    <a class="btn btn-primary" href="{{ route('categories.create') }}">
                                        <i class="fa fa-plus-circle me-2"></i> Add Category
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Category Table -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card-table">
                            <div class="card-body">
                                <!-- Filter Section -->
                                <form method="GET" action="{{ route('categories.index') }}" class="mb-3">
                                    <div class="row align-items-end">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Search</label>
                                                <input type="text" name="search" class="form-control" 
                                                       placeholder="Search by name or description" 
                                                       value="{{ request('search') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Status</label>
                                                <select name="status" class="form-control">
                                                    <option value="">All Status</option>
                                                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Active</option>
                                                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <button type="submit" class="btn btn-primary w-100">
                                                    <i class="fas fa-filter me-1"></i> Filter
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <a href="{{ route('categories.index') }}" class="btn btn-secondary w-100">
                                                    <i class="fas fa-redo me-1"></i> Reset
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <!-- End Filter Section -->

                                <div class="table-fluid">
                                    <table class="table table-center table-hover">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>SL.</th>
                                                <th>Name</th>
                                                <th>Description</th>
                                                <th>Status</th>
                                                <th class="no-sort">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($categories as $category)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $category->name }}</td>
                                                    <td>{{ Str::limit($category->description, 50) ?? 'N/A' }}</td>
                                                    <td>
                                                        @if ($category->status)
                                                            <span class="badge bg-success">Active</span>
                                                        @else
                                                            <span class="badge bg-danger">Inactive</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="dropdown dropdown-action">
                                                            <a href="#" class="btn-action-icon"
                                                                data-bs-toggle="dropdown">
                                                                <i class="fas fa-ellipsis-v"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <ul>
                                                                    <li>
                                                                        <a class="dropdown-item" data-bs-toggle="modal"
                                                                            data-bs-target="#edit-category-modal{{ $category->id }}">
                                                                            <i class="far fa-edit me-2"></i>Edit
                                                                        </a>
                                                                    </li>
                                                                    <li>
                                                                        <a onclick="if(confirm('Are you sure?')) document.getElementById('deleteForm{{ $category->id }}').submit();"
                                                                            class="dropdown-item" href="javascript:void(0)">
                                                                            <i class="far fa-trash-alt me-2"></i>Delete
                                                                        </a>
                                                                        <form id="deleteForm{{ $category->id }}"
                                                                            method="POST"
                                                                            action="{{ route('categories.destroy', $category->id) }}"
                                                                            style="display: none;">
                                                                            @csrf
                                                                            @method('DELETE')
                                                                        </form>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <!-- Modal: Edit Category -->
                                                <div id="edit-category-modal{{ $category->id }}" class="modal fade"
                                                    tabindex="-1" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-body">
                                                                <form method="POST"
                                                                    action="{{ route('categories.update', $category->id) }}">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Category Name <span
                                                                                class="text-danger">*</span></label>
                                                                        <input type="text" name="name"
                                                                            class="form-control"
                                                                            value="{{ $category->name }}" required>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Description</label>
                                                                        <textarea name="description" class="form-control" rows="3">{{ $category->description }}</textarea>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Status</label>
                                                                        <select name="status" class="form-select" required>
                                                                            <option value="1"
                                                                                {{ $category->status == 1 ? 'selected' : '' }}>
                                                                                Active</option>
                                                                            <option value="0"
                                                                                {{ $category->status == 0 ? 'selected' : '' }}>
                                                                                Inactive</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <button type="submit"
                                                                            class="btn btn-primary">Update</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endsection
