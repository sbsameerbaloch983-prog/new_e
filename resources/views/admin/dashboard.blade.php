@extends('layouts.admin')

@section('content')
<div class="row g-4">
    <div class="col-md-3">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between mb-3">
                <div class="text-secondary small text-uppercase">Total Sales</div>
                <div class="text-success"><i class="bi bi-arrow-up"></i> 12%</div>
            </div>
            <h3 class="fw-bold mb-0">$24,500</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between mb-3">
                <div class="text-secondary small text-uppercase">Total Orders</div>
                <div class="text-success"><i class="bi bi-arrow-up"></i> 8%</div>
            </div>
            <h3 class="fw-bold mb-0">156</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between mb-3">
                <div class="text-secondary small text-uppercase">Customers</div>
                <div class="text-danger"><i class="bi bi-arrow-down"></i> 2%</div>
            </div>
            <h3 class="fw-bold mb-0">1,240</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between mb-3">
                <div class="text-secondary small text-uppercase">Pending Orders</div>
                <div class="text-warning"><i class="bi bi-clock"></i></div>
            </div>
            <h3 class="fw-bold mb-0">12</h3>
        </div>
    </div>
</div>

<div class="row mt-5 g-4">
    <div class="col-md-8">
        <div class="glass-card p-4">
            <h5 class="fw-bold mb-4">Recent Orders</h5>
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0">
                    <thead>
                        <tr class="text-secondary small">
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Status</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for($i=1; $i<=5; $i++)
                        <tr>
                            <td>#ORD-100{{ $i }}</td>
                            <td>Customer Name</td>
                            <td><span class="badge bg-success opacity-75">Completed</span></td>
                            <td>$499.00</td>
                        </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card p-4">
            <h5 class="fw-bold mb-4">Top Categories</h5>
            <div class="mb-3">
                <div class="d-flex justify-content-between mb-1">
                    <span>Watches</span>
                    <span>65%</span>
                </div>
                <div class="progress bg-dark" style="height: 5px">
                    <div class="progress-bar bg-secondary-color" style="width: 65%; background: var(--secondary-color)"></div>
                </div>
            </div>
            <div class="mb-3">
                <div class="d-flex justify-content-between mb-1">
                    <span>Handbags</span>
                    <span>45%</span>
                </div>
                <div class="progress bg-dark" style="height: 5px">
                    <div class="progress-bar bg-secondary-color" style="width: 45%; background: var(--secondary-color)"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
