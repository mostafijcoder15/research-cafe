<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ConsultantConversation;
use App\Models\ConsultantMessage;
use App\Models\ResearchCafe;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Member portal "Contact your Consultant" conversation.
 *
 * One conversation per (event, member) — tied to the member's seat booking
 * for that event. Members can write until 10 days after the session ends;
 * after that the conversation is locked (read-only).
 */
class ConsultantConversationController extends Controller
{
    /** Days after the session ends during which the conversation stays open. */
    private const LOCK_DAYS_AFTER_END = 10;

    /**
     * GET: thread for the member's booking of this event.
     */
    public function show(Request $req, $eventId)
    {
        $member = Auth::guard('researchcafe')->user();
        $booking = $this->bookingForMember((int) $member->id, (int) $eventId);

        if (!$booking) {
            return response()->json(["msg" => "Booking not found."], 404);
        }

        $lockAt = $this->lockAt($booking);
        $locked = $this->isLocked($lockAt);

        $conversation = ConsultantConversation::where('event_id', $booking->id)
            ->where('member_id', $member->id)
            ->first();

        $messages = $conversation
            ? $conversation->messages()->orderBy('id')->get()
            : collect();

        if ($conversation) {
            if ($messages->isNotEmpty()) {
                // Member opened the thread — mark consultant replies as read.
                $conversation->member_last_read_at = now();
            }
            $desiredStatus = $locked ? 'locked' : 'open';
            if ($conversation->status !== $desiredStatus) {
                $conversation->status = $desiredStatus;
            }
            if ($conversation->isDirty()) {
                $conversation->save();
            }
        }

        $tz = local_tz($member);

        return response()->json([
            'conversation_id' => $conversation->id ?? null,
            'locked' => $locked,
            'lock_at' => $lockAt ? $lockAt->format('c') : null,
            'messages' => $messages
                ->map(fn (ConsultantMessage $message) => $this->payload($message, $booking, $member, $tz))
                ->values(),
        ]);
    }

    /**
     * POST: member sends a message in the thread for this event.
     */
    public function send(Request $req, $eventId)
    {
        $member = Auth::guard('researchcafe')->user();
        $booking = $this->bookingForMember((int) $member->id, (int) $eventId);

        if (!$booking) {
            return response()->json(["msg" => "Booking not found."], 404);
        }

        $validator = \Validator::make($req->all(), [
            'body' => ['required', 'string', 'max:20000'],
        ]);

        if ($validator->fails()) {
            return response(['msg' => $validator->errors()->first()], 422);
        }

        $lockAt = $this->lockAt($booking);
        if ($this->isLocked($lockAt)) {
            return response([
                'msg' => 'This conversation is locked and can no longer receive new messages.',
                'locked' => true,
            ], 422);
        }

        $body = $this->sanitizeHtml((string) $req->input('body'));

        if ($this->plainText($body) === '') {
            return response(['msg' => 'Please type your message first.'], 422);
        }

        $conversation = ConsultantConversation::firstOrNew([
            'event_id' => $booking->id,
            'member_id' => $member->id,
        ]);

        // Keep the booking / consultant snapshot fresh (booking may be re-issued).
        $conversation->booking_id = $booking->booking_id;
        $conversation->consultant_member_id = $booking->host_type === 'member' ? $booking->host_member_id : null;
        $conversation->consultant_company_id = $booking->host_type === 'company' ? $booking->host_company_id : null;
        $conversation->status = 'open';
        $conversation->save();

        $message = $conversation->messages()->create([
            'sender_type' => 'member',
            'sender_id' => $member->id,
            'body' => $body,
        ]);

        $conversation->forceFill([
            'last_message_at' => $message->created_at,
            'member_last_read_at' => $message->created_at,
        ])->save();

        return response()->json([
            'msg' => 'Message sent.',
            'conversation_id' => $conversation->id,
            'message' => $this->payload($message, $booking, $member, local_tz($member)),
        ]);
    }

