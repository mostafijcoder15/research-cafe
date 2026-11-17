<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\CommunityGroupMember;
use App\Models\CommunityMemberRemovalLog;
use App\Models\CommunityPost;
use App\Models\CommunityPostComment;
use App\Models\CommunityPostLike;
use App\Models\Event;
use App\Models\EventAudience;
use App\Models\ResearchCafe;
use App\Models\SeatReservationMembership;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Auth;

class CafeCommunityGroupAjaxHandler
{
    /** @var array<int, string> */
    private const HANDLED = [
        'community_event_store',
        'community_event_update',
        'delete_community_event',
        'community_event_register_free',
        'community_event_cancel_registration',
        'community_post_store',
        'community_post_update',
        'community_post_like_toggle',
        'community_post_comment_store',
        'community_post_comment_update',
        'community_post_comment_delete',
        'community_post_delete',
        'community_post_pin',
        'community_member_approve',
        'community_member_delete',
        'community_member_block',
    ];

    public function handles(string $name): bool
    {
        return in_array($name, self::HANDLED, true);
    }

    public function handle(string $name, Request $req)
    {
        $member = Auth::guard('researchcafe')->user();
        if (!$member) {
            return response(['msg' => 'Unauthorized.'], 401);
        }

        $deny = $this->denyUnlessCommunityPublished($req, $name);
        if ($deny) {
            return $deny;
        }

        $blocked = $this->denyIfMemberBlocked($req, $member, $name);
        if ($blocked) {
            return $blocked;
        }

        if ($name === 'community_event_store') {
            return $this->communityEventStore($req, $member);
        }
        if ($name === 'community_event_update') {
            return $this->communityEventUpdate($req, $member);
        }
        if ($name === 'delete_community_event') {
            return $this->deleteCommunityEvent($req, $member);
        }
        if ($name === 'community_event_register_free') {
            return $this->communityEventRegisterFree($req, $member);
        }
        if ($name === 'community_event_cancel_registration') {
            return $this->communityEventCancelRegistration($req, $member);
        }
        if ($name === 'community_post_store') {
            return $this->communityPostStore($req, $member);
        }
        if ($name === 'community_post_update') {
            return $this->communityPostUpdate($req, $member);
        }
        if ($name === 'community_post_like_toggle') {
            return $this->communityPostLikeToggle($req, $member);
        }
        if ($name === 'community_post_comment_store') {
            return $this->communityPostCommentStore($req, $member);
        }
        if ($name === 'community_post_comment_update') {
            return $this->communityPostCommentUpdate($req, $member);
        }
        if ($name === 'community_post_comment_delete') {
            return $this->communityPostCommentDelete($req, $member);
        }
        if ($name === 'community_post_delete') {
            return $this->communityPostDelete($req, $member);
        }
        if ($name === 'community_post_pin') {
            return $this->communityPostPin($req, $member);
        }
        if ($name === 'community_member_approve') {
            return $this->communityMemberApprove($req, $member);
        }
        if ($name === 'community_member_delete') {
            return $this->communityMemberDelete($req, $member);
        }
        if ($name === 'community_member_block') {
            return $this->communityMemberBlock($req, $member);
        }

        return response(['msg' => 'No name argument found.'], 403);
    }

