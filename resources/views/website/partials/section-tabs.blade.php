{{-- Tabs to move between the section pages; needs $gpname and $current (section key) --}}
@php
    // section tabs shown at the top; committee members only where the home page shows them
    $tabs = [
        ['url' => url($gpname . '/list/officers'), 'key' => 'officers', 'label' => 'अधिकारी', 'icon' => 'fa-user-tie'],
    ];
    if (Str::contains(url()->current(), 'aapligrampanchayat.com')) {
        $tabs[] = ['url' => url($gpname . '/list/members'), 'key' => 'members', 'label' => 'समिती सदस्य', 'icon' => 'fa-users'];
    }
    $tabs = array_merge($tabs, [
        ['url' => url($gpname . '/list/abhiyan'), 'key' => 'abhiyan', 'label' => 'अभियान', 'icon' => 'fa-bullhorn'],
        ['url' => url($gpname . '/list/mahiti'),  'key' => 'mahiti',  'label' => 'माहिती', 'icon' => 'fa-file-pdf'],
        ['url' => url($gpname . '/list/schemes'), 'key' => 'schemes', 'label' => 'शासकीय योजना', 'icon' => 'fa-landmark'],
        ['url' => url($gpname . '/gallery/photos'), 'key' => 'photos', 'label' => 'छायाचित्रे', 'icon' => 'fa-images'],
        ['url' => url($gpname . '/gallery/videos'), 'key' => 'videos', 'label' => 'व्हिडिओ', 'icon' => 'fa-film'],
    ]);
@endphp
<nav class="section-tabs" aria-label="विभाग">
    @foreach($tabs as $tab)
        <a href="{{ $tab['url'] }}" class="{{ $tab['key'] === $current ? 'active' : '' }}" @if($tab['key'] === $current) aria-current="page" @endif>
            <i class="fa {{ $tab['icon'] }}"></i> {{ $tab['label'] }}
        </a>
    @endforeach
</nav>
