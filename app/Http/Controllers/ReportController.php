<?php

namespace App\Http\Controllers;

use App\Models\report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function reportProcess(Request $request){
        report::create([
            'role' => 1, //1=report, 0 = suggest
            'message' => $request->report,
            'condition' => 'unSeen',
            'user_id' => $request->userId,
            'content_id' => $request->contentId,
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Reported. Admin is going to check!',
        ]);
    }
}