    /**
     * GET: thread for the host/consultant's session member message modal.
     */
    public function hostShow(Request $req, $eventId, $memberId)
    {
        $host = Auth::guard('researchcafe')->user();
        $booking = $this->bookingForHost((int) $host->id, (int) $eventId, (int) $memberId);
        $participant = ResearchCafe::find((int) $memberId);

        if (!$booking || !$participant) {
            return response()->json(["msg" => "Conversation not found."], 404);
        }

        $lockAt = $this->lockAt($booking);
        $locked = $this->isLocked($lockAt);

        $conversation = ConsultantConversation::where('event_id', $booking->id)
            ->where('member_id', $participant->id)
            ->first();

        $messages = $conversation
            ? $conversation->messages()->orderBy('id')->get()
            : collect();

        if ($conversation) {
            if ($messages->isNotEmpty()) {
                // Host opened the thread — mark member messages as read.
                $conversation->admin_last_read_at = now();
            }
            $desiredStatus = $locked ? 'locked' : 'open';
            if ($conversation->status !== $desiredStatus) {
                $conversation->status = $desiredStatus;
            }
            if ($conversation->isDirty()) {
                $conversation->save();
            }
        }

        $tz = local_tz($host);

        return response()->json([
            'conversation_id' => $conversation->id ?? null,
            'locked' => $locked,
            'lock_at' => $lockAt ? $lockAt->format('c') : null,
            'messages' => $messages
                ->map(fn (ConsultantMessage $message) => $this->payload($message, $booking, $participant, $tz))
                ->values(),
        ]);
    }

    /**
     * POST: host/consultant replies in the thread for a participant.
     */
    public function hostSend(Request $req, $eventId, $memberId)
    {
        $host = Auth::guard('researchcafe')->user();
        $booking = $this->bookingForHost((int) $host->id, (int) $eventId, (int) $memberId);
        $participant = ResearchCafe::find((int) $memberId);

        if (!$booking || !$participant) {
            return response()->json(["msg" => "Conversation not found."], 404);
        }

        $validator = \Validator::make($req->all(), [
            'body' => ['required', 'string', 'max:20000'],
        ]);

        if ($validator->fails()) {
            return response(['msg' => $validator->errors()->first()], 422);
        }

        $lockAt = $this->lockAt($booking);
        if ($this->isLocked($lockAt)) {
            return response([
                'msg' => 'This conversation is locked and can no longer receive new messages.',
                'locked' => true,
            ], 422);
        }

        $body = $this->sanitizeHtml((string) $req->input('body'));

        if ($this->plainText($body) === '') {
            return response(['msg' => 'Please type your message first.'], 422);
        }

        $conversation = ConsultantConversation::firstOrNew([
            'event_id' => $booking->id,
            'member_id' => $participant->id,
        ]);

        $conversation->booking_id = $booking->booking_id;
        $conversation->consultant_member_id = $host->id;
        $conversation->consultant_company_id = null;
        $conversation->status = 'open';
        $conversation->save();

        $message = $conversation->messages()->create([
            'sender_type' => 'admin',
            'sender_id' => $host->id,
            'body' => $body,
        ]);

        $conversation->forceFill([
            'last_message_at' => $message->created_at,
            'admin_last_read_at' => $message->created_at,
        ])->save();

        return response()->json([
            'msg' => 'Message sent.',
            'conversation_id' => $conversation->id,
            'message' => $this->payload($message, $booking, $participant, local_tz($host)),
        ]);
    }

    /**
     * GET: thread for the admin session member message modal.
     */
    public function adminShow(Request $req, $eventId, $memberId)
    {
        $admin = Auth::guard('admin')->user();
        $booking = $this->bookingForAdmin((int) $eventId, (int) $memberId);
        $participant = ResearchCafe::find((int) $memberId);

        if (!$booking || !$participant) {
            return response()->json(["msg" => "Conversation not found."], 404);
        }

        $lockAt = $this->lockAt($booking);
        $locked = $this->isLocked($lockAt);

        $conversation = ConsultantConversation::where('event_id', $booking->id)
            ->where('member_id', $participant->id)
            ->first();

        $messages = $conversation
            ? $conversation->messages()->orderBy('id')->get()
            : collect();

        if ($conversation) {
            if ($messages->isNotEmpty()) {
                // Admin opened the thread — mark member messages as read.
                $conversation->admin_last_read_at = now();
            }
            $desiredStatus = $locked ? 'locked' : 'open';
            if ($conversation->status !== $desiredStatus) {
                $conversation->status = $desiredStatus;
            }
            if ($conversation->isDirty()) {
                $conversation->save();
            }
        }

        $tz = local_tz($admin);

        return response()->json([
            'conversation_id' => $conversation->id ?? null,
            'locked' => $locked,
            'lock_at' => $lockAt ? $lockAt->format('c') : null,
            'messages' => $messages
                ->map(fn (ConsultantMessage $message) => $this->payload($message, $booking, $participant, $tz))
                ->values(),
        ]);
    }

