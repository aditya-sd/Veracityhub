@extends('layouts.app')

@section('content')
    <div class="container-fluid px-4">
        <x-helpers.alert type="success">
            Alert message here.
        </x-helpers.alert>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-white fw-bold mb-0 d-none d-md-block">
                Dashboard
            </h2>

            <div class="col-12 col-md-auto">
                <form method="GET" action="{{ route('dashboard.index') }}">
                    <div class="input-group w-100">
                        <input id="filterDateRange" type="text" name="filter_range"
                               class="form-control bg-dark text-white border-secondary"
                               value="{{ request('filter_range') }}"
                               placeholder="Select a date range" autocomplete="off">
                        <span class="input-group-text bg-dark text-white border-secondary">
                            <i class="bi bi-calendar"></i>
                        </span>
                    </div>
                </form>
            </div>

        </div>

        <div class="row mb-4 text-white g-3">
            <div class="col-6 col-md-6 col-lg-3">
                <div class="card bg-dark border-0 p-3 shadow-sm h-100">
                    <div class="text-white small">New Matches</div>
                    <div class="h4 text-white">5,097</div>
                    <div class="text-success small">+33.45%</div>
                </div>
            </div>
            <div class="col-6 col-md-6 col-lg-3">
                <div class="card bg-dark border-0 p-3 shadow-sm h-100">
                    <div class="text-white small">Soft Pulls</div>
                    <div class="h4 text-white">47,403</div>
                    <div class="text-danger small">-11.24%</div>
                </div>
            </div>
            <div class="col-6 col-md-6 col-lg-3">
                <div class="card bg-dark border-0 p-3 shadow-sm h-100">
                    <div class="text-white small">Phone Verifies</div>
                    <div class="h4 text-white">25.81%</div>
                    <div class="text-success small">+62.52%</div>
                </div>
            </div>
            <div class="col-6 col-md-6 col-lg-3">
                <div class="card bg-dark border-0 p-3 shadow-sm h-100">
                    <div class="text-white small">Auto Recharge</div>
                    <div class="h4 text-white">
                        <span class="badge bg-success" id="rechargeBadge" role="button">Enabled</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 pb-4">
            <div class="col-md-8 d-flex">
                <div class="w-100 fixed-height-card">
                    @include('components.usage-graph')
                </div>
            </div>
            <div class="col-md-4 d-flex">
                <div class="w-100 fixed-height-card">
                    @include('components.valid-phone-gauge')
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4 d-flex">
                <div class="w-100 fixed-height-card">
                    @include('components.account-summary')
                </div>
            </div>
            <div class="col-md-4 d-flex">
                <div class="w-100 fixed-height-card">
                    @include('components.activity-feed')
                </div>
            </div>
            <div class="col-md-4 d-flex">
                <div class="w-100 fixed-height-card">
                    @include('components.usage-stats')
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            $('#rechargeBadge').on('click', function () {
                const enabled = $(this).text().toLowerCase().includes('enabled');
                if (enabled) {
                    $(this).removeClass('bg-success').addClass('bg-secondary').text('Click to Enable');
                } else {
                    $(this).removeClass('bg-secondary').addClass('bg-success').text('Enabled');
                }
            });
        });
    </script>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                flatpickr("#filterDateRange", {
                    mode: "range",
                    dateFormat: "Y-m-d",       // what gets submitted
                    altInput: true,
                    altFormat: "M d",          // what is shown to the user
                    defaultDate: @json(explode(' to ', request('filter_range'))),
                    onClose: function(selectedDates, dateStr, instance) {
                        if (dateStr) {
                            instance.input.form.submit();
                        }
                    }
                });
            });
        </script>
    @endpush

@endsection
