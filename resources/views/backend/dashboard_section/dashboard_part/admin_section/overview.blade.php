<div class="admin-business-dashboard">
    {{-- BUSINESS SUMMARY --}}
    @include('backend.dashboard_section.dashboard_part.admin_section.partials.summary_cards')
    {{-- SALES PERFORMANCE --}}
    @include('backend.dashboard_section.dashboard_part.admin_section.partials.sales_chart')

    <div class="row">
        {{-- RECENT ACTIVITY --}}
        <div class="col-lg-7">
            @include('backend.dashboard_section.dashboard_part.admin_section.partials.recent_activity')
        </div>

        {{-- INVENTORY ALERTS --}}
        <div class="col-lg-5">
            @include('backend.dashboard_section.dashboard_part.admin_section.partials.inventory_alerts')
        </div>
    </div>

    <div class="row">
        {{-- PENDING APPROVALS --}}
        <div class="col-lg-6">
            @include('backend.dashboard_section.dashboard_part.admin_section.partials.pending_approvals')
        </div>

        {{-- TOP PRODUCTS --}}
        <div class="col-lg-6">
            @include('backend.dashboard_section.dashboard_part.admin_section.partials.top_products')
        </div>
    </div>

    {{-- QUICK ACTIONS --}}
    @include('backend.dashboard_section.dashboard_part.admin_section.partials.quick_actions')
    {{-- ALL STATISTICS MODAL --}}
    @include('backend.dashboard_section.dashboard_part.admin_section.partials.statistics_modal')
</div>
