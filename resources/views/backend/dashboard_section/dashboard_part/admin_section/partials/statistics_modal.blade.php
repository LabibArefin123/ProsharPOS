<div class="modal fade" id="allStatisticsModal" tabindex="-1" role="dialog" aria-labelledby="allStatisticsModalLabel">
    <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
        <div class="modal-content dashboard-statistics-modal">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="allStatisticsModalLabel">
                        <i class="fas fa-chart-pie mr-2"></i>
                        Business Statistics
                    </h5>
                    <small class="text-muted">
                        Complete financial and operational overview
                    </small>
                </div>

                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">
                {{-- INVOICE STATISTICS --}}
                <div class="statistics-group">
                    <h6><i class="fas fa-file-invoice-dollar"></i> Invoice Statistics</h6>
                    <div class="row">
                        @include(
                            'backend.dashboard_section.dashboard_part.admin_section.partials.stat_item',
                            [
                                'label' => 'Total Invoices',
                                'value' => number_format($total_invoices),
                            ]
                        )

                        @include(
                            'backend.dashboard_section.dashboard_part.admin_section.partials.stat_item',
                            [
                                'label' => 'Sales Amount',
                                'value' => '৳ ' . number_format($salesAmount, 2),
                            ]
                        )

                        @include(
                            'backend.dashboard_section.dashboard_part.admin_section.partials.stat_item',
                            [
                                'label' => 'Received Amount',
                                'value' => '৳ ' . number_format($receiveAmount, 2),
                            ]
                        )

                        @include(
                            'backend.dashboard_section.dashboard_part.admin_section.partials.stat_item',
                            [
                                'label' => 'Outstanding Due',
                                'value' => '৳ ' . number_format($dueAmount, 2),
                            ]
                        )
                    </div>
                </div>

                {{-- PAYMENT STATISTICS --}}
                <div class="statistics-group">
                    <h6><i class="fas fa-credit-card"></i> Payment Statistics</h6>

                    <div class="row">
                        @include(
                            'backend.dashboard_section.dashboard_part.admin_section.partials.stat_item',
                            [
                                'label' => 'BDT Payments',
                                'value' => '৳ ' . number_format($totalPayment, 2),
                            ]
                        )

                        @include(
                            'backend.dashboard_section.dashboard_part.admin_section.partials.stat_item',
                            [
                                'label' => 'Dollar Payments',
                                'value' => '$ ' . number_format($totalPaymentInDollar, 2),
                            ]
                        )
                    </div>
                </div>

                {{-- CHALLAN STATISTICS --}}
                <div class="statistics-group">
                    <h6><i class="fas fa-truck-loading"></i> Challan Statistics</h6>

                    <div class="row">
                        @foreach ([
                                'Total Challans' => $total_challans,
                                'Challan Billed' => $total_challan_bill,
                                'Challan Unbilled' => $total_challan_unbill,
                                'Challan FOC' => $total_challan_foc,
                            ] as $label => $value)
                            @include(
                                'backend.dashboard_section.dashboard_part.admin_section.partials.stat_item',
                                [
                                    'label' => $label,
                                    'value' => number_format($value, 2),
                                ]
                            )
                        @endforeach
                    </div>
                </div>

                {{-- PETTY CASH STATISTICS --}}
                <div class="statistics-group">
                    <h6><i class="fas fa-money-bill-wave"></i> Petty Cash Statistics</h6>

                    <div class="row">
                        @foreach ([
        'BDT Receive' => $totalPettyCashReceive,
        'BDT Expense' => $totalPettyCashExpense,
        'USD Receive' => $totalPettyCashDollarReceive,
        'USD Expense' => $totalPettyCashDollarExpense,
    ] as $label => $value)
                            @include(
                                'backend.dashboard_section.dashboard_part.admin_section.partials.stat_item',
                                [
                                    'label' => $label,
                                    'value' => number_format($value, 2),
                                ]
                            )
                        @endforeach
                    </div>
                </div>

                {{-- PETTY CASH STATUS --}}
                <div class="statistics-group">
                    <h6><i class="fas fa-tasks"></i> Petty Cash Approval Status</h6>

                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Transaction</th>
                                    <th>Pending</th>
                                    <th>Approved</th>
                                    <th>Rejected</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ([['BDT Receive', $totalPettyCashReceivePending, $totalPettyCashReceiveApproved, $totalPettyCashReceiveRejected], ['BDT Expense', $totalPettyCashExpensePending, $totalPettyCashExpenseApproved, $totalPettyCashExpenseRejected], ['USD Receive', $totalPettyCashDollarReceivePending, $totalPettyCashDollarReceiveApproved, $totalPettyCashDollarReceiveRejected], ['USD Expense', $totalPettyCashDollarExpensePending, $totalPettyCashDollarExpenseApproved, $totalPettyCashDollarExpenseRejected]] as $row)
                                    <tr>
                                        <td>{{ $row[0] }}</td>
                                        <td>{{ $row[1] }}</td>
                                        <td>{{ $row[2] }}</td>
                                        <td>{{ $row[3] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- INVENTORY STATISTICS --}}
                <div class="statistics-group">
                    <h6><i class="fas fa-boxes"></i> Inventory Statistics</h6>

                    <div class="row">
                        @foreach ([
                                'Total Products' => $total_products,
                                'Stock Movements' => $total_stock_movements,
                                'Damaged Products' => $damaged_products,
                                'Expired Products' => $expired_products,
                                'Low Stock' => $low_stock_products,
                                'Out of Stock' => $out_of_stock_products,
                            ] as $label => $value)
                            @include(
                                'backend.dashboard_section.dashboard_part.admin_section.partials.stat_item',
                                [
                                    'label' => $label,
                                    'value' => number_format($value),
                                ]
                            )
                        @endforeach
                    </div>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>
