{{-- خطوات الشراء: $step = 1 (السلة) / 2 (البيانات) / 3 (التأكيد) --}}
<div class="steps" aria-label="خطوات الطلب">
    @foreach(['السلة', 'بيانات التوصيل', 'تأكيد الطلب'] as $i => $label)
        @php $n = $i + 1; @endphp
        <span class="{{ $n < $step ? 'is-done' : ($n === $step ? 'is-current' : '') }}">
            <b>@if($n < $step)<i class="fa-solid fa-check"></i>@else{{ $n }}@endif</b> {{ $label }}
        </span>
        @if($n < 3)<span class="sep"></span>@endif
    @endforeach
</div>
