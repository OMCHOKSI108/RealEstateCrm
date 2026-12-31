<div class="table-responsive mb-2">
            <table class="table table-vcenter">
                <tbody>
                    @foreach($environmentChecks as $check)
                    <tr>
                        <td style="width: 60%;">
                            <div class="text-dark">{{ $check['name'] }}</div>
                            <div class="text-secondary" style="font-size: 13px;">{{ $check['detail'] }}</div>
                            @if(!$check['passed'] && !empty($check['remediation']))
                                <div class="text-dark mt-1" style="font-size: 13px;">
                                    <strong>{{ __('How to fix:') }}</strong> {{ $check['remediation'] }}
                                </div>
                            @endif
                            @if(!$check['required'])
                                <div class="text-secondary" style="font-size: 12px;">{{ __('Optional') }}</div>
                            @endif
                        </td>
                        <td class="text-end">
                            @if($check['passed'])
                                <span class="badge bg-green-lt">{{ __('Ready') }}</span>
                            @elseif(!$check['required'])
                                <span class="badge bg-yellow-lt">{{ __('Optional') }}</span>
                            @else
                                <span class="badge bg-red-lt">{{ __('Action Required') }}</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>