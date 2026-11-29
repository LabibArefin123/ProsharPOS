<div class="dashboard-panel mb-4">
    <div class="dashboard-panel-header">
        <div>
            <h5>Top-Selling Products</h5>
            <p>Five best-selling products by quantity.</p>
        </div>
    </div>

    <div class="top-products-list">
        @forelse ($top_selling_products as $index => $product)
            <div class="top-product-item">
                <div class="product-rank"> {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }} </div>

                <div class="product-info">
                    <strong>{{ $product->name }}</strong>
                    <span>SKU: {{ $product->sku ?? 'N/A' }}</span>
                </div>

                <div class="product-sales">
                    <strong>
                        {{ number_format($product->total_quantity) }}
                    </strong>
                    <span>Units Sold</span>
                </div>
            </div>
        @empty
            <div class="dashboard-empty-state">
                <i class="fas fa-box"></i>
                <p>No sales data available.</p>
            </div>
        @endforelse
    </div>
</div>