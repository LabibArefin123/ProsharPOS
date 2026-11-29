<div class="dashboard-panel mb-4">

    <div class="dashboard-panel-header">
        <div>
            <h5>Inventory Alerts</h5>
            <p>Products that need attention.</p>
        </div>
    </div>

    <div class="inventory-alert-list">

        <a href="{{ route('products.index') }}" class="inventory-alert-item">
            <div class="inventory-alert-icon low-stock">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div>
                <strong>Low Stock</strong>
                <span>Below minimum stock level</span>
            </div>
            <b>{{ $low_stock_products }}</b>
        </a>

        <a href="{{ route('products.index') }}" class="inventory-alert-item">
            <div class="inventory-alert-icon out-stock">
                <i class="fas fa-box-open"></i>
            </div>
            <div>
                <strong>Out of Stock</strong>
                <span>Products with zero stock</span>
            </div>
            <b>{{ $out_of_stock_products }}</b>
        </a>

        <a href="{{ route('products.index') }}" class="inventory-alert-item">
            <div class="inventory-alert-icon damaged">
                <i class="fas fa-tools"></i>
            </div>
            <div>
                <strong>Damaged Products</strong>
                <span>Products requiring attention</span>
            </div>
            <b>{{ $damaged_products }}</b>
        </a>

        <a href="{{ route('products.index') }}" class="inventory-alert-item">
            <div class="inventory-alert-icon expired">
                <i class="fas fa-calendar-times"></i>
            </div>
            <div>
                <strong>Expired Products</strong>
                <span>Expired inventory records</span>
            </div>
            <b>{{ $expired_products }}</b>
        </a>

    </div>

</div>
