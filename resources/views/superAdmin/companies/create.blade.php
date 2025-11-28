@extends('layouts.admin')

@section('title', 'Create Company')

@push('styles')
<style>
    /* Light placeholder color */
    ::placeholder {
        color: #9ca3af !important; /* light gray */
        opacity: 1 !important;
    }

    /* For Safari & Firefox */
    :-ms-input-placeholder {
        color: #9ca3af !important;
    }
    ::-ms-input-placeholder {
        color: #9ca3af !important;
    }
    ::-webkit-input-placeholder {
        color: #9ca3af !important;
    }
</style>
@endpush

@section('content')
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <h2 class="fw-bold mb-0">Create Company</h2>
</div>

<div class="card card-soft p-4">
    <form id="createCompanyForm">

        <div class="mb-3">
            <label class="tiny text-muted">Company Name</label>
            <input type="text" class="form-control" placeholder="Enter company name" required>
        </div>

        <div class="mb-3">
            <label class="tiny text-muted">Domain (Optional)</label>
            <input type="text" class="form-control" placeholder="Enter company domain">
        </div>

        <div class="mb-3">
            <label class="tiny text-muted">Plan</label>
            <select class="form-select">
                <option>Free</option>
                <option>Basic</option>
                <option>Pro</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="tiny text-muted">Starting Balance</label>
            <input type="number" min="0" class="form-control" placeholder="Enter starting balance" required>
        </div>

        <div class="mb-3">
            <label class="tiny text-muted">Primary Admin Email</label>
            <input type="email" class="form-control" placeholder="Enter primary admin email" required>
        </div>

        <button class="btn btn-success px-4">Create</button>
    </form>
</div>
@endsection
