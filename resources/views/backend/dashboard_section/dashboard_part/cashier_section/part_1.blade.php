<div class="row">
    <div class="col-lg-6 col-md-6 col-sm-12">
        <div class="dashboard-stat-card dashboard-stat-primary">

            <div class="dashboard-stat-content">
                <span class="dashboard-stat-label">Total Invoice</span>

                <h3 class="dashboard-stat-value">
                    {{ number_format($total_invoices) }}
                </h3>

                <span class="dashboard-stat-description">
                    <i class="fas fa-file-invoice me-1"></i>
                    Total generated invoices
                </span>
            </div>

            <div class="dashboard-stat-icon">
                <i class="fas fa-file-invoice-dollar"></i>
            </div>

            <div class="dashboard-stat-decoration"></div>

        </div>
    </div>

    <div class="col-lg-6 col-md-6 col-sm-12">
        <div class="dashboard-stat-card dashboard-stat-success">

            <div class="dashboard-stat-content">
                <span class="dashboard-stat-label">Sales Amount</span>

                <h3 class="dashboard-stat-value">
                    {{ number_format((float) $salesAmount, 2) }}
                    <small>Tk</small>
                </h3>

                <span class="dashboard-stat-description">
                    <i class="fas fa-chart-line me-1"></i>
                    Total sales generated
                </span>
            </div>

            <div class="dashboard-stat-icon">
                <i class="fas fa-cash-register"></i>
            </div>

            <div class="dashboard-stat-decoration"></div>

        </div>
    </div>
</div>
