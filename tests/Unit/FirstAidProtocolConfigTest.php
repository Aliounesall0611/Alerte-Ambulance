<?php

it('associe chaque réponse autorisée à un protocole complet et sourcé', function () {
    $config = require __DIR__.'/../../config/first_aid.php';
    $answers = $config['answers'];
    $protocols = $config['protocols'];

    expect($config['version'])->not->toBeEmpty()
        ->and($config['sources'])->not->toBeEmpty();

    foreach ($answers as $answer) {
        expect($protocols)->toHaveKey($answer['protocol']);
        $protocol = $protocols[$answer['protocol']];
        expect($protocol['title'])->not->toBeEmpty()
            ->and($protocol['summary'])->not->toBeEmpty()
            ->and($protocol['steps'])->not->toBeEmpty()
            ->and($protocol['avoid'])->not->toBeEmpty();
    }
});

it('classe tous les signes vitaux comme critiques', function (string $answer) {
    $config = require __DIR__.'/../../config/first_aid.php';
    expect($config['answers'][$answer]['critical'])->toBeTrue();
})->with([
    'not_breathing', 'unconscious', 'severe_breathing', 'severe_bleeding',
    'chest_pain', 'choking', 'seizure', 'trauma',
]);
