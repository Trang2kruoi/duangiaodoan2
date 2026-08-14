<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RecruitmentPost;
use App\Models\JobApplication;
use Illuminate\Support\Str;

class RecruitmentController extends Controller
{
    public function index()
    {
        $jobs = RecruitmentPost::where('Deadline', '>=', now()->toDateString())
            ->orderBy('Id', 'desc')
            ->get();
        return view('recruitment.index', compact('jobs'));
    }

    public function details($id)
    {
        $job = RecruitmentPost::find($id);
        if (!$job) {
            abort(404);
        }
        return view('recruitment.details', compact('job'));
    }

    public function apply($id)
    {
        $job = RecruitmentPost::find($id);
        if (!$job) {
            abort(404);
        }
        return view('recruitment.apply', compact('job'));
    }

    public function submitApplication(Request $request, $id)
    {
        $job = RecruitmentPost::find($id);
        if (!$job) {
            abort(404);
        }

        $request->validate([
            'FullName' => 'required|max:100',
            'Email' => 'required|email|max:100',
            'PhoneNumber' => 'required|max:20',
        ], [
            'FullName.required' => 'Họ tên là bắt buộc',
            'Email.required' => 'Email là bắt buộc',
            'PhoneNumber.required' => 'Số điện thoại là bắt buộc',
        ]);

        $cvUrl = '';
        if ($request->hasFile('cvFile') && $request->file('cvFile')->isValid()) {
            $file = $request->file('cvFile');
            $filename = Str::uuid() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $cvUrl = '/uploads/' . $filename;
        }

        JobApplication::create([
            'RecruitmentPostId' => $id,
            'FullName' => $request->FullName,
            'Email' => $request->Email,
            'PhoneNumber' => $request->PhoneNumber,
            'CVUrlOrText' => $request->CVUrlOrText ?: $cvUrl,
            'CoverLetter' => $request->CoverLetter,
            'AppliedDate' => now()
        ]);

        return redirect("/recruitment/details/{$id}")->with('SuccessMessage', "Đơn ứng tuyển vào vị trí \"{$job->Title}\" của bạn đã được gửi thành công!");
    }
}
