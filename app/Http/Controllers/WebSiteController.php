<?php

namespace App\Http\Controllers;

use App\Models\Gpdetails;
use App\Models\
{
    WelcomeNote,
    Officers,
    Navbars,
    Slider,
    Marquees,
    Famouslocations,
    Yojna,
    Abhiyans,
    Gallary,
    ContactDakhala,
    PDFUpload,
    TaxDemand,
    TaxDocument,
    TaxTip

};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class WebSiteController extends Controller
{
    public function index($gpname)
    {
        $gp = \DB::table('gpdetails')
            ->where('gp_name_in_url', $gpname)
            ->where('is_deleted', '!=', 1)
            ->first();

        // GP does not exist
        if (!$gp) {
            return view('website.not-found', ['gpname' => $gpname]);
        }

        // Check 1: GP is_active must be 1
        if ((int)$gp->is_active !== 1) {
            return view('website.inactive', ['gpname' => $gpname]);
        }

        // Check 2: GP validity must not be expired
        if (!empty($gp->gp_valid_till) && Carbon::parse($gp->gp_valid_till)->lt(Carbon::today())) {
            return view('website.inactive', ['gpname' => $gpname]);
        }

        $welcomenote = WelcomeNote::where([
					'is_deleted'=>0,
					'gp_name_in_url'=>$gpname,
					
				])
                                ->where('is_active', 1)
                                ->orderBy('id', 'desc')
                                ->first();

        // $officers = Officers::where([
					// 'is_deleted'=>0,
					// 'gp_name_in_url'=>$gpname,
					// 
				// ])
        //         ->where('is_active', 1)
        //         ->orderBy('id', 'desc')
        //         ->get();

        // Home page shows only the first few items of each long list; the rest is on the
        // section's own page (listPage / gallery), which loads more while the visitor scrolls.
        $counts = [];

        $officerQuery = $this->sectionQuery('officers', $gpname);
        $counts['officers'] = (clone $officerQuery)->count();
        $officerData = $officerQuery->take(self::HOME_LIMITS['officers'])->get();

        $sadsyaQuery = $this->sectionQuery('members', $gpname);
        $counts['members'] = (clone $sadsyaQuery)->count();
        $sadsyaAll = $sadsyaQuery->take(self::HOME_LIMITS['members'])->get();

        $photoQuery = $this->sectionQuery('photos', $gpname);
        $counts['photos'] = (clone $photoQuery)->count();
        $gallay_photos = $photoQuery->take(self::HOME_LIMITS['photos'])->get();

        $videoQuery = $this->sectionQuery('videos', $gpname);
        $counts['videos'] = (clone $videoQuery)->count();
        $gallay_videos = $videoQuery->take(self::HOME_LIMITS['videos'])->get();


        $navbar =  Navbars::where([
					'is_deleted'=>0,
					'gp_name_in_url'=>$gpname,
					
				])
                                ->where('is_active', 1)
                                ->orderBy('id', 'desc')
                                ->first();

        $slider = Slider::where([
					'is_deleted'=>0,
					'gp_name_in_url'=>$gpname,
					
				])
                                ->where('is_active', 1)        
                                ->orderBy('id', 'desc')
                                ->get();

       $marquee = Marquees::where([
					'is_deleted'=>0,
					'gp_name_in_url'=>$gpname,
					
				])
                                ->where('is_active', 1)       
                                ->orderBy('id', 'asc')
                                ->pluck('message')   // get only the message column
                                ->implode(' | ');    // join with |

        $yojnaQuery = $this->sectionQuery('schemes', $gpname);
        $counts['schemes'] = (clone $yojnaQuery)->count();
        $yojna_all = $yojnaQuery->take(self::HOME_LIMITS['schemes'])->get();

        $pdfQuery = $this->sectionQuery('mahiti', $gpname);
        $counts['mahiti'] = (clone $pdfQuery)->count();
        $pdf_all = $pdfQuery->take(self::HOME_LIMITS['mahiti'])->get();

        $abhiyanQuery = $this->sectionQuery('abhiyan', $gpname);
        $counts['abhiyan'] = (clone $abhiyanQuery)->count();
        $AbhiyanAll = $abhiyanQuery->take(self::HOME_LIMITS['abhiyan'])->get();

         $famouslocations = Famouslocations::where([
					'is_deleted'=>0,
					'gp_name_in_url'=>$gpname,
					
				])
                                ->where('is_active', 1)
                                ->orderBy('id', 'desc')
                                ->get();                    
        $gharPattiDemands = TaxDemand::where('gp_name_in_url', $gpname)
            ->where('tax_type', 'ghar_patti')
            ->where('is_active', 1) // hide demands set Inactive in admin
            ->orderBy('year')->orderBy('id') // latest year wins in keyBy('period')
            ->get()
            ->keyBy('period');

        $paaniPattiDemands = TaxDemand::where('gp_name_in_url', $gpname)
            ->where('tax_type', 'paani_patti')
            ->where('is_active', 1) // hide demands set Inactive in admin
            ->orderBy('year')->orderBy('id') // latest year wins in keyBy('period')
            ->get()
            ->keyBy('period');

        $otherDemands = TaxDemand::where('gp_name_in_url', $gpname)
            ->where('tax_type', 'other')
            ->where('is_active', 1) // hide demands set Inactive in admin
            ->orderBy('year')->orderBy('id') // latest year wins in keyBy('period')
            ->get()
            ->keyBy('period');

        $taxDocuments = TaxDocument::where('gp_name_in_url', $gpname)
            ->where('is_active', true)
            ->get()
            ->groupBy(['tax_type', 'document_type']);

        $taxTip = TaxTip::where('gp_name_in_url', $gpname)
            ->where('is_active', 1)
            ->where('is_deleted', 0)
            ->orderBy('id', 'desc')
            ->first();

        $stateLeaders = \App\Models\StateLeader::forSite();

        return view('website.index', compact('stateLeaders','welcomenote','gallay_photos', 'gallay_videos', 'navbar', 'slider', 'marquee', 'famouslocations', 'AbhiyanAll', 'yojna_all','officerData','sadsyaAll','pdf_all','gharPattiDemands','paaniPattiDemands','otherDemands','taxDocuments','taxTip','gpname','counts'));
    }

    /** How many items of each long list the home page shows. */
    const HOME_LIMITS = ['officers' => 8, 'members' => 8, 'photos' => 8, 'videos' => 6, 'schemes' => 5, 'mahiti' => 5, 'abhiyan' => 5];

    /** Items per request on a section page (first page and every scroll load). */
    const PAGE_SIZE = ['officers' => 12, 'members' => 12, 'photos' => 18, 'videos' => 9, 'schemes' => 15, 'mahiti' => 15, 'abhiyan' => 15];

    /** Titles of the section pages: [Marathi, English]. */
    const SECTION_TITLES = [
        'officers' => ['अधिकारी व कर्मचारी', 'Officers & Staff'],
        'members'  => ['समिती सदस्य', 'Committee Members'],
        'schemes'  => ['शासकीय योजना', 'Government Schemes'],
        'mahiti'   => ['विविध विभागांची माहिती', 'Departmental Information'],
        'abhiyan'  => ['मुख्यमंत्री समृद्ध पंचायतराज अभियान', 'CM Samrudh Panchayatraj Mission'],
    ];

    /** Active, not deleted rows of one list for one GP, in the order the site shows them. */
    private function sectionQuery(string $section, string $gpname)
    {
        $base = fn ($model) => $model::where(['is_deleted' => 0, 'gp_name_in_url' => $gpname])->where('is_active', 1);

        return match ($section) {
            'officers' => $base(Officers::class)->where('type', 'Officer')->orderBy('sequence_officer')->orderBy('id'),
            'members'  => $base(Officers::class)->where('type', 'Sadsya')->orderBy('sequence_general')->orderBy('id'),
            'photos'   => $base(Gallary::class)->where('type_attachment', 'Image')->orderByDesc('id'),
            'videos'   => $base(Gallary::class)->where('type_attachment', 'Video')->orderByDesc('id'),
            'schemes'  => $base(Yojna::class)->orderByDesc('id'),
            'mahiti'   => $base(PDFUpload::class)->orderByDesc('id'),
            'abhiyan'  => $base(Abhiyans::class)->orderByDesc('abhiyan_date')->orderByDesc('id'),
        };
    }

    /** Returns a view when the GP site must not be shown (missing, inactive or expired), else null. */
    private function unavailableView(string $gpname)
    {
        $gp = \DB::table('gpdetails')->where('gp_name_in_url', $gpname)->where('is_deleted', '!=', 1)->first();
        if (!$gp) return view('website.not-found', ['gpname' => $gpname]);
        if ((int)$gp->is_active !== 1) return view('website.inactive', ['gpname' => $gpname]);
        if (!empty($gp->gp_valid_till) && Carbon::parse($gp->gp_valid_till)->lt(Carbon::today())) {
            return view('website.inactive', ['gpname' => $gpname]);
        }
        return null;
    }

    /**
     * Full page of one list (officers, members, schemes, mahiti, abhiyan).
     * With ?partial=1 it returns only the next batch of items as JSON, for loading while scrolling.
     */
    public function listPage(Request $request, $gpname, $section)
    {
        if ($blocked = $this->unavailableView($gpname)) return $blocked;

        $items = $this->sectionQuery($section, $gpname)->paginate(self::PAGE_SIZE[$section])->withQueryString();

        if ($request->boolean('partial')) {
            return response()->json([
                'html'      => view('website.partials.list-items', compact('items', 'section'))->render(),
                'next_page' => $items->hasMorePages() ? $items->currentPage() + 1 : null,
            ]);
        }

        $navbar = Navbars::where(['is_deleted' => 0, 'gp_name_in_url' => $gpname])->where('is_active', 1)->orderByDesc('id')->first();
        [$title, $title_en] = self::SECTION_TITLES[$section];

        return view('website.list', compact('items', 'section', 'navbar', 'gpname', 'title', 'title_en'));
    }


public function gallery(Request $request, $gpname, $type)
{
    if ($blocked = $this->unavailableView($gpname)) return $blocked;

    // first batch with the page, the rest while scrolling (?partial=1 returns the next batch as JSON)
    $items = $this->sectionQuery($type, $gpname)->paginate(self::PAGE_SIZE[$type])->withQueryString();

    if ($request->boolean('partial')) {
        return response()->json([
            'html'      => view('website.partials.gallery-items', compact('items', 'type'))->render(),
            'next_page' => $items->hasMorePages() ? $items->currentPage() + 1 : null,
        ]);
    }

    $navbar = Navbars::where(['is_deleted' => 0, 'gp_name_in_url' => $gpname])
        ->where('is_active', 1)
        ->orderBy('id', 'desc')
        ->first();

    [$title, $title_en] = $type === 'photos' ? ['छायाचित्र प्रदर्शनी', 'Photo Gallery'] : ['चलतचित्र प्रदर्शनी', 'Video Gallery'];

    return view('website.gallery', compact('navbar', 'items', 'gpname', 'title', 'title_en', 'type'));
}

public function dakhalaStore(Request $request)
{
    $data = $request->validateWithBag('dakhala', [
        'mobile_no'        => ['required', 'regex:/^[6-9]\d{9}$/'],
        'applicant_name'   => 'required|string|max:255',
        'applicant_email'   => 'required|email|max:255',
        'print_name'       => 'required|string|max:255',
        'address'          => 'required|string|max:255',
        'certificate_type' => 'required|string|max:255',
        'gp_name_in_url'   => ['required', 'string', Rule::exists('gpdetails', 'gp_name_in_url')->where('is_deleted', 0)],
    ], [
        'mobile_no.*'        => 'कृपया ६ ते ९ ने सुरू होणारा १० अंकी मोबाईल नंबर टाका.',
        'applicant_name.*'   => 'कृपया अर्जदाराचे नाव भरा.',
        'applicant_email.*'  => 'कृपया योग्य ईमेल पत्ता टाका.',
        'print_name.*'       => 'कृपया अर्जावर छापायचे नाव भरा.',
        'address.*'          => 'कृपया पत्ता/माहिती भरा (जास्तीत जास्त २५५ अक्षरे).',
        'certificate_type.*' => 'कृपया दाखल्याचा प्रकार निवडा.',
            'gp_name_in_url.*' => 'ग्रामपंचायत सापडली नाही. कृपया पान रिफ्रेश करून पुन्हा प्रयत्न करा.',
    ]);

    try {
        ContactDakhala::create($data);

        return redirect()->back()
            ->with('dakhala_success', 'आपला अर्ज यशस्वीरित्या सबमिट झाला आहे.')
            ->withFragment('dakhala');

    } catch (\Exception $e) {

        \Log::error($e);

        return redirect()->back()
            ->with('dakhala_error', 'काहीतरी चूक झाली. कृपया पुन्हा प्रयत्न करा.')
            ->withFragment('dakhala');
    }
}
}