    private function communityEventStore(Request $req, ResearchCafe $member)
    {
        $rules = [
            'title'              => 'required|string|max:255',
            'summary'            => 'required|string',
            'description'        => 'required|string',
            'start_date_online'  => 'required|date',
            'start_time_online'  => 'required',
            'end_date_online'    => 'required|date|after_or_equal:start_date_online',
            'end_time_online'    => 'required',
            'registration_deadline_online' => 'nullable|date|before:start_date_online',
            'session_format'     => 'required|in:online,in_person',
            'admission_type'     => 'required|in:free,paid',
            'banner'             => 'nullable|image|dimensions:min_width=1200,min_height=630',
        ];

        if ($req->admission_type == 'paid') {
            $rules['admission_amount'] = 'required|numeric';
            $rules['admission_currency'] = 'required';
        }

        if ($req->session_format == 'online') {
            $rules['venue_session_link'] = 'required|url';
        } else {
            $rules['venue_name'] = 'required';
        }

        $validator = \Validator::make($req->all(), $rules, [
            'banner.image' => 'Banner must be an image file.',
            'banner.dimensions' => 'Banner must be at least 1200×630 pixels.',
        ]);

        if ($validator->fails()) {
            return response(['msg' => $validator->errors()->first()], 422);
        }

        $community = Community::find($req->community_id);
        $denied = $this->denyUnlessCommunityLeader($member, $community);
        if ($denied) {
            return $denied;
        }

        $start_datetime = Carbon::parse($req->start_date_online . ' ' . $req->start_time_online)->format('Y-m-d H:i:s');
        $end_datetime = Carbon::parse($req->end_date_online . ' ' . $req->end_time_online)->format('Y-m-d H:i:s');

        $reg_datetime = null;
        if ($req->filled('registration_deadline_online')) {
            $regTime = $req->registration_deadline_time_online ?: '23:59:59';
            $reg_datetime = Carbon::parse($req->registration_deadline_online . ' ' . $regTime)->format('Y-m-d H:i:s');
        }

        $event = Event::create([
            'create_type'  => $req->create_type,
            'community_id' => $req->community_id,
            'action_type'  => 'publish',
            'title'        => $req->title,
            'summary'      => $req->summary,
            'description'  => $req->description,
            'session_format' => $req->session_format,
            'venue_session_link' => $req->venue_session_link,
            'venue_name'   => $req->venue_name,
            'start_date'   => $start_datetime,
            'end_date'     => $end_datetime,
            'registration_deadline' => $reg_datetime,
            'capacity'     => $req->capacity,
            'admission_type' => $req->admission_type,
            'admission_currency' => $req->admission_currency,
            'admission_amount' => $req->admission_amount,
            'host_member_id' => $member->id,
        ]);

        if ($req->filled('audience') && is_array($req->audience)) {
            foreach ($req->audience as $aud) {
                if (empty(trim((string) $aud))) {
                    continue;
                }
                EventAudience::create([
                    'event_id' => $event->id,
                    'audience' => $aud,
                ]);
            }
        }

        $this->syncCommunityEventBanner($req, $event);

        return response(['msg' => 'Community event saved successfully.']);
    }

    private function communityEventUpdate(Request $req, ResearchCafe $member)
    {
        $rules = [
            'title'              => 'required|string|max:255',
            'summary'            => 'required|string',
            'description'        => 'required|string',
            'start_date_online'  => 'required|date',
            'start_time_online'  => 'required',
            'end_date_online'    => 'required|date|after_or_equal:start_date_online',
            'end_time_online'    => 'required',
            'registration_deadline_online' => 'nullable|date|before:start_date_online',
            'session_format'     => 'required|in:online,in_person',
            'admission_type'     => 'required|in:free,paid',
            'banner'             => 'nullable|image|dimensions:min_width=1200,min_height=630',
            'remove_banner'      => 'nullable|in:0,1',
        ];

        if ($req->admission_type == 'paid') {
            $rules['admission_amount'] = 'required|numeric';
            $rules['admission_currency'] = 'required';
        }

        if ($req->session_format == 'online') {
            $rules['venue_session_link'] = 'required|url';
        } else {
            $rules['venue_name'] = 'required';
        }

        $validator = \Validator::make($req->all(), $rules, [
            'banner.image' => 'Banner must be an image file.',
            'banner.dimensions' => 'Banner must be at least 1200×630 pixels.',
        ]);

        if ($validator->fails()) {
            return response(['msg' => $validator->errors()->first()], 422);
        }

        $start_datetime = Carbon::parse($req->start_date_online . ' ' . $req->start_time_online)->format('Y-m-d H:i:s');
        $end_datetime = Carbon::parse($req->end_date_online . ' ' . $req->end_time_online)->format('Y-m-d H:i:s');

        $reg_datetime = null;
        if ($req->filled('registration_deadline_online')) {
            $regTime = $req->registration_deadline_time_online ?: '23:59:59';
            $reg_datetime = Carbon::parse($req->registration_deadline_online . ' ' . $regTime)->format('Y-m-d H:i:s');
        }

        $editEvent = Event::findOrFail($req->id);
        $community = Community::find($editEvent->community_id);
        $denied = $this->denyUnlessCommunityLeader($member, $community);
        if ($denied) {
            return $denied;
        }

        $editEvent->update([
            'title'        => $req->title,
            'summary'      => $req->summary,
            'description'  => $req->description,
            'session_format' => $req->session_format,
            'venue_session_link' => $req->venue_session_link,
            'venue_name'   => $req->venue_name,
            'start_date'   => $start_datetime,
            'end_date'     => $end_datetime,
            'registration_deadline' => $reg_datetime,
            'capacity'     => $req->capacity,
            'admission_type' => $req->admission_type,
            'admission_currency' => $req->admission_currency,
            'admission_amount' => $req->admission_amount,
            'host_member_id' => $member->id,
        ]);

        $eventId = $editEvent->id;
        $newAudience = collect($req->audience ?? [])
            ->filter(fn ($aud) => !empty(trim((string) $aud)))
            ->map(fn ($aud) => trim((string) $aud))
            ->unique()
            ->values();

        $existingAudience = EventAudience::where('event_id', $eventId)->pluck('audience');

        EventAudience::where('event_id', $eventId)
            ->whereNotIn('audience', $newAudience)
            ->delete();

        foreach ($newAudience as $aud) {
            if (!$existingAudience->contains($aud)) {
                EventAudience::create([
                    'event_id' => $eventId,
                    'audience' => $aud,
                ]);
            }
        }

        $this->syncCommunityEventBanner($req, $editEvent);

        return response(['msg' => 'Community event updated successfully.']);
    }

