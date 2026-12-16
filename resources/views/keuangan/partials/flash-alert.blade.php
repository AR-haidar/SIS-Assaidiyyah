@php
    $flashStatus = session('status') ?? session('success');
    $flashTitle = session('status_title') ?: $flashStatus;
    $flashDetail = session('status_detail');
    $flashError = session('error');
@endphp

@if (is_string($flashTitle) && $flashTitle !== '')
    <div role="status" class="keuangan-status-alert is-success">
        <strong>{{ $flashTitle }}</strong>
        @if (is_string($flashDetail) && $flashDetail !== '' && $flashDetail !== $flashTitle)
            <small>{{ $flashDetail }}</small>
        @endif
    </div>
@endif

@if (is_string($flashError) && $flashError !== '')
    <div role="alert" class="keuangan-status-alert is-error">
        <strong>{{ $flashError }}</strong>
    </div>
@endif
