<?php

function translate_capsule_message(
    string $text,
    string $source,
    string $target
): string {
    $region = config('TRANSLATE_REGION');
    $endpoint = config('TRANSLATE_ENDPOINT');

    if (!$region || !$endpoint) {
        throw new RuntimeException('Translation is not configured.');
    }

    $client = new \Aws\Translate\TranslateClient([
        'version' => 'latest',
        'region' => $region,
        'endpoint' => $endpoint,
        'retries' => 0,
        'http' => [
            'connect_timeout' => 2,
            'timeout' => 5,
        ],
    ]);

    $result = $client->translateText([
        'Text' => $text,
        'SourceLanguageCode' => $source,
        'TargetLanguageCode' => $target,
    ]);

    return $result['TranslatedText'];
}