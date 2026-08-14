<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;
use Carbon\Carbon;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact.index');
    }

    public function submit(Request $request)
    {
        $request->validate([
            'FullName' => 'required|max:100',
            'Email' => 'required|email|max:100',
            'PhoneNumber' => 'required|regex:/^(0)[0-9]{9}$/|max:20',
            'CompanyName' => 'nullable|max:200',
            'CompanyScale' => 'nullable|max:50',
            'ServiceNeeds' => 'nullable|array',
            'Message' => 'nullable|max:2000',
        ]);

        $message = new ContactMessage();
        $message->FullName = $request->FullName;
        $message->Email = $request->Email;
        $message->PhoneNumber = $request->PhoneNumber;
        $message->CompanyName = $request->CompanyName;
        $message->CompanyScale = $request->CompanyScale;
        $message->ServiceNeeds = $request->ServiceNeeds;
        $message->Message = $request->Message;
        $message->CreatedDate = Carbon::now();
        $message->save();

        return redirect()->back()->with('SuccessMessage', 'Cảm ơn doanh nghiệp của bạn đã liên hệ! Yêu cầu báo giá đã được ghi nhận và chúng tôi sẽ phản hồi sớm nhất.');
    }
}
