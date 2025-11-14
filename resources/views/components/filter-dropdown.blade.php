@props(['options', 'name', 'label', 'selected'])

<label class="filter-label" for="{{ $name }}Dropdown">{{ $label }}:</label>
<select name="{{ $name }}" id="{{ $name }}Dropdown" class="filter-dropdown">
    <option value="">All {{ $label }}s</option>
    @foreach($options as $option)
        <option value="{{ $option->{$name.'_id'} ?? $option['id'] }}" @selected($selected == ($option->{$name.'_id'} ?? $option['id']))>
            {{ $option->{$name} ?? $option['name'] }}
        </option>
    @endforeach
</select>
