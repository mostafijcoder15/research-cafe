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

    protected function tearDown(): void
    {
        $ids = ConsultantConversation::whereIn('event_id', [self::OPEN_EVENT, self::LOCKED_EVENT])->pluck('id');
        if ($ids->isNotEmpty()) {
            ConsultantMessage::whereIn('conversation_id', $ids)->delete();
            ConsultantConversation::whereIn('id', $ids)->delete();
        }

        parent::tearDown();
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
            ->assertJsonPath('messages.0.body', '<p>Thanks for the session! <strong>Any reading list?</strong></p>');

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
            ->assertStatus(422);
    }

    public function test_member_cannot_access_conversation_for_unbooked_event(): void
    {
        $this->actingAs($this->member(self::OPEN_MEMBER), 'researchcafe')
            ->getJson(route('cafe.consultant-conversation.show', self::LOCKED_EVENT))
            ->assertNotFound();
    }

    public function test_booking_list_renders_real_conversation_markup_without_demo_data(): void
    {
        $res = $this->actingAs($this->member(self::OPEN_MEMBER), 'researchcafe')
            ->get(route('cafe.sub-content', ['name' => 'booking_list']));

        $res->assertOk();
        $html = $res->getContent();

        $this->assertStringContainsString(
            'data-thread-url="' . route('cafe.consultant-conversation.show', self::OPEN_EVENT) . '"',
            $html
        );
        $this->assertStringContainsString(
            'data-send-url="' . route('cafe.consultant-conversation.send', self::OPEN_EVENT) . '"',
            $html
        );
        $this->assertStringContainsString('data-locked="0"', $html);
        $this->assertStringNotContainsString('Demo Student Account', $html);
        $this->assertStringNotContainsString('Dr. A. Rahman', $html);
    }
}
