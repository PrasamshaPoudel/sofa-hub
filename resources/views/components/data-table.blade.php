@props([
    'headers' => [],
    'data' => [],
    'actions' => true,
    'searchable' => true,
    'pagination' => true,
    'id' => 'dataTable'
])

<div class="table-container">
    @if($searchable)
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="card-title mb-0">Data Table</h5>
            </div>
            <div class="col-md-6">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search..." id="searchInput">
                    <button class="btn btn-outline-secondary" type="button">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
    
    <div class="table-responsive">
        <table class="table" id="{{ $id }}">
            <thead>
                <tr>
                    @foreach($headers as $header)
                        <th>{{ $header }}</th>
                    @endforeach
                    @if($actions)
                        <th width="150">Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @if(is_array($data) && count($data) > 0)
                    @foreach($data as $row)
                        <tr>
                            @foreach($row as $key => $value)
                                @if($key !== 'actions')
                                    <td>{!! $value !!}</td>
                                @endif
                            @endforeach
                            @if($actions && isset($row['actions']))
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        @foreach($row['actions'] as $action)
                                            <a href="{{ $action['url'] }}" 
                                               class="btn btn-{{ $action['class'] ?? 'outline' }} btn-sm"
                                               @if(isset($action['onclick']))
                                               onclick="{{ $action['onclick'] }}"
                                               @endif>
                                                <i class="{{ $action['icon'] ?? 'fas fa-eye' }}"></i>
                                            </a>
                                        @endforeach
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="{{ count($headers) + ($actions ? 1 : 0) }}" class="text-center text-muted py-4">
                            No data available
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    
    @if($pagination && $data->hasPages())
    <div class="card-footer">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Showing {{ $data->firstItem() }} to {{ $data->lastItem() }} of {{ $data->total() }} results
            </div>
            <div>
                {{ $data->links() }}
            </div>
        </div>
    </div>
    @endif
</div>

@if($searchable)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('{{ $id }}');
    const rows = table.getElementsByTagName('tr');
    
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();
            
            for (let i = 1; i < rows.length; i++) {
                const row = rows[i];
                const cells = row.getElementsByTagName('td');
                let found = false;
                
                for (let j = 0; j < cells.length; j++) {
                    const cell = cells[j];
                    if (cell) {
                        const text = cell.textContent || cell.innerText;
                        if (text.toLowerCase().indexOf(filter) > -1) {
                            found = true;
                            break;
                        }
                    }
                }
                
                row.style.display = found ? '' : 'none';
            }
        });
    }
});
</script>
@endpush
@endif
