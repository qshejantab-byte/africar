{{-- The booking search. $action decides where it goes, $button names what happens. --}}
@props(['trip', 'errors' => null, 'action' => route('search'), 'button' => 'Find a car', 'id' => 'search'])
@php
    $value = fn ($field) => $trip->values[$field];
    $errors ??= new \Illuminate\Support\MessageBag;
    $invalid = fn ($field) => $errors->has($field) ? 'aria-invalid=true aria-describedby='.$id.'-errors' : '';
@endphp
<form {{ $attributes->class('trip-form') }} id="{{ $id }}" action="{{ $action }}" method="get" data-trip-form>
    <div class="trip-errors" id="{{ $id }}-errors" role="alert" @if($errors->isEmpty()) hidden @endif>
        @foreach ($errors->all() as $message)<p>{{ $message }}</p>@endforeach
    </div>
    @foreach (['pickup' => 'Pick up', 'return' => 'Return'] as $name => $label)
        <fieldset class="field field-when">
            <legend class="field-label">{{ $label }}</legend>
            <span class="date">
                <input type="date" name="{{ $name }}_date" aria-label="{{ $label }} date" required
                    min="{{ today()->toDateString() }}" value="{{ $value($name.'_date') }}" {{ $invalid($name.'_date') }}>
                <output aria-hidden="true"></output>
            </span>
            <select class="time" name="{{ $name }}_time" aria-label="{{ $label }} time" {{ $invalid($name.'_time') }}>
                @foreach ($trip::times() as $time)<option @selected($time === $value($name.'_time'))>{{ $time }}</option>@endforeach
            </select>
        </fieldset>
    @endforeach
    <div class="field">
        <label class="field-label" for="{{ $id }}-people">People</label>
        <span class="stepper">
            <button type="button" aria-label="One person fewer" data-step="-1">&minus;</button>
            <input type="number" id="{{ $id }}-people" name="people" min="1" max="18" required inputmode="numeric" value="{{ $value('people') }}" {{ $invalid('people') }}>
            <button type="button" aria-label="One person more" data-step="1">+</button>
        </span>
    </div>
    <fieldset class="field">
        <legend class="field-label">Driving</legend>
        <span class="choice">
            @foreach (['no' => 'Self-drive', 'yes' => 'With a driver'] as $key => $label)
                <label><input type="radio" name="driver" value="{{ $key }}" @checked($value('driver') === $key) {{ $invalid('driver') }}><span>{{ $label }}</span></label>
            @endforeach
        </span>
    </fieldset>
    <button class="button">{{ $button }}</button>
</form>
