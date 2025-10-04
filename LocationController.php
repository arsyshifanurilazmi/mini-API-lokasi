<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LocationController
{
    public function getLocation(Request $request)
    {
        $lat = $request->input('lat', '-6.431436182139617');
        $long = $request->input('long', '106.83386993404798');

        $url = "https://openapi.de4a.space/api/weather/administration?lat={$lat}&long={$long}";
        
        $response = Http::get($url);

        if ($response->successful() && $response['status'] == 1) {
            $data = $response['data'];
            return view('location_result', ['data' => $data, 'lat' => $lat, 'long' => $long]);
        } else {
            return "Gagal mengambil data lokasi.";
        }
    }
}
