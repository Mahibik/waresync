@if (old('_edit') && $errors->any())
    <div class="flash bad" role="alert">@foreach ($errors->all() as $m)<div>{{ $m }}</div>@endforeach</div>
@endif
