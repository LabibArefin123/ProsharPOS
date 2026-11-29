@extends('adminlte::page')

@section('title', 'Dashboard')

@section('adminlte_css')
    @parent
    <link rel="stylesheet" href="{{ asset('css/backend/dashboard_page/dashboard_admin.css') }}">
@stop

@section('content_header')
    <h3 class="fw-bold mb-2">Welcome {{ Auth::user()->name }} </h3>
    <p class="text-muted">Your business performance summary at a glance.</p>

    <div class="mt-2 p-2 bg-light">
        <p class="mb-1">
            💡 ProsharPOS is ready to help you manage sales, track inventory, and keep your customers happy!
        </p>
        <p class="mb-0 small text-muted">
            Tip: Check your daily sales and pending orders to stay on top of your business.
        </p>
    </div>
@endsection

@section('content')
    <div class="row g-4">
        {{-- ================= ADMIN & MANAGER ================= --}}
        @role('admin|manager')
            <div class="row g-3 dashboard-admin-grid">
                @include('backend.dashboard_section.dashboard_part.admin_section.part_1')
                @include('backend.dashboard_section.dashboard_part.admin_section.part_2')
                @include('backend.dashboard_section.dashboard_part.admin_section.part_3')
                @include('backend.dashboard_section.dashboard_part.admin_section.part_4')
            </div>
        @endrole

        {{-- ================= CASHIER ================= --}}
        @role('cashier')
            {{-- Only Invoice + Sales --}}
            @include('backend.dashboard_section.dashboard_part.cashier_section.part_1')
        @endrole

        {{-- ================= INVENTORY MANAGER ================= --}}
        @role('inventory_manager')
            {{-- You can connect real data later --}}
            @include('backend.dashboard_section.dashboard_part.inventory_manager_section.part_1')
        @endrole

        {{-- ================= ACCOUNTANT ================= --}}
        @role('accountant')
            {{-- Sales (optional) --}}
            @include('backend.dashboard_section.dashboard_part.accountant_section.part_1')
            {{-- Petty Cash --}}
            @include('backend.dashboard_section.dashboard_part.accountant_section.part_2')
        @endrole
    </div>
@endsection
