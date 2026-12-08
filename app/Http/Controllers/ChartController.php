<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChartController extends Controller
{
    public function index()
    {
        $filePath = storage_path('app/data/sales.csv');

        if (!file_exists($filePath)) {
            return response()->json([
                'success' => false,
                'message' => 'CSV file not found'
            ], 404);
        }

        $file = fopen($filePath, 'r');

        $headers = fgetcsv($file);
        $salesData = [];

        while (($row = fgetcsv($file)) !== false) {

            if (count($row) !== count($headers)) {
                continue;
            }

            $record = array_combine($headers, $row);

            $salesData[] = [
                'month' => $record['Month'],
                'revenue' => (float) $record['Revenue'],
                'orders' => (int) $record['Orders']
            ];
        }

        fclose($file);

        return view('charts.dashboard', [
            'salesData' => $salesData
        ]);
    }
}