    /**
     * POST: admin replies in the thread for a participant.
     *
     * Unlike the member/host side, the admin can always reply — the 10-day
     * lock only stops the participant from sending new messages.
     */
    public function adminSend(Request $req, $eventId, $memberId)
    {
        $admin = Auth::guard('admin')->user();
        $booking = $this->bookingForAdmin((int) $eventId, (int) $memberId);
        $participant = ResearchCafe::find((int) $memberId);

        if (!$booking || !$participant) {
            return response()->json(["msg" => "Conversation not found."], 404);
        }

        $validator = \Validator::make($req->all(), [
            'body' => ['required', 'string', 'max:20000'],
        ]);

        if ($validator->fails()) {
            return response(['msg' => $validator->errors()->first()], 422);
        }

        $body = $this->sanitizeHtml((string) $req->input('body'));

        if ($this->plainText($body) === '') {
            return response(['msg' => 'Please type your message first.'], 422);
        }

        $lockAt = $this->lockAt($booking);

        $conversation = ConsultantConversation::firstOrNew([
            'event_id' => $booking->id,
            'member_id' => $participant->id,
        ]);

        $conversation->booking_id = $booking->booking_id;
        $conversation->consultant_member_id = $booking->host_type === 'member' ? $booking->host_member_id : null;
        $conversation->consultant_company_id = $booking->host_type === 'company' ? $booking->host_company_id : null;
        $conversation->status = $this->isLocked($lockAt) ? 'locked' : 'open';
        $conversation->save();

        $message = $conversation->messages()->create([
            'sender_type' => 'admin',
            'sender_id' => $admin->id,
            'body' => $body,
        ]);

        $conversation->forceFill([
            'last_message_at' => $message->created_at,
            'admin_last_read_at' => $message->created_at,
        ])->save();

        return response()->json([
            'msg' => 'Message sent.',
            'conversation_id' => $conversation->id,
            'message' => $this->payload($message, $booking, $participant, local_tz($admin)),
        ]);
    }

    /**
     * The member's seat booking for this event (published/updated events only).
     */
    private function bookingForMember(int $memberId, int $eventId)
    {
        return DB::table('seat_reservation_memberships as sr')
            ->join('events as e', 'e.id', '=', 'sr.event_id')
            ->leftJoin('research_cafes as m', 'm.id', '=', 'e.host_member_id')
            ->leftJoin('companies as c', 'c.id', '=', 'e.host_company_id')
            ->where('sr.member_id', $memberId)
            ->where('e.id', $eventId)
            ->whereIn('e.action_type', ['publish', 'updated'])
            ->select(
                'e.id',
                'e.title',
                'e.start_date',
                'e.end_date',
                'e.time_zone',
                'e.host_type',
                'e.host_member_id',
                'e.host_company_id',
                'sr.id as booking_id',
                'sr.ref_no',
                'm.first_name as member_first_name',
                'm.last_name as member_last_name',
                'm.designation as member_designation',
                'm.university as member_university',
                'm.profile_photo as member_profile_photo',
                'c.name as company_name',
                'c.logo as company_logo'
            )
            ->first();
    }

    /**
     * A participant's booking for an event hosted by the given host member.
     */
    private function bookingForHost(int $hostId, int $eventId, int $memberId)
    {
        return DB::table('seat_reservation_memberships as sr')
            ->join('events as e', 'e.id', '=', 'sr.event_id')
            ->leftJoin('research_cafes as m', 'm.id', '=', 'e.host_member_id')
            ->leftJoin('companies as c', 'c.id', '=', 'e.host_company_id')
            ->where('e.host_member_id', $hostId)
            ->where('e.id', $eventId)
            ->where('sr.member_id', $memberId)
            ->whereIn('e.action_type', ['publish', 'updated'])
            ->select(
                'e.id',
                'e.title',
                'e.start_date',
                'e.end_date',
                'e.time_zone',
                'e.host_type',
                'e.host_member_id',
                'e.host_company_id',
                'sr.id as booking_id',
                'sr.ref_no',
                'm.first_name as member_first_name',
                'm.last_name as member_last_name',
                'm.designation as member_designation',
                'm.university as member_university',
                'm.profile_photo as member_profile_photo',
                'c.name as company_name',
                'c.logo as company_logo'
            )
            ->first();
    }

