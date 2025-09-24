<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReportRequestGet extends FormRequest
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
        $situacoes = [
            '6' => 'Em Aberto',
            '9' => 'Atendido',
            '12' => 'Cancelado',
            '15' => 'Em Andamento',
            '18' => 'Venda Agenciada',
            '21' => 'Em Digitação',
            '24' => 'Verificado'
        ];

        return [
            'company_id' => 'required',
            'page' => 'integer',
            'start_date_emissao' => 'required_with:end_date_emissao|date_format:d/m/Y',
            'end_date_emissao' => 'required_with:start_date_emissao|date_format:d/m/Y|after:start_date_emissao',
            'start_date_alteracao' => 'required_with:end_date_alteracao|date_format:d/m/Y',
            'end_date_alteracao' => 'required_with:start_date_alteracao|date_format:d/m/Y|after:start_date_alteracao',
            'start_date_prevista' => 'required_with:end_date_prevista|date_format:d/m/Y',
            'end_date_prevista' => 'required_with:start_date_prevista|date_format:d/m/Y|after:start_date_prevista',
            // 'id_situacao' => 'nullable|in:'.implode(',', array_keys($situacoes)),
        ];
    }
}
