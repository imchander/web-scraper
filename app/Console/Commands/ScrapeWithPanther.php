<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Panther\Client;

class ScrapeWithPanther extends Command
{
    protected $signature = 'scrape:panther';
    protected $description = 'Scrapes job listings using Symfony Panther (with Firefox)';

    public function handle()
    {
        // Explicit path to geckodriver.exe
        $client = Client::createFirefoxClient(
            baseUri: null,
            options: [
                'webDriverBinary' => base_path('drivers/geckodriver.exe'),
            ],
            arguments: ['--headless'] // remove --headless if you want to see the browser
        );

        $url = 'https://www.freejobalert.com/latest-notifications/';
        $this->info("🦊 Opening (Firefox): $url");

        // Visit the URL
        $crawler = $client->request('GET', $url);

        // Wait for JS-rendered content
        $client->waitFor('.entry-content');

        // Scrape job titles and links
        $crawler->filter('.entry-content a')->each(function ($node) {
            $title = trim($node->text());
            $link = $node->link()->getUri();

            echo "📝 $title\n🔗 $link\n\n";
        });

        $this->info('✅ Firefox scraping complete.');
    }
}
