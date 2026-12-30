{{-- One batch of a section page; used for the first page and for every batch loaded while scrolling --}}
@foreach($items as $item)
    @if(in_array($section, ['officers', 'members']))
        @php
            $mobile = ($item->email == '0000000') ? null : $item->mobile;
            $email  = ($item->email == 'dummy@gmail.com') ? null : $item->email;
        @endphp
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="person-card">
                <img src="{{ $item->photo ? asset('storage/' . $item->photo) : asset('asset/dummy_images/person.jpg') }}" alt="{{ $item->name }}" loading="lazy"
                     onerror="this.onerror=null;this.src='{{ asset('asset/dummy_images/person.jpg') }}'">
                <div class="person-info">
                    <div class="person-name">{{ $item->name }}</div>
                    <div class="person-role">{{ $item->designation }}</div>
                    @if($mobile)
                        <a class="person-contact" href="tel:{{ preg_replace('/[^0-9+]/', '', $mobile) }}"><i class="fa fa-phone"></i> {{ $mobile }}</a>
                    @endif
                    @if($email)
                        <a class="person-contact" href="mailto:{{ $email }}"><i class="fa fa-envelope"></i> {{ $email }}</a>
                    @endif
                </div>
            </div>
        </div>
    @elseif($section === 'abhiyan')
        <div class="col-12">
            <div class="row-card">
                <div class="row-date">
                    <span class="d">{{ date('d', strtotime($item->abhiyan_date ?? 'now')) }}</span>
                    <span class="m">{{ date('m-Y', strtotime($item->abhiyan_date ?? 'now')) }}</span>
                </div>
                <div class="row-text">{{ $item->abhiyan_name }}</div>
            </div>
        </div>
    @else
        {{-- schemes (Yojna: Image / Link / PDF) and mahiti (PDFUpload: pdf) --}}
        @php
            $kind = strtolower($item->type_attachment ?? '');
            $href = $kind === 'link' ? $item->attachment_link : asset('storage/' . $item->attachment);
        @endphp
        <div class="col-12">
            <div class="row-card">
                <div class="row-icon">
                    <i class="fa {{ $kind === 'image' ? 'fa-image' : ($kind === 'link' ? 'fa-link' : 'fa-file-pdf') }}"></i>
                </div>
                <div class="row-text">{{ $item->name }}</div>
                @if($kind === 'image')
                    <a class="row-btn" href="{{ $href }}" target="_blank" rel="noopener">
                        <img src="{{ $href }}" alt="{{ $item->name }}" loading="lazy" class="row-thumb">
                    </a>
                @elseif($kind === 'link' && $item->attachment_link)
                    <a class="row-btn" href="{{ $href }}" target="_blank" rel="noopener">इथे क्लिक करा</a>
                @elseif($kind === 'pdf' && $item->attachment)
                    <a class="row-btn" href="{{ $href }}" target="_blank" rel="noopener">PDF उघडा / डाउनलोड करा</a>
                @endif
            </div>
        </div>
    @endif
@endforeach
