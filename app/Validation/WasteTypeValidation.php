<?php

namespace App\Validation;

class WasteTypeValidation
{
    public function getRules(?int $id = null): array
    {
        return [
            'id' => [
                'label' => 'Id',
                'rules' => 'permit_empty|is_natural_no_zero'
            ],
            'name' => [
                'label' => 'Tipo de resíduo',
                'rules' => "required|is_unique[waste_types.name,id,{$id}]",
                'errors' => [
                    'required' => 'Digite o nome do {field}',
                    'is_unique' => 'Este {field} já foi cadastrado',
                ],
            ],         
          
            'description' => [
                'label' => 'Descrição',
                'rules' => "required|max_length[2000]",
                'errors' => [
                    'required' => 'Digite a {field} do tipo de resíduo',
                    'max_length' => 'O tamanho máximo da {field} é de 2000 caractéres',
                ],
            ],

        ];
    }
}
