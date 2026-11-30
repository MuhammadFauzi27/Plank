@props(["name", "options" => [], "placeholder" => "Semua"])
<select name="{{ $name }}" {{ $attributes->class("rounded-md border-gray-300 bg-white py-1.5 pl-3 pr-8 text-sm focus:border-indigo-500 focus:ring-indigo-500") }}>
    <option value="">{{ $placeholder }}</option>
    @foreach ($options as $value => $label)
        <option value="{{ $value }}" @selected(request($name) == $value)>{{ $label }}</option>
    @endforeach
</select>
