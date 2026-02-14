<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Login: email + password. For org users, company_code is required; for station users, station_code is required.
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'company_code' => 'nullable|string',
            'station_code' => 'nullable|string',
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages(['email' => [__('auth.failed')]]);
        }

        if (!$user->is_active) {
            throw ValidationException::withMessages(['email' => ['Account is disabled.']]);
        }

        if ($user->organization_id) {
            if (!$request->company_code) {
                throw ValidationException::withMessages(['company_code' => ['Company code is required for this account.']]);
            }
            $org = $user->organization;
            if (!$org || $org->company_code !== $request->company_code) {
                throw ValidationException::withMessages(['company_code' => ['Invalid company code.']]);
            }
        }

        if ($user->station_id) {
            if (!$request->station_code) {
                throw ValidationException::withMessages(['station_code' => ['Station code is required for this account.']]);
            }
            $station = $user->station;
            if (!$station || $station->station_code !== $request->station_code) {
                throw ValidationException::withMessages(['station_code' => ['Invalid station code.']]);
            }
        }

        $user->tokens()->where('name', 'api')->delete();
        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'locale' => $user->locale,
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out.']);
    }
}
