<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    //


public function loginStudent(Request $request) {
    $response = Http::post('https://quiztoxml.ucas.edu.ps/api/login', [
        'username' => $request->input('username'),
        'password' => $request->input('password')
    ]);

    $data = $response->json();

    if ($response->successful() && $data['success']) {
        DB::table('students')->updateOrInsert(
            ['student_number' => $data['data']['user_id']], 
            [
                'student_name' => $data['data']['user_ar_name'],
                'token'        => $data['Token'], 
                'updated_at'   => now(),
            ]
        );
        return response()->json([
            'status' => 'success',
            'token' => $data['Token'],
            'user_id' => $data['data']['user_id']
        ]);
    }
    return response()->json(['error' => 'بيانات خاطئة'], 401);
}

public function getTimetable(Request $request) {
    $response = Http::post('https://quiztoxml.ucas.edu.ps/api/get-table', [
        'token'   => $request->token,
        'user_id' => $request->user_id
    ]);

    $res = $response->json();

    if ($response->successful() && $res['success']) {
        DB::table('schedules')->where('student_id', $request->user_id)->delete();

        foreach ($res['data'] as $item) {
            DB::table('schedules')->insert([
                'student_id'   => $request->user_id,
                'subject_name' => $item['subject_name'],
                'subject_no'   => $item['subject_no'],
                'room_no'      => $item['room_no'],
                'teacher_name' => $item['teacher_name'],
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }
        return response()->json(['message' => 'تم جلب وتخزين الجدول بنجاح', 'data' => $res['data']]);
    }
    return response()->json(['error' => 'فشل جلب البيانات'], 400);
}
}


