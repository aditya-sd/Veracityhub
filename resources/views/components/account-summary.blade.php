<div class="card bg-dark text-white">
    <div class="card-header">Activity Feed</div>
    <div class="card-body">
        <ul class="list-group list-group-flush">
            @foreach ($activities as $activity)
                <li class="list-group-item bg-dark text-white border-bottom">
                    <strong>{{ $activity['type'] }}:</strong> {{ $activity['message'] }}
                    <span class="float-end text-muted">{{ $activity['time'] }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</div>
