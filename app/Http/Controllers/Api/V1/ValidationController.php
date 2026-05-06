<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Validation;
use Illuminate\Http\Request;

class ValidationController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'job' => 'required',
            'job_description' => 'required',
            'income' => 'required',
            'reason_accepted' => 'optional', // Requirement says optional
        ]);

        $society = $request->user();

        // Check if society already has a validation request
        if ($society->validations()->exists()) {
            return response()->json([
                'message' => 'The society can only make one validation data request.'
            ], 422);
        }

        Validation::create([
            'society_id' => $society->id,
            'job' => $request->job,
            'job_description' => $request->job_description,
            'income' => $request->income,
            'reason_accepted' => $request->reason_accepted,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Request data validation sent successful'
        ], 200);
    }

    public function index(Request $request)
    {
        $society = $request->user();
        $validation = $society->validations()->with('validator')->first();

        if (!$validation) {
            return response()->json([
                'validation' => null
            ], 200);
        }

        return response()->json([
            'validation' => [
                'id' => $validation->id,
                'status' => $validation->status,
                'job' => $validation->job,
                'job_description' => $validation->job_description,
                'income' => $validation->income,
                'reason_accepted' => $validation->reason_accepted,
                'validator' => $validation->validator ? [
                    'role' => $validation->validator->role,
                    'name' => $validation->validator->name,
                ] : null
            ]
        ], 200);
    }
}
