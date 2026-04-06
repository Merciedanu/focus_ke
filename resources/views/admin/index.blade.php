@extends('layouts.admin')

@section('title', 'Manage Orders')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Orders</h3>
                </div>

                <div class="card-body">
                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        {{ session('success') }}
                    </div>
                    @endif

                    <!-- Status Tabs -->
                    <ul class="nav nav-tabs mb-3">
                        <li class="nav-item">
                            <a class="nav-link {{ !request('status') ? 'active' : '' }}"
                                href="{{ route('admin.orders.index') }}">
                                All Orders
                                <span class="badge badge-secondary">{{ array_sum($statusCounts) }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request('status') == 'pending' ? 'active' : '' }}"
                                href="{{ route('admin.orders.index', ['status' => 'pending']) }}">
                                Pending
                                <span class="badge badge-warning">{{ $statusCounts['pending'] }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request('status') == 'approved' ? 'active' : '' }}"
                                href="{{ route('admin.orders.index', ['status' => 'approved']) }}">
                                Approved
                                <span class="badge badge-info">{{ $statusCounts['approved'] }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request('status') == 'processing' ? 'active' : '' }}"
                                href="{{ route('admin.orders.index', ['status' => 'processing']) }}">
                                Processing
                                <span class="badge badge-primary">{{ $statusCounts['processing'] }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request('status') == 'ready_for_pickup' ? 'active' : '' }}"
                                href="{{ route('admin.orders.index', ['status' => 'ready_for_pickup']) }}">
                                Ready for Pickup
                                <span class="badge badge-success">{{ $statusCounts['ready_for_pickup'] }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request('status') == 'delivered' ? 'active' : '' }}"
                                href="{{ route('admin.orders.index', ['status' => 'delivered']) }}">
                                Delivered
                                <span class="badge badge-success">{{ $statusCounts['delivered'] }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request('status') == 'cancelled' ? 'active' : '' }}"
                                href="{{ route('admin.orders.index', ['status' => 'cancelled']) }}">
                                Cancelled
                                <span class="badge badge-danger">{{ $statusCounts['cancelled'] }}</span>
                            </a>
                        </li>
                    </ul>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Date</th>
                                    <th>Total</th>
                                    <th>Paid</th>
                                    <th>Status</th>
                                    <th>Payment</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $order)
                                <tr>
                                    <td>
                                        <strong>{{ $order->order_number }}</strong>
                                    </td>
                                    <td>
                                        {{ $order->user->first_name }} {{ $order->user->last_name }}
                                        <br>
                                        <small class="text-muted">{{ $order->user->email }}</small>
                                    </td>
                                    <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                                    <td>KSh {{ number_format($order->total_amount, 2) }}</td>
                                    <td>KSh {{ number_format($order->paid_amount, 2) }}</td>
                                    <td>
                                        <span class="badge {{ Helpers::getOrderStatusBadge($order->order_status) }}">
                                            {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge {{ Helpers::getPaymentStatusBadge($order->payment_status) }}">
                                            {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $order) }}"
                                            class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                        <p>No orders found</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $orders->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection