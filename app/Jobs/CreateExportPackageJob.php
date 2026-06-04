<?php

namespace App\Jobs;

use App\Models\Export;
use App\Services\Export\ExportPackageService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CreateExportPackageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Export $export
    ) {}

    public function handle(ExportPackageService $service): void
    {
        $service->create($this->export->project);
    }
}
