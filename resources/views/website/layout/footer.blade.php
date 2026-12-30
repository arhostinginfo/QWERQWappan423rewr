 <!-- Leaflet CSS -->
 <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
 <!-- Leaflet JS -->
 <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

 <script>
     document.addEventListener('DOMContentLoaded', function() {
         // Photo modal — populate image + title + caption
         const photoModal = document.getElementById('photoModal');
         if (photoModal) {
             photoModal.addEventListener('show.bs.modal', function(event) {
                 const trigger  = event.relatedTarget;
                 const src      = trigger.getAttribute('data-bs-image') || '';
                 const name     = trigger.getAttribute('data-bs-name')  || '';
                 photoModal.querySelector('#modalImage').src              = src;
                 photoModal.querySelector('#photoModalTitle').textContent  = name;
                 photoModal.querySelector('#photoModalCaption').textContent = name;
             });
         }

         // Video modal — open on card click
         const indexVideoModal = document.getElementById('indexVideoModal');
         if (indexVideoModal) {
             indexVideoModal.addEventListener('hide.bs.modal', function () {
                 const player = document.getElementById('indexVideoPlayer');
                 if (player) { player.pause(); player.currentTime = 0; }
             });
         }
     });

     function openIndexVideoModal(src, name) {
         document.getElementById('indexVideoSource').src              = src;
         document.getElementById('indexVideoModalTitle').textContent   = name;
         document.getElementById('indexVideoCaption').textContent      = name;
         const player = document.getElementById('indexVideoPlayer');
         if (player) player.load();
         const modal = new bootstrap.Modal(document.getElementById('indexVideoModal'));
         modal.show();
     }
     window.openIndexVideoModal = openIndexVideoModal;


     // Coordinates for Panchayat Samiti Nandgaon
     const nandgaonLatLng = ['{{ $navbar->lat ?? '00.000' }}', '{{ $navbar->lon ?? '00.000' }}'];

     // Initialize the map
     const map = L.map('leafletMap').setView(nandgaonLatLng, 15);

     // Add OpenStreetMap tiles
     L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
         attribution: '© OpenStreetMap contributors',
         maxZoom: 10,
     }).addTo(map);

     // Add marker
     const marker = L.marker(nandgaonLatLng).addTo(map);
     marker.bindPopup("<b>{{ $navbar->name ?? 'Name ' }} {{ $navbar->address ?? 'Address' }}").openPopup();
 </script>
 </main>
 <!-- Footer -->
 <footer>
     <div class="container">
         <div class="gp-foot">
             <img class="gp-foot-emblem" loading="lazy" src="{{ asset('asset/dummy_images/gov.svg') }}" alt="भारताचे राजचिन्ह, सत्यमेव जयते">
             <h5>{{ $navbar->name ?? 'ग्रामपंचायत' }}</h5>
             <p class="gp-foot-addr">{{ $navbar->address ?? '' }}</p>
             <div class="gp-foot-pills">
                 @if (!empty($navbar->email_id) && $navbar->email_id != 'dummy@gmail.com')
                     <span><i class="gp-i icon-mail" aria-hidden="true"></i> <a href="mailto:{{ $navbar->email_id }}">{{ $navbar->email_id }}</a></span>
                 @endif
                 @if (trim($navbar->contact_number ?? '', '0 ') !== '')
                     <span><i class="gp-i icon-phone" aria-hidden="true"></i> <a href="tel:{{ $navbar->contact_number }}">{{ $navbar->contact_number }}</a></span>
                 @endif
             </div>
             <p class="gp-foot-desc">{{ $navbar->footer_desc ?? '' }}</p>
             <nav class="gp-foot-nav" aria-label="झटपट दुवे">
                 <a href="#welcome"><i class="gp-i icon-house" aria-hidden="true"></i> <span data-mr="स्वागत" data-en="Welcome">स्वागत</span></a>
                 <a href="#news"><i class="gp-i icon-megaphone" aria-hidden="true"></i> <span data-mr="मुख्यमंत्री समृद्ध पंचायतराज अभियान" data-en="CM Samrudh Panchayatraj">मुख्यमंत्री समृद्ध पंचायतराज अभियान</span></a>
                 <a href="#schemes"><i class="gp-i icon-landmark" aria-hidden="true"></i> <span data-mr="शासकीय योजना" data-en="Govt. Schemes">शासकीय योजना</span></a>
                 <a href="#places"><i class="gp-i icon-map-pin" aria-hidden="true"></i> <span data-mr="प्रसिद्ध स्थळे" data-en="Famous Places">प्रसिद्ध स्थळे</span></a>
                 <a href="#ghar-patti-tax"><i class="gp-i icon-indian-rupee" aria-hidden="true"></i> <span data-mr="कर व्यवस्थापन" data-en="Tax Management">कर व्यवस्थापन</span></a>
                 <a href="#contact"><i class="gp-i icon-phone" aria-hidden="true"></i> <span data-mr="संपर्क" data-en="Contact">संपर्क</span></a>
             </nav>
         </div>
         <div class="text-center gp-copy">
             © {{ $navbar->name ?? 'ग्रामपंचायत' }} • <span id="year"></span> • महाराष्ट्र शासन
         </div>
     </div>
     <div class="gp-foot-art" aria-hidden="true"></div>
 </footer>
 <script>
     document.getElementById("year").textContent = new Date().getFullYear();
 </script>
 <!-- Back to top -->
 <button id="backToTop" aria-label="Back to top"><i class="fas fa-arrow-up"></i></button>
 <!-- Scripts -->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
 <script>
     // animate each section once; no animation for visitors who ask for reduced motion
     AOS.init({ once: true, duration: 600, offset: 40, disable: window.matchMedia('(prefers-reduced-motion: reduce)').matches });
     const root = document.documentElement;
     const minFont = 12,
         maxFont = 24,
         defaultFont = 16;
     let currentFont = parseInt(getComputedStyle(document.documentElement).fontSize) || defaultFont;

     function applyRootFont(size) {
         if (size < minFont) size = minFont;
         if (size > maxFont) size = maxFont;
         root.style.fontSize = size + "px";
         currentFont = size;
     }
     document.getElementById('increaseFont').addEventListener('click', () => applyRootFont(currentFont + 1));
     document.getElementById('decreaseFont').addEventListener('click', () => applyRootFont(currentFont - 1));
     document.getElementById('resetFont').addEventListener('click', () => applyRootFont(defaultFont));

     function toggleDark() {
         const isDark = document.body.classList.toggle('dark');
         const icon   = document.querySelector('.theme-toggle');
         if (icon) icon.textContent = isDark ? '☀️' : '🌙';
         localStorage.setItem('gp_dark_mode', isDark ? '1' : '0');
     }
     window.toggleDark = toggleDark;

     // Restore dark mode on page load
     (function () {
         if (localStorage.getItem('gp_dark_mode') === '1') {
             document.body.classList.add('dark');
             document.addEventListener('DOMContentLoaded', function () {
                 var icon = document.querySelector('.theme-toggle');
                 if (icon) icon.textContent = '☀️';
             });
         }
     })();

     function applyColor(color) {
         root.style.setProperty('--primary', color);

         // Update all buttons
         document.querySelectorAll('.btn-primary').forEach(el => {
             el.style.backgroundColor = color;
             el.style.borderColor = color;
         });

         // Update navbar to solid color (no gradient)
         document.querySelectorAll('.navbar').forEach(n => {
             n.style.background = color;
         });

         // Update footer to solid color
         const footer = document.querySelector('footer');
         if (footer) footer.style.background = color;

         // Update back to top button
         const back = document.getElementById('backToTop');
         if (back) back.style.backgroundColor = color;
     }

     function toggleColorPicker() { /* color picker UI removed */ }
     window.toggleColorPicker = toggleColorPicker;
     let marqueeRunning = true;

     function toggleMarquee() {
         const m = document.getElementById('marqueeText');
         const btn = document.getElementById('marqueeToggle');
         if (!m) return;
         if (marqueeRunning) {
             m.style.animationPlayState = 'paused';
             if (btn) btn.textContent = '▶️';
         } else {
             m.style.animationPlayState = 'running';
             if (btn) btn.textContent = '⏸';
         }
         marqueeRunning = !marqueeRunning;
     }
     window.toggleMarquee = toggleMarquee;
     // const back = document.getElementById('backToTop'); window.addEventListener('scroll', () => { if (window.scrollY > 300) back.style.display = 'block'; else back.style.display = 'none'; }); back.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

     /* Back to top */
     let backToTop = document.getElementById("backToTop");
     window.onscroll = function() {
         if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
             backToTop.style.display = "block";
         } else {
             backToTop.style.display = "none";
         }
     };
     backToTop.onclick = function() {
         window.scrollTo({
             top: 0,
             behavior: 'smooth'
         });
     };

     document.addEventListener('DOMContentLoaded', () => {
         applyColor(getComputedStyle(root).getPropertyValue('--primary').trim() || '#006699');
         applyRootFont(currentFont);
     });
 </script>
 <script>
     $(document).ready(function() {

         applyColor('{{ $navbar->color ?? 'red' }}');
         $('.dataTables_wrapper .dataTables_paginate .paginate_button').addClass('btn btn-sm');

         /* DataTables init */
         // home page lists are already short (see WebSiteController::HOME_LIMITS); full lists have their own pages
         $('.newsTable').not('.home-limited').DataTable({

             paging: true,
             searching: false,
             lengthChange: false,
             pageLength: 10,
             responsive: true,
             responsive: true,
             language: {
                 url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/mr.json"
             },
             ordering: false
         });

     });
 </script>

 {{-- ── Language Toggle ── --}}
 <script>
     (function () {
         let currentLang = 'mr';

         function applyLang(lang) {
             // text nodes
             document.querySelectorAll('[data-mr][data-en]').forEach(function (el) {
                 el.textContent = el.getAttribute('data-' + lang);
             });
             // placeholders
             document.querySelectorAll('[data-mr-ph][data-en-ph]').forEach(function (el) {
                 el.placeholder = el.getAttribute('data-' + lang + '-ph');
             });
             // update toggle button label (shows the OTHER language)
             var btn = document.getElementById('lang-toggle');
             if (btn) btn.textContent = lang === 'mr' ? 'English' : 'मराठी';
             // update html lang attribute
             document.documentElement.lang = lang === 'mr' ? 'mr' : 'en';
             currentLang = lang;
         }

         document.addEventListener('DOMContentLoaded', function () {
             var btn = document.getElementById('lang-toggle');
             if (btn) {
                 btn.addEventListener('click', function () {
                     applyLang(currentLang === 'mr' ? 'en' : 'mr');
                 });
             }
         });
     })();
 </script>
 <script>
     // display only: mark the menu item of the section on screen, and fold long texts
     (function () {
         const links = [...document.querySelectorAll('.gp-nav .nav-link[href*="#"]')].filter(a => a.hash.length > 1 && document.querySelector(a.hash));
         if ('IntersectionObserver' in window && links.length) {
             const io = new IntersectionObserver(function (list) {
                 list.forEach(function (e) {
                     if (!e.isIntersecting) return;
                     links.forEach(a => a.classList.toggle('gp-active', a.hash === '#' + e.target.id));
                 });
             }, { rootMargin: '-30% 0px -65% 0px' });
             links.forEach(a => io.observe(document.querySelector(a.hash)));
         }
         const text = { closed: ['अधिक वाचा', 'Read more'], open: ['कमी दाखवा', 'Show less'] };
         document.querySelectorAll('#places .place-card p, .place-hero__desc, #gpWelcomeText').forEach(function (p) {
             const fold = p.id === 'gpWelcomeText' ? 'gp-fold' : 'gp-clamp';
             p.classList.add(fold);
             if (p.scrollHeight <= p.clientHeight + 4) { p.classList.remove(fold); return; }
             const b = document.createElement('button');
             b.type = 'button'; b.className = 'gp-more';
             const label = function (open) {
                 const t = text[open ? 'open' : 'closed'];
                 b.dataset.mr = t[0]; b.dataset.en = t[1]; // the language button reads these
                 b.textContent = document.documentElement.lang === 'en' ? t[1] : t[0];
                 b.setAttribute('aria-expanded', open);
             };
             label(false);
             b.addEventListener('click', function () { label(!p.classList.toggle(fold)); });
             p.after(b);
         });
     })();
 </script>
 </body>

 </html>