    /**
     * A participant's booking for an event (admin view — any event).
     */
    private function bookingForAdmin(int $eventId, int $memberId)
    {
        return DB::table('seat_reservation_memberships as sr')
            ->join('events as e', 'e.id', '=', 'sr.event_id')
            ->leftJoin('research_cafes as m', 'm.id', '=', 'e.host_member_id')
            ->leftJoin('companies as c', 'c.id', '=', 'e.host_company_id')
            ->where('e.id', $eventId)
            ->where('sr.member_id', $memberId)
            ->whereIn('e.action_type', ['publish', 'updated'])
            ->select(
                'e.id',
                'e.title',
                'e.start_date',
                'e.end_date',
                'e.time_zone',
                'e.host_type',
                'e.host_member_id',
                'e.host_company_id',
                'sr.id as booking_id',
                'sr.ref_no',
                'm.first_name as member_first_name',
                'm.last_name as member_last_name',
                'm.designation as member_designation',
                'm.university as member_university',
                'm.profile_photo as member_profile_photo',
                'c.name as company_name',
                'c.logo as company_logo'
            )
            ->first();
    }

    /**
     * Conversation locks 10 days after the session ends (UTC).
     */
    private function lockAt($booking): ?Carbon
    {
        $end = event_session_end($booking);

        return $end ? $end->copy()->utc()->addDays(self::LOCK_DAYS_AFTER_END) : null;
    }

    private function isLocked(?Carbon $lockAt): bool
    {
        return $lockAt !== null && Carbon::now('UTC')->greaterThanOrEqualTo($lockAt);
    }

    /**
     * Message JSON shape consumed by the booking list card.
     */
    private function payload(ConsultantMessage $message, $booking, $member, string $tz): array
    {
        $isAdmin = $message->sender_type === 'admin';

        if ($isAdmin) {
            $who = $this->consultantInfo($booking);
            $name = $who['name'];
            $meta = $who['meta'];
            $avatarUrl = $who['avatar_url'];
            $initials = $who['initials'];
        } else {
            $name = trim(($member->first_name ?? '') . ' ' . ($member->last_name ?? '')) ?: 'Member';
            $meta = '';
            // Show the member's photo when one exists, otherwise the initials fallback.
            $avatarUrl = !empty($member->profile_photo) ? tmp_aws_media($member->profile_photo) : null;
            $initials = $this->initials($name);
        }

        return [
            'id' => $message->id,
            'sender' => $isAdmin ? 'admin' : 'member',
            'name' => $name,
            'meta' => $meta,
            'initials' => $initials,
            'avatar_url' => $avatarUrl,
            'time' => $message->created_at
                ? $message->created_at->copy()->setTimezone($tz)->format('d M Y, h:i A')
                : '',
            'body' => $message->body,
        ];
    }

    /**
     * Consultant (event host) display details, matching the booking list card.
     */
    private function consultantInfo($booking): array
    {
        $name = '';
        $meta = '';
        $avatarUrl = null;

        if ($booking->host_type === 'member' && !empty($booking->host_member_id)) {
            $name = trim(($booking->member_first_name ?? '') . ' ' . ($booking->member_last_name ?? ''));
            $meta = implode(', ', array_filter([
                $booking->member_designation ?? null,
                $booking->member_university ?? null,
            ]));
            if (!empty($booking->member_profile_photo)) {
                $avatarUrl = tmp_aws_media($booking->member_profile_photo);
            }
        } elseif ($booking->host_type === 'company' && !empty($booking->host_company_id)) {
            $name = (string) ($booking->company_name ?? '');
            if (!empty($booking->company_logo)) {
                $avatarUrl = tmp_aws_media($booking->company_logo);
            }
        }

        $name = $name !== '' ? $name : 'Consultant';
        $meta = $meta !== '' ? $meta : 'Consultant';

        return [
            'name' => $name,
            'meta' => $meta,
            'avatar_url' => $avatarUrl ?: null,
            'initials' => $this->initials($name),
        ];
    }

