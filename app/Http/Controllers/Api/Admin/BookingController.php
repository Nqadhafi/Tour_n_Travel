<?php
namespace App\Http\Controllers\Api\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
class BookingController extends Controller {
    public function index() { return response()->json(['success'=>true,'data'=>[]]); }
    public function calendar() { return response()->json(['success'=>true,'data'=>[]]); }
    public function export() { return response()->json(['success'=>true]); }
    public function show($id) { return response()->json(['success'=>true,'data'=>null]); }
    public function updateStatus(Request $r, $id) { return response()->json(['success'=>true]); }
    public function updatePaymentStatus(Request $r, $id) { return response()->json(['success'=>true]); }
    public function addNote(Request $r, $id) { return response()->json(['success'=>true]); }
}
