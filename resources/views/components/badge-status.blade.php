@props(['status'])

@php
    $status = strtolower($status);

    $map = [
        'active' => 'success',
        'publish' => 'success',
        'unpublish' => 'danger',
        'paid' => 'success',
        'inactive' => 'danger',
        'unpaid' => 'warning',
        'pending' => 'warning',
        'cancel' => 'danger',
    ];

    $badgeColor = $map[$status] ?? 'secondary';
@endphp

<div {{ $attributes->merge(['class' => "badge bg-$badgeColor"]) }}>
    {{ ucfirst(tr($status)) }}
</div>
