<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Institution;

class PortalController extends Controller
{
    // Main Portal View
    public function index()
    {
        return view('portal');
    }

    // Fetch all institutions for frontend JS
    public function listInstitutions()
    {
        return response()->json(Institution::latest()->get());
    }

    // Save new Multi-Step Application from JS
    public function storeApplication(Request $request)
    {
        $validated = $request->validate([
            'instName' => 'required|string|max:255',
            'city'     => 'required|string|max:100',
            'level'    => 'required|string|max:100',
            'takmil'   => 'nullable|integer',
            'fazilat'  => 'nullable|integer',
            'sanawia'  => 'nullable|integer',
        ]);

        $totalStudents = (int)($validated['takmil'] ?? 0)
                       + (int)($validated['fazilat'] ?? 0)
                       + (int)($validated['sanawia'] ?? 0);

        $code = 'W-' . rand(2000, 9999);

        $inst = Institution::create([
            'code'       => $code,
            'name_en'    => $validated['instName'],
            'name_ur'    => $validated['instName'],
            'city_en'    => $validated['city'],
            'city_ur'    => $validated['city'],
            'level_en'   => $validated['level'],
            'level_ur'   => $validated['level'],
            'students'   => $totalStudents,
            'status'     => 'pending',
        ]);

        return response()->json([
            'ok'      => true,
            'ref'     => $code,
            'message' => 'Saved to MySQL!',
            'data'    => $inst
        ]);
    }

    // Update status (Approve / Pending / Reject)
    public function updateStatus(Request $request, $id)
    {
        $inst = Institution::findOrFail($id);
        $decision = $request->input('decision');

        $inst->status = ($decision === 'approved') ? 'active' : 'pending';
        $inst->save();

        return response()->json(['ok' => true, 'status' => $inst->status]);
    }
}