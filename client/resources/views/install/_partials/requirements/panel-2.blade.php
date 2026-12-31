<div class="table-responsive mb-2">
            <table class="table table-vcenter">
                <tbody>
                    @foreach($permissionChecks as $check)
                    <tr>
                        <td style="width: 60%;">
                            <div class="text-dark"><code>{{ $check['name'] }}</code></div>
                            <div class="text-secondary" style="font-size: 13px;">{{ $check['detail'] }}</div>
                            @if(!$check['passed'] && !empty($check['remediation']))
                                <div class="text-dark mt-1" style="font-size: 13px;">
                                    <strong>{{ __('How to fix:') }}</strong> {{ $check['remediation'] }}
                                </div>
                            @endif
                        </td>
                        <td class="text-end">
                            @if($check['passed'])
                                <span class="badge bg-green-lt">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10"/></svg>
                                    {{ __('Writable') }}
                                </span>
                            @else
                                <span class="badge bg-red-lt">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18 6l-12 12"/><path d="M6 6l12 12"/></svg>
                                    {{ __('Not Writable') }}
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>