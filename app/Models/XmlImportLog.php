<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class XmlImportLog extends Model
{
    use HasFactory;

    protected $connection = 'integrations_db';
    protected $table = 'advanced_xml_import_logs';

    protected $fillable = [
        'import_id',
        'status',
        'total_items',
        'processed_items',
        'successful_items',
        'failed_items',
        'statistics',
        'error_log',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'statistics' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Import'a ait
     */
    public function import(): BelongsTo
    {
        return $this->belongsTo(AdvancedXmlImport::class, 'import_id');
    }

    /**
     * İlerleme yüzdesini hesapla
     */
    public function getProgressPercentageAttribute(): float
    {
        if ($this->total_items == 0) {
            return 0;
        }

        return round(($this->processed_items / $this->total_items) * 100, 2);
    }

    /**
     * Başarı oranını hesapla
     */
    public function getSuccessRateAttribute(): float
    {
        if ($this->processed_items == 0) {
            return 0;
        }

        return round(($this->successful_items / $this->processed_items) * 100, 2);
    }

    /**
     * Süreyi hesapla
     */
    public function getDurationAttribute(): ?int
    {
        if (!$this->started_at || !$this->completed_at) {
            return null;
        }

        return $this->completed_at->diffInSeconds($this->started_at);
    }

    /**
     * Log'u tamamlandı olarak işaretle
     */
    public function markAsCompleted(array $statistics = []): void
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
            'statistics' => $statistics,
        ]);
    }

    /**
     * Log'u başarısız olarak işaretle
     */
    public function markAsFailed(string $error): void
    {
        $this->update([
            'status' => 'failed',
            'completed_at' => now(),
            'error_log' => $error,
        ]);
    }

    /**
     * İlerlemeyi güncelle
     */
    public function updateProgress(int $processed, int $successful, int $failed): void
    {
        $this->update([
            'processed_items' => $processed,
            'successful_items' => $successful,
            'failed_items' => $failed,
        ]);
    }
}
