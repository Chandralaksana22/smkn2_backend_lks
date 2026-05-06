<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\InstalmentApplySociety;
use App\Models\AvailableMonth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ApplicationController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'instalment_id' => 'required',
            'months' => 'required',
            'notes' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Invalid field',
                'errors' => $validator->errors()
            ], 422);
        }

        $society = $request->user();

        // Check if validation data is accepted
        $validation = $society->validations()->where('status', 'accepted')->first();
        if (!$validation) {
            return response()->json([
                'message' => 'Your data validator must be accepted by validator before'
            ], 401);
        }

        // Check if already applied
        if ($society->applications()->exists()) {
            return response()->json([
                'message' => ' Application for a instalment can only be once'
            ], 422);
        }

        // Find the available month record
        $availableMonth = AvailableMonth::where('instalment_id', $request->instalment_id)
            ->where('month', $request->months)
            ->first();

        if (!$availableMonth) {
            return response()->json([
                'message' => 'Invalid instalment or month selection'
            ], 422);
        }

        InstalmentApplySociety::create([
            'notes' => $request->notes,
            'available_month_id' => $availableMonth->id,
            'date' => now()->toDateString(),
            'society_id' => $society->id,
            'instalment_id' => $request->instalment_id,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Applying for Instalment successful'
        ], 200);
    }
}
