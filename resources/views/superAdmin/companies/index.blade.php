@extends('layouts.admin')

@section('title','Companies')

@push('styles')
<style>
    .companies-table .company-name {
        min-width: 240px;
        max-width: 380px;
        white-space: nowrap;
    }
</style>
@endpush

@section('content')

    <x-helpers.alert type="success" class="d-none">Placeholder</x-helpers.alert>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h2 class="fw-bold mb-0">Companies</h2>

        <a href="{{ route('superAdmin.companies.create') }}" class="btn btn-success px-4">
            + Create Company
        </a>
    </div>

    <div class="card card-soft p-3 shadow-sm companies-table">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Company</th>
                        <th>Status</th>
                        <th>Plan</th>
                        <th>Balance</th>
                        <th>Primary Admin</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="companyRows"></tbody>
            </table>
        </div>
    </div>

    <!-- Status Confirmation Modal -->
    <div class="modal fade" id="statusConfirmModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Confirm Action</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        Are you sure you want to inactive this organisation?
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" id="cancelStatus">Cancel</button>
        <button type="button" class="btn btn-danger btn-sm" id="confirmStatus">Yes, Inactive</button>
      </div>

    </div>
  </div>
    </div>


    <script src="/js/companies.js"></script>
@endsection
