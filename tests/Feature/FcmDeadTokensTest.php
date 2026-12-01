<?php

namespace Tests\Feature;

use App\Jobs\SendFcmNotificationJob;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Exception\Messaging\NotFound;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\MessageTarget;
use Kreait\Firebase\Messaging\MulticastSendReport;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Firebase\Messaging\SendReport;
use Mockery;
use Tests\TestCase;

/**
 * A phone that removed the app leaves a token Firebase no longer knows. The push still reaches the person's other
 * phones, the job does not fail, and the dead token is deleted. Firebase itself is the only thing faked here.
 */
class FcmDeadTokensTest extends TestCase
{
    use RefreshDatabase;

    private function message(): array
    {
        return CloudMessage::new()->withNotification(Notification::create('Title', 'Body'))->jsonSerialize();
    }

    public function test_a_token_firebase_does_not_know_is_deleted_and_the_job_does_not_fail(): void
    {
        $user = User::factory()->create();
        $user->deviceTokens()->create(['token' => 'live-phone']);
        $user->deviceTokens()->create(['token' => 'removed-app']);

        $firebase = Mockery::mock(Messaging::class);
        $firebase->shouldReceive('sendMulticast')->once()->andReturn(MulticastSendReport::withItems([
            SendReport::success(MessageTarget::with(MessageTarget::TOKEN, 'live-phone'), ['name' => 'ok']),
            SendReport::failure(MessageTarget::with(MessageTarget::TOKEN, 'removed-app'), NotFound::becauseTokenNotFound('removed-app')),
        ]));

        (new SendFcmNotificationJob(['live-phone', 'removed-app'], $this->message()))->handle($firebase);

        $this->assertSame(['live-phone'], $user->deviceTokens()->pluck('token')->all());
    }

    public function test_one_dead_token_alone_no_longer_fails_the_job(): void
    {
        $user = User::factory()->create();
        $user->deviceTokens()->create(['token' => 'only-phone']);

        $firebase = Mockery::mock(Messaging::class);
        $firebase->shouldReceive('sendMulticast')->once()->andReturn(MulticastSendReport::withItems([
            SendReport::failure(MessageTarget::with(MessageTarget::TOKEN, 'only-phone'), NotFound::becauseTokenNotFound('only-phone')),
        ]));

        (new SendFcmNotificationJob(['only-phone'], $this->message()))->handle($firebase);

        $this->assertSame(0, $user->deviceTokens()->count());
    }
}