    private function syncCommunityEventBanner(Request $req, Event $event): void
    {
        if ($req->banner instanceof \Illuminate\Http\UploadedFile) {
            if ($event->banner) {
                delete_aws_media($event->banner);
            }

            $media = upload_aws_media($req->banner, [
                'model' => get_class($event),
                'model_id' => $event->id,
                'document_type' => 'event_banner',
            ]);

            $event->update(['banner' => $media->id]);

            return;
        }

        if ((string) $req->input('remove_banner') === '1') {
            if ($event->banner) {
                delete_aws_media($event->banner);
            }

            $event->update(['banner' => null]);
        }
    }

    private function deleteCommunityEvent(Request $req, ResearchCafe $member)
    {
        $event = Event::findOrFail($req->delete_id);
        $community = Community::find($event->community_id);
        $denied = $this->denyUnlessCommunityLeader($member, $community);
        if ($denied) {
            return $denied;
        }

        $event->audiences()->delete();
        $event->delete();

        return response(['msg' => 'Deleted successfully.']);
    }

    private function communityEventRegisterFree(Request $req, ResearchCafe $member)
    {
        $validator = \Validator::make($req->all(), [
            'event_id' => 'required|integer|exists:events,id',
        ]);

        if ($validator->fails()) {
            return response(['msg' => $validator->errors()->first()], 422);
        }

        $event = Event::where('id', $req->event_id)
            ->where('create_type', 'community_event')
            ->where('status', 1)
            ->where('action_type', 'publish')
            ->first();

        if (!$event) {
            return response(['msg' => 'Event not found or not available.'], 404);
        }

        $admissionType = strtolower(trim((string) ($event->admission_type ?? 'free')));
        if ($admissionType === 'paid') {
            return response(['msg' => 'Paid events must be booked via Reserve a Seat.'], 422);
        }

        if (is_event_registration_closed($event)) {
            return response(['msg' => 'Registration has closed for this event.'], 422);
        }

        $alreadyBooked = SeatReservationMembership::where('event_id', $event->id)
            ->where('member_id', $member->id)
            ->exists();

        if ($alreadyBooked) {
            return response([
                'msg' => 'You are already registered for this event.',
                'registered' => true,
                'event_id' => (int) $event->id,
                'registrations_count' => (int) SeatReservationMembership::holdingSeat()->where('event_id', $event->id)->count(),
            ], 422);
        }

        $maxCapacity = (int) ($event->capacity ?? 0);
        $currentReg = (int) SeatReservationMembership::holdingSeat()->where('event_id', $event->id)->count();
        if ($maxCapacity > 0 && $currentReg >= $maxCapacity) {
            return response(['msg' => 'This event is full.'], 422);
        }

        $refType = normalize_event_session_type($event->session_type ?? null)
            ?: (in_array($event->create_type, ['event', 'workshop', 'course'], true)
                ? $event->create_type
                : 'event');
        $bookingRef = bookingRefNumber($refType, $event->content_serial, 'free');

        SeatReservationMembership::create([
            'event_id' => $event->id,
            'member_id' => $member->id,
            'ref_no' => $bookingRef,
            'quantity' => 1,
            'currency' => null,
            'total_amount' => null,
            'paid_amount' => null,
            'payment_status' => 'free',
            'payment_method' => null,
            'transaction_id' => null,
            'inline_payment' => null,
            'attendance_status' => 'pending',
            'reserved_at' => Carbon::now(),
        ]);

        return response([
            'msg' => 'Successfully registered for this event.',
            'registered' => true,
            'event_id' => (int) $event->id,
            'member_id' => (int) $member->id,
            'registrations_count' => (int) SeatReservationMembership::holdingSeat()->where('event_id', $event->id)->count(),
        ]);
    }

