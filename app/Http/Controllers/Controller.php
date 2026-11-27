<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Str;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function exportToExcel($query, $filename = null)
    {
        // Allow passing model class name too
        if (is_string($query) && class_exists($query)) {
            $query = $query::query();
        }

        // Get all records
        $rows = $query->get();

        if ($rows->isEmpty()) {
            return back()->with('error', 'No data found to export.');
        }

        // Default filename
        if (!$filename) {
            $modelName = class_basename($rows->first());
            $filename = Str::snake($modelName) . '_' . date('Y-m-d_His') . '.xls';
        }

        $headers = [
            'Content-Type'        => 'application/vnd.ms-excel',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($rows) {
            $file = fopen('php://output', 'w');

            // Column headers (auto-detect from attributes)
            $columns = array_keys($rows->first()->getAttributes());
            fputcsv($file, $columns, "\t");

            // Write each row
            foreach ($rows as $r) {
                $data = [];
                foreach ($columns as $col) {
                    $value = $r->$col;
                    if ($value instanceof \Carbon\Carbon) {
                        $value = $value->format('Y-m-d H:i:s');
                    } elseif (is_array($value) || is_object($value)) {
                        $value = json_encode($value);
                    }
                    $data[] = $value;
                }
                fputcsv($file, $data, "\t");
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

}
