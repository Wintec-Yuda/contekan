@props(['name', 'label', 'value' => null])

<div>
    <label for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $value) }}" {{ $attributes->merge(['type' => 'text']) }}>

    @error($name)
        <p role="alert">{{ $message }}</p>
    @enderror
</div>
