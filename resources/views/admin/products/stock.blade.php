@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>Current Stock: {{ $product->name }}</h4>
            </div>
            <div class="card-body">
                <div class="alert {{ $product->isLowStock() ? 'alert-warning' : 'alert-info' }}">
                    <strong>Current Quantity:</strong> {{ $product->getCurrentStock() }} units
                    <br>
                    <strong>Stock Value:</strong> @money(Helpers::calculateStockValue($product))
                    <br>
                    <strong>Low Stock Threshold:</strong> {{ $product->low_stock_threshold }} units
                    @if($product->isLowStock())
                    <br>
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong class="text-danger">LOW STOCK ALERT!</strong>
                    @endif
                </div>

                <form action="{{ route('admin.products.add-stock', $product) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Add Stock</label>
                        <input type="number" name="quantity" class="form-control" required min="1">
                        <small class="text-muted">Last restocked: @datetime($product->stock->last_restocked)</small>
                    </div>
                    <div class="form-group">
                        <label>Notes</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Stock</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>Stock Movements</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Change</th>
                                <th>Previous</th>
                                <th>New</th>
                                <th>Type</th>
                                <th>By</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stockMovements as $movement)
                            <tr>
                                <td>@datetime($movement->performed_at)</td>
                                <td class="{{ $movement->quantity_change > 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $movement->quantity_change > 0 ? '+' : '' }}{{ $movement->quantity_change }}
                                </td>
                                <td>{{ $movement->previous_stock }}</td>
                                <td>{{ $movement->new_stock }}</td>
                                <td>
                                    <span class="badge badge-secondary">{{ ucfirst($movement->movement_type) }}</span>
                                </td>
                                <td>{{ $movement->performer ? Helpers::getUserFullName($movement->performer) : 'System' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $stockMovements->links() }}
            </div>
        </div>
    </div>
</div>
@endsection