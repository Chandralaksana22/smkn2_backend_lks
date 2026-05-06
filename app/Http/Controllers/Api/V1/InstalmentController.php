<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Instalment;
use Illuminate\Http\Request;

class InstalmentController extends Controller
{
    public function index(Request $request)
    {
        $cars = Instalment::with('brand', 'availableMonths')->get();

        $formattedCars = $cars->map(function ($item) {
            return [
                'id' => $item->id,
                'car' => $item->car,
                'brand' => $item->brand->brand,
                'price' => $item->price,
                'description' => $item->description,
                'available_month' => $item->availableMonths->map(function ($m) {
                    return [
                        'month' => $m->month,
                        'description' => $m->description,
                    ];
                }),
            ];
        });

        return response()->json([
            'cars' => $formattedCars
        ], 200);
    }

    public function show(Request $request, $id)
    {
        $item = Instalment::with('brand', 'availableMonths')->find($id);

        if (!$item) {
            return response()->json(['message' => 'Car not found'], 404);
        }

        return response()->json([
            'instalment' => [
                'id' => $item->id,
                'car' => $item->car,
                'brand' => $item->brand->brand,
                'price' => $item->price,
                'description' => $item->description,
                'available_month' => $item->availableMonths->map(function ($m) {
                    return [
                        'month' => $m->month,
                        'description' => $m->description,
                    ];
                }),
            ]
        ], 200);
    }
}
