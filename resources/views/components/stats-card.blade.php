@props([
    'title' => '',
    'value' => '0',
    'change' => '0',
    'changeType' => 'positive',
    'icon' => 'fas fa-chart-line',
    'color' => 'primary'
])

<div class="stat-card {{ $color }}">
    <div class="stat-header">
        <div class="stat-title">{{ $title }}</div>
        <div class="stat-icon">
            <i class="{{ $icon }}"></i>
        </div>
    </div>
    <div class="stat-value">{{ $value }}</div>
    <div class="stat-change {{ $changeType }}">
        <i class="fas fa-arrow-{{ $changeType === 'positive' ? 'up' : 'down' }}"></i>
        {{ abs($change) }}% from last month
    </div>
</div>

