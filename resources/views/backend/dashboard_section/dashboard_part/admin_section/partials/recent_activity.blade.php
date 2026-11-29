<div class="dashboard-panel mb-4">

    <div class="dashboard-panel-header">
        <div>
            <h5>Recent Business Activity</h5>
            <p>Latest activities across your business.</p>
        </div>
    </div>

    <div class="activity-list">

        @forelse ($recent_activities as $activity)
            <div class="activity-item">

                <div class="activity-icon">
                    <i class="fas fa-history"></i>
                </div>

                <div class="activity-content">
                    <strong>
                        {{ $activity->description }}
                    </strong>

                    <span>
                        {{ $activity->causer->name ?? 'System' }}
                        ·
                        {{ $activity->created_at->diffForHumans() }}
                    </span>
                </div>

                <span class="activity-type">
                    {{ $activity->log_name }}
                </span>

            </div>

        @empty

            <div class="dashboard-empty-state">
                <i class="fas fa-history"></i>
                <p>No recent business activity.</p>
            </div>
        @endforelse

    </div>

</div>
