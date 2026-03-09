@extends('frontend.layouts.app')

@section('content')
    @php
        $totalCompanies = $companies->count();
        $activeCompanies = $companies->where('is_active', true)->count();
        $defaultCompany = $companies->firstWhere('is_default', true);
    @endphp

    <div class="content container-fluid">
        <div class="page-header">
            <div class="content-page-header mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="mb-1">Company Details</h5>
                    <p class="text-muted mb-0 small">
                        Total: {{ $totalCompanies }} | Active: {{ $activeCompanies }} |
                        Default: {{ $defaultCompany ? $defaultCompany->name : 'Not set' }}
                    </p>
                </div>
                <a href="{{ route('company-details.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i> Add Company
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        @if ($companies->isEmpty())
                            <div class="text-center py-5">
                                <i class="fas fa-building text-muted mb-2" style="font-size: 26px;"></i>
                                <p class="text-muted mb-3">No company details found.</p>
                                <a href="{{ route('company-details.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus me-1"></i> Add First Company
                                </a>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 company-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 60px;">SL.</th>
                                            <th style="min-width: 220px;">Company</th>
                                            {{-- <th style="min-width: 140px;">Designation</th> --}}
                                            <th style="min-width: 130px;">Phone</th>
                                            <th style="min-width: 170px;">Email</th>
                                            <th style="min-width: 120px;">Status</th>
                                            <th style="min-width: 130px;">Default</th>
                                            <th style="min-width: 110px;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($companies as $company)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        @if ($company->photo)
                                                            <img src="{{ asset($company->photo) }}" alt="Photo"
                                                                width="40" height="40"
                                                                style="object-fit: cover; border-radius: 8px;">
                                                        @else
                                                            <div class="d-flex align-items-center justify-content-center bg-light text-muted"
                                                                style="width: 40px; height: 40px; border-radius: 8px;">
                                                                <i class="fas fa-building"></i>
                                                            </div>
                                                        @endif
                                                        <div>
                                                            <div class="fw-semibold">
                                                                {{ \Illuminate\Support\Str::limit($company->name, 40) }}
                                                            </div>
                                                            <div class="small text-muted">
                                                                {{ \Illuminate\Support\Str::limit($company->signatory_name, 35) }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                {{-- <td>{{ \Illuminate\Support\Str::limit($company->signatory_designation, 25) }}</td> --}}
                                                <td>{{ $company->phone ?? 'N/A' }}</td>
                                                <td>{{ \Illuminate\Support\Str::limit($company->email, 28) ?? 'N/A' }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $company->is_active ? 'success' : 'secondary' }}">
                                                        {{ $company->is_active ? 'Active' : 'Inactive' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if ($company->is_default)
                                                        <span class="badge bg-primary">Default</span>
                                                    @else
                                                        <form action="{{ route('company-details.set-default', $company->id) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-outline-primary py-0 px-2">
                                                                Set Default
                                                            </button>
                                                        </form>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="dropdown d-inline-block">
                                                        <button class="btn btn-sm btn-light border" type="button"
                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i class="fas fa-ellipsis-v"></i>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    href="{{ route('company-details.edit', $company->id) }}">
                                                                    <i class="far fa-edit me-2"></i>Edit
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a onclick="if (confirm('Are you sure to delete?')) { document.getElementById('companyDelete{{ $company->id }}').submit(); }"
                                                                    class="dropdown-item text-danger" href="javascript:void(0)">
                                                                    <i class="far fa-trash-alt me-2"></i>Delete
                                                                </a>
                                                                <form id="companyDelete{{ $company->id }}"
                                                                    action="{{ route('company-details.destroy', $company->id) }}"
                                                                    method="POST" style="display:none;">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                </form>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .company-table th,
        .company-table td {
            vertical-align: middle !important;
        }
    </style>
@endpush