    private function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $parts = array_values(array_filter($parts, fn ($p) => $p !== ''));

        if (count($parts) === 0) {
            return 'C';
        }

        $first = mb_substr($parts[0], 0, 1);
        $last = count($parts) > 1 ? mb_substr(end($parts), 0, 1) : '';

        return mb_strtoupper($first . $last);
    }

    /**
     * Whitelist sanitizer for Quill HTML (server-side XSS protection).
     */
    private function sanitizeHtml(string $html): string
    {
        $html = trim($html);

        if ($html === '') {
            return '';
        }

        $allowed = [
            'p' => [],
            'br' => [],
            'strong' => [],
            'b' => [],
            'em' => [],
            'i' => [],
            'u' => [],
            's' => [],
            'strike' => [],
            'ol' => [],
            'ul' => [],
            'li' => [],
            'a' => ['href', 'target', 'rel'],
            'h1' => [],
            'h2' => [],
            'h3' => [],
            'blockquote' => [],
            'pre' => [],
            'code' => [],
            'span' => ['class', 'style'],
            'sub' => [],
            'sup' => [],
        ];

        $dropWithContent = ['script', 'style', 'iframe', 'object', 'embed', 'template', 'noscript', 'svg', 'math', 'form', 'input', 'button', 'textarea', 'select', 'link', 'meta'];

        $doc = new \DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $doc->loadHTML(
            '<?xml encoding="UTF-8"><div id="consultant-msg-root">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $doc->getElementById('consultant-msg-root');

        if (!$root) {
            $divs = $doc->getElementsByTagName('div');
            $root = $divs->length ? $divs->item(0) : null;
        }

        if (!$root) {
            return '';
        }

        $clean = trim($this->cleanChildren($root, $allowed, $dropWithContent));

        // Plain text (no markup) — keep it wrapped like Quill output.
        if ($clean !== '' && strpos($clean, '<') === false) {
            $clean = '<p>' . $clean . '</p>';
        }

        return $clean;
    }

    private function cleanChildren(\DOMNode $node, array $allowed, array $dropWithContent): string
    {
        $out = '';

        foreach ($node->childNodes as $child) {
            if ($child instanceof \DOMText) {
                $out .= htmlspecialchars($child->nodeValue, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                continue;
            }

            if (!$child instanceof \DOMElement) {
                continue;
            }

            $tag = strtolower($child->nodeName);

            if (in_array($tag, $dropWithContent, true)) {
                continue;
            }

            if (!isset($allowed[$tag])) {
                // Unknown tag: unwrap, keep its safe children.
                $out .= $this->cleanChildren($child, $allowed, $dropWithContent);
                continue;
            }

            $attrs = '';
            foreach ($allowed[$tag] as $attr) {
                if (!$child->hasAttribute($attr)) {
                    continue;
                }

                $value = trim($child->getAttribute($attr));

                if ($attr === 'href') {
                    if (!preg_match('#^(https?://|mailto:)#i', $value)) {
                        continue;
                    }
                } elseif ($attr === 'target') {
                    if (!in_array($value, ['_blank', '_self'], true)) {
                        continue;
                    }
                } elseif ($attr === 'rel') {
                    if (!preg_match('/^[a-z0-9 _-]+$/i', $value)) {
                        continue;
                    }
                } elseif ($attr === 'class') {
                    if (!preg_match('/^[a-z0-9 _-]+$/i', $value)) {
                        continue;
                    }
                } elseif ($attr === 'style') {
                    if (!preg_match('/^font-size:\s*\d{1,3}px;?$/i', $value)) {
                        continue;
                    }
                }

                $attrs .= ' ' . $attr . '="' . htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '"';
            }

            $inner = $this->cleanChildren($child, $allowed, $dropWithContent);

            if ($tag === 'br') {
                $out .= '<br>';
            } else {
                $out .= '<' . $tag . $attrs . '>' . $inner . '</' . $tag . '>';
            }
        }

        return $out;
    }

    private function plainText(string $html): string
    {
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = str_replace("\xC2\xA0", ' ', $text);

        return trim($text);
    }
}
