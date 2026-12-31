<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Client Match Rate') : __('Buyer Match Rate') }}</h3>
    </div>
    <div class="card-body">
        <div class="row text-center">
            <div class="col-md-3">
                <div class="subheader">{{ __('Total Matches') }}</div>
                <div class="h2">{{ $buyerMatchRate['totalMatches'] }}</div>
            </div>
            <div class="col-md-3">
                <div class="subheader">{{ __('Notified') }}</div>
                <div class="h2">{{ $buyerMatchRate['notified'] }}</div>
                <div class="text-secondary">{{ $buyerMatchRate['totalMatches'] > 0 ? round(($buyerMatchRate['notified'] / $buyerMatchRate['totalMatches']) * 100, 1) : 0 }}%</div>
            </div>
            <div class="col-md-3">
                <div class="subheader">{{ __('Responded') }}</div>
                <div class="h2">{{ $buyerMatchRate['responded'] }}</div>
                <div class="text-secondary">{{ $buyerMatchRate['notified'] > 0 ? round(($buyerMatchRate['responded'] / $buyerMatchRate['notified']) * 100, 1) : 0 }}%</div>
            </div>
            <div class="col-md-3">
                <div class="subheader">{{ __('Interested') }}</div>
                <div class="h2">{{ $buyerMatchRate['interested'] }}</div>
                <div class="text-secondary">{{ $buyerMatchRate['responded'] > 0 ? round(($buyerMatchRate['interested'] / $buyerMatchRate['responded']) * 100, 1) : 0 }}%</div>
            </div>
        </div>
    </div>
</div>