<?php

namespace App\Validation;

class CollectionRequestValidation
{
    public function getRules(): array
    {
        return [

            'waste_type_id' => [
                'label' => 'Tipo de resíduo',
                'rules' => "required|is_not_unique[waste_types.id]",
                'errors' => [
                    'required' => 'Escolha o {field}',
                    'is_not_unique' => 'Informe um {field} existente',
                ],
            ],
            'company_id' => [
                'label' => 'Tipo de resíduo',
                'rules' => "permit_empty|is_not_unique[companies.id]",
                'errors' => [
                    'is_not_unique' => 'Informe um {field} existente',
                ],
            ],
            'quantity' => [
                'label' => 'Quantidade',
                'rules' => "required|max_length[11]|greater_than[0]|less_than[1000000]",
                'errors' => [
                    'required' => 'Digite  a {field}',
                    'max_length' => 'O tamanho máximo da {field} é de 11 caractéres',
                    'greater_than' => 'A {field} deve ser maior que zero',
                ],
            ],
            'preferred_date' => [
                'label' => 'Data preferida',
                'rules' => "required|valid_date",
                'errors' => [
                    'required' => 'Escolha a {field}',
                ],
            ],
            'status' => [
                'label' => 'Status',
                'rules' => "required|in_list[pending,collected,cancelled]",
                'errors' => [
                    'required' => 'O {field} é obrigatório',
                    'in_list' => '{field} permitidos: Pendente, coletado ou canelado',
                ],
            ],
            'address' => [
                'label' => 'Endereço',
                'rules' => "required|max_length[255]",
                'errors' => [
                    'required' => 'Digite o {field} da Empresa',
                    'max_length' => 'O tamanho máximo do {field} é de 255 caractéres',
                ],
            ],

        ];
    }
}
