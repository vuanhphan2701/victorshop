<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\JobPost;

class ExpireJobsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'jobs:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Kiểm tra và cập nhật trạng thái các tin tuyển dụng đã hết hạn (expires_at < now)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Đang kiểm tra các tin tuyển dụng hết hạn...');

        $expiredJobsCount = JobPost::where('status', 'published')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->update(['status' => 'expired']);

        $this->info("Đã cập nhật trạng thái 'expired' cho {$expiredJobsCount} tin tuyển dụng.");
    }
}
