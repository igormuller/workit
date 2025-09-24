<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'company_owner_code' => 'required|unique:companies,owner_code',
            'company_company_name' => 'required',
            'company_fantasy_name' => 'nullable',
            'company_api_key' => 'required',
            'company_email' => 'required|email',

            'address_zip_code' => 'required',
            'address_state' => 'required',
            'address_city' => 'required',
            'address_district' => 'required',
            'address_street' => 'required',
            'address_number' => 'required',
            'address_complement' => 'nullable',

            'contact_phone' => 'required',

            'user_name' => 'required',
            'user_email' => 'required|email|unique:users,email',
            'password' => ['required', Password::min(8)->mixedCase()->numbers()->symbols()->uncompromised()],
            'password_confirmation' => 'required|same:password',
        ];
    }

    public function messages()
    {
        return [
            'company_owner_code.unique' => 'CNPJ já está cadastrado em nossa base para uma Empresa',
        ];
    }

    public function attributes()
    {
        return [
            'company_owner_code' => 'CNPJ',
            'company_company_name' => 'Razão Social',
            'company_fantasy_name' => 'Nome Fantasia',
            'company_api_key' => 'Chave da API',
            'company_email' => 'E-mail da Empresa',

            'address_zip_code' => 'CEP',
            'address_state' => 'Estado',
            'address_city' => 'Cidade',
            'address_district' => 'Bairro',
            'address_street' => 'Rua',
            'address_number' => 'Número',
            'address_complement' => 'Complemento',

            'contact_phone' => 'Telefone do Contato',

            'user_name' => 'Nome do Usuário',
            'user_email' => 'E-mail do Usuário',
            'user_password' => 'Senha',
            'user_password_confirmation' => 'Confirmação de Senha',
        ];
    }
}