    private function communityEventCancelRegistration(Request $req, ResearchCafe $member)
    {
        $validator = \Validator::make($req->all(), [
            'event_id' => 'required|integer|exists:events,id',
        ]);

        if ($validator->fails()) {
            return response(['msg' => $validator->errors()->first()], 422);
        }

        $event = Event::where('id', $req->event_id)
            ->where('create_type', 'community_event')
            ->where('status', 1)
            ->where('action_type', 'publish')
            ->first();

        if (!$event) {
            return response(['msg' => 'Event not found or not available.'], 404);
        }

        $admissionType = strtolower(trim((string) ($event->admission_type ?? 'free')));
        if ($admissionType === 'paid') {
            return response(['msg' => 'Paid event registrations cannot be cancelled here.'], 422);
        }

        $booking = SeatReservationMembership::where('event_id', $event->id)
            ->where('member_id', $member->id)
            ->first();

        if (!$booking) {
            return response([
                'msg' => 'You are not registered for this event.',
                'registered' => false,
                'event_id' => (int) $event->id,
                'registrations_count' => (int) SeatReservationMembership::holdingSeat()->where('event_id', $event->id)->count(),
            ], 422);
        }

        $booking->delete();

        return response([
            'msg' => 'Your registration has been cancelled.',
            'registered' => false,
            'event_id' => (int) $event->id,
            'member_id' => (int) $member->id,
            'registrations_count' => (int) SeatReservationMembership::holdingSeat()->where('event_id', $event->id)->count(),
        ]);
    }

    private function communityPostStore(Request $req, ResearchCafe $member)
    {
        $type = strtolower(trim((string) $req->type));
        if (in_array($type, ['resourse', 'resources'], true)) {
            $type = CommunityPost::TYPE_RESOURCE;
        }
        if (!in_array($type, [CommunityPost::TYPE_POST, CommunityPost::TYPE_RESOURCE], true)) {
            $type = CommunityPost::TYPE_POST;
        }
        $req->merge(['type' => $type]);

        $rules = [
            'community_id' => 'required|exists:communities,id',
            'type'         => 'required|in:post,resource',
            'title'        => 'nullable|string|max:255',
            'body'         => 'nullable|string',
            'link_url'     => 'nullable|url|max:500',
            'file'         => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ];

        if ($type === CommunityPost::TYPE_RESOURCE) {
            $rules['link_url'] = 'required|url|max:500';
        }

        $validator = \Validator::make($req->all(), $rules);

        if ($validator->fails()) {
            return response(['msg' => $validator->errors()->first()], 422);
        }

        $community = Community::with(['advisors'])->find($req->community_id);
        $isAdvisor = community_member_is_advisor($member, $community);
        $canPin = community_member_can_pin_post($member, $community);
        $isAmbassadorOnly = community_member_is_ambassador($member, $community) && !$isAdvisor;

        if ($type === CommunityPost::TYPE_RESOURCE && !$isAdvisor) {
            return response(['msg' => 'Only an advisor can share a resource.'], 403);
        }

        if ($isAmbassadorOnly) {
            return response(['msg' => 'Ambassadors cannot create posts.'], 403);
        }

        $plainBody = trim(strip_tags($req->body ?? ''));
        if ($plainBody === '' && !$req->filled('title') && !$req->hasFile('file') && !$req->filled('link_url')) {
            return response(['msg' => 'Please write something before posting.'], 422);
        }

        $imageId = null;
        if ($req->hasFile('file')) {
            $media = upload_aws_media($req->file('file'), [
                'model' => CommunityPost::class,
                'document_type' => 'community_post_image',
            ]);
            $imageId = $media->id;
        }

        CommunityPost::create([
            'community_id' => $req->community_id,
            'member_id'    => $member->id,
            'type'         => $type,
            'title'        => $req->title,
            'body'         => $req->body,
            'image'        => $imageId,
            'link_url'     => $req->link_url,
            'is_pinned'    => ($type === CommunityPost::TYPE_POST && $canPin && $this->requestWantsCommunityPin($req))
                ? 1
                : 0,
            'status'       => CommunityPost::STATUS_ACTIVE,
        ]);

        $msg = $type === CommunityPost::TYPE_RESOURCE
            ? 'Resource shared successfully.'
            : 'Posted successfully.';

        return response(['msg' => $msg]);
    }

