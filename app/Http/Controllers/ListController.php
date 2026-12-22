<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;

class ListController extends Controller
{
    public function listBranches()
    {
        $branches = Branch::latest()->paginate(10);
        return response()->json($branches);
    }
    public function listDesks($branchId)
    {
        $branch = Branch::where('id', $branchId)->first();
        if($branch) {
        $desks = $branch->desk()->latest()->paginate(10);
        return response()->json($desks);
        } else {
            return response()->json(['message' => 'Branch not found', 'status' => 404], 404);
        }
     
    }
}
