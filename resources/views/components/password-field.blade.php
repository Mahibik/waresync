@props(['name', 'label', 'autocomplete' => 'current-password'])
<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    <div class="pw">
        <input id="{{ $name }}" name="{{ $name }}" type="password" required autocomplete="{{ $autocomplete }}"
               @class(['invalid' => $errors->has($name)]) @if ($errors->has($name)) aria-invalid="true" aria-describedby="{{ $name }}-err" @endif>
        <button type="button" class="pw-toggle" data-toggle="{{ $name }}" aria-label="Show password" aria-pressed="false">
            <svg class="eye" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
            <svg class="eye-off" viewBox="0 0 24 24" aria-hidden="true"><path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path d="m2 2 20 20"/></svg>
        </button>
    </div>
    @error($name)<p class="msg" id="{{ $name }}-err" role="alert">{{ $message }}</p>@enderror
</div>
