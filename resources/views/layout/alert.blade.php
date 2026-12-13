<div class="toast-stack">
    @foreach ([
        ['success', session('success'), 4000],
        ['error', session('error'), 7000],
        ['warning', $errors->any() ? __('messages.form_has_errors') : null, 7000],
    ] as [$type, $text, $delay])
        @if ($text)
            <div class="toast bs-toast bs-toast-{{ $type }}" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="{{ $delay }}">
                <span class="bs-toast-icon">
                    @if ($type == 'success')
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"/><path d="M8 12.5l2.7 2.7L16 9.8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    @elseif ($type == 'error')
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"/><path d="M9.5 9.5l5 5M14.5 9.5l-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    @else
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 4l9 16H3l9-16z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M12 10v4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="12" cy="17" r="1" fill="currentColor"/></svg>
                    @endif
                </span>
                <span class="bs-toast-text">{{ $text }}</span>
                <button type="button" class="bs-toast-close" data-bs-dismiss="toast">{{ __('messages.toast_close') }}</button>
                <span class="bs-toast-timer" style="animation-duration: {{ $delay }}ms;"></span>
            </div>
        @endif
    @endforeach
</div>
