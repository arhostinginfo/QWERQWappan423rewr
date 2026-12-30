{{-- One batch of gallery cards; used for the first page and for every batch loaded while scrolling --}}
@foreach($items as $item)
    @if($type === 'photos')
        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="gal-photo-card" role="button" tabindex="0"
                 data-src="{{ asset('storage/' . $item->attachment) }}"
                 data-name="{{ $item->name ?? '' }}"
                 title="{{ $item->name ?? 'शीर्षक नाही' }}">
                <img src="{{ asset('storage/' . $item->attachment) }}" alt="{{ $item->name ?? '' }}" loading="lazy">
                <div class="gal-name">{{ $item->name ?? 'शीर्षक नाही' }}</div>
            </div>
        </div>
    @else
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="gal-video-card" role="button" tabindex="0"
                 data-src="{{ asset('storage/' . $item->attachment) }}"
                 data-name="{{ $item->name ?? 'शीर्षक उपलब्ध नाही' }}"
                 title="{{ $item->name ?? 'शीर्षक उपलब्ध नाही' }}">
                <video class="gal-video-thumb" preload="none" muted style="pointer-events:none;"
                       data-thumb="{{ asset('storage/' . $item->attachment) }}#t=0.5"></video>
                <div class="play-overlay">
                    <div class="play-btn"><i class="fa fa-play ms-1"></i></div>
                </div>
                <div class="gal-name">{{ $item->name ?? 'शीर्षक उपलब्ध नाही' }}</div>
            </div>
        </div>
    @endif
@endforeach
