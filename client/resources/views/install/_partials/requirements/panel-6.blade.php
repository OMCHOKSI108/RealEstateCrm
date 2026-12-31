<div class="table-responsive mb-2">
            <table class="table table-vcenter">
                <tbody>
                    @foreach($requirements as $req)
                    <tr>
                        <td class="text-dark" style="width: 60%;">{{ $req['name'] }}</td>
                        <td class="text-end">
                            @if($req['passed'])
                                <span class="badge bg-green-lt">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10"/></svg>
                                    {{ __('OK') }}
                                </span>
                            @else
                                <span class="badge bg-red-lt">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18 6l-12 12"/><path d="M6 6l12 12"/></svg>
                                    {{ __('Missing') }}
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>