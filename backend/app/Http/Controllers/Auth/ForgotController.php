<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotRequest;
use App\Http\Requests\Auth\ResetPasswordByFirstAccessRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Mail\ForgotPassword;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ForgotController extends Controller
{
    /**
     * Forgot Password function
     *
     * @param ForgotRequest $request
     * @return JsonResponse
     */
    public function forgot(ForgotRequest $request): JsonResponse
    {
        $token = Str::random(150);
        DB::table('password_resets')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);

        Mail::to($request->email)->send(new ForgotPassword($token, $request->email));

        return response()->json(['message' => 'success']);
    }

    /**
     * Reset Password function
     *
     * @param ResetPasswordRequest $request
     * @return JsonResponse
     */
    public function reset(ResetPasswordRequest $request): JsonResponse
    {
        $passwordReset = DB::table('password_resets')->where('token', $request->token)->first();
        $user = User::where('email', $passwordReset->email)->first();

        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json(['message' => 'success', 'data' => $user]);
    }

    /**
     * Reset Password First Access function
     *
     * @param ResetPasswordByFirstAccessRequest $request
     * @return JsonResponse
     */
    public function resetPasswordByFisrtAccess(ResetPasswordByFirstAccessRequest $request): JsonResponse
    {
        $user = $request->user();
        $user->password = Hash::make($request->password);
        $user->first_access = 0;
        $user->save();

        return response()->json(['message' => 'success']);
    }
}
