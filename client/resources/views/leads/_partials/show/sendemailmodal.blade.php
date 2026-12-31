<div class="modal modal-blur fade" id="sendEmailModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="{{ route('leads.sendEmail', $lead) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="3" y="5" width="18" height="14" rx="2"/><polyline points="3 7 12 13 21 7"/></svg>
                        {{ __('Send Email to :name', ['name' => $lead->full_name]) }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">{{ __('To') }}</label>
                        <input type="text" class="form-control" value="{{ $lead->email }}" disabled>
                    </div>
                    @php
                        $emailTemplates = \Illuminate\Support\Facades\DB::table('email_templates')
                            ->where('tenant_id', auth()->user()->tenant_id)
                            ->orderBy('name')
                            ->get();
                    @endphp
                    @if($emailTemplates->count())
                    <div class="mb-3">
                        <label class="form-label">{{ __('Template (optional)') }}</label>
                        <select class="form-select" id="email-template-select">
                            <option value="">{{ __('-- Select a template --') }}</option>
                            @foreach($emailTemplates as $tpl)
                            <option value="{{ $tpl->id }}" data-subject="{{ e($tpl->subject) }}" data-body="{{ e($tpl->body) }}">{{ $tpl->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label">{{ __('Subject') }} <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" name="subject" class="form-control" id="email-subject" required placeholder="{{ __('Email subject line') }}">
                            @if(auth()->user()->tenant->ai_enabled)
                            <button type="button" class="btn btn-outline-purple btn-sm" id="ai-suggest-subjects-btn" title="{{ __('AI Suggest Subject Lines') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-sparkles" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 18a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm0 -12a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm-7 12a6 6 0 0 1 6 -6a6 6 0 0 1 -6 -6a6 6 0 0 1 -6 6a6 6 0 0 1 6 6z"/></svg>
                                {{ __('AI Suggest') }}
                            </button>
                            @endif
                        </div>
                        <div id="ai-subject-suggestions" style="display: none;" class="mt-2">
                            <div id="ai-subject-loading" class="text-center py-2" style="display: none;">
                                <div class="spinner-border spinner-border-sm text-purple" role="status"></div>
                                <span class="text-secondary ms-1" style="font-size: 13px;">{{ __('Generating suggestions...') }}</span>
                            </div>
                            <div id="ai-subject-list"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label mb-0">{{ __('Message') }} <span class="text-danger">*</span></label>
                            @if(auth()->user()->tenant->ai_enabled)
                            <button type="button" class="btn btn-outline-purple btn-sm" id="ai-draft-email-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-sparkles" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 18a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm0 -12a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm-7 12a6 6 0 0 1 6 -6a6 6 0 0 1 -6 -6a6 6 0 0 1 -6 6a6 6 0 0 1 6 6z"/></svg>
                                {{ __('AI Draft Email') }}
                            </button>
                            @endif
                        </div>
                        <textarea name="body" class="form-control" id="email-body" rows="8" required placeholder="{{ __('Write your message...') }}"></textarea>
                        <div id="ai-draft-email-loading" class="text-center py-2" style="display: none;">
                            <div class="spinner-border spinner-border-sm text-purple" role="status"></div>
                            <span class="text-secondary ms-1" style="font-size: 13px;">{{ __('AI is drafting your email...') }}</span>
                        </div>
                    </div>
                    <div class="alert alert-info py-2">
                        <small>
                            <strong>{{ __('Merge Tags:') }}</strong>
                            <code>{first_name}</code> <code>{last_name}</code> <code>{full_name}</code> <code>{email}</code> <code>{phone}</code> <code>{address}</code> <code>{company_name}</code>
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-ghost-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="10" y1="14" x2="21" y2="3"/><path d="M21 3l-6.5 18a0.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a0.55 .55 0 0 1 0 -1l18 -6.5"/></svg>
                        {{ __('Send Email') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>