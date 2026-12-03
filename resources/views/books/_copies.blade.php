@if ($copies > 0)
    <span class="badge text-bg-success">{{ $copies }} {{ \Illuminate\Support\Str::plural('copy', $copies) }}</span>
@else
    <span class="badge text-bg-danger">No copies</span>
@endif
