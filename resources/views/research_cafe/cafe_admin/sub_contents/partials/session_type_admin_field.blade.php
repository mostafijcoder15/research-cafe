@php
    $sessionRecord = $contentRecord ?? $editEvent ?? $editCourse ?? null;
    $selectedSessionType = old('session_type', optional($sessionRecord)->session_type ?? '');
    if ($selectedSessionType === null || $selectedSessionType === 'none') {
        $selectedSessionType = '';
    }
@endphp
<div class="form-group col-md-4">
    <label class="form-label">Session Type <span class="hint">(optional)</span></label>
    <select class="form-control" name="session_type">
        <option value="" {{ $selectedSessionType === '' ? 'selected' : '' }}>None</option>
        <option value="{{ \App\Models\Event::SESSION_TYPE_ESPRESSO }}" {{ $selectedSessionType === \App\Models\Event::SESSION_TYPE_ESPRESSO ? 'selected' : '' }}>Espresso Session</option>
        <option value="{{ \App\Models\Event::SESSION_TYPE_DOUBLE_SHOT }}" {{ $selectedSessionType === \App\Models\Event::SESSION_TYPE_DOUBLE_SHOT ? 'selected' : '' }}>Double Shot</option>
        <option value="{{ \App\Models\Event::SESSION_TYPE_CAFE_TALK }}" {{ $selectedSessionType === \App\Models\Event::SESSION_TYPE_CAFE_TALK ? 'selected' : '' }}>Café Talk</option>
    </select>
</div>