    private function communityPostUpdate(Request $req, ResearchCafe $member)
    {
        $type = strtolower(trim((string) $req->type));
        if (in_array($type, ['resourse', 'resources'], true)) {
            $type = CommunityPost::TYPE_RESOURCE;
        }
        if (!in_array($type, [CommunityPost::TYPE_POST, CommunityPost::TYPE_RESOURCE], true)) {
            $type = CommunityPost::TYPE_POST;
        }
        $req->merge(['type' => $type]);

        $rules = [
            'post_id'      => 'required|integer|exists:community_posts,id',
            'community_id' => 'required|exists:communities,id',
            'type'         => 'required|in:post,resource',
            'title'        => 'nullable|string|max:255',
            'body'         => 'nullable|string',
            'link_url'     => 'nullable|url|max:500',
            'file'         => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ];

        if ($type === CommunityPost::TYPE_RESOURCE) {
            $rules['link_url'] = 'required|url|max:500';
        }

        $validator = \Validator::make($req->all(), $rules);

        if ($validator->fails()) {
            return response(['msg' => $validator->errors()->first()], 422);
        }

        $post = CommunityPost::active()
            ->where('community_id', $req->community_id)
            ->findOrFail($req->post_id);

        $community = Community::with(['advisors'])->findOrFail($req->community_id);
        if (!community_member_can_manage_post($member, $post, $community)) {
            return response(['msg' => 'You are not allowed to edit this post.'], 403);
        }

        $isAdvisor = community_member_is_advisor($member, $community);
        $canPin = community_member_can_pin_post($member, $community);
        if ($type === CommunityPost::TYPE_RESOURCE && !$isAdvisor) {
            return response(['msg' => 'Only an advisor can edit a resource.'], 403);
        }

        if ($req->hasFile('file')) {
            $media = upload_aws_media($req->file('file'), [
                'model' => CommunityPost::class,
                'document_type' => 'community_post_image',
            ]);
            $post->image = $media->id;
        }

        $post->type = $type;
        $post->title = $req->title;
        $post->body = $req->body;
        $post->link_url = $req->link_url;
        if ($type === CommunityPost::TYPE_POST && $canPin) {
            $post->is_pinned = $this->requestWantsCommunityPin($req) ? 1 : 0;
        } elseif ($type !== CommunityPost::TYPE_POST) {
            $post->is_pinned = 0;
        }
        $post->save();

        $msg = $type === CommunityPost::TYPE_RESOURCE
            ? 'Resource updated successfully.'
            : 'Post updated successfully.';

        return response([
            'msg' => $msg,
            'post_id' => (int) $post->id,
        ]);
    }

    private function communityPostLikeToggle(Request $req, ResearchCafe $member)
    {
        $validator = \Validator::make($req->all(), [
            'post_id' => 'required|integer|exists:community_posts,id',
        ]);

        if ($validator->fails()) {
            return response(['msg' => $validator->errors()->first()], 422);
        }

        $post = CommunityPost::active()->findOrFail($req->post_id);

        $existing = CommunityPostLike::where('community_post_id', $post->id)
            ->where('member_id', $member->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $liked = false;
        } else {
            CommunityPostLike::create([
                'community_post_id' => $post->id,
                'admin_id' => null,
                'member_id' => $member->id,
            ]);
            $liked = true;
        }

        $post->likes_count = CommunityPostLike::where('community_post_id', $post->id)->count();
        $post->save();

        return response([
            'msg' => $liked ? 'Liked.' : 'Like removed.',
            'liked' => $liked,
            'likes_count' => (int) $post->likes_count,
            'post_id' => (int) $post->id,
        ]);
    }

