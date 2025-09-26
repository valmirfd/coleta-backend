<?php

namespace App\Validation;

class RouteValidation
{
    public function getRules(?int $id = null): array
    {
        return [
            'id' => [
                'label' => 'Id',
                'rules' => 'permit_empty|is_natural_no_zero'
            ],          
            'company_id' => [
                'label' => 'Empresa',
                'rules' => "required|is_not_unique[companies.id]",
                'errors' => [
                    'required' => 'Escolha a {field}',
                    'is_not_unique' => 'Informe uma {field} existente',
                ],
            ],
            'name' => [
                'label' => 'rota de coleta',
                'rules' => "required|is_unique[routes.name,id,{$id}]",
                'errors' => [
                    'required' => 'Digite o nome da {field}',
                    'is_unique' => 'Já existe uma {field} com esse nome',
                ],
            ],
            'description' => [
                'label' => 'Descrição',
                'rules' => "required|max_length[170]",
                'errors' => [
                    'required' => 'Digite a {field} da Empresa',
                    'max_length' => 'O tamanho máximo da {field} é de 2000 caractéres',
                ],
            ],


        ];
    }
}
