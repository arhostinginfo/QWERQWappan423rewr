{{-- "View all" button for a home page section; shown only when the section has more than the home page lists.
     Needs: $url, $total, $shown, $mr (Marathi label), $en (English label), optional $icon --}}
@if($total > $shown)
    <a href="{{ $url }}" class="gp-all view-all-btn">
        <i class="fa {{ $icon ?? 'fa-list' }} me-1"></i>
        <span data-mr="{{ $mr }} ({{ $total }})" data-en="{{ $en }} ({{ $total }})">{{ $mr }} ({{ $total }})</span>
    </a>
@endif
