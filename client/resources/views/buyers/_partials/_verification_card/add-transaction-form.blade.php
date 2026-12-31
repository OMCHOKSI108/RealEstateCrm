<div class="col-12">
{{-- Transaction History Card --}}
<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/><path d="M12 7v5l3 3"/></svg>
            {{ __('Transaction History') }}
        </h3>
    </div>
    @if($transactions->isNotEmpty())
    <div class="table-responsive">
        <table class="table table-vcenter card-table table-sm">
            <thead>
                <tr>
                    <th>{{ __('Address') }}</th>
                    <th>{{ __('Price') }}</th>
                    <th>{{ __('Close Date') }}</th>
                    <th>{{ __('Days') }}</th>
                    <th class="w-1"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $txn)
                <tr>
                    <td>{{ $txn->property_address }}</td>
                    <td>{{ Fmt::currency($txn->purchase_price) }}</td>
                    <td>{{ $txn->close_date->format('M d, Y') }}</td>
                    <td>{{ $txn->days_to_close ?? '-' }}</td>
                    <td>
                        <form action="{{ url('/buyer-transactions/' . $txn->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-ghost-danger btn-sm" onclick="return confirm('{{ __('Delete this transaction?') }}')" title="{{ __('Delete') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="4" y1="7" x2="20" y2="7"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="card-body">
        <p class="text-secondary text-center">{{ __('No transactions recorded.') }}</p>
    </div>
    @endif

    {{-- Add Transaction Form --}}
    <div class="card-footer">
        <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#add-transaction-form">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            {{ __('Add Transaction') }}
        </button>
        <div class="collapse mt-3" id="add-transaction-form">
            <form action="{{ url('/buyers/' . $buyer->id . '/transactions') }}" method="POST">
                @csrf
                <div class="row g-2">
                    <div class="col-md-6">
                        <input type="text" name="property_address" class="form-control form-control-sm" placeholder="{{ __('Property Address') }}" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="purchase_price" class="form-control form-control-sm" placeholder="{{ __('Purchase Price') }}" step="0.01" min="0" required>
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="close_date" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="days_to_close" class="form-control form-control-sm" placeholder="{{ __('Days to Close') }}" min="0">
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="notes" class="form-control form-control-sm" placeholder="{{ __('Notes (optional)') }}">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary btn-sm w-100">{{ __('Add') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

</div>