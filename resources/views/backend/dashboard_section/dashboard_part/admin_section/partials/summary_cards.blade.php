<div class="admin-dashboard-heading">
    <div>
        <span class="dashboard-eyebrow">BUSINESS MANAGEMENT</span>
        <h3>Business Overview</h3>
        <p>Monitor your business performance and daily operations.</p>
    </div>

    <button type="button" class="btn btn-primary dashboard-statistics-btn" data-toggle="modal"
        data-target="#allStatisticsModal">
        <i class="fas fa-chart-pie mr-2"></i>
        View All Statistics
    </button>
</div>

<div class="row dashboard-summary-row">

    <div class="col-xl-3 col-md-6">
        <div class="dashboard-summary-card sales-card">
            <div class="summary-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="summary-content">
                <span>Total Sales</span>
                <h3>৳ {{ number_format($salesAmount, 2) }}</h3>
                <small>Overall invoice sales</small>
            </div>
            <a href="{{ route('invoices.index') }}"></a>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="dashboard-summary-card due-card">
            <div class="summary-icon">
                <i class="fas fa-wallet"></i>
            </div>
            <div class="summary-content">
                <span>Outstanding Due</span>
                <h3>৳ {{ number_format($dueAmount, 2) }}</h3>
                <small>Unpaid invoice balance</small>
            </div>
            <a href="{{ route('invoices.index') }}"></a>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="dashboard-summary-card invoice-card">
            <div class="summary-icon">
                <i class="fas fa-file-invoice"></i>
            </div>
            <div class="summary-content">
                <span>Total Invoices</span>
                <h3>{{ number_format($total_invoices) }}</h3>
                <small>All recorded invoices</small>
            </div>
            <a href="{{ route('invoices.index') }}"></a>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="dashboard-summary-card approval-card">
            <div class="summary-icon">
                <i class="fas fa-clipboard-check"></i>
            </div>
            <div class="summary-content">
                <span>Pending Approvals</span>
                <h3>{{ number_format($pending_approvals) }}</h3>
                <small>Awaiting management review</small>
            </div>
            <a href="{{ route('petty_cashes.index') }}"></a>
        </div>
    </div>

</div>
