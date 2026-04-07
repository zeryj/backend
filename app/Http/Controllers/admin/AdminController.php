<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Aspirasi;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    function feedback(Request $request, $Aspirasi_id){
        $request->validate([
            'keterangan' => 'nullable',
            'status' => 'nullable|in:Pending,Rejected,InProgress,Completed'
        ]);

        $aspirasi = Aspirasi::find($Aspirasi_id);
        $user = Auth::user();
        $feedback = Feedback::create([
            'aspirasi_id' => $aspirasi->id,
            'author' => $user->username,
            'keterangan' => $request->keterangan
        ]);

        $aspirasi->update([
            'status' => $request->status
        ]);

        return response()->json([
            $feedback
        ]);
    }
}
