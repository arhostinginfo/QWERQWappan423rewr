{{--
    Load-more-on-scroll for a paginated grid.
    Needs: $items (LengthAwarePaginator) and a grid element with id="itemsGrid".
    Without JavaScript the "आणखी पहा" link simply opens the next page.
--}}
<style>
    .load-more-zone { text-align: center; padding: 28px 0 8px; min-height: 60px; }
    .list-loader { display: inline-flex; align-items: center; gap: 10px; color: var(--primary); font-weight: 600; font-size: .9rem; }
    .list-loader[hidden], .list-end[hidden], .list-error[hidden], .btn-load-more[hidden] { display: none !important; }
    .list-loader .spinner {
        width: 26px; height: 26px; border-radius: 50%;
        border: 3px solid color-mix(in srgb, var(--primary) 20%, transparent);
        border-top-color: var(--primary);
        animation: listspin .8s linear infinite;
    }
    @keyframes listspin { to { transform: rotate(360deg); } }
    .btn-load-more {
        display: inline-block; padding: 8px 22px; border-radius: 999px;
        border: 1.5px solid var(--primary); color: var(--primary); background: #fff;
        font-weight: 600; font-size: .88rem; text-decoration: none; transition: background .2s, color .2s;
    }
    .btn-load-more:hover { background: var(--primary); color: #fff; }
    .list-end { color: var(--muted); font-size: .82rem; }
    .list-error { color: #b42318; font-size: .88rem; }
    @media (prefers-reduced-motion: reduce) { .list-loader .spinner { animation-duration: 2s; } }
</style>

<div class="load-more-zone" id="loadMoreZone"
     data-next-page="{{ $items->hasMorePages() ? $items->currentPage() + 1 : '' }}">
    <div class="list-loader" id="listLoader" hidden aria-live="polite">
        <span class="spinner"></span>
        <span>माहिती लोड होत आहे…</span>
    </div>
    @if($items->hasMorePages())
        <a class="btn-load-more" id="btnLoadMore" href="{{ $items->nextPageUrl() }}">
            <i class="fa fa-angle-down me-1"></i> आणखी पहा
        </a>
    @endif
    <div class="list-end" id="listEnd" @if($items->hasMorePages()) hidden @endif>
        @if($items->total() > 0)
            सर्व {{ $items->total() }} नोंदी दाखवल्या
        @endif
    </div>
    <div class="list-error" id="listError" hidden>
        माहिती लोड झाली नाही. <button type="button" class="btn btn-link p-0 align-baseline" id="btnRetry">पुन्हा प्रयत्न करा</button>
    </div>
</div>

<script>
(function () {
    const zone   = document.getElementById('loadMoreZone');
    const grid   = document.getElementById('itemsGrid');
    const loader = document.getElementById('listLoader');
    const btn    = document.getElementById('btnLoadMore');
    const end    = document.getElementById('listEnd');
    const error  = document.getElementById('listError');
    let nextPage = zone.dataset.nextPage;
    let busy     = false;

    function setState(state) {
        loader.hidden = state !== 'loading';
        error.hidden  = state !== 'error';
        end.hidden    = state !== 'end';
        if (btn) btn.hidden = state !== 'idle';
    }

    async function loadMore() {
        if (busy || !nextPage) return;
        busy = true;
        setState('loading');
        try {
            const url = new URL(window.location.href);
            url.searchParams.set('page', nextPage);
            url.searchParams.set('partial', '1');
            const res = await fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(res.status);
            const data = await res.json();
            grid.insertAdjacentHTML('beforeend', data.html);
            nextPage = data.next_page;
            document.dispatchEvent(new CustomEvent('items:loaded'));
            setState(nextPage ? 'idle' : 'end');
        } catch (e) {
            setState('error');
        } finally {
            busy = false;
        }
        // the observer fires only on a change, so keep going while the end of the list is still in view
        if (nextPage && error.hidden && zone.getBoundingClientRect().top < window.innerHeight + 400) {
            setTimeout(loadMore, 50);
        }
    }

    if (btn) btn.addEventListener('click', function (e) { e.preventDefault(); loadMore(); });
    document.getElementById('btnRetry').addEventListener('click', loadMore);

    // load the next batch automatically when the visitor scrolls near the end of the list
    if ('IntersectionObserver' in window && nextPage) {
        const io = new IntersectionObserver(function (entries) {
            if (entries[0].isIntersecting && nextPage && error.hidden) loadMore();
            if (!nextPage) io.disconnect();
        }, { rootMargin: '400px 0px' });
        io.observe(zone);
    }
})();
</script>
