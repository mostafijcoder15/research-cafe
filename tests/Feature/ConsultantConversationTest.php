<?php

namespace Tests\Feature;

use App\Models\ConsultantConversation;
use App\Models\ConsultantMessage;
use App\Models\ResearchCafe;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Member portal "Contact your Consultant" conversation.
 *
 * Uses the default (live) connection fixtures — member 46 has an upcoming
 * booking on event 26 (open thread), member 48 has a past booking on event 14
 * (ended > 10 days ago → locked). Created rows are removed in tearDown.
 */
class ConsultantConversationTest extends TestCase
{
    private const OPEN_EVENT = 26;
    private const OPEN_MEMBER = 46;
    private const LOCKED_EVENT = 14;
    private const LOCKED_MEMBER = 48;

    /** @var array<int,int> */
    private array $tempEventIds = [];

    /** @var array<int,int> */
    private array $tempBookingIds = [];

    protected function tearDown(): void
    {
        $ids = ConsultantConversation::whereIn('event_id', array_merge([self::OPEN_EVENT, self::LOCKED_EVENT], $this->tempEventIds))->pluck('id');
        if ($ids->isNotEmpty()) {
            ConsultantMessage::whereIn('conversation_id', $ids)->delete();
            ConsultantConversation::whereIn('id', $ids)->delete();
        }

        if (!empty($this->tempBookingIds)) {
            DB::table('seat_reservation_memberships')->whereIn('id', $this->tempBookingIds)->delete();
        }
        if (!empty($this->tempEventIds)) {
            DB::table('events')->whereIn('id', $this->tempEventIds)->delete();
        }

        parent::tearDown();
    }

    /**
     * Temporary booking row for the booking-list visibility tests.
     */
    private function createBooking(array $eventOverrides = [], array $bookingOverrides = []): int
    {
        $eventId = DB::table('events')->insertGetId(array_merge([
            'title' => 'Temp Consultant Visibility Event',
            'action_type' => 'publish',
            'create_type' => 'event',
            'session_format' => 'online',
            'admission_type' => 'paid',
            'host_type' => 'member',
            'host_member_id' => 42,
            'start_date' => '2026-01-01 10:00:00',
            'end_date' => '2026-01-01 11:00:00',
            'time_zone' => 'UTC',
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ], $eventOverrides));

        $bookingId = DB::table('seat_reservation_memberships')->insertGetId(array_merge([
            'event_id' => $eventId,
            'member_id' => self::OPEN_MEMBER,
            'payment_status' => 'paid',
            'status' => 'active',
            'attendance_status' => 'attended',
            'paid_amount' => 50,
            'total_amount' => 50,
            'currency' => 'GBP',
            'ref_no' => 'TEST-' . uniqid(),
            'created_at' => now(),
            'updated_at' => now(),
        ], $bookingOverrides));

        $this->tempEventIds[] = $eventId;
        $this->tempBookingIds[] = $bookingId;

        return $eventId;
    }

    private function bookingListHtml(array $query = []): string
    {
        $res = $this->actingAs($this->member(self::OPEN_MEMBER), 'researchcafe')
            ->get(route('cafe.sub-content', array_merge(['name' => 'booking_list'], $query)));

        $res->assertOk();

        return $res->getContent();
    }

    private function member(int $id): ResearchCafe
    {
        return ResearchCafe::findOrFail($id);
    }

    public function test_open_booking_returns_empty_thread(): void
    {
        $res = $this->actingAs($this->member(self::OPEN_MEMBER), 'researchcafe')
            ->getJson(route('cafe.consultant-conversation.show', self::OPEN_EVENT));

        $res->assertOk()
            ->assertJson([
                'locked' => false,
                'conversation_id' => null,
                'messages' => [],
            ]);
    }

