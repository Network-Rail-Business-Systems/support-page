@php
    $layoutName = config('support-page.layout.name');
    $layoutSection = config('support-page.layout.section');
@endphp

@if($layoutName !== null)
    @extends($layoutName)
@endif

@if($layoutSection !== null)
    @section($layoutSection)
@endif
<div class="card">
    <div class="card-body p-5">
        {{ $slot }}
    </div>
</div>

@if($layoutSection !== null)
    @endsection
@endif
