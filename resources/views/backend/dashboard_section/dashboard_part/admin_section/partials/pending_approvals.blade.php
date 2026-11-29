<div class="dashboard-panel mb-4">
    <div class="dashboard-panel-header">
        <div>
            <h5>Pending Approvals</h5>
            <p>Petty cash requests awaiting approval.</p>
        </div>

        <span class="approval-count">
            {{ $pending_approvals }} Pending
        </span>
    </div>

    <div class="approval-list">

        @forelse ($pending_approval_list as $approval)
            <div class="approval-item">

                <div class="approval-icon">
                    <i class="fas fa-file-invoice"></i>
                </div>

                <div class="approval-content">
                    <strong>
                        {{ ucfirst($approval->type) }}
                        ·
                        {{ $approval->currency }}
                    </strong>

                    <span>
                        {{ $approval->user->name ?? 'Unknown User' }}
                        ·
                        {{ $approval->created_at->diffForHumans() }}
                    </span>
                </div>

                <div class="approval-amount">
                    <strong>
                        @if ($approval->currency === 'USD')
                            ${{ number_format($approval->amount_in_dollar, 2) }}
                        @else
                            ৳{{ number_format($approval->amount, 2) }}
                        @endif
                    </strong>
                </div>

            </div>

        @empty

            <div class="dashboard-empty-state">
                <i class="fas fa-check-circle"></i>
                <p>No pending approvals.</p>
            </div>
        @endforelse

    </div>

    <a href="{{ route('petty_cashes.index') }}" class="dashboard-panel-footer">
        View All Requests
        <i class="fas fa-arrow-right"></i>
    </a>
</div>
