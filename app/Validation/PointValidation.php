<?php

namespace App\Validation;

class PointValidation
{
    public function getRules(): array
    {
        return [
            'id' => [
                'label' => 'Id',
                'rules' => 'permit_empty|is_natural_no_zero'
            ],
            'route_id' => [
                'label' => 'Rota',
                'rules' => "required|is_not_unique[routes.id]",
                'errors' => [
                    'required' => 'Escolha a {field}',
                    'is_not_unique' => 'Informe uma {field} existente',
                ],
            ],
            'address' => [
                'label' => 'Endereço',
                'rules' => "required|max_length[170]",               
                'errors' => [
                    'required' => 'Digite {field}',
                    'max_length' => 'O tamanho máximo do {field} é de 128 caractéres',
                ],
            ],
            'schedule_time' => [
                'label' => 'Data e horário',
                'rules' => "required",
                'errors' => [
                    'required' => 'Digite a {field} da Empresa',
                ],
            ],
            'status' => [
                'label' => 'Status',
                'rules' => "required|in_list[pending,collected,cancelled]",                
                'errors' => [
                    'required' => 'Digite o {field}',
                    'in_list' => 'Status permitidos: pending, collected, cancelled',
                ],
            ],


        ];
    }
}