    public function test_member_can_send_message_and_it_is_returned_in_thread(): void
    {
        $member = $this->member(self::OPEN_MEMBER);

        $send = $this->actingAs($member, 'researchcafe')
            ->postJson(route('cafe.consultant-conversation.send', self::OPEN_EVENT), [
                'body' => '<p>Thanks for the session! <strong>Any reading list?</strong></p>',
            ]);

        $send->assertOk()
            ->assertJsonPath('message.sender', 'member')
            ->assertJsonPath('message.body', '<p>Thanks for the session! <strong>Any reading list?</strong></p>');

        $this->assertDatabaseHas('consultant_messages', [
            'sender_type' => 'member',
            'sender_id' => $member->id,
        ]);

        $thread = $this->actingAs($member, 'researchcafe')
            ->getJson(route('cafe.consultant-conversation.show', self::OPEN_EVENT));

        $thread->assertOk()
            ->assertJsonPath('locked', false)
            ->assertJsonCount(1, 'messages')
            ->assertJsonPath('messages.0.sender', 'member')
            ->assertJsonPath('messages.0.body', '<p>Thanks for the session! <strong>Any reading list?</strong></p>')
            ->assertJsonPath('messages.0.avatar_url', null)
            ->assertJsonPath('messages.0.initials', 'UH');

        $this->assertNotNull($thread->json('conversation_id'));
    }

    public function test_admin_reply_is_shown_as_consultant_on_member_side(): void
    {
        $member = $this->member(self::OPEN_MEMBER);

        // Create the conversation via a member message first.
        $this->actingAs($member, 'researchcafe')
            ->postJson(route('cafe.consultant-conversation.send', self::OPEN_EVENT), [
                'body' => '<p>Question about the session.</p>',
            ])->assertOk();

        $conversation = ConsultantConversation::where('event_id', self::OPEN_EVENT)
            ->where('member_id', $member->id)
            ->firstOrFail();

        ConsultantMessage::create([
            'conversation_id' => $conversation->id,
            'sender_type' => 'admin',
            'sender_id' => 1,
            'body' => '<p>Happy to help — start with the literature review guide.</p>',
        ]);

        $thread = $this->actingAs($member, 'researchcafe')
            ->getJson(route('cafe.consultant-conversation.show', self::OPEN_EVENT));

        $thread->assertOk()
            ->assertJsonCount(2, 'messages')
            ->assertJsonPath('messages.1.sender', 'admin')
            ->assertJsonPath('messages.1.body', '<p>Happy to help — start with the literature review guide.</p>');

        $reply = $thread->json('messages.1');
        $this->assertNotEmpty($reply['name']);
        $this->assertNotEmpty($reply['meta']);

        // Opening the thread marks consultant replies as read for the member.
        $conversation->refresh();
        $this->assertNotNull($conversation->member_last_read_at);
        $this->assertSame(0, $conversation->unreadForMember());
    }

    public function test_script_tags_are_stripped_from_message_body(): void
    {
        $res = $this->actingAs($this->member(self::OPEN_MEMBER), 'researchcafe')
            ->postJson(route('cafe.consultant-conversation.send', self::OPEN_EVENT), [
                'body' => '<p>Hello</p><script>alert(1)</script><img src=x onerror=alert(2)>',
            ]);

        $res->assertOk();
        $body = $res->json('message.body');

        $this->assertStringNotContainsString('<script', $body);
        $this->assertStringNotContainsString('onerror', $body);
        $this->assertStringNotContainsString('<img', $body);
        $this->assertStringContainsString('<p>Hello</p>', $body);
    }

    public function test_empty_message_is_rejected(): void
    {
        $res = $this->actingAs($this->member(self::OPEN_MEMBER), 'researchcafe')
            ->postJson(route('cafe.consultant-conversation.send', self::OPEN_EVENT), [
                'body' => '<p><br></p>',
            ]);

        $res->assertStatus(422);
    }

    public function test_conversation_locked_after_ten_days_past_event_end(): void
    {
        $member = $this->member(self::LOCKED_MEMBER);

        $this->actingAs($member, 'researchcafe')
            ->getJson(route('cafe.consultant-conversation.show', self::LOCKED_EVENT))
            ->assertOk()
            ->assertJsonPath('locked', true);

        $this->actingAs($member, 'researchcafe')
            ->postJson(route('cafe.consultant-conversation.send', self::LOCKED_EVENT), [
                'body' => '<p>Too late.</p>',
            ])
            ->assertStatus(422)
            ->assertJsonPath('locked', true);
    }

    public function test_member_cannot_access_conversation_for_unbooked_event(): void
    {
        $this->actingAs($this->member(self::OPEN_MEMBER), 'researchcafe')
            ->getJson(route('cafe.consultant-conversation.show', self::LOCKED_EVENT))
            ->assertNotFound();
    }

