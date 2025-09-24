<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Integrations\Speedio\SpeedioIntegration;
use App\Models\Company;
use App\Models\CompanyAddress;
use App\Models\CompanyContact;
use App\Models\User;
use App\Models\UserCompany;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->all();

            $user = User::create([
                'name' => $data['user_name'],
                'email' => $data['user_email'],
                'password' => Hash::make($data['password']),
                'first_access' => 0,
            ]);

            $company = Company::create([
                'owner_code' => $data['company_owner_code'],
                'company_name' => $data['company_company_name'],
                'fantasy_name' => $data['company_fantasy_name'],
                'apiKey' => $data['company_api_key'],
                'email' => $data['company_email'],
            ]);

            $userCompany = UserCompany::create([
                'user_id' => $user->id,
                'company_id' => $company->id
            ]);

            $companyAddress = CompanyAddress::create([
                'company_id' => $company->id,
                'nickname' => $data['company_company_name'],
                'zip_code' => $data['address_zip_code'],
                'state' => $data['address_state'],
                'city' => $data['address_city'],
                'district' => $data['address_district'],
                'street' => $data['address_street'],
                'number' => $data['address_number'],
                'complement' => $data['address_complement'],
            ]);

            $companyContact = CompanyContact::create([
                'company_id' => $company->id,
                'nickname' => $data['user_name'],
                'email' => $data['user_email'],
                'phone' => $data['contact_phone'],
            ]);

            DB::commit();
            return response()->json($company, Response::HTTP_CREATED);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json($e->getMessage(), Response::HTTP_UNPROCESSABLE_ENTITY);;
        }
    }
}
