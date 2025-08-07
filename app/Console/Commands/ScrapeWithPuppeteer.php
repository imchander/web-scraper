<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class ScrapeWithPuppeteer extends Command
{
    protected $signature = 'scrape:puppeteer';
    protected $description = 'Scrapes job listings using Puppeteer (Node.js)';

public function handle()
{
    $this->info("🚀 Starting Puppeteer scraper...");

    $process = new Process(['node', base_path('resources/js/scrape.js')]);
    $process->setTimeout(300);
    $process->run();

    if (!$process->isSuccessful()) {
        throw new ProcessFailedException($process);
    }

    $output = trim($process->getOutput());

    $jobs = json_decode($output, true);

    if (!is_array($jobs)) {
        $this->error("❌ Unexpected output format from Puppeteer script.");
        $this->line("Raw Output: " . $output);
        return;
    }

    foreach ($jobs as $job) {
        $this->line("📝 {$job['postName']}");
        $this->line("🔗 {$job['moreInfoLink']}");
        $this->line("📅 Posted On: {$job['postDate']} | 🕒 Last Date: {$job['lastDate']}");
        $this->line("🏢 Board: {$job['board']} | 🎓 Qualification: {$job['qualification']}\n");
    }

    $this->info("✅ Scraping complete.");
}


}
