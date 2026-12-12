@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'form-error-list']) }}>
        @foreach ((array) $messages as $message)
            <li class="form-error">{{ $message }}</li>
        @endforeach
    </ul>
@endif
