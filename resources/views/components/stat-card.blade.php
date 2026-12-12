@props(['label', 'value', 'color' => 'var(--text-primary)'])

<div class="card" style="padding: 1.25rem;">
    <div class="info-label">
        {{ $label }}
    </div>
    <div class="tabular-nums" style="font-size: 2rem; font-weight: 800; color: {{ $color }}; margin-top: 0.5rem; line-height: 1;">
        {{ $value }}
    </div>
</div>