    public function test_booking_list_hides_contact_consultant_for_ineligible_booking_without_demo_data(): void
    {
        // Event 26 is upcoming and its booking is unpaid → button must not render.
        $html = $this->bookingListHtml();

        $this->assertStringNotContainsString('class="toggle-msg btn-rc-light-sm"', $html);
        $this->assertStringNotContainsString(
            'data-thread-url="' . route('cafe.consultant-conversation.show', self::OPEN_EVENT) . '"',
            $html
        );
        $this->assertStringNotContainsString('Demo Student Account', $html);
        $this->assertStringNotContainsString('Dr. A. Rahman', $html);
    }

    public function test_contact_consultant_shows_for_paid_ended_attended_member_host_booking(): void
    {
        // Session ended > 10 days ago → button still shows (3 conditions met), locked state.
        $eventId = $this->createBooking();

        $html = $this->bookingListHtml(['filter_status' => 'past']);

        $this->assertStringContainsString('class="toggle-msg btn-rc-light-sm"', $html);
        $this->assertStringContainsString(
            'data-thread-url="' . route('cafe.consultant-conversation.show', $eventId) . '"',
            $html
        );
        $this->assertStringContainsString(
            'data-send-url="' . route('cafe.consultant-conversation.send', $eventId) . '"',
            $html
        );
        $this->assertStringContainsString(
            '<span class="notice-text">This conversation can no longer receive new messages.</span>',
            $html
        );
        $this->assertStringContainsString('class="editor is-locked"', $html);
        $this->assertStringContainsString('class="btn gen_btn_cl" disabled', $html);
        $this->assertStringContainsString('class="btn gen_btn send-msg" disabled', $html);
        $this->assertStringContainsString('<span class="gen-badge red">Closed</span>', $html);
    }

    public function test_contact_consultant_open_notice_text_within_ten_days_after_session_end(): void
    {
        $eventId = $this->createBooking([
            'start_date' => now('UTC')->subDays(2)->subHour()->format('Y-m-d H:i:s'),
            'end_date' => now('UTC')->subDays(2)->format('Y-m-d H:i:s'),
        ]);

        $html = $this->bookingListHtml(['filter_status' => 'past']);

        $this->assertStringContainsString(
            'data-thread-url="' . route('cafe.consultant-conversation.show', $eventId) . '"',
            $html
        );
        $this->assertStringContainsString('data-locked="0"', $html);
        $this->assertStringContainsString(
            'This conversation locked 10 days after the session and can no longer receive new messages.',
            $html
        );
        $this->assertStringNotContainsString('class="editor is-locked"', $html);
        $this->assertStringNotContainsString('class="btn gen_btn send-msg" disabled', $html);
        $this->assertStringContainsString('<span class="gen-badge green">Open</span>', $html);
    }

    public function test_contact_consultant_hidden_when_member_host_attendance_not_attended(): void
    {
        $eventId = $this->createBooking([], ['attendance_status' => 'pending']);

        $html = $this->bookingListHtml(['filter_status' => 'past']);

        $this->assertStringNotContainsString('class="toggle-msg btn-rc-light-sm"', $html);
        $this->assertStringNotContainsString(
            'data-thread-url="' . route('cafe.consultant-conversation.show', $eventId) . '"',
            $html
        );
    }

    public function test_contact_consultant_hidden_for_free_session(): void
    {
        $eventId = $this->createBooking(['admission_type' => 'free'], ['payment_status' => 'free', 'paid_amount' => 0]);

        $html = $this->bookingListHtml(['filter_status' => 'past']);

        $this->assertStringNotContainsString('class="toggle-msg btn-rc-light-sm"', $html);
        $this->assertStringNotContainsString(
            'data-thread-url="' . route('cafe.consultant-conversation.show', $eventId) . '"',
            $html
        );
    }

    public function test_contact_consultant_hidden_for_unpaid_paid_session(): void
    {
        $eventId = $this->createBooking([], ['payment_status' => 'pending']);

        $html = $this->bookingListHtml(['filter_status' => 'past']);

        $this->assertStringNotContainsString('class="toggle-msg btn-rc-light-sm"', $html);
        $this->assertStringNotContainsString(
            'data-thread-url="' . route('cafe.consultant-conversation.show', $eventId) . '"',
            $html
        );
    }

