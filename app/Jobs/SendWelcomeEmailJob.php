<?php

namespace App\Jobs;

use App\Models\JobLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;
use Throwable;

class SendWelcomeEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $email;
    protected $userName;
    protected $jobLogId;

    /**
     * Create a new job instance.
     */
    public function __construct($email, $userName)
    {
        $this->email = $email;
        $this->userName = $userName;
        $this->onQueue('default');
        $this->delay(0); // Không delay, thực hiện ngay
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $jobLog = null;

        try {
            // Tìm hoặc tạo log entry
            // Ưu tiên tìm log đang ở trạng thái pending hoặc failed để cập nhật
            $jobLog = JobLog::where('email', $this->email)
                ->where('job_name', self::class)
                ->whereIn('status', ['pending', 'failed', 'processing'])
                ->latest()
                ->first();

            if (!$jobLog) {
                $jobLog = JobLog::create([
                    'email' => $this->email,
                    'job_name' => self::class,
                    'status' => 'pending',
                    'payload' => json_encode([
                        'userName' => $this->userName,
                        'email' => $this->email,
                    ]),
                    'retry_count' => 0,
                    'max_retries' => $this->maxTries() ?? 3,
                ]);
            }

            // Cập nhật thành processing
            $jobLog->update([
                'status' => 'processing',
                'started_at' => now(),
                'retry_count' => $this->attempts(),
            ]);

            // Giả lập xử lý nặng để thấy được timeout nếu cần (comment out)
            // sleep(5); 

            // Gửi email
            Mail::to($this->email)->send(new WelcomeEmail($this->userName));

            // Cập nhật log thành công
            $jobLog->update([
                'status' => 'success',
                'completed_at' => now(),
                'error_message' => null,
            ]);

            \Log::info("✅ Email sent successfully to {$this->email}");

        } catch (Throwable $e) {
            // Cập nhật log thất bại
            if ($jobLog) {
                $jobLog->update([
                    'status' => 'failed',
                    'error_message' => "❌ Lỗi: " . $e->getMessage(),
                    'retry_count' => $this->attempts(),
                    'max_retries' => $this->maxTries() ?? 3,
                    'completed_at' => now(),
                ]);
            }

            \Log::error("❌ Failed to send email to {$this->email}. Attempt: {$this->attempts()}", [
                'error' => $e->getMessage(),
            ]);

            // Throw lại exception để Laravel xử lý retry
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(Throwable $exception): void
    {
        $jobLog = JobLog::where('email', $this->email)
            ->where('job_name', self::class)
            ->latest()
            ->first();

        if ($jobLog) {
            $jobLog->update([
                'status' => 'failed',
                'error_message' => "❌ Job failed after {$this->attempts()} attempts\n\n" . 
                                  $exception->getMessage() . "\n" .
                                  $exception->getTraceAsString(),
                'retry_count' => $this->attempts(),
                'max_retries' => $this->maxTries() ?? 3,
                'completed_at' => now(),
            ]);

            \Log::error("🔴 Job PERMANENTLY FAILED for {$this->email}", [
                'attempts' => $this->attempts(),
                'max_tries' => $this->maxTries(),
                'error' => $exception->getMessage(),
            ]);
        }
    }

    /**
     * Get the number of seconds to wait before retrying the job.
     *
     * @return int
     */
    public function backoff(): int
    {
        // Exponential backoff: 10s, 20s, 40s
        return 10 * (2 ** ($this->attempts() - 1));
    }

    /**
     * Determine the time at which the job should timeout.
     *
     * @return int
     */
    public function timeout(): int
    {
        return 120; // 2 phút timeout
    }

    /**
     * Determine the number of times the job should be attempted.
     *
     * @return int
     */
    public function maxTries(): ?int
    {
        return 3; // Retry tối đa 3 lần
    }
}