    private function communityPostCommentStore(Request $req, ResearchCafe $member)
    {
        $validator = \Validator::make($req->all(), [
            'post_id' => 'required|integer|exists:community_posts,id',
            'body' => 'required|string|max:2000',
        ]);

        if ($validator->fails()) {
            return response(['msg' => $validator->errors()->first()], 422);
        }

        $post = CommunityPost::active()->findOrFail($req->post_id);

        $comment = CommunityPostComment::create([
            'community_post_id' => $post->id,
            'admin_id' => null,
            'member_id' => $member->id,
            'body' => trim($req->body),
            'status' => CommunityPostComment::STATUS_ACTIVE,
        ]);

        $post->comments_count = CommunityPostComment::where('community_post_id', $post->id)
            ->active()
            ->count();
        $post->save();

        $comment->load(['admin', 'member']);

        $community = Community::with(['advisors'])->find($post->community_id);
        $feedLocalTz = local_tz($member, 'Europe/London');
        $feedDateFormat = 'd M Y, g:i A';

        return response([
            'msg' => 'Comment posted.',
            'post_id' => (int) $post->id,
            'comments_count' => (int) $post->comments_count,
            'html' => view('research_cafe.sub_contents.partials.community_post_comment_row', [
                'comment' => $comment,
                'community' => $community,
                'cafeUser' => $member,
                'feedLocalTz' => $feedLocalTz,
                'feedDateFormat' => $feedDateFormat,
            ])->render(),
        ]);
    }

    private function communityPostCommentUpdate(Request $req, ResearchCafe $member)
    {
        $validator = \Validator::make($req->all(), [
            'comment_id' => 'required|integer|exists:community_post_comments,id',
            'body' => 'required|string|max:2000',
        ]);

        if ($validator->fails()) {
            return response(['msg' => $validator->errors()->first()], 422);
        }

        $comment = CommunityPostComment::active()->findOrFail($req->comment_id);
        $post = CommunityPost::find($comment->community_post_id);
        $community = $post ? Community::with(['advisors'])->find($post->community_id) : null;
        $isOwner = (int) $comment->member_id === (int) $member->id;
        if (!$isOwner && !community_member_can_lead($member, $community)) {
            return response(['msg' => 'You are not allowed to edit this comment.'], 403);
        }

        $comment->body = trim($req->body);
        $comment->save();

        return response([
            'msg' => 'Comment updated.',
            'comment_id' => (int) $comment->id,
            'body' => $comment->body,
            'post_id' => (int) $comment->community_post_id,
        ]);
    }

    private function communityPostCommentDelete(Request $req, ResearchCafe $member)
    {
        $validator = \Validator::make($req->all(), [
            'comment_id' => 'required|integer|exists:community_post_comments,id',
        ]);

        if ($validator->fails()) {
            return response(['msg' => $validator->errors()->first()], 422);
        }

        $comment = CommunityPostComment::active()->findOrFail($req->comment_id);
        $commentPost = CommunityPost::find($comment->community_post_id);
        $commentCommunity = $commentPost ? Community::with(['advisors'])->find($commentPost->community_id) : null;
        $isOwner = (int) $comment->member_id === (int) $member->id;
        if (!$isOwner && !community_member_can_lead($member, $commentCommunity)) {
            return response(['msg' => 'You are not allowed to delete this comment.'], 403);
        }

        $comment->status = CommunityPostComment::STATUS_DELETED;
        $comment->save();

        $post = CommunityPost::find($comment->community_post_id);
        if ($post) {
            $post->comments_count = CommunityPostComment::where('community_post_id', $post->id)
                ->active()
                ->count();
            $post->save();
        }

        return response([
            'msg' => 'Comment deleted.',
            'comment_id' => (int) $comment->id,
            'post_id' => (int) $comment->community_post_id,
            'comments_count' => (int) ($post->comments_count ?? 0),
        ]);
    }

