@extends('frontend.layouts.app')

@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="content-page-header mt-3 d-flex justify-content-between align-items-center">
                <h5>Vendor Transaction History</h5>
                <a href="{{ route('purchase.index') }}" class="btn btn-secondary btn-sm">Back</a>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <small class="text-muted d-block">Vendor</small>
                        <strong>{{ $vendor->name ?? 'N/A' }}</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block">Total Purchase</small>
                        <strong>{{ number_format((float) $summary['total_purchase'], 2) }}</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block">Total Paid (Purchase)</small>
                        <strong>{{ number_format((float) $summary['total_paid'], 2) }}</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block">Current Due</small>
                        <strong class="text-danger">{{ number_format((float) $summary['current_due'], 2) }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h6 class="mb-3">Ledger</h6>
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Reference</th>
                                <th>Description</th>
                                <th>Payment Method</th>
                                <th class="text-end">Debit</th>
                                <th class="text-end">Credit</th>
                                <th class="text-end">Running Due</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($entries as $entry)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($entry['date'])->format('Y-m-d') }}</td>
                                    <td>{{ $entry['reference'] }}</td>
                                    <td>
                                        {{ Str::limit($entry['description'], 22) }}
                                        @if (!empty($entry['note']))
                                            <div class="small text-muted mt-1">{{ $entry['note'] }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        @if (!empty($entry['payment_method']))
                                            {{ ucfirst(str_replace('_', ' ', $entry['payment_method'])) }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-end">{{ number_format((float) $entry['debit'], 2) }}</td>
                                    <td class="text-end">{{ number_format((float) $entry['credit'], 2) }}</td>
                                    <td class="text-end fw-semibold">{{ number_format((float) $entry['running_due'], 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No transaction history found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
