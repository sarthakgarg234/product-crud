@php
    $old = $activity->properties['old'] ?? [];
    $new = $activity->properties['new'] ?? [];
    $compact = $compact ?? false;
@endphp

<li class="list-group-item py-3 px-3 px-md-4 bg-transparent">
    <div class="d-flex align-items-start gap-3">
        <span class="stat-icon bg-{{ $activity->color }}-subtle text-{{ $activity->color }}-emphasis flex-shrink-0"
              style="width:40px;height:40px;font-size:1.1rem;">
            <i class="bi {{ $activity->icon }}"></i>
        </span>

        <div class="flex-grow-1">
            <div class="d-flex flex-column flex-md-row justify-content-between gap-1">
                <div class="fw-semibold">{{ $activity->localized_description }}</div>
                <small class="text-muted text-nowrap"
                       title="{{ $activity->created_at->translatedFormat('d M Y, h:i A') }}">
                    {{ $activity->created_at->diffForHumans() }}
                </small>
            </div>

            @unless ($compact)
                <div class="small text-muted">
                    {{ $activity->created_at->translatedFormat('d M Y, h:i A') }}
                    @if ($activity->ip_address) &middot; IP {{ $activity->ip_address }} @endif
                </div>

                @if ($old || $new)
                    <button class="btn btn-sm btn-outline-secondary mt-2" type="button"
                            data-bs-toggle="collapse" data-bs-target="#details-{{ $activity->id }}">
                        <i class="bi bi-list-ul"></i> {{ __('Details') }}
                    </button>

                    <div class="collapse mt-3" id="details-{{ $activity->id }}">
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>{{ __('Field') }}</th>
                                        @if ($old) <th>{{ __('Before') }}</th> @endif
                                        <th>{{ $old ? __('After') : __('Value') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach ($new as $field => $value)
                                    <tr>
                                        <td class="fw-semibold">{{ __(Str::headline($field)) }}</td>
                                        @if ($old)
                                            <td class="text-danger-emphasis">
                                                {{ \App\Models\Activity::displayValue($field, $old[$field] ?? null) }}
                                            </td>
                                        @endif
                                        <td class="text-success-emphasis">
                                            {{ \App\Models\Activity::displayValue($field, $value) }}
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            @endunless
        </div>
    </div>
</li>