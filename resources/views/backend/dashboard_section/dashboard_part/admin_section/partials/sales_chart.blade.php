<div class="dashboard-panel sales-performance-panel mb-4">

    <div class="dashboard-panel-header">

        <div>
            <h5>Sales Performance</h5>
            <p>Compare your sales with the previous period.</p>
        </div>

        <div class="sales-period-filter">
            <button class="active" data-period="7days">7 Days</button>
            <button data-period="30days">30 Days</button>
            <button data-period="12months">12 Months</button>
        </div>

    </div>

    <div class="sales-chart-summary">
        <div>
            <span>Current Sales</span>
            <h3 id="currentSalesTotal">৳ 0.00</h3>
        </div>

        <div>
            <span>Previous Sales</span>
            <h3 id="previousSalesTotal">৳ 0.00</h3>
        </div>

        <div>
            <span>Performance</span>
            <h3 id="salesPercentage">0%</h3>
        </div>
    </div>

    <div class="sales-chart-container">
        <canvas id="businessSalesChart" data-sales='@json($sales_chart)'>
        </canvas>
    </div>

</div>
