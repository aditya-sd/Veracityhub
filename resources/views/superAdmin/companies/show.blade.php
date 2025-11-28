@extends('layouts.admin')

@section('title', 'Company Details')

@push('styles')
<style>
    .card-soft {
        transition: all 0.25s ease;
    }

    .card-soft:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        border-color: #e5e7eb;
    }
</style>
@endpush

@section('content')

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <h2 class="fw-bold mb-0">Company Details</h2>
</div>

<div class="row g-3">

    <!-- Usage Summary -->
    <div class="col-md-6">
        <div class="card card-soft p-3 h-100">
            <h5 class="text-muted mb-2">Usage Summary</h5>
            <div class="tiny text-muted">Mock UI section...</div>
        </div>
    </div>

    <!-- API Keys -->
    <div class="col-md-6">
        <div class="card card-soft p-3 h-100">
            <h5 class="text-muted mb-2">API Keys</h5>
            <div class="tiny text-muted">Mock UI section...</div>
        </div>
    </div>

    <!-- Product Config -->
    <div class="col-md-6">
        <div class="card card-soft p-3 h-100">
            <h5 class="text-muted mb-2">Product Config</h5>
            <div class="tiny text-muted">Mock UI section...</div>
        </div>
    </div>

    <!-- Billing Summary -->
    <div class="col-md-6">
        <div class="card card-soft p-3 h-100">
            <h5 class="text-muted mb-2">Billing Summary</h5>
            <div class="tiny text-muted">Mock UI section...</div>
        </div>
    </div>

</div>

@endsection