    public function test_contact_consultant_hidden_before_session_ends(): void
    {
        $eventId = $this->createBooking([
            'start_date' => '2099-01-01 10:00:00',
            'end_date' => '2099-01-01 11:00:00',
        ]);

        $html = $this->bookingListHtml(['filter_status' => 'upcoming']);

        $this->assertStringNotContainsString('class="toggle-msg btn-rc-light-sm"', $html);
        $this->assertStringNotContainsString(
            'data-thread-url="' . route('cafe.consultant-conversation.show', $eventId) . '"',
            $html
        );
    }

    public function test_contact_consultant_shows_for_company_host_without_attendance_gate(): void
    {
        $eventId = $this->createBooking(
            ['host_type' => 'company', 'host_member_id' => null, 'host_company_id' => 1],
            ['attendance_status' => 'pending']
        );

        $html = $this->bookingListHtml(['filter_status' => 'past']);

        $this->assertStringContainsString('class="toggle-msg btn-rc-light-sm"', $html);
        $this->assertStringContainsString(
            'data-thread-url="' . route('cafe.consultant-conversation.show', $eventId) . '"',
            $html
        );
    }

    private function host(): ResearchCafe
    {
        return ResearchCafe::findOrFail(42);
    }

    private function endedWithinTenDays(): array
    {
        return [
            'start_date' => now('UTC')->subDays(2)->subHour()->format('Y-m-d H:i:s'),
            'end_date' => now('UTC')->subDays(2)->format('Y-m-d H:i:s'),
        ];
    }

    public function test_host_modal_renders_for_participant_and_rejects_non_host(): void
    {
        $eventId = $this->createBooking();
        $host = $this->host();

        $res = $this->actingAs($host, 'researchcafe')->get(route('modal-get', [
            'name' => 'session_member_messages',
            'event_id' => $eventId,
            'member_id' => self::OPEN_MEMBER,
        ]));
        $res->assertOk();
        $html = $res->getContent();
        $this->assertStringContainsString('Messages with Uma Heath', $html);
        $this->assertStringContainsString(
            'data-thread-url="' . route('cafe.consultant-conversation.host-show', [$eventId, self::OPEN_MEMBER]) . '"',
            $html
        );
        $this->assertStringContainsString(
            'data-send-url="' . route('cafe.consultant-conversation.host-send', [$eventId, self::OPEN_MEMBER]) . '"',
            $html
        );

        $this->actingAs($this->member(self::OPEN_MEMBER), 'researchcafe')
            ->get(route('modal-get', [
                'name' => 'session_member_messages',
                'event_id' => $eventId,
                'member_id' => self::OPEN_MEMBER,
            ]))
            ->assertNotFound();
    }

    public function test_host_can_view_and_reply_to_participant_conversation(): void
    {
        $eventId = $this->createBooking($this->endedWithinTenDays());
        $member = $this->member(self::OPEN_MEMBER);
        $host = $this->host();

        $this->actingAs($member, 'researchcafe')
            ->postJson(route('cafe.consultant-conversation.send', $eventId), ['body' => '<p>Hello consultant</p>'])
            ->assertOk();

        $thread = $this->actingAs($host, 'researchcafe')
            ->getJson(route('cafe.consultant-conversation.host-show', [$eventId, $member->id]));
        $thread->assertOk()
            ->assertJsonPath('locked', false)
            ->assertJsonCount(1, 'messages')
            ->assertJsonPath('messages.0.sender', 'member')
            ->assertJsonPath('messages.0.name', 'Uma Heath');

        $conversation = ConsultantConversation::where('event_id', $eventId)
            ->where('member_id', $member->id)
            ->firstOrFail();
        $this->assertNotNull($conversation->admin_last_read_at);

        $reply = $this->actingAs($host, 'researchcafe')
            ->postJson(route('cafe.consultant-conversation.host-send', [$eventId, $member->id]), [
                'body' => '<p>Happy to help</p>',
            ]);
        $reply->assertOk()
            ->assertJsonPath('message.sender', 'admin')
            ->assertJsonPath('message.body', '<p>Happy to help</p>');

        $memberThread = $this->actingAs($member, 'researchcafe')
            ->getJson(route('cafe.consultant-conversation.show', $eventId));
        $memberThread->assertOk()
            ->assertJsonCount(2, 'messages')
            ->assertJsonPath('messages.1.sender', 'admin')
            ->assertJsonPath('messages.1.body', '<p>Happy to help</p>');
    }

