@extends('adminlte::page')

@section('title', 'Business Dashboard')

@section('adminlte_css')
    @parent
    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_header.css') }}?v={{ filemtime(public_path('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_header.css')) }}">
    {{-- Dashboard Variables --}}
    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_variables.css') }}?v={{ filemtime(public_path('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_variables.css')) }}">
    {{-- Dashboard Layout --}}
    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_layout.css') }}?v={{ filemtime(public_path('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_layout.css')) }}">
    {{-- Dashboard Welcome --}}
    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_welcome.css') }}?v={{ filemtime(public_path('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_welcome.css')) }}">
    {{-- Dashboard Statistics --}}
    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_summary.css') }}?v={{ filemtime(public_path('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_summary.css')) }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_statistics.css') }}?v={{ filemtime(public_path('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_statistics.css')) }}">
    {{-- Dashboard Components --}}
    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_components.css') }}?v={{ filemtime(public_path('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_components.css')) }}">
    {{-- Dashboard Sections --}}
    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_sales.css') }}?v={{ filemtime(public_path('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_sales.css')) }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_activity.css') }}?v={{ filemtime(public_path('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_activity.css')) }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_inventory.css') }}?v={{ filemtime(public_path('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_inventory.css')) }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_approvals.css') }}?v={{ filemtime(public_path('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_approvals.css')) }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_products.css') }}?v={{ filemtime(public_path('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_products.css')) }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_quick_actions.css') }}?v={{ filemtime(public_path('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_quick_actions.css')) }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_statistics_modal.css') }}?v={{ filemtime(public_path('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_statistics_modal.css')) }}">
    {{-- Blade Class Compatibility --}}
    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_blade_classes.css') }}?v={{ filemtime(public_path('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_blade_classes.css')) }}">
    {{-- Responsive --}}
    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_resp.css') }}?v={{ filemtime(public_path('css/backend/dashboard_page/dashboard_admin_parts/_dashboard_resp.css')) }}">
@stop


@section('content_header')
    <div class="dashboard-welcome-header">
        <div>
            <h3>
                Welcome back, {{ Auth::user()->name }}
            </h3>
            <p>
                Here's what's happening with your business today.
            </p>
        </div>

        <div class="dashboard-header-actions">
            <a href="{{ route('user_profile_edit') }}" class="dashboard-header-btn profile-btn">
                <i class="fas fa-user-edit"></i>
                Edit Profile
            </a>

            <a href="{{ route('payments.history') }}" class="dashboard-header-btn history-btn">
                <i class="fas fa-history"></i>
                Transaction History
            </a>

            <div class="dashboard-current-date">
                <i class="far fa-calendar-alt"></i>
                {{ now()->format('l, d F Y') }}
            </div>
        </div>
    </div>
@stop


@section('content')
    {{-- ADMIN & MANAGER --}}
    @role('admin|manager')
        @include('backend.dashboard_section.dashboard_part.admin_section.overview')
    @endrole

    {{-- CASHIER --}}
    @role('cashier')
        <div class="dashboard-role-content">
            @include('backend.dashboard_section.dashboard_part.cashier_section.part_1')
        </div>
    @endrole

    {{-- INVENTORY MANAGER --}}
    @role('inventory_manager')
        <div class="dashboard-role-content">
            @include('backend.dashboard_section.dashboard_part.inventory_manager_section.part_1')
        </div>
    @endrole

    {{-- ACCOUNTANT --}}
    @role('accountant')
        <div class="dashboard-role-content">
            @include('backend.dashboard_section.dashboard_part.accountant_section.part_1')
            @include('backend.dashboard_section.dashboard_part.accountant_section.part_2')
        </div>
    @endrole
@stop

@section('adminlte_js')
    @parent
    <script src="{{ asset('js/backend/dashboard_page/admin_sales_chart.js') }}"></script>
@stop
