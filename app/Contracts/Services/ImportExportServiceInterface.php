<?php

namespace App\Contracts\Services;

use App\Models\Supplier;
use Illuminate\Http\UploadedFile;

interface ImportExportServiceInterface
{
    public function export(Supplier $supplier): array;
    public function detectConflicts(Supplier $supplier, array $importData): array;
    public function import(Supplier $supplier, array $importData, string $strategy, bool $dryRun = false): array;
}
