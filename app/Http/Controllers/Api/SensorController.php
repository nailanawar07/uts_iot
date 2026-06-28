<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SensorData;
use Illuminate\Http\Request;

class SensorController extends Controller
{
    // menerima data dari ESP
    public function insert(Request $req)
    {
        if (!$req->temperature || !$req->humidity) {
            return response()->json([
                'status' => 'error',
                'message' => 'Missing temperature or humidity'
            ], 400);
        }

        SensorData::create([
            'device_id'   => $req->device_id ?? 'esp001',
            'temperature' => $req->temperature,
            'humidity'    => $req->humidity,
        ]);

        return response()->json(['status' => 'ok']);
    }

    // mendapatkan data (default 100 baris terbaru)
    public function getData(Request $req)
    {
        $limit = $req->limit ?? 100;

        $data = SensorData::orderBy('created_at', 'desc')
            ->take($limit)
            ->get();

        return response()->json([
            'status' => 'ok',
            'count'  => count($data),
            'data'   => $data
        ]);
    }
}
