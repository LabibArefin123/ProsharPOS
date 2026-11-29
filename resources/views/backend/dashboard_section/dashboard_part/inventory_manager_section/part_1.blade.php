<div class="row imanager-stats-row">

    {{-- Total Products --}}
    <div class="col-lg-3 col-md-6 col-sm-12">
        <div class="imanager-stat-card imanager-stat-info">

            <div class="imanager-stat-top">
                <span class="imanager-stat-label">Total Products</span>

                <span class="imanager-stat-icon">
                    <i class="fas fa-box"></i>
                </span>
            </div>

            <h3 class="imanager-stat-value">
                {{ number_format($total_products ?? 0) }}
            </h3>

            <div class="imanager-stat-footer">
                <i class="fas fa-boxes"></i>
                <span>Products in inventory</span>
            </div>

            <div class="imanager-stat-accent"></div>
        </div>
    </div>

    {{-- Stock Movement --}}
    <div class="col-lg-3 col-md-6 col-sm-12">
        <div class="imanager-stat-card imanager-stat-warning">

            <div class="imanager-stat-top">
                <span class="imanager-stat-label">Stock Movement</span>

                <span class="imanager-stat-icon">
                    <i class="fas fa-exchange-alt"></i>
                </span>
            </div>

            <h3 class="imanager-stat-value">
                {{ number_format($total_stock_movements ?? 0) }}
            </h3>

            <div class="imanager-stat-footer">
                <i class="fas fa-random"></i>
                <span>Total stock transactions</span>
            </div>

            <div class="imanager-stat-accent"></div>
        </div>
    </div>

    {{-- Damaged Products --}}
    <div class="col-lg-3 col-md-6 col-sm-12">
        <div class="imanager-stat-card imanager-stat-danger">

            <div class="imanager-stat-top">
                <span class="imanager-stat-label">Damaged Products</span>

                <span class="imanager-stat-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </span>
            </div>

            <h3 class="imanager-stat-value">
                {{ number_format($damaged_products ?? 0) }}
            </h3>

            <div class="imanager-stat-footer">
                <i class="fas fa-exclamation-circle"></i>
                <span>Damaged inventory items</span>
            </div>

            <div class="imanager-stat-accent"></div>
        </div>
    </div>

    {{-- Expired Products --}}
    <div class="col-lg-3 col-md-6 col-sm-12">
        <div class="imanager-stat-card imanager-stat-secondary">

            <div class="imanager-stat-top">
                <span class="imanager-stat-label">Expired Products</span>

                <span class="imanager-stat-icon">
                    <i class="fas fa-clock"></i>
                </span>
            </div>

            <h3 class="imanager-stat-value">
                {{ number_format($expired_products ?? 0) }}
            </h3>

            <div class="imanager-stat-footer">
                <i class="fas fa-calendar-times"></i>
                <span>Expired inventory items</span>
            </div>

            <div class="imanager-stat-accent"></div>
        </div>
    </div>

</div>
