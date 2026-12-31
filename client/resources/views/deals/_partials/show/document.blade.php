<div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('Documents') }}</h3>
                <div class="card-actions">
                    <a href="{{ route('documents.generate', $deal) }}" class="btn btn-sm btn-outline-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M12 11v6"/><path d="M9 14l3 -3l3 3"/></svg>
                        {{ __('Generate Document') }}
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('deals.uploadDocument', $deal) }}" method="POST" enctype="multipart/form-data" class="mb-3">
                    @csrf
                    <div class="input-group">
                        <input type="file" name="document" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                        <button type="submit" class="btn btn-outline-primary">{{ __('Upload') }}</button>
                    </div>
                    <small class="text-secondary">{{ __('PDF, JPG, PNG. Max 10MB.') }}</small>
                </form>
                @if($deal->documents->count())
                <div class="list-group list-group-flush">
                    @foreach($deal->documents as $doc)
                    <a href="{{ route('deals.downloadDocument', $doc) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        {{ $doc->original_name }}
                        <small class="text-secondary">{{ number_format($doc->size / 1024, 1) }} KB</small>
                    </a>
                    @endforeach
                </div>
                @else
                <p class="text-secondary">{{ __('No documents uploaded.') }}</p>
                @endif

                {{-- Generated Documents --}}
                @php $genDocs = \App\Models\GeneratedDocument::where('deal_id', $deal->id)->with('template')->latest()->get(); @endphp
                @if($genDocs->count())
                <hr class="my-3">
                <h4 class="mb-2">{{ __('Generated Documents') }}</h4>
                <div class="list-group list-group-flush">
                    @foreach($genDocs as $genDoc)
                    <a href="{{ route('documents.show', $genDoc) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <div>
                            {{ $genDoc->name }}
                            @if($genDoc->template)
                                <span class="badge bg-secondary-lt ms-1">{{ \App\Models\DocumentTemplate::typeLabel($genDoc->template->type) }}</span>
                            @endif
                        </div>
                        <small class="text-secondary">{{ $genDoc->created_at->diffForHumans() }}</small>
                    </a>
                    @endforeach
                </div>
                @endif
            </div>
        </div>