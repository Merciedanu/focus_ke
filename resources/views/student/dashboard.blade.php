@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Welcome, {{ Helpers::getUserFullName(auth()->user()) }}!</h4>
                    <small>Registration #: {{ auth()->user()->registration_number }}</small>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="alert alert-info">
                                <h5>Your Stats</h5>
                                <hr>
                                <p>Total Orders: <strong>{{ $totalOrders }}</strong></p>
                                <p>Total Spent: <strong>@money($totalSpent)</strong></p>
                                <p>Member Since: <strong>@date(auth()->user()->created_at)</strong></p>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <h5>Recent Orders</h5>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Order #</th>
                                            <th>Date</th>
                                            <th>Total</th>
                                            <th>Paid</th>
                                            <th>Balance</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentOrders as $order)
                                        <tr>
                                            <td>{{ $order->order_number }}</td>
                                            <td>@date($order->order_date)</td>
                                            <td>@money($order->total_amount)</td>
                                            <td>@money($order->paid_amount)</td>
                                            <td>@money(Helpers::getRemainingBalance($order->total_amount, $order->paid_amount))</td>
                                            <td>
                                                <span class="badge {{ Helpers::getOrderStatusBadge($order->order_status) }}">
                                                    {{ ucfirst($order->order_status) }}
                                                </span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    @php $stats = Helpers::getDashboardStats(); @endphp
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="alert alert-secondary">
                                <h6>System Stats</h6>
                                <div class="row">
                                    <div class="col-md-3">
                                        <small>Products: {{ $stats['total_products'] }}</small>
                                    </div>
                                    <div class="col-md-3">
                                        <small>Active Products: {{ $stats['active_products'] }}</small>
                                    </div>
                                    <div class="col-md-3">
                                        <small>Low Stock: {{ $stats['low_stock_products'] }}</small>
                                    </div>
                                    <div class="col-md-3">
                                        <small>Students: {{ $stats['total_students'] }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection