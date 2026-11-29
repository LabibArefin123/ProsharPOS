<div class="dashboard-panel quick-actions-panel mb-4">

    <div class="dashboard-panel-header">
        <div>
            <h5>Quick Actions</h5>
            <p>Frequently used business operations.</p>
        </div>
    </div>

    <div class="quick-actions-grid">

        <a href="{{ route('invoices.create') }}" class="quick-action-item">
            <i class="fas fa-plus-circle"></i>
            <span>New Invoice</span>
        </a>

        <a href="{{ route('payments.create') }}" class="quick-action-item">
            <i class="fas fa-credit-card"></i>
            <span>Receive Payment</span>
        </a>

        <a href="{{ route('challans.create') }}" class="quick-action-item">
            <i class="fas fa-truck-loading"></i>
            <span>Create Challan</span>
        </a>

        <a href="{{ route('petty_cashes.create') }}" class="quick-action-item">
            <i class="fas fa-wallet"></i>
            <span>Petty Cash</span>
        </a>

        <a href="{{ route('products.create') }}" class="quick-action-item">
            <i class="fas fa-box"></i>
            <span>Add Product</span>
        </a>

        <a href="{{ route('products.index') }}" class="quick-action-item">
            <i class="fas fa-boxes"></i>
            <span>Manage Inventory</span>
        </a>

    </div>

</div>
