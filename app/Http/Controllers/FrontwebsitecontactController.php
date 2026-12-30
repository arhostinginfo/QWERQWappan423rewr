<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Frontwebsitecontact;
use App\Models\Gpdetails;

class FrontwebsitecontactController extends Controller
{
    public function store(Request $request)
    {
        $request->validateWithBag('contact', [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'message' => 'required|string|max:1000',
            'mobile_no' => ['required', 'regex:/^[0-9]{10}$/'],
            'gp_name_in_url'   => ['required', 'string', Rule::exists('gpdetails', 'gp_name_in_url')->where('is_deleted', 0)],
        ], [
            'name.*'      => 'कृपया आपले नाव योग्य भरा.',
            'email.*'     => 'कृपया योग्य ईमेल पत्ता टाका.',
            'message.*'   => 'कृपया संदेश लिहा (जास्तीत जास्त १००० अक्षरे).',
            'mobile_no.*' => 'कृपया १० अंकी योग्य मोबाईल नंबर टाका.',
            'gp_name_in_url.*' => 'ग्रामपंचायत सापडली नाही. कृपया पान रिफ्रेश करून पुन्हा प्रयत्न करा.',
        ]);



        Frontwebsitecontact::create($request->all());

        return redirect()->to(url()->previous() . '#contact')
                 ->with('success', 'आपला संदेश यशस्वीरित्या जतन झाला आहे!');
    }
}
