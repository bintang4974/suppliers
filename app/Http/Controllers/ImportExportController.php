<?php

namespace App\Http\Controllers;

use App\Contracts\Services\ImportExportServiceInterface;
use App\Models\Supplier;
use App\Services\ImportExportService;
use Illuminate\Http\Request;

class ImportExportController extends Controller
{
    public function __construct(
        private readonly ImportExportServiceInterface $importExportService,
    ) {}

    public function export(Supplier $supplier)
    {
        $this->authorize('export', $supplier);

        $data = $this->importExportService->export($supplier);
        $filename = 'supplier-' . str($supplier->name)->slug() . '-' . now()->format('Y-m-d') . '.json';

        return response()->json($data, 200, [
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Content-Type' => 'application/json',
        ]);
    }

    public function detectConflicts(Request $request, Supplier $supplier)
    {
        $this->authorize('import', $supplier);

        $request->validate([
            'file' => ['required', 'file', 'mimes:json', 'max:10240'],
        ]);

        $content = file_get_contents($request->file('file')->getRealPath());
        $importData = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return response()->json(['error' => 'Invalid JSON file.'], 422);
        }

        $conflicts = $this->importExportService->detectConflicts($supplier, $importData);

        return response()->json([
            'has_conflicts' => !empty($conflicts),
            'conflicts' => $conflicts,
            'import_data' => $importData,
        ]);
    }

    public function import(Request $request, Supplier $supplier)
    {
        $this->authorize('import', $supplier);

        $request->validate([
            'import_data' => ['required', 'array'],
            'strategy' => ['required', 'in:overwrite,skip,duplicate,reject,manual'],
            'dry_run' => ['boolean'],
            'resolutions' => ['nullable', 'array'],
        ]);

        $importData = $request->input('import_data');
        $strategy = $request->input('strategy', ImportExportService::STRATEGY_SKIP);
        $dryRun = $request->boolean('dry_run', false);

        // If manual resolutions provided, apply them
        if ($request->filled('resolutions') && !$dryRun) {
            $result = $this->importExportService->applyResolutions(
                $supplier,
                $importData,
                $request->input('resolutions')
            );
        } else {
            $result = $this->importExportService->import($supplier, $importData, $strategy, $dryRun);
        }

        if (isset($result['rejected']) && $result['rejected']) {
            return response()->json([
                'success' => false,
                'message' => 'Import rejected due to conflicts.',
                'result' => $result,
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => $dryRun
                ? 'Dry run completed. No changes were saved.'
                : 'Import completed successfully.',
            'result' => $result,
            'redirect' => route('suppliers.show', $supplier),
        ]);
    }
}
