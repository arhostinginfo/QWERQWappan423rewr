 @extends('website.layout.header')

 @section('content')
     <!-- Carousel -->
     <div class="gp-hero">
         @if (count($slider))
             <div id="mainCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
                 <div class="carousel-inner">
                     @foreach ($slider as $i => $data)
                         <div class="carousel-item @if ($i == 0) active @endif" style="--photo: url('{{ asset('storage/' . ($data->photo ?? 'default.jpg')) }}')"><img
                                 src="{{ asset('storage/' . ($data->photo ?? 'default.jpg')) }}" class="d-block w-100"
                                 @if ($i == 0) fetchpriority="high" @else loading="lazy" @endif
                                 alt=""></div>
                     @endforeach
                 </div>
                 @if (count($slider) > 1)
                     <div class="carousel-indicators">
                         @foreach ($slider as $i => $data)
                             <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="{{ $i }}" @if ($i == 0) class="active" aria-current="true" @endif aria-label="छायाचित्र {{ $i + 1 }}"></button>
                         @endforeach
                     </div>
                 @endif
                 <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
                     <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                     <span class="visually-hidden">Prev</span>
                 </button>
                 <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
                     <span class="carousel-control-next-icon" aria-hidden="true"></span>
                     <span class="visually-hidden">Next</span>
                 </button>
             </div>
                 <script>
                     // load the next slide's photo while the current one is shown, so the fade never shows a blank slide
                     document.getElementById('mainCarousel').addEventListener('slid.bs.carousel', function (e) {
                         const items = this.querySelectorAll('.carousel-item img');
                         const next = items[(e.to + 1) % items.length];
                         if (next) next.loading = 'eager';
                     });
                     window.addEventListener('load', function () {
                         const second = document.querySelectorAll('#mainCarousel .carousel-item img')[1];
                         if (second) second.loading = 'eager';
                     });
                 </script>
         @else
             <div id="mainCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
                 <div class="carousel-inner">
                     <div class="carousel-item active"><img src="{{ asset('asset/dummy_images/gp.png') }}" class="d-block w-100" alt="image"></div>
                 </div>
             </div>
         @endif
         <div class="gp-hero-overlay">
             <div class="gp-hero-text">
                 <p class="gp-hero-eyebrow">{{ $navbar->address ?? '' }}</p>
                 <h1>{{ $navbar->name ?? 'ग्रामपंचायत' }}
                     <span>{{ $welcomenote->title ?? 'आपले स्वागत आहे' }}</span>
                 </h1>
                 <p class="gp-hero-sub">{{ $navbar->footer_desc ?? '' }}</p>
                 <div class="gp-hero-btns">
                     <a class="gp-btn gp-btn-light" href="#dakhala"><i class="gp-i icon-file-text" aria-hidden="true"></i> <span data-mr="दाखला अर्ज" data-en="Apply for Certificate">दाखला अर्ज</span> <i class="gp-i icon-arrow-right" aria-hidden="true"></i></a>
                     <a class="gp-btn gp-btn-ghost" href="#contact"><i class="gp-i icon-message-circle" aria-hidden="true"></i> <span data-mr="संपर्क / तक्रार" data-en="Contact / Complaint">संपर्क / तक्रार</span></a>
                 </div>
                 <a class="gp-hero-link" href="#ghar-patti-tax"><i class="gp-i icon-indian-rupee" aria-hidden="true"></i> <span data-mr="कर माहिती पहा" data-en="View Tax Information">कर माहिती पहा</span></a>
             </div>
         </div>
     </div>

         <script>
             /* slider: pictures of an unusual shape or small size are shown whole instead of filling the section */
             document.querySelectorAll('#mainCarousel .carousel-item img').forEach(function (img) {
                 function shape() {
                     var r = img.naturalWidth / img.naturalHeight;
                     img.parentNode.classList.toggle('gp-whole', r < 1.2 || r > 2.4 || img.naturalWidth < 640);
                 }
                 if (img.complete && img.naturalWidth) shape(); else img.addEventListener('load', shape);
             });
         </script>

     <!-- Counts of what is on this website (existing data; empty ones are not shown) -->
     @php
         $gpStats = array_filter([
             [$counts['officers'], url($gpname . '/list/officers'), 'users', 'अधिकारी', 'Officers'],
             [$counts['abhiyan'], url($gpname . '/list/abhiyan'), 'megaphone', 'अभियान', 'Mission News'],
             [$counts['schemes'], url($gpname . '/list/schemes'), 'landmark', 'शासकीय योजना', 'Govt. Schemes'],
             [$counts['photos'], url($gpname . '/gallery/photos'), 'images', 'छायाचित्रे', 'Photos'],
             [$counts['videos'], url($gpname . '/gallery/videos'), 'film', 'व्हिडिओ', 'Videos'],
         ], fn ($s) => $s[0] > 0);
     @endphp
     @if ($gpStats)
         <div class="page-container gp-stats">
             @foreach ($gpStats as [$n, $link, $icon, $mr, $en])
                 <a href="{{ $link }}"><i class="gp-i icon-{{ $icon }}" aria-hidden="true"></i><span><b>{{ $n }}</b> <span data-mr="{{ $mr }}" data-en="{{ $en }}">{{ $mr }}</span></span></a>
             @endforeach
         </div>
     @endif

     <div class="page-container">
         <!-- Marquee -->
         <div class="marquee-wrap" data-aos="fade-up">
             <div class="gp-ticker">
                 <div class="gp-ticker-label"><i class="gp-i icon-megaphone" aria-hidden="true"></i> <span data-mr="ताजी बातमी" data-en="Latest News">ताजी बातमी</span></div>
                 <div class="flex-grow-1 overflow-hidden">
                     <div id="marqueeText" class="marquee"><span class="section-title">{{ $marquee ?: '"मुख्यमंत्री समृद्ध पंचायतराज अभियान शुभारंभ १७ सप्टेंबर २०२५ रोजी सकाळी १० वाजता"' }}</span></div>
                 </div>
                 <div class="gp-ticker-btn">
                     <button id="marqueeToggle" aria-label="बातमी थांबवा / सुरू करा" class="btn btn-sm btn-primary" onclick="toggleMarquee()">⏸</button>
                 </div>
             </div>
         </div>
     </div>
     <!-- page-container -->
     <!-- Main content -->
     <main class="page-container">
         <!-- People -->
         <div class="gp-team">
             <span class="gp-eyebrow" data-mr="प्रशासन" data-en="Administration">प्रशासन</span>
             <h2 class="section-title" data-mr="पदाधिकारी व अधिकारी" data-en="Office Bearers and Officers">पदाधिकारी व अधिकारी</h2>
             @include('website.partials.state-leaders')

             @if (Str::contains(url()->current(), 'aapligrampanchayat.com'))
                 <!-- समिती सदस्य -->
                 <section id="committee_members" class="card-section gp-plain" data-aos="fade-up">
                     <h3 class="gp-group"><span data-mr="समिती सदस्य तपशील" data-en="Committee Members">समिती सदस्य तपशील</span></h3>
                     <div id="sadsya-photos" class="gp-members">
                     @if (count($sadsyaAll))
                         @foreach ($sadsyaAll as $i => $sadsya)
                             <div class="gp-member">
                                 <img loading="lazy" src="{{ $sadsya->photo ? asset('storage/' . $sadsya->photo) : asset('asset/dummy_images/person.jpg') }}" alt="{{ $sadsya->name ?? 'name' }}">
                                 <h4>{{ $sadsya->name ?? 'name' }}</h4>
                                 <span class="gp-role">{{ $sadsya->designation ?? 'designation' }}</span>
                                 @if (!empty($sadsya->mobile) && $sadsya->email != '0000000')
                                     <span class="gp-reach"><i class="gp-i icon-phone" aria-hidden="true"></i> {{ $sadsya->mobile }}</span>
                                 @endif
                                 @if (!empty($sadsya->email) && $sadsya->email != 'dummy@gmail.com')
                                     <span class="gp-reach gp-mail"><i class="gp-i icon-mail" aria-hidden="true"></i> <span>{!! str_replace('@', '<wbr>@', e($sadsya->email)) !!}</span></span>
                                 @endif
                             </div>
                         @endforeach
                     @else
                         <div class="gp-member">
                             <img loading="lazy" src="{{ asset('asset/dummy_images/person.jpg') }}" alt="सरपंच">
                             <h4>सरपंच नाव</h4>
                             <span class="gp-role">सरपंच</span>
                         </div>
                     @endif
                     </div>
                     <div class="gp-more-link">@include('website.partials.view-all', ['url' => url($gpname . '/list/members'), 'total' => $counts['members'], 'shown' => $sadsyaAll->count(), 'mr' => 'सर्व सदस्य पहा', 'en' => 'View All Members', 'icon' => 'fa-users'])</div>
                 </section>
             @endif

             <section id="officers_details" class="card-section gp-plain" data-aos="fade-up">
                 <h3 class="gp-group"><span data-mr="अधिकाऱ्यांचा संपर्क तपशील" data-en="Officers Contact Details">अधिकाऱ्यांचा संपर्क तपशील</span></h3>
                 <div id="officer-photos" class="gp-members">
                     @if (count($officerData))
                         @foreach ($officerData as $i => $officer)
                             <div class="gp-member">
                                 <img loading="lazy" src="{{ $officer->photo ? asset('storage/' . $officer->photo) : asset('asset/dummy_images/person.jpg') }}" alt="{{ $officer->name ?? 'name' }}">
                                 <h4>{{ $officer->name ?? 'name' }}</h4>
                                 <span class="gp-role">{{ $officer->designation ?? 'designation' }}</span>
                                 @if (!empty($officer->mobile) && $officer->email != '0000000')
                                     <span class="gp-reach"><i class="gp-i icon-phone" aria-hidden="true"></i> {{ $officer->mobile }}</span>
                                 @endif
                                 @if (!empty($officer->email) && $officer->email != 'dummy@gmail.com')
                                     <span class="gp-reach gp-mail"><i class="gp-i icon-mail" aria-hidden="true"></i> <span>{!! str_replace('@', '<wbr>@', e($officer->email)) !!}</span></span>
                                 @endif
                             </div>
                         @endforeach
                     @else
                         <div class="gp-member">
                             <img loading="lazy" src="{{ asset('asset/dummy_images/person.jpg') }}" alt="ग्रामवीकास अधिकारी">
                             <h4>ग्रामवीकास अधिकारी नाव</h4>
                             <span class="gp-role">ग्रामवीकास अधिकारी</span>
                         </div>
                     @endif
                 </div>
                 <div class="gp-more-link">@include('website.partials.view-all', ['url' => url($gpname . '/list/officers'), 'total' => $counts['officers'], 'shown' => $officerData->count(), 'mr' => 'सर्व अधिकारी पहा', 'en' => 'View All Officers', 'icon' => 'fa-user-tie'])</div>
             </section>
         </div>

         <!-- Welcome -->
         <section id="welcome" class="card-section gp-plain" data-aos="fade-up">
             @php $gpPhoto = $famouslocations->last()->photo ?? $slider->first()->photo ?? null; @endphp
             <div class="{{ $gpPhoto ? 'gp-welcome' : '' }}">
                 <div>
                     <span class="gp-eyebrow" data-mr="आमचे गाव" data-en="Our Village">आमचे गाव</span>
                     <h2 class="section-title">{{ $welcomenote ? ($welcomenote->title ?? 'Welcome') : 'ग्रामपंचायतमध्ये आपले स्वागत आहे.' }}</h2>
                     <div class="gp-richtext" id="gpWelcomeText">
                         @if ($welcomenote)
                             @if (!empty($welcomenote->content))
                                 {!! strip_tags($welcomenote->content, '<p><br><b><strong><i><em><u><ul><ol><li><h1><h2><h3><h4><h5><h6><span><a>') !!}
                             @else
                                 <p>No welcome note available.</p>
                             @endif
                         @else
                             <p>ग्रामपंचायतीचे कार्य विविध क्षेत्रांमध्ये विभागलेले आहे:</p>

                     <h5 id="public-works">अ. सार्वजनिक सुविधा आणि बांधकाम (Public
                         Utilities and Construction)</h5>
                     <ul>
                         <li><strong>पाणीपुरवठा:</strong>
                             पिण्याच्या पाण्याची व्यवस्था करणे.
                         </li>
                         <li><strong>दिवाबत्ती:</strong>
                             गावातील रस्त्यांवर पथदिवे (Street Lights) लावणे व त्यांची देखभाल करणे.
                         </li>
                         <li><strong>रस्ते:</strong>
                             गावातील रस्ते, पूल, नाले (Drains) यांची बांधणी व दुरुस्ती करणे.
                         </li>
                         <li><strong>सार्वजनिक
                                 स्वच्छता:</strong> गावातील सार्वजनिक जागांची व गटारांची स्वच्छता राखणे.
                         </li>
                         <li><strong>बांधकामे:</strong>
                             सार्वजनिक सभागृह, वाचनालये, व्यायामशाळा, क्रीडांगणे, इत्यादींची व्यवस्था करणे.
                         </li>
                     </ul>

                     <h5 id="social-welfare">ब. सामाजिक आणि कल्याणकारी कार्ये
                         (Social and Welfare Functions)</h5>
                     <ul>
                         <li><strong>शिक्षण:</strong>
                             प्राथमिक शिक्षणाच्या सुविधा उपलब्ध करून देणे आणि साक्षरता वाढवणे.
                         </li>
                         <li><strong>आरोग्य:</strong>
                             सार्वजनिक आरोग्य आणि स्वच्छता राखणे, वैद्यकीय सेवांसाठी मदत करणे.
                         </li>
                         <li><strong>समाज
                                 कल्याण:</strong> दारूबंदी, जुगारबंदी यांस प्रोत्साहन देणे. निराधार, विधवा, अपंग व्यक्तींना
                             शासकीय योजनांचा लाभ मिळवून देणे.
                         </li>
                         <li><strong>जन्म-मृत्यू-विवाह
                                 नोंदणी:</strong> गावातील जन्म, मृत्यू आणि विवाहाची अधिकृत नोंदणी ठेवणे.
                         </li>
                     </ul>

                     <h5 id="financial-admin">क. आर्थिक आणि प्रशासकीय कार्ये
                         (Financial and Administrative Functions)</h5>
                     <ul>
                         <li><strong>कर
                                 आकारणी:</strong> घरपट्टी, पाणीपट्टी, व्यवसाय कर (Trade Tax) इत्यादी स्थानिक कर आणि शुल्के
                             आकारणे व त्यांची वसुली करणे.
                         </li>
                         <li><strong>नियोजन:</strong>
                             गावाच्या विकासासाठी वार्षिक अंदाजपत्रक (Budget) आणि ग्राम विकास आराखडा (GPDP - Gram Panchayat
                             Development Plan) तयार करणे.
                         </li>
                         <li><strong>योजना
                                 अंमलबजावणी:</strong> केंद्र व राज्य शासनाच्या विविध विकास योजना (उदा. मनरेगा, घरकुल योजना)
                             गावामध्ये राबवणे.
                         </li>
                         <li><strong>अभिलेख
                                 (Records):</strong> ग्रामपंचायतीचे दफ्तर, मालमत्ता नोंदी व इतर कागदपत्रे सुस्थितीत ठेवणे.
                         </li>
                     </ul>

                     <h5 id="agriculture">ड. कृषी आणि पशुसंवर्धन (Agriculture
                         and Animal Husbandry)</h5>
                     <ul>
                         <li><strong>शेती:</strong>
                             शेतीत सुधारणा करण्यासाठी शेतकऱ्यांना मार्गदर्शन करणे.
                         </li>
                         <li><strong>पशुसंवर्धन:</strong>
                             पशुधनाची काळजी घेण्यासाठी प्रयत्न करणे.
                         </li>
                     </ul>
                         @endif
                     </div>
                     <div class="gp-btn-row">
                         <a class="gp-btn gp-btn-navy" href="#places"><span data-mr="प्रसिद्ध स्थळे" data-en="Famous Places">प्रसिद्ध स्थळे</span> <i class="gp-i icon-arrow-right" aria-hidden="true"></i></a>
                         <a class="gp-btn gp-btn-line" href="#officers_details"><i class="gp-i icon-users" aria-hidden="true"></i> <span data-mr="अधिकारी" data-en="Officers">अधिकारी</span></a>
                     </div>
                 </div>
                 @if ($gpPhoto)
                     <div class="gp-frame"><img class="gp-welcome-img" loading="lazy" src="{{ asset('storage/' . $gpPhoto) }}" alt=""></div>
                 @endif
             </div>
         </section>

         <div class="gp-split gp-split-wide">
         <!-- Abhiyan -->
         <section id="news" class="card-section" data-aos="fade-up">
             <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                 <div class="gp-card-head"><i class="gp-i icon-megaphone" aria-hidden="true"></i><div class="section-title" data-mr="मुख्यमंत्री समृद्ध पंचायतराज अभियान" data-en="CM Samrudh Panchayatraj Mission">मुख्यमंत्री समृद्ध पंचायतराज अभियान</div></div>
                 @include('website.partials.view-all', ['url' => url($gpname . '/list/abhiyan'), 'total' => $counts['abhiyan'], 'shown' => $AbhiyanAll->count(), 'mr' => 'सर्व बातम्या पहा', 'en' => 'View All News', 'icon' => 'fa-bullhorn'])
             </div>
             <ul class="gp-notices">
                 @forelse ($AbhiyanAll as $i => $sadsya)
                     <li>
                         <span class="gp-date"><b>{{ date('d', strtotime($sadsya->abhiyan_date ?? '1970-01-01')) }}</b>{{ date('M Y', strtotime($sadsya->abhiyan_date ?? '1970-01-01')) }}</span>
                         <span>{{ $sadsya->abhiyan_name ?? 'abhiyan_name' }}</span>
                     </li>
                 @empty
                     <li>
                         <span class="gp-date"><b>17</b>Sep 2025</span>
                         <span>मुख्यमंत्री समृद्ध पंचायतराज अभियान शुभारंभ १७ सप्टेंबर २०२५ रोजी सकाळी १० वाजता</span>
                     </li>
                 @endforelse
             </ul>
         </section>

         <section id="mopr" class="card-section" data-aos="fade-up">
             <div class="container">
                 <!-- Section Title -->
                 <div class="gp-card-head"><i class="gp-i icon-external-link" aria-hidden="true"></i><div class="section-title" data-mr="महत्वाच्या लिंक" data-en="Important Links">महत्वाच्या लिंक</div></div>
                 <div class="accordion" id="moprAccordion">
                     <!-- एम ओपी आर -->
                     <div class="accordion-item">
                         <h2 class="accordion-header" id="headingMopr1">
                             <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                 data-bs-target="#collapseMopr1" aria-expanded="false" aria-controls="collapseMopr1">
                                 <i class="gp-i icon-landmark" aria-hidden="true"></i> एम ओपी आर
                             </button>
                         </h2>
                         <div id="collapseMopr1" class="accordion-collapse collapse show" aria-labelledby="headingMopr1"
                             data-bs-parent="#moprAccordion">
                             <div class="accordion-body">
                                 <div class="row g-4">
                                     <!-- GPDP -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">जीपीडीपी</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://gpdp.nic.in/" target="_blank">इथे क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- पंचायत निर्णय पोर्टलसभा -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">पंचायत निर्णय पोर्टलसभा</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://meetingonline.gov.in/" target="_blank">इथे क्लिक
                                                     करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- India@75 -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">India@75</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://indiaat75.nic.in/" target="_blank">इथे क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- LGD -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">एल जी डी</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://lgdirectory.gov.in/" target="_blank">इथे क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- ऑडिट ऑनलाइन -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">ऑनलाइन लेखा परीक्षा</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://auditonline.gov.in/" target="_blank">इथे क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- नागरिक चार्टर -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">नागरिक चार्टर</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://panchayatcharter.nic.in/#/" target="_blank">इथे क्लिक
                                                     करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- ग्राम ऊर्जा स्वराज -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">ग्राम ऊर्जा स्वराज</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://egramswaraj.gov.in/urjaDashboard.do"
                                                     target="_blank">इथे क्लिक
                                                     करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- सर्विस प्लस -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">सर्विस प्लस</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://serviceonline.gov.in/" target="_blank">इथे क्लिक
                                                     करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- प्रशिक्षण प्रबंधन -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">प्रशिक्षण प्रबंधन</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://trainingonline.gov.in/" target="_blank">इथे क्लिक
                                                     करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- आरजीएसए -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">आरजीएसए</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://rgsa.gov.in/" target="_blank">इथे क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- पंचायत पुरस्कार -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">पंचायत पुरस्कार</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="http://panchayataward.gov.in/" target="_blank">इथे क्लिक
                                                     करा</a>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <!-- महाराष्ट्र राज्य ग्रामीण जीवनोन्नती अभियान -->
                     <div class="accordion-item">
                         <h2 class="accordion-header" id="headingMopr2">
                             <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                 data-bs-target="#collapseMopr2" aria-expanded="false" aria-controls="collapseMopr2">
                                 <i class="gp-i icon-landmark" aria-hidden="true"></i> महाराष्ट्र राज्य ग्रामीण जीवनोन्नती अभियान
                             </button>
                         </h2>
                         <div id="collapseMopr2" class="accordion-collapse collapse" aria-labelledby="headingMopr2"
                             data-bs-parent="#moprAccordion">
                             <div class="accordion-body">
                                 <div class="row g-4">
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">महाराष्ट्र राज्य ग्रामीण जीवनोन्नती अभियान</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://www.umed.in/" target="_blank">इथे क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <!-- स्वच्छ भारत अभियान -->
                     <div class="accordion-item">
                         <h2 class="accordion-header" id="headingMopr3">
                             <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                 data-bs-target="#collapseMopr3" aria-expanded="false" aria-controls="collapseMopr3">
                                 <i class="gp-i icon-landmark" aria-hidden="true"></i> स्वच्छ भारत अभियान
                             </button>
                         </h2>
                         <div id="collapseMopr3" class="accordion-collapse collapse" aria-labelledby="headingMopr3"
                             data-bs-parent="#moprAccordion">
                             <div class="accordion-body">
                                 <div class="row g-4">
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">स्वच्छ भारत अभियान</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://swachhbharatmission.ddws.gov.in/" target="_blank">इथे
                                                     क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <!-- महात्मा गांधी राष्ट्रीय ग्रामीण रोजगार हमी योजना -->
                     <div class="accordion-item">
                         <h2 class="accordion-header" id="headingMopr4">
                             <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                 data-bs-target="#collapseMopr4" aria-expanded="false" aria-controls="collapseMopr4">
                                 <i class="gp-i icon-landmark" aria-hidden="true"></i> महात्मा गांधी राष्ट्रीय ग्रामीण रोजगार हमी योजना
                             </button>
                         </h2>
                         <div id="collapseMopr4" class="accordion-collapse collapse" aria-labelledby="headingMopr4"
                             data-bs-parent="#moprAccordion">
                             <div class="accordion-body">
                                 <div class="row g-4">
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">महात्मा गांधी राष्ट्रीय ग्रामीण रोजगार हमी योजना</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://nregastrep.nic.in/netnrega/homestciti.aspx?state_code=18&state_name=MAHARASHTRA&lflag=eng&labels=labels"
                                                     target="_blank">इथे क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <!-- प्रधान मंत्री आवास योजना-ग्रामीण -->
                     <div class="accordion-item">
                         <h2 class="accordion-header" id="headingMopr5">
                             <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                 data-bs-target="#collapseMopr5" aria-expanded="false" aria-controls="collapseMopr5">
                                 <i class="gp-i icon-landmark" aria-hidden="true"></i> प्रधान मंत्री आवास योजना-ग्रामीण
                             </button>
                         </h2>
                         <div id="collapseMopr5" class="accordion-collapse collapse" aria-labelledby="headingMopr5"
                             data-bs-parent="#moprAccordion">
                             <div class="accordion-body">
                                 <div class="row g-4">
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">प्रधान मंत्री आवास योजना-ग्रामीण</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://pmayg.dord.gov.in/netiayHome/Home.aspx" target="_blank">इथे
                                                     क्लिक
                                                     करा</a>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </section>
         </div>

         <div class="gp-split">
         <!-- Photo Gallery -->
         <section id="photo-gallary" class="card-section" data-aos="fade-up">
             <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                 <div class="gp-card-head gp-tile"><i class="gp-i icon-image" aria-hidden="true"></i><div class="section-title" data-mr="छायाचित्र प्रदर्शनी" data-en="Photo Gallery">छायाचित्र प्रदर्शनी</div></div>
                 @include('website.partials.view-all', ['url' => url($gpname . '/gallery/photos'), 'total' => $counts['photos'], 'shown' => $gallay_photos->count(), 'mr' => 'सर्व छायाचित्रे पहा', 'en' => 'View All Photos', 'icon' => 'fa-images'])
             </div>
             @if (count($gallay_photos))
             <div class="gp-photos">
                 @foreach ($gallay_photos as $i => $gallay_photo)
                     <div class="gp-media-card">
                         <div class="gallery-photo-card" data-bs-toggle="modal" data-bs-target="#photoModal"
                              data-bs-image="{{ asset('storage/' . ($gallay_photo->attachment ?? 'default.jpg')) }}"
                              data-bs-name="{{ $gallay_photo->name ?? 'शीर्षक उपलब्ध नाही' }}">
                             <img loading="lazy" src="{{ asset('storage/' . ($gallay_photo->attachment ?? 'default.jpg')) }}"
                                  alt="{{ $gallay_photo->name ?? 'name of image' }}">
                             <div class="gallery-photo-name" title="{{ $gallay_photo->name ?? 'शीर्षक उपलब्ध नाही' }}">{{ $gallay_photo->name ?? 'शीर्षक उपलब्ध नाही' }}</div>
                         </div>
                     </div>
                 @endforeach
             </div>
             @else
                 <p class="gp-none" data-mr="सध्या छायाचित्रे उपलब्ध नाहीत." data-en="No photos available yet.">सध्या छायाचित्रे उपलब्ध नाहीत.</p>
             @endif
         </section>

         <!-- Video Gallery -->
         <section id="video-gallary" class="card-section" data-aos="fade-up">
             <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                 <div class="gp-card-head gp-tile"><i class="gp-i icon-play" aria-hidden="true"></i><div class="section-title" data-mr="चलतचित्र प्रदर्शनी" data-en="Video Gallery">चलतचित्र प्रदर्शनी</div></div>
                 @include('website.partials.view-all', ['url' => url($gpname . '/gallery/videos'), 'total' => $counts['videos'], 'shown' => $gallay_videos->count(), 'mr' => 'सर्व व्हिडिओ पहा', 'en' => 'View All Videos', 'icon' => 'fa-play-circle'])
             </div>
             @if (count($gallay_videos))
             <div class="gp-videos">
                 @foreach ($gallay_videos as $i => $gallay_video)
                     <div class="gp-media-card">
                         <div class="gallery-video-card"
                              onclick="openIndexVideoModal('{{ asset('storage/' . ($gallay_video->attachment ?? 'default.mp4')) }}', '{{ addslashes($gallay_video->name ?? 'शीर्षक उपलब्ध नाही') }}')"
                              title="{{ $gallay_video->name ?? 'शीर्षक उपलब्ध नाही' }}"
                              style="cursor:pointer;">
                             <video preload="metadata" muted style="pointer-events:none;">
                                 <source src="{{ asset('storage/' . ($gallay_video->attachment ?? 'default.mp4')) }}#t=0.5" type="video/mp4">
                             </video>
                             <div class="play-overlay-index">
                                 <div class="play-btn-index"><i class="fa fa-play ms-1"></i></div>
                             </div>
                             <div class="gallery-photo-name" title="{{ $gallay_video->name ?? 'शीर्षक उपलब्ध नाही' }}">{{ $gallay_video->name ?? 'शीर्षक उपलब्ध नाही' }}</div>
                         </div>
                     </div>
                 @endforeach
             </div>
             @else
                 <p class="gp-none" data-mr="सध्या व्हिडिओ उपलब्ध नाहीत." data-en="No videos available yet.">सध्या व्हिडिओ उपलब्ध नाहीत.</p>
             @endif
         </section>
         </div>

         {{-- Video Modal --}}
         <div class="modal fade" id="indexVideoModal" tabindex="-1" aria-hidden="true">
             <div class="modal-dialog modal-dialog-centered gp-modal-dialog">
                 <div class="modal-content gp-modal-content">
                     <div class="modal-header gp-modal-header">
                         <h6 class="mb-0 fw-bold gp-modal-title" id="indexVideoModalTitle"></h6>
                         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                     </div>
                     <div class="modal-body p-0 bg-black gp-modal-body">
                         <video id="indexVideoPlayer" controls class="gp-video-player">
                             <source id="indexVideoSource" src="" type="video/mp4">
                         </video>
                     </div>
                     <div class="modal-footer gp-modal-footer">
                         <i class="fa fa-film me-2 text-muted"></i>
                         <small class="text-muted" id="indexVideoCaption"></small>
                     </div>
                 </div>
             </div>
         </div>

         {{-- Photo Modal --}}
         <div class="modal fade" id="photoModal" tabindex="-1" aria-hidden="true">
             <div class="modal-dialog modal-dialog-centered gp-modal-dialog">
                 <div class="modal-content gp-modal-content">
                     <div class="modal-header gp-modal-header">
                         <h6 class="mb-0 fw-bold gp-modal-title" id="photoModalTitle"></h6>
                         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                     </div>
                     <div class="modal-body gp-modal-body text-center">
                         <img loading="lazy" id="modalImage" src="" class="gp-modal-img rounded" alt="preview">
                     </div>
                     <div class="modal-footer gp-modal-footer justify-content-center">
                         <i class="fa fa-image me-2 text-muted"></i>
                         <small class="text-muted" id="photoModalCaption"></small>
                     </div>
                 </div>
             </div>
         </div>

         <!-- Dakhala Form Section -->
         <section id="dakhala" class="card-section">
             <div class="section-title gp-center"><span data-mr="विवीध दाखल्यासांठी अर्ज सुविधा" data-en="Certificate Application Facility">विवीध दाखल्यासांठी अर्ज सुविधा</span></div>

             @if (session('dakhala_success'))
                <div class="alert alert-success">{{ session('dakhala_success') }}</div>
            @endif


            @if (session('dakhala_error'))
                <div class="alert alert-danger">{{ session('dakhala_error') }}</div>
            @endif

            @if ($errors->dakhala->any())
                 <div class="alert alert-danger">
                     @foreach ($errors->dakhala->all() as $message)
                         <div>{{ $message }}</div>
                     @endforeach
                 </div>
                 <script>window.addEventListener('load', function () { document.getElementById('dakhala').scrollIntoView(); });</script>
             @endif

             <form action="{{ route('dakhala.store') }}" method="POST" class="gp-form">
                 @csrf
                 <div class="gp-form-group">
                 <div class="gp-form-head"><span>१</span> <b data-mr="अर्जदाराची माहिती" data-en="Applicant Details">अर्जदाराची माहिती</b></div>
                 <div class="gp-form-grid">
                 <div class="mb-3">
                    <label class="form-label" for="gp-d-mobile_no" data-mr="अर्जदाराचा मोबाइल क्रमांक/ WhatsApp क्रमांक" data-en="Applicant Mobile / WhatsApp No.">अर्जदाराचा मोबाइल क्रमांक/ WhatsApp क्रमांक</label>
                    <input type="tel"
                        name="mobile_no" id="gp-d-mobile_no" value="{{ $errors->dakhala->any() ? old('mobile_no') : '' }}"
                        class="form-control"
                        placeholder="आपला १० अंकी मोबाईल नंबर टाका"
                        data-mr-ph="आपला १० अंकी मोबाईल नंबर टाका"
                        data-en-ph="Enter your 10-digit mobile number"
                        pattern="[6-9][0-9]{9}"
                        maxlength="10"
                        required>
                </div>
                 <div class="mb-3">
                    <label class="form-label" for="gp-d-applicant_name" data-mr="अर्जदाराचे नाव" data-en="Applicant Name">अर्जदाराचे नाव</label>
                    <input type="text" name="applicant_name" id="gp-d-applicant_name" value="{{ old('applicant_name') }}" maxlength="255" class="form-control" placeholder="अर्जदाराचे पूर्ण नाव" data-mr-ph="अर्जदाराचे पूर्ण नाव" data-en-ph="Full name of applicant" required>
                    <input type="hidden" name="gp_name_in_url" value="{{ request()->segment(count(request()->segments())) }}">
                </div>
                 <div class="mb-3 gp-form-wide">
                    <label class="form-label" for="gp-d-applicant_email" data-mr="अर्जदाराचा मेल आयडी" data-en="Applicant Email ID">अर्जदाराचा मेल आयडी</label>
                    <input type="email" name="applicant_email" id="gp-d-applicant_email" value="{{ old('applicant_email') }}" maxlength="255" class="form-control" placeholder="अर्जदाराचा मेल आयडी" data-mr-ph="अर्जदाराचा मेल आयडी" data-en-ph="Applicant email address" required>
                </div>
                 </div>
                 </div>
                 <div class="gp-form-group">
                 <div class="gp-form-head"><span>२</span> <b data-mr="दाखल्याची माहिती" data-en="Certificate Details">दाखल्याची माहिती</b></div>
                 <div class="gp-form-grid">
                 <div class="mb-3 gp-form-wide">
                    <label class="form-label" for="gp-d-print_name" data-mr="अर्जावर छापायचे नाव" data-en="Name to Print on Certificate">अर्जावर छापायचे नाव</label>
                    <input type="text" name="print_name" id="gp-d-print_name" value="{{ old('print_name') }}" maxlength="255" class="form-control" placeholder="अर्जावर छापायचे नाव" data-mr-ph="अर्जावर छापायचे नाव" data-en-ph="Name to print on certificate" required>
                </div>
                 <div class="mb-3 gp-form-wide">
                    <label class="form-label" for="gp-d-address" data-mr="पूर्ण पत्ता/अर्ज संदर्भातील माहिती" data-en="Full Address / Application Details">पूर्ण पत्ता/अर्ज संदर्भातील माहिती</label>
                    <textarea name="address" id="gp-d-address" maxlength="255" class="form-control" rows="4" placeholder="आपला पूर्ण पत्ता/अर्ज संदर्भातील माहिती येथे लिहा" data-mr-ph="आपला पूर्ण पत्ता/अर्ज संदर्भातील माहिती येथे लिहा" data-en-ph="Enter your full address / application details here" required>{{ old('address') }}</textarea>
                </div>
                 <div class="mb-3 gp-form-wide">
                    <label class="form-label" for="gp-d-certificate_type" data-mr="दाखल्याचा प्रकार निवडा" data-en="Select Certificate Type">दाखल्याचा प्रकार निवडा</label>
                    <select name="certificate_type" id="gp-d-certificate_type" class="form-select" required>
                        <option value="" data-mr="-- निवडा --" data-en="-- Select --">-- निवडा --</option>
                        <option value="Birth_Certificate" @selected(old('certificate_type') === 'Birth_Certificate')                          data-mr="जन्म दाखला"                                    data-en="Birth Certificate">जन्म दाखला</option>
                        <option value="Death_Certificate" @selected(old('certificate_type') === 'Death_Certificate')                          data-mr="मृत्यू दाखला"                                   data-en="Death Certificate">मृत्यू दाखला</option>
                        <option value="Marriage_Certificate" @selected(old('certificate_type') === 'Marriage_Certificate')                       data-mr="विवाह दाखला"                                    data-en="Marriage Certificate">विवाह दाखला</option>
                        <option value="Daridrya_Resha_Certificate" @selected(old('certificate_type') === 'Daridrya_Resha_Certificate')                 data-mr="दारिद्र्य रेषा दाखला"                           data-en="Below Poverty Line Certificate">दारिद्र्य रेषा दाखला</option>
                        <option value="Niradhar_Certificate" @selected(old('certificate_type') === 'Niradhar_Certificate')                       data-mr="निराधार दाखला"                                  data-en="Destitute Certificate">निराधार दाखला</option>
                        <option value="Namuna_No_8_Certificate" @selected(old('certificate_type') === 'Namuna_No_8_Certificate')                    data-mr="न.न. 8 उतारा"                                   data-en="Form No. 8 Extract">न.न. 8 उतारा</option>
                        <option value="Namuna_No_9_Certificate" @selected(old('certificate_type') === 'Namuna_No_9_Certificate')                    data-mr="न.न. 9 उतारा"                                   data-en="Form No. 9 Extract">न.न. 9 उतारा</option>
                        <option value="Gram_Panchayat_Yene_Baki_Nahi_Certificate" @selected(old('certificate_type') === 'Gram_Panchayat_Yene_Baki_Nahi_Certificate')  data-mr="ग्रामपंचायत येणे बाकी नसल्याबाबत दाखला"      data-en="GP No Dues Certificate">ग्रामपंचायत येणे बाकी नसल्याबाबत दाखला</option>
                        <option value="Rahiwasi_Certificate" @selected(old('certificate_type') === 'Rahiwasi_Certificate')                        data-mr="रहिवासी दाखला"                                  data-en="Residence Certificate">रहिवासी दाखला</option>
                        <option value="Other_Certificate" @selected(old('certificate_type') === 'Other_Certificate')                           data-mr="इतर हमीपत्र नमुने"                              data-en="Other Certificate Types">इतर हमीपत्र नमुने</option>
                    </select>
                </div>
                 </div>
                 </div>
                 <div class="mb-3">
                    <button type="submit" class="btn btn-primary" data-mr="सबमिट करा" data-en="Submit">सबमिट करा</button>
                </div>
             </form>
         </section>

         <!-- Mahiti -->
         <section id="mahiti" class="card-section gp-plain" data-aos="fade-up">
             <div class="section-title gp-center"><span data-mr="वीवीध विभागांची माहिती PDF/Images स्वरूपातील" data-en="Departmental Information (PDF / Images)">वीवीध विभागांची माहिती PDF/Images स्वरूपातील</span></div>
             @if (count($pdf_all))
                 <div class="gp-services">
                     @foreach ($pdf_all as $i => $pdfview)
                         <div class="gp-service">
                             <div class="gp-service-head"><i class="gp-i icon-file-text" aria-hidden="true"></i><h4>{{ $pdfview->name ?? 'Yojna name' }}</h4></div>
                             @if($pdfview->type_attachment == 'pdf')
                                 <a href="{{ asset('storage/' . $pdfview->attachment) }}" target="_blank" class="gp-service-btn"><span data-mr="PDF उघडा / डाउनलोड करा" data-en="Open / Download PDF">PDF उघडा / डाउनलोड करा</span> <i class="gp-i icon-arrow-right" aria-hidden="true"></i></a>
                             @endif
                         </div>
                     @endforeach
                 </div>
                 <div class="gp-more-link">@include('website.partials.view-all', ['url' => url($gpname . '/list/mahiti'), 'total' => $counts['mahiti'], 'shown' => $pdf_all->count(), 'mr' => 'सर्व माहिती पहा', 'en' => 'View All', 'icon' => 'fa-file-pdf'])</div>
             @else
                 <p class="gp-none" data-mr="माहिती मिळाली नाही" data-en="No information available">माहिती मिळाली नाही</p>
             @endif
         </section>

         <!-- Schemes -->
         <section id="schemes" class="card-section gp-plain" data-aos="fade-up">
             <div class="section-title gp-center"><span data-mr="शासकीय योजना" data-en="Government Schemes">शासकीय योजना</span></div>
             @if (count($yojna_all))
                 <div class="gp-services">
                     @foreach ($yojna_all as $i => $yojna)
                         <div class="gp-service">
                             <div class="gp-service-head"><i class="gp-i icon-landmark" aria-hidden="true"></i><h4>{{ $yojna->name ?? 'Yojna name' }}</h4></div>
                             @if ($yojna->type_attachment == 'Image')
                                 <img loading="lazy" src="{{ asset('storage/' . ($yojna->attachment ?? 'default.jpg')) }}" alt="{{ $yojna->name ?? 'image name' }}">
                             @elseif($yojna->type_attachment == 'Link')
                                 <a class="gp-service-btn" href="{{ $yojna->attachment_link ?? 'image name' }}" target="_blank"><span data-mr="इथे क्लिक करा" data-en="Click here">इथे क्लिक करा</span> <i class="gp-i icon-arrow-right" aria-hidden="true"></i></a>
                             @elseif($yojna->type_attachment == 'PDF')
                                 <a href="{{ asset('storage/' . $yojna->attachment) }}" target="_blank" class="gp-service-btn"><span data-mr="PDF उघडा / डाउनलोड करा" data-en="Open / Download PDF">PDF उघडा / डाउनलोड करा</span> <i class="gp-i icon-arrow-right" aria-hidden="true"></i></a>
                             @endif
                         </div>
                     @endforeach
                 </div>
                 <div class="gp-more-link">@include('website.partials.view-all', ['url' => url($gpname . '/list/schemes'), 'total' => $counts['schemes'], 'shown' => $yojna_all->count(), 'mr' => 'सर्व योजना पहा', 'en' => 'View All Schemes', 'icon' => 'fa-landmark'])</div>
             @else
                 <div class="gp-services">
                     @foreach ([
                         'अनुसूचित जातीच्या मुला-मुलींना परदेशात विशेष अध्ययन करण्यासाठी राजर्षी शाहू महाराज शिष्यवृत्ती योजना',
                         'राजर्षी छत्रपती शाहू महाराज गुणवत्ता पुरस्कार',
                         'सैनिकी शाळेतील अनुसूचित जातीच्या विद्यार्थ्यांना निर्वाह भत्ता योजना',
                         'शासकीय निवासी शाळा प्रवेशासाठी माहिती',
                         'शासकीय वसतीगृह प्रवेशासाठीची माहिती',
                         'कर्मवीर दादासाहेब गायकवाड सबळीकरण व स्वाभिमान योजना',
                         'केंद्र शासनाच्या स्टँड अप इंडिया योजनेत अनुसूचित जाती व नवबौध्द समाजाकरीता मार्जिन मनी योजना',
                         'गटई कामगारांना पत्र्याचे स्टॉल पुरविणे योजना',
                         'मिनी ट्रॅक्टर योजना',
                         'रमाई आवास योजना',
                     ] as $name)
                         <div class="gp-service">
                             <div class="gp-service-head"><i class="gp-i icon-landmark" aria-hidden="true"></i><h4>{{ $name }}</h4></div>
                             <a class="gp-service-btn" href="#schemes" target="_blank"><span data-mr="इथे क्लिक करा" data-en="Click here">इथे क्लिक करा</span> <i class="gp-i icon-arrow-right" aria-hidden="true"></i></a>
                         </div>
                     @endforeach
                 </div>
             @endif
         </section>

         <!-- कर व्यवस्थापन -->
         <div class="gp-taxes-wrap">
             <div class="section-title gp-center"><span data-mr="कर व्यवस्थापन" data-en="Tax Management">कर व्यवस्थापन</span></div>
             <div class="gp-services">
             <section id="ghar-patti-tax" class="gp-service gp-tax">
                 <div class="gp-service-head"><i class="gp-i icon-house" aria-hidden="true"></i><div><h4 data-mr="घरपट्टी कर" data-en="Property Tax">घरपट्टी कर</h4><small data-mr="मागणी व वसुली" data-en="Demand and Collection">मागणी व वसुली</small></div></div>
                 @foreach (['magil' => ['मागील', 'Previous'], 'chalu' => ['चालू', 'Current']] as $period => [$mr, $en])
                     @php $demand = $gharPattiDemands[$period] ?? null; @endphp
                     <div class="gp-tax-part">
                         <b class="gp-tax-when" data-mr="{{ $mr }}" data-en="{{ $en }}">{{ $mr }}</b>
                         <p><span data-mr="मागणी" data-en="Demand">मागणी</span> <b>{{ $demand ? '₹' . number_format($demand->demand_amount, 2) : '—' }}</b></p>
                         <p><span data-mr="वसूल" data-en="Collected">वसूल</span> <b>{{ $demand ? '₹' . number_format($demand->collected_amount, 2) : '—' }}</b></p>
                         <p><span data-mr="टक्केवारी" data-en="Percentage">टक्केवारी</span> <b>{{ $demand ? $demand->percentage . '%' : '—' }}</b></p>
                         <div class="gp-tax-bar" aria-hidden="true"><i style="width:{{ $demand ? max(0, min(100, (float) $demand->percentage)) : 0 }}%"></i></div>
                     </div>
                 @endforeach
             </section>
             <section id="paani-patti-tax" class="gp-service gp-tax">
                 <div class="gp-service-head"><i class="gp-i icon-droplets" aria-hidden="true"></i><div><h4 data-mr="पाणीपट्टी कर" data-en="Water Tax">पाणीपट्टी कर</h4><small data-mr="मागणी व वसुली" data-en="Demand and Collection">मागणी व वसुली</small></div></div>
                 @foreach (['magil' => ['मागील', 'Previous'], 'chalu' => ['चालू', 'Current']] as $period => [$mr, $en])
                     @php $demand = $paaniPattiDemands[$period] ?? null; @endphp
                     <div class="gp-tax-part">
                         <b class="gp-tax-when" data-mr="{{ $mr }}" data-en="{{ $en }}">{{ $mr }}</b>
                         <p><span data-mr="मागणी" data-en="Demand">मागणी</span> <b>{{ $demand ? '₹' . number_format($demand->demand_amount, 2) : '—' }}</b></p>
                         <p><span data-mr="वसूल" data-en="Collected">वसूल</span> <b>{{ $demand ? '₹' . number_format($demand->collected_amount, 2) : '—' }}</b></p>
                         <p><span data-mr="टक्केवारी" data-en="Percentage">टक्केवारी</span> <b>{{ $demand ? $demand->percentage . '%' : '—' }}</b></p>
                         <div class="gp-tax-bar" aria-hidden="true"><i style="width:{{ $demand ? max(0, min(100, (float) $demand->percentage)) : 0 }}%"></i></div>
                     </div>
                 @endforeach
             </section>
             <section id="other-tax" class="gp-service gp-tax">
                 <div class="gp-service-head"><i class="gp-i icon-store" aria-hidden="true"></i><div><h4 data-mr="गाळाभाडे / व्यवसायकर / इतर कर" data-en="Stall Rent / Trade Tax / Other">गाळाभाडे / व्यवसायकर / इतर कर</h4><small data-mr="मागणी व वसुली" data-en="Demand and Collection">मागणी व वसुली</small></div></div>
                 @foreach (['magil' => ['मागील', 'Previous'], 'chalu' => ['चालू', 'Current']] as $period => [$mr, $en])
                     @php $demand = $otherDemands[$period] ?? null; @endphp
                     <div class="gp-tax-part">
                         <b class="gp-tax-when" data-mr="{{ $mr }}" data-en="{{ $en }}">{{ $mr }}</b>
                         <p><span data-mr="मागणी" data-en="Demand">मागणी</span> <b>{{ $demand ? '₹' . number_format($demand->demand_amount, 2) : '—' }}</b></p>
                         <p><span data-mr="वसूल" data-en="Collected">वसूल</span> <b>{{ $demand ? '₹' . number_format($demand->collected_amount, 2) : '—' }}</b></p>
                         <p><span data-mr="टक्केवारी" data-en="Percentage">टक्केवारी</span> <b>{{ $demand ? $demand->percentage . '%' : '—' }}</b></p>
                         <div class="gp-tax-bar" aria-hidden="true"><i style="width:{{ $demand ? max(0, min(100, (float) $demand->percentage)) : 0 }}%"></i></div>
                     </div>
                 @endforeach
             </section>
             </div>
         </div>

         <section id="tax-actions" class="card-section gp-plain" data-aos="fade-up">
             <div class="section-title gp-center"><span data-mr="कर माहिती व भरणा" data-en="Tax Information &amp; Payment">कर माहिती व भरणा</span></div>
             @php
                     $taxActionItems = [
                         ['key' => 'ghar_patti',  'viewLabel' => 'आपले मालमत्ता कर येथे पहा',               'payLabel' => 'आपले मालमत्ता कर भरण्यासाठी येथे क्लिक करा'],
                         ['key' => 'paani_patti', 'viewLabel' => 'आपले पाणीपट्टी कर येथे पहा',             'payLabel' => 'आपले पाणीपट्टी कर भरण्यासाठी येथे क्लिक करा'],
                         ['key' => 'other',       'viewLabel' => 'आपले गाळाभाडे व्यवसायकर व इतर येथे पहा', 'payLabel' => 'आपले गाळाभाडे व्यवसायकर व इतर भरण्यासाठी येथे क्लिक करा'],
                     ];
                 @endphp
             <div class="gp-services">
                 @foreach ($taxActionItems as $item)
                     @php
                         $viewDoc = $taxDocuments[$item['key']]['view_pdf'][0] ?? null;
                         $qrDoc = $taxDocuments[$item['key']]['payment_qr'][0] ?? null;
                     @endphp
                     <div class="gp-service gp-tax-do">
                         <i class="gp-i icon-{{ ['ghar_patti' => 'house', 'paani_patti' => 'droplets', 'other' => 'store'][$item['key']] }}" aria-hidden="true"></i>
                         @if ($viewDoc)
                             <a href="{{ asset('storage/' . $viewDoc->file_path) }}" target="_blank"
                                 class="tax-action-btn">
                                 {{ $item['viewLabel'] }}
                             </a>
                         @else
                             <a href="javascript:void(0)"
                                 data-bs-toggle="modal" data-bs-target="#taxComingSoonModal"
                                 class="tax-action-btn-disabled">
                                 {{ $item['viewLabel'] }}
                             </a>
                         @endif
                         @if ($qrDoc)
                             @if ($qrDoc->isImage())
                                 <a href="javascript:void(0)"
                                     data-bs-toggle="modal" data-bs-target="#taxQrModal{{ $loop->index }}"
                                     class="tax-action-btn gp-pay">
                                     {{ $item['payLabel'] }}
                                 </a>
                             @else
                                 <a href="{{ asset('storage/' . $qrDoc->file_path) }}" target="_blank"
                                     class="tax-action-btn gp-pay">
                                     {{ $item['payLabel'] }}
                                 </a>
                             @endif
                         @else
                             <a href="javascript:void(0)"
                                 data-bs-toggle="modal" data-bs-target="#taxComingSoonModal"
                                 class="tax-action-btn-disabled">
                                 {{ $item['payLabel'] }}
                             </a>
                         @endif
                     </div>
                 @endforeach
             </div>
         </section>

         {{-- QR Image Modals (outside section to avoid z-index/backdrop issues) --}}
         @foreach ($taxActionItems as $item)
             @php
                 $qrDoc = $taxDocuments[$item['key']]['payment_qr'][0] ?? null;
             @endphp
             @if ($qrDoc && $qrDoc->isImage())
                 <div class="modal fade" id="taxQrModal{{ $loop->index }}" tabindex="-1" aria-labelledby="taxQrModalLabel{{ $loop->index }}" aria-hidden="true">
                     <div class="modal-dialog modal-dialog-centered">
                         <div class="modal-content">
                             <div class="modal-header">
                                 <h5 class="modal-title" id="taxQrModalLabel{{ $loop->index }}">QR कोड स्कॅन करा</h5>
                                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                             </div>
                             <div class="modal-body text-center">
                                 <img loading="lazy" src="{{ asset('storage/' . $qrDoc->file_path) }}"
                                     class="img-fluid" alt="QR Code" style="max-height: 400px;">
                             </div>
                         </div>
                     </div>
                 </div>
             @endif
         @endforeach

         {{-- "लवकरच उपलब्ध होईल" Modal --}}
         <div class="modal fade" id="taxComingSoonModal" tabindex="-1" aria-hidden="true">
             <div class="modal-dialog modal-dialog-centered">
                 <div class="modal-content">
                     <div class="modal-header">
                         <h5 class="modal-title">माहिती</h5>
                         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                     </div>
                     <div class="modal-body text-center">
                         <p class="fs-5">लवकरच उपलब्ध होईल</p>
                     </div>
                 </div>
             </div>
         </div>

         {{-- SECTION D: टीप बॉक्स --}}
         @if($taxTip)
         <section id="tax-tip" class="card-section gp-plain gp-tip-sec" data-aos="fade-up">
             <div class="gp-tip">
                 <i class="gp-i icon-info" aria-hidden="true"></i> <strong>टीप:-</strong> {{ $taxTip->tip_text }}
             </div>
         </section>
         @endif

         <!-- Places -->
         <section id="places" class="card-section" data-aos="fade-up">
             <div class="container">
                 <div class="section-title gp-center"><span data-mr="प्रसिद्ध स्थळे" data-en="Famous Places">प्रसिद्ध स्थळे</span></div>

                 @php $placesCount = count($famouslocations); @endphp

                 @if ($placesCount > 0 && $placesCount <= 2)
                     {{-- ── Hero layout: image left, info right (1–2 records) ── --}}
                     <div class="d-flex flex-column gap-4">
                         @foreach ($famouslocations as $i => $locations)
                             <div class="place-hero">
                                 <div class="place-hero__img">
                                     <img loading="lazy" src="{{ asset('storage/' . ($locations->photo ?? 'default.jpg')) }}"
                                          alt="{{ $locations->name ?? '' }}">
                                 </div>
                                 <div class="place-hero__body">
                                     <span class="place-hero__badge">
                                         <i class="gp-i icon-map-pin" aria-hidden="true"></i>
                                         <span data-mr="प्रसिद्ध स्थळ" data-en="Famous Place">प्रसिद्ध स्थळ</span>
                                     </span>
                                     <h4 class="place-hero__name">{{ $locations->name ?? 'ठिकाण' }}</h4>
                                     <p class="place-hero__desc">{{ $locations->desc ?? '' }}</p>
                                 </div>
                             </div>
                         @endforeach
                     </div>

                 @elseif ($placesCount > 2)
                     {{-- ── Grid layout: 3+ records (unchanged) ── --}}
                     <div class="row g-4 places">
                         @foreach ($famouslocations as $locations)
                             <div class="col-12 col-sm-6 col-lg-4 d-flex flex-column align-items-center text-center place-card">
                                 <img loading="lazy" src="{{ asset('storage/' . ($locations->photo ?? 'default.jpg')) }}"
                                      alt="{{ $locations->name ?? 'image name' }}"
                                      class="img-fluid rounded mb2">
                                 <strong>{{ $locations->name ?? 'Short Description' }}</strong>
                                 <p>{{ $locations->desc ?? 'Description' }}</p>
                             </div>
                         @endforeach
                     </div>

                 @else
                     {{-- ── Fallback: no records ── --}}
                     <div class="row g-4 places">
                         <div class="col-12 col-sm-6 col-lg-4 d-flex flex-column align-items-center text-center place-card">
                             <img loading="lazy" src="{{ asset('asset/dummy_images/person.jpg') }}" alt="पर्यटन स्थळे" class="img-fluid rounded mb2">
                             <strong>पर्यटन स्थळे</strong>
                             <p>ऐतिहासिक, धार्मिक आणि नैसर्गिक सौंदर्याने नटलेली अनेक प्रसिद्ध पर्यटन स्थळे माहिती</p>
                         </div>
                     </div>
                 @endif

             </div>
         </section>

         <!-- Contact form -->
         <section id="contact" class="card-section" data-aos="fade-up">
             <div class="section-title" data-mr="संपर्क/तक्रारी" data-en="Contact / Complaints">संपर्क/तक्रारी</div>

             @if (session('success'))
                 <div class="alert alert-success">{{ session('success') }}</div>
             @endif

             @if ($errors->contact->any())
                 <div class="alert alert-danger">
                     @foreach ($errors->contact->all() as $message)
                         <div>{{ $message }}</div>
                     @endforeach
                 </div>
                 <script>window.addEventListener('load', function () { document.getElementById('contact').scrollIntoView(); });</script>
             @endif

             <div class="gp-contact">
             <form action="{{ route('frontwebsitecontact.store') }}" method="POST">
                 @csrf
                 <input type="hidden" name="gp_name_in_url" value="{{ request()->segment(count(request()->segments())) }}">
                 <div class="mb-3">
                     <label class="form-label" for="gp-c-name" data-mr="नाव" data-en="Name">नाव</label>
                     <input type="text" name="name" id="gp-c-name" value="{{ old('name') }}" maxlength="255" class="form-control" placeholder="नाव" data-mr-ph="नाव" data-en-ph="Name" required>
                 </div>
                 <div class="mb-3">
                     <label class="form-label" for="gp-c-email" data-mr="ईमेल" data-en="Email">ईमेल</label>
                     <input type="email" name="email" id="gp-c-email" value="{{ old('email') }}" maxlength="255" class="form-control" placeholder="ईमेल" data-mr-ph="ईमेल" data-en-ph="Email" required>
                 </div>
                 <div class="mb-3">
                     <label class="form-label" for="gp-c-message" data-mr="संदेश" data-en="Message">संदेश</label>
                     <textarea name="message" id="gp-c-message" maxlength="1000" class="form-control" rows="3" placeholder="संदेश" data-mr-ph="संदेश" data-en-ph="Message" required>{{ old('message') }}</textarea>
                 </div>
                 <div class="mb-3">
                     <label class="form-label" for="gp-c-mobile_no" data-mr="मोबाईल नंबर" data-en="Mobile Number">मोबाईल नंबर</label>
                     <input type="tel" name="mobile_no" id="gp-c-mobile_no" value="{{ $errors->contact->any() ? old('mobile_no') : '' }}" class="form-control"
                         placeholder="आपला १० अंकी मोबाईल नंबर टाका"
                         data-mr-ph="आपला १० अंकी मोबाईल नंबर टाका"
                         data-en-ph="Enter your 10-digit mobile number"
                         pattern="[0-9]{10}" maxlength="10" required>
                 </div>
                 <button type="submit" class="btn btn-primary" data-mr="पाठवा" data-en="Send">पाठवा</button>
             </form>
                 <div class="gp-address">
                     <h3>{{ $navbar->name ?? 'ग्रामपंचायत' }}</h3>
                     @if (!empty($navbar->address))
                         <p><i class="gp-i icon-map-pin" aria-hidden="true"></i> <span>{{ $navbar->address }}</span></p>
                     @endif
                     @if (!empty($navbar->email_id) && $navbar->email_id != 'dummy@gmail.com')
                         <p><i class="gp-i icon-mail" aria-hidden="true"></i> <span>{{ $navbar->email_id }}</span></p>
                     @endif
                     @if (trim($navbar->contact_number ?? '', '0 ') !== '')
                         <p><i class="gp-i icon-phone" aria-hidden="true"></i> <span>{{ $navbar->contact_number }}</span></p>
                     @endif
                 </div>
             </div>
         </section>

         <section class="card-section gp-logos" aria-label="शासकीय संकेतस्थळे">
             <div class="logo-scroll-track">
                 <div class="logo-scroll-inner">
                     <a href="https://data.gov.in/" target="_blank" rel="noopener"><img loading="lazy" src="{{ asset('asset/dummy_images/other_logo/mygov.webp') }}" alt="data.gov.in"></a>
                     <a href="https://www.makeinindia.com/" target="_blank" rel="noopener"><img loading="lazy" src="{{ asset('asset/dummy_images/other_logo/makeinindia.webp') }}" alt="Make in India"></a>
                     <a href="https://www.incredibleindia.org/" target="_blank" rel="noopener"><img loading="lazy" src="{{ asset('asset/dummy_images/other_logo/incredible.webp') }}" alt="Incredible India"></a>
                     <a href="https://www.india.gov.in/" target="_blank" rel="noopener"><img loading="lazy" src="{{ asset('asset/dummy_images/other_logo/indiagovin.webp') }}" alt="india.gov.in"></a>
                     <a href="https://www.digitalindia.gov.in/" target="_blank" rel="noopener"><img loading="lazy" src="{{ asset('asset/dummy_images/other_logo/digitalindia.webp') }}" alt="Digital India"></a>
                     <a href="https://www.pmindia.gov.in/" target="_blank" rel="noopener"><img loading="lazy" src="{{ asset('asset/dummy_images/other_logo/pmindia.webp') }}" alt="PM India"></a>
                     {{-- duplicate set for seamless loop --}}
                     <a href="https://data.gov.in/" target="_blank" rel="noopener"><img loading="lazy" src="{{ asset('asset/dummy_images/other_logo/mygov.webp') }}" alt="data.gov.in"></a>
                     <a href="https://www.makeinindia.com/" target="_blank" rel="noopener"><img loading="lazy" src="{{ asset('asset/dummy_images/other_logo/makeinindia.webp') }}" alt="Make in India"></a>
                     <a href="https://www.incredibleindia.org/" target="_blank" rel="noopener"><img loading="lazy" src="{{ asset('asset/dummy_images/other_logo/incredible.webp') }}" alt="Incredible India"></a>
                     <a href="https://www.india.gov.in/" target="_blank" rel="noopener"><img loading="lazy" src="{{ asset('asset/dummy_images/other_logo/indiagovin.webp') }}" alt="india.gov.in"></a>
                     <a href="https://www.digitalindia.gov.in/" target="_blank" rel="noopener"><img loading="lazy" src="{{ asset('asset/dummy_images/other_logo/digitalindia.webp') }}" alt="Digital India"></a>
                     <a href="https://www.pmindia.gov.in/" target="_blank" rel="noopener"><img loading="lazy" src="{{ asset('asset/dummy_images/other_logo/pmindia.webp') }}" alt="PM India"></a>
                 </div>
             </div>
             <style>
                 .logo-scroll-track { overflow: hidden; width: 100%; }
                 .logo-scroll-inner {
                     display: flex;
                     align-items: center;
                     gap: 48px;
                     width: max-content;
                     animation: logoScroll 18s linear infinite;
                 }
                 .logo-scroll-inner img { height: 48px; object-fit: contain; opacity: 0.85; transition: opacity 0.2s; }
                 .logo-scroll-inner a:hover img { opacity: 1; }
                 @keyframes logoScroll {
                     0%   { transform: translateX(0); }
                     100% { transform: translateX(-50%); }
                 }
             </style>
         </section>

         <!-- Map Section -->
         <section id="map" class="card-section" data-aos="fade-up">
             <div class="section-title gp-center"><span data-mr="स्थानिक नकाशा" data-en="Local Map">स्थानिक नकाशा</span></div>
             <div id="leafletMap"
                 style="width:100%;height:300px;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.1);">
             </div>
         </section>
     @endsection
