@foreach(request()->query() as $key=>$value)
@if(is_scalar($value) && !in_array($key,$exclude,true))<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif
@endforeach
