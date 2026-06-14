<?php
namespace App\Http\Controllers\Api\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
class QuotaController extends Controller {
    public function index() { return response()->json(['success'=>true,'data'=>[]]); }
    public function store(Request $r) { return response()->json(['success'=>true]); }
    public function update(Request $r, $id) { return response()->json(['success'=>true]); }
    public function blockDate(Request $r) { return response()->json(['success'=>true]); }
    public function destroy($id) { return response()->json(['success'=>true]); }
}
