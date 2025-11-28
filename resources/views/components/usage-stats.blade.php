<div class="card bg-dark text-white">
    <div class="card-header d-flex justify-content-between">
        <span>Usage Stats</span>
{{--        <input type="date" id="usageDate" class="form-control bg-dark text-white" style="width: 50%;">--}}
    </div>
    <div class="card-body">
        <p>✅ <strong>{{ $softPulls }}</strong> Soft Pulls Completed</p>
        <p>📊 Match Rate: <strong>{{ $matchRate }}%</strong></p>
        <p>🚫 Blocked Phones: <strong>{{ $blockedPhones }}</strong></p>
    </div>
</div>
