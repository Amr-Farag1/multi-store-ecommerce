 @props([
    'type'=> 'text', 'name', 'label' => null, 'value' => ''
 ])
 @if($label)
<label>{{ $label }}</label>
@endif

 <input type="{{$type ?? 'text'}}"
        name="{{$name}}"
       value="{{ old($name, $value)}}"
       {{ $attributes->class([
       'form-control' => !$attributes->has('data-tagify'),
        'is-invalid' => $errors->has($name)
       ]) }}
       >
        @error ($name)
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
