@props([
    'type' => 'info', // 'success', 'danger', 'warning', 'info'
    'dismissible' => true,
])

<style>
    .alert-success {
        background-color: #12a648;
        border-color:  #12a648;
    }
</style>

@php
    $bgColors = [
        'success' => 'alert-success text-white',
        'danger' => 'bg-danger text-white',
        'warning' => 'bg-warning text-dark',
        'info' => 'bg-info text-dark',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'alert ' . ($bgColors[$type] ?? 'bg-info text-dark') . ($dismissible ? ' alert-dismissible fade show' : '')]) }} role="alert">
    {{ $slot }}

    @if ($dismissible)
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    @endif
</div>
