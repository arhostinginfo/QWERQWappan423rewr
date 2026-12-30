@if ($stateLeaders->count())
    <section id="state-leaders" class="card-section gp-plain" data-aos="fade-up">
        <h3 class="gp-group"><span data-mr="राज्य" data-en="State">राज्य</span></h3>
        <div class="gp-members">
            @foreach ($stateLeaders as $leader)
                <div class="gp-member">
                    <img loading="lazy" src="{{ $leader->photo ? asset('storage/' . $leader->photo) : asset('asset/dummy_images/person.jpg') }}" alt="{{ $leader->name }}">
                    <h4>{{ $leader->name }}</h4>
                    <span class="gp-role">{{ $leader->designation }}</span>
                </div>
            @endforeach
        </div>
    </section>
@endif
