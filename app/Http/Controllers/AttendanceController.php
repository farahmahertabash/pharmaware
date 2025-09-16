<?php
namespace App\Http\Controllers;

use App\Models\{Attendance, Branch};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $q = Attendance::with('user','branch');
        if(!$user->hasRole('super-admin')){
            $q->where('branch_id', optional($user->profile)->branch_id);
        }
        $records = $q->orderByDesc('date')->paginate(20);
        return view('attendance.index', compact('records'));
    }

    public function create()
    {
        return view('attendance.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date'=>'required|date',
            'status'=>'required|in:present,absent,late',
            'note'=>'nullable|string'
        ]);
        $branchId = optional(Auth::user()->profile)->branch_id;
        Attendance::create([
            'user_id'=>Auth::id(),
            'branch_id'=>$branchId,
            'date'=>$data['date'],
            'status'=>$data['status'],
            'note'=>$data['note'] ?? null
        ]);
        return redirect()->route('attendance.index')->with('ok','Attendance marked');
    }
}
