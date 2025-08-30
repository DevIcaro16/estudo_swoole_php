<?php

use Swoole\Coroutine\Http\Client;

$urls = [
    'https://webhook.site/68c23d04-223f-483f-8a4b-3a24919f26a8',
    'https://webhook.site/b2d7982c-b7e5-4e57-9523-17a244a5d8d1',
    'https://webhook.site/14cb36d2-15f1-4cfa-be3b-724fe7d2a5bd',
];


//NO COROUTINES
//foreach ($urls as $url) {
//
//    file_get_contents($url);
//
//    echo 'curl success ' . $url . PHP_EOL;
//}



//COROUTINES

foreach ($urls as $url) {
        go(function () use ($url) {
            $parseUrl = parse_url($url);
            $host = $parseUrl['host'];
            $path = $parseUrl['path'] . isset($parseUrl['query']) ? '?' . $parseUrl['query'] : '/';
            $client = new Client($host, 80);
            $client->get($path);
            $client->close();
            echo 'curl success ' . $url . PHP_EOL;
        });
}

Swoole\Event::wait();