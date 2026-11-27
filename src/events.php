
<?php

// Publish an event when a capsule is sealed.
function publish_capsule_sealed(array $capsule, string $recipient, string $message): void
{
    $sns = new \Aws\Sns\SnsClient([
        'version' => 'latest',
        'region' => config('AWS_REGION', 'eu-central-1'),
    ]);

    $event = [
        'eventId' => 'capsule.sealed:' . $capsule['id'],
        'type' => 'capsule.sealed',
        'capsuleId' => (int) $capsule['id'],
        'userId' => (int) $capsule['user_id'],
        'recipient' => $recipient,
        'message' => $message,
    ];

    $sns->publish([
        'TopicArn' => config('SNS_TOPIC_ARN'),
        'Message' => json_encode($event, JSON_THROW_ON_ERROR),
    ]);
}
