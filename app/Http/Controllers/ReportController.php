<?php

namespace App\Http\Controllers;

use App\Models\Data;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Response as ResponseFacade;

class ReportController extends Controller
{
    public function exportCSV()
    {
        $dataList = Data::all();
        
        $fileName = 'data_export_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];
        
        $callback = function() use ($dataList) {
            $file = fopen('php://output', 'w');
            
            // Add BOM to handle Japanese characters properly in some applications
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Write header row
            fputcsv($file, ['タイトル', 'カテゴリ', '本文']);
            
            // Write data rows
            foreach ($dataList as $data) {
                $content = str_replace(['"', '"'], ['', '"'], $data->content);
                fputcsv($file, [
                    $data->title,
                    $data->category,
                    '"' . $content . '"'  // Wrap content in quotes in case of line breaks
                ]);
            }
            
            fclose($file);
        };
        
        return ResponseFacade::stream($callback, 200, $headers);
    }
}