    public function test_host_conversation_locked_after_ten_days(): void
    {
        $eventId = $this->createBooking();
        $host = $this->host();
        $member = $this->member(self::OPEN_MEMBER);

        $this->actingAs($host, 'researchcafe')
            ->getJson(route('cafe.consultant-conversation.host-show', [$eventId, $member->id]))
            ->assertOk()
            ->assertJsonPath('locked', true);

        $this->actingAs($host, 'researchcafe')
            ->postJson(route('cafe.consultant-conversation.host-send', [$eventId, $member->id]), [
                'body' => '<p>Too late</p>',
            ])
            ->assertStatus(422)
            ->assertJsonPath('locked', true);
    }

    public function test_host_endpoints_reject_non_host(): void
    {
        $eventId = $this->createBooking();
        $member = $this->member(self::OPEN_MEMBER);

        $this->actingAs($member, 'researchcafe')
            ->getJson(route('cafe.consultant-conversation.host-show', [$eventId, $member->id]))
            ->assertNotFound();

        $this->actingAs($member, 'researchcafe')
            ->postJson(route('cafe.consultant-conversation.host-send', [$eventId, $member->id]), [
                'body' => '<p>Hi</p>',
            ])
            ->assertNotFound();
    }

    public function test_session_member_list_shows_message_button_for_eligible_participant(): void
    {
        $eventId = $this->createBooking($this->endedWithinTenDays());
        $host = $this->host();

        $this->actingAs($this->member(self::OPEN_MEMBER), 'researchcafe')
            ->postJson(route('cafe.consultant-conversation.send', $eventId), ['body' => '<p>Question</p>'])
            ->assertOk();

        $res = $this->actingAs($host, 'researchcafe')
            ->get(route('cafe.sub-content', ['name' => 'session_member_list', 'event_id' => $eventId]));
        $res->assertOk();
        $html = $res->getContent();

        $this->assertStringContainsString('msg-btn open_modal_page', $html);
        $this->assertStringContainsString('session_member_messages', $html);
        $this->assertStringContainsString('event_id=' . $eventId, $html);
        $this->assertStringContainsString('member_id=' . self::OPEN_MEMBER, $html);
    }

    public function test_session_member_list_hides_message_button_when_not_attended(): void
    {
        $eventId = $this->createBooking($this->endedWithinTenDays(), ['attendance_status' => 'pending']);

        $res = $this->actingAs($this->host(), 'researchcafe')
            ->get(route('cafe.sub-content', ['name' => 'session_member_list', 'event_id' => $eventId]));
        $res->assertOk();
        $html = $res->getContent();

        $this->assertStringNotContainsString('msg-btn open_modal_page', $html);
        $this->assertStringNotContainsString('session_member_messages', $html);
    }

    // ---------------------------------------------------------------------
    // Admin side
    // ---------------------------------------------------------------------

    private function admin(): \App\Models\Admin
    {
        return \App\Models\Admin::query()->firstOrFail();
    }

    public function test_admin_modal_renders_with_composer_enabled(): void
    {
        $eventId = $this->createBooking($this->endedWithinTenDays());

        $res = $this->actingAs($this->admin(), 'admin')->get(route('admin.modal-get', [
            'name' => 'admin_session_member_messages',
            'event_id' => $eventId,
            'member_id' => self::OPEN_MEMBER,
        ]));
        $res->assertOk();
        $html = $res->getContent();

        $this->assertStringContainsString('Messages with Uma Heath', $html);
        $this->assertStringContainsString(
            'data-thread-url="' . route('admin.consultant-conversation.show', [$eventId, self::OPEN_MEMBER]) . '"',
            $html
        );
        $this->assertStringContainsString(
            'data-send-url="' . route('admin.consultant-conversation.send', [$eventId, self::OPEN_MEMBER]) . '"',
            $html
        );
        // Admin composer is never disabled.
        $this->assertStringContainsString('class="btn gen_btn_cl">Clear</button>', $html);
        $this->assertStringContainsString('class="btn gen_btn send-msg">Send Response</button>', $html);
        $this->assertStringNotContainsString('is-locked', $html);
    }

