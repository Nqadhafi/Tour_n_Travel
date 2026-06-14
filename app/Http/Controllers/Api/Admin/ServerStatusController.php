<?php
namespace App\Http\Controllers\Api\Admin;
use App\Http\Controllers\Controller;
class ServerStatusController extends Controller {
    public function index() { return response()->json(['success'=>true,'data'=>[]]); }
    public function testWhatsApp() { return response()->json(['success'=>true]); }
    public function testMail() { return response()->json(['success'=>true]); }
}
