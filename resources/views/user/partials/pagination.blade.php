{{--
    ترقيم الصفحات للمعرض والأقسام.
    - زرار "عرض المزيد" بيحمّل الصفحة الجاية ويضيفها تحت من غير ما الصفحة تعمل reload (gt.js).
    - روابط الصفحات العادية تحتيه بتشتغل لو الجافاسكريبت مش متاح، ومفيدة لمحركات البحث.
--}}
@if ($paginator->hasPages())
    <nav class="pager" data-pager aria-label="صفحات المنتجات">
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="btn btn--dark btn--lg pager__more" data-load-more rel="next">
                عرض المزيد
                <small>({{ $paginator->total() - $paginator->lastItem() }} منتج كمان)</small>
            </a>
        @endif

        <div class="pager__links">
            @if ($paginator->onFirstPage())
                <span class="pager__btn is-disabled" aria-disabled="true"><i class="fa-solid fa-chevron-right"></i></span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="pager__btn" rel="prev" aria-label="الصفحة السابقة"><i class="fa-solid fa-chevron-right"></i></a>
            @endif

            @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span class="pager__btn is-active" aria-current="page">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="pager__btn">{{ $page }}</a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="pager__btn" rel="next" aria-label="الصفحة التالية"><i class="fa-solid fa-chevron-left"></i></a>
            @else
                <span class="pager__btn is-disabled" aria-disabled="true"><i class="fa-solid fa-chevron-left"></i></span>
            @endif
        </div>

        <p class="pager__info">عرض {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} من {{ $paginator->total() }} منتج</p>
    </nav>
@endif