    public function test_admin_can_view_and_reply_even_when_locked(): void
    {
        // Default fixture event ended well over 10 days ago → locked for member.
        $eventId = $this->createBooking();
        $member = $this->member(self::OPEN_MEMBER);
        $admin = $this->admin();

        $this->actingAs($member, 'researchcafe')
            ->postJson(route('cafe.consultant-conversation.send', $eventId), ['body' => '<p>Late question</p>'])
            ->assertStatus(422)
            ->assertJsonPath('locked', true);

        $thread = $this->actingAs($admin, 'admin')
            ->getJson(route('admin.consultant-conversation.show', [$eventId, $member->id]));
        $thread->assertOk()
            ->assertJsonPath('locked', true);

        $reply = $this->actingAs($admin, 'admin')
            ->postJson(route('admin.consultant-conversation.send', [$eventId, $member->id]), [
                'body' => '<p>Admin reply after lock</p>',
            ]);
        $reply->assertOk()
            ->assertJsonPath('message.sender', 'admin')
            ->assertJsonPath('message.body', '<p>Admin reply after lock</p>');

        $conversation = ConsultantConversation::where('event_id', $eventId)
            ->where('member_id', $member->id)
            ->firstOrFail();
        $this->assertNotNull($conversation->admin_last_read_at);
        $this->assertSame('locked', $conversation->status);

        $memberThread = $this->actingAs($member, 'researchcafe')
            ->getJson(route('cafe.consultant-conversation.show', $eventId));
        $memberThread->assertOk()
            ->assertJsonPath('messages.0.sender', 'admin')
            ->assertJsonPath('messages.0.body', '<p>Admin reply after lock</p>');
    }

    public function test_admin_endpoints_require_admin_guard(): void
    {
        $eventId = $this->createBooking();
        $member = $this->member(self::OPEN_MEMBER);

        $this->actingAs($member, 'researchcafe')
            ->get(route('admin.consultant-conversation.show', [$eventId, $member->id]))
            ->assertRedirect(route('admin-login-form'));

        $this->actingAs($member, 'researchcafe')
            ->post(route('admin.consultant-conversation.send', [$eventId, $member->id]), [
                'body' => '<p>Hi</p>',
            ])
            ->assertRedirect(route('admin-login-form'));
    }

    public function test_admin_session_member_list_shows_message_button_for_eligible_participant(): void
    {
        $eventId = $this->createBooking($this->endedWithinTenDays());
        $admin = $this->admin();

        $this->actingAs($this->member(self::OPEN_MEMBER), 'researchcafe')
            ->postJson(route('cafe.consultant-conversation.send', $eventId), ['body' => '<p>Question</p>'])
            ->assertOk();

        $res = $this->actingAs($admin, 'admin')
            ->get(route('admin.sub-content', ['name' => 'session_member_list', 'event_id' => $eventId]));
        $res->assertOk();
        $html = $res->getContent();

        $this->assertStringContainsString('msg-btn open_modal_page msg-btn-unread', $html);
        $this->assertStringContainsString('admin_session_member_messages', $html);
        $this->assertStringContainsString('event_id=' . $eventId, $html);
        $this->assertStringContainsString('member_id=' . self::OPEN_MEMBER, $html);
        $this->assertStringContainsString('data-title="Temp Consultant Visibility Event"', $html);
        $this->assertStringNotContainsString('class="msg-text"', $html);
    }

    public function test_admin_session_member_list_hides_message_button_when_not_attended(): void
    {
        $eventId = $this->createBooking($this->endedWithinTenDays(), ['attendance_status' => 'pending']);

        $res = $this->actingAs($this->admin(), 'admin')
            ->get(route('admin.sub-content', ['name' => 'session_member_list', 'event_id' => $eventId]));
        $res->assertOk();
        $html = $res->getContent();

        $this->assertStringNotContainsString('msg-btn open_modal_page', $html);
        $this->assertStringNotContainsString('admin_session_member_messages', $html);
    }
}