    private function communityPostPin(Request $req, ResearchCafe $member)
    {
        $validator = \Validator::make($req->all(), [
            'post_id' => 'required|integer|exists:community_posts,id',
        ]);

        if ($validator->fails()) {
            return response(['msg' => $validator->errors()->first()], 422);
        }

        $post = CommunityPost::active()->findOrFail($req->post_id);
        $community = Community::with(['advisors'])->findOrFail($post->community_id);

        if (!community_member_can_pin_post($member, $community)) {
            return response(['msg' => 'Only an advisor can pin a post.'], 403);
        }

        $type = strtolower(trim((string) $post->type));
        if (in_array($type, ['resource', 'resourse', 'resources'], true)) {
            return response(['msg' => 'Only a post can be pinned.'], 422);
        }

        $post->is_pinned = $this->requestWantsCommunityPin($req) ? 1 : 0;
        $post->save();

        return response([
            'msg' => $post->is_pinned ? 'Post pinned.' : 'Post unpinned.',
            'post_id' => (int) $post->id,
            'is_pinned' => (int) $post->is_pinned,
        ]);
    }

    private function communityPostDelete(Request $req, ResearchCafe $member)
    {
        $validator = \Validator::make($req->all(), [
            'post_id' => 'required|integer|exists:community_posts,id',
        ]);

        if ($validator->fails()) {
            return response(['msg' => $validator->errors()->first()], 422);
        }

        $post = CommunityPost::active()->findOrFail($req->post_id);

        $community = Community::with(['advisors'])->find($post->community_id);
        if (!$community || !community_member_can_manage_post($member, $post, $community)) {
            return response(['msg' => 'You are not allowed to delete this post.'], 403);
        }

        $post->status = CommunityPost::STATUS_HIDDEN;
        $post->save();

        CommunityPostComment::where('community_post_id', $post->id)
            ->where('status', CommunityPostComment::STATUS_ACTIVE)
            ->update(['status' => CommunityPostComment::STATUS_DELETED]);

        return response([
            'msg' => 'Post deleted successfully.',
            'post_id' => (int) $post->id,
            'community_id' => (int) $post->community_id,
        ]);
    }

    private function communityMemberApprove(Request $req, ResearchCafe $member)
    {
        $groupMember = CommunityGroupMember::findOrFail($req->id);
        $community = Community::find($groupMember->community_id);
        $denied = $this->denyUnlessCommunityLeader($member, $community);
        if ($denied) {
            return $denied;
        }

        $groupMember->status = $req->status;
        if ((int) $req->status === 1) {
            $groupMember->approved_at = now();
            $groupMember->joined_at = $groupMember->joined_at ?? now();
        }
        $groupMember->save();

        $statusLabel = (int) $req->status === 1 ? 'approved' : 'denied';

        return response(['msg' => "Member {$statusLabel} successfully."]);
    }

    private function communityMemberDelete(Request $req, ResearchCafe $member)
    {
        $groupMember = CommunityGroupMember::findOrFail($req->id);
        $community = Community::find($groupMember->community_id);
        $denied = $this->denyUnlessAmbassador($member, $community);
        if ($denied) {
            return $denied;
        }

        if ((int) $groupMember->member_id === (int) $member->id) {
            return response(['msg' => 'You cannot remove yourself.'], 422);
        }

        \DB::transaction(function () use ($groupMember, $member) {
            CommunityMemberRemovalLog::create([
                'community_id' => $groupMember->community_id,
                'member_id' => $groupMember->member_id,
                'removed_by' => $member->id,
                'removed_at' => now(),
            ]);
            $groupMember->delete();
        });

        return response(['msg' => 'Member removed from the community.']);
    }

    private function communityMemberBlock(Request $req, ResearchCafe $member)
    {
        $validator = \Validator::make($req->all(), [
            'id' => 'required|integer|exists:community_group_members,id',
            'blocked' => 'required|in:0,1',
        ]);

        if ($validator->fails()) {
            return response(['msg' => $validator->errors()->first()], 422);
        }

        $groupMember = CommunityGroupMember::findOrFail($req->id);
        $community = Community::find($groupMember->community_id);
        $denied = $this->denyUnlessCommunityLeader($member, $community);
        if ($denied) {
            return $denied;
        }

        if ((int) $groupMember->member_id === (int) $member->id) {
            return response(['msg' => 'You cannot block yourself.'], 422);
        }

        if ((int) $groupMember->status !== 1) {
            return response(['msg' => 'Only approved members can be blocked.'], 422);
        }

        $blocked = (int) $req->blocked === 1;
        $groupMember->is_blocked = $blocked ? 1 : 0;
        $groupMember->blocked_at = $blocked ? now() : null;
        $groupMember->blocked_by = $blocked ? $member->id : null;
        $groupMember->save();

        return response(['msg' => $blocked ? 'Member blocked.' : 'Member unblocked.']);
    }

