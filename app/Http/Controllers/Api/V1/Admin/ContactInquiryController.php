<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReplyContactInquiryRequest;
use App\Http\Resources\ContactInquiryResource;
use App\Mail\ContactInquiryReply;
use App\Models\ContactInquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Mail;

class ContactInquiryController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $inquiries = ContactInquiry::query()
            ->orderBy('status')
            ->latest('created_at')
            ->latest('id')
            ->paginate(15);

        return ContactInquiryResource::collection($inquiries);
    }

    public function reply(ReplyContactInquiryRequest $request, ContactInquiry $contactInquiry): JsonResponse
    {
        $reply = $request->validated('reply');

        Mail::to($contactInquiry->email)->send(
            new ContactInquiryReply($contactInquiry->name, $contactInquiry->message, $reply),
        );

        $contactInquiry->update([
            'reply' => $reply,
            'status' => ContactInquiry::STATUS_REPLIED,
            'replied_at' => now(),
        ]);

        return ContactInquiryResource::make($contactInquiry)->response();
    }
}
