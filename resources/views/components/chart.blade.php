@props([
    'id' => 'chart',
    'type' => 'line',
    'height' => '300px',
    'data' => [],
    'options' => []
])

<div class="chart-container" style="height: {{ $height }};">
    <canvas id="{{ $id }}"></canvas>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('{{ $id }}').getContext('2d');
    
    const defaultOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top',
            },
            title: {
                display: false,
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.1)'
                }
            },
            x: {
                grid: {
                    color: 'rgba(0, 0, 0, 0.1)'
                }
            }
        }
    };
    
    const config = {
        type: '{{ $type }}',
        data: @json($data),
        options: { ...defaultOptions, ...@json($options) }
    };
    
    new Chart(ctx, config);
});
</script>
@endpush