    private function denyUnlessCommunityLeader(ResearchCafe $member, ?Community $community)
    {
        if (!$community || !community_member_can_lead($member, $community)) {
            return response(['msg' => 'You are not allowed to do this.'], 403);
        }

        return null;
    }

    private function denyUnlessAmbassador(ResearchCafe $member, ?Community $community)
    {
        if (!$community || !community_member_is_ambassador($member, $community)) {
            return response(['msg' => 'You are not allowed to do this.'], 403);
        }

        return null;
    }

    private function denyIfMemberBlocked(Request $req, ResearchCafe $member, string $name)
    {
        if (in_array($name, ['community_member_approve', 'community_member_delete', 'community_member_block'], true)) {
            return null;
        }

        $communityId = $this->resolveCommunityId($req, $name);
        if ($communityId && community_member_is_blocked($member, $communityId)) {
            return response(['msg' => 'You are blocked from this community.'], 403);
        }

        return null;
    }

    private function resolveCommunityId(Request $req, string $name): ?int
    {
        if ($req->filled('community_id')) {
            return (int) $req->community_id;
        }

        if ($name === 'community_event_update' && $req->filled('id')) {
            $event = Event::find($req->id);
            return $event ? (int) $event->community_id : null;
        }

        if ($name === 'delete_community_event' && $req->filled('delete_id')) {
            $event = Event::find($req->delete_id);
            return $event ? (int) $event->community_id : null;
        }

        if ($req->filled('event_id')) {
            $event = Event::find($req->event_id);
            return $event ? (int) $event->community_id : null;
        }

        if ($req->filled('post_id')) {
            $post = CommunityPost::find($req->post_id);
            return $post ? (int) $post->community_id : null;
        }

        if ($req->filled('comment_id')) {
            $comment = CommunityPostComment::find($req->comment_id);
            if ($comment) {
                $post = CommunityPost::find($comment->community_post_id);
                return $post ? (int) $post->community_id : null;
            }
        }

        return null;
    }

    private function denyUnlessCommunityPublished(Request $req, string $name)
    {
        $communityId = null;

        if ($req->filled('community_id')) {
            $communityId = (int) $req->community_id;
        }

        if (!$communityId && $name === 'community_event_update' && $req->filled('id')) {
            $event = Event::find($req->id);
            $communityId = $event ? (int) $event->community_id : null;
        }

        if (!$communityId && $name === 'delete_community_event' && $req->filled('delete_id')) {
            $event = Event::find($req->delete_id);
            $communityId = $event ? (int) $event->community_id : null;
        }

        if (!$communityId && $req->filled('event_id')) {
            $event = Event::find($req->event_id);
            $communityId = $event ? (int) $event->community_id : null;
        }

        if (!$communityId && $req->filled('post_id')) {
            $post = CommunityPost::find($req->post_id);
            $communityId = $post ? (int) $post->community_id : null;
        }

        if (!$communityId && $req->filled('comment_id')) {
            $comment = CommunityPostComment::find($req->comment_id);
            if ($comment) {
                $post = CommunityPost::find($comment->community_post_id);
                $communityId = $post ? (int) $post->community_id : null;
            }
        }

        if (!$communityId && in_array($name, ['community_member_approve', 'community_member_delete'], true) && $req->filled('id')) {
            $groupMember = CommunityGroupMember::find($req->id);
            $communityId = $groupMember ? (int) $groupMember->community_id : null;
        }

        if (!$communityId) {
            return null;
        }

        $community = Community::find($communityId);
        if (!$community || !$community->allowsMemberViewAccess()) {
            return response(['msg' => 'This community is not available right now.'], 403);
        }

        return null;
    }

    private function requestWantsCommunityPin(Request $req): bool
    {
        $value = $req->input('is_pinned');

        return $value === 1
            || $value === true
            || (is_string($value) && in_array(strtolower(trim($value)), ['1', 'true', 'on', 'yes'], true));
    }
}
