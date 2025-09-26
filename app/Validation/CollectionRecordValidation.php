<?php

namespace App\Validation;

class CollectionRecordValidation
{
    public function getRules(): array
    {
        return [
            'point_id' => [
                'label' => 'Ponto de coleta',
                'rules' => "required|is_not_unique[points.id]",
                'errors' => [
                    'required' => 'Escolha o {field}',
                    'is_not_unique' => 'Informe um {field} existente',
                ],
            ],
            'waste_type_id' => [
                'label' => 'Tipo de resíduo',
                'rules' => "required|is_not_unique[waste_types.id]",
                'errors' => [
                    'required' => 'Escolha o {field}',
                    'is_not_unique' => 'Informe um {field} existente',
                ],
            ],
            'quantity' => [
                'label' => 'Quantidade',
                'rules' => "required|max_length[11]",
                'errors' => [
                    'required' => 'Digite  a {field}',
                    'max_length' => 'O tamanho máximo da {field} é de 11 caractéres',
                ],
            ],
            'collection_date' => [
                'label' => 'Data e horário',
                'rules' => "required",
                'errors' => [
                    'required' => 'Escolha a {field}',
                ],
            ],
            'notes' => [
                'label' => 'Notas',
                'rules' => "permit_empty|max_length[255]",
                'errors' => [
                    'max_length' => 'O tamanho máximo das {field} é de 255 caractéres',
                ],
            ],


        ];
    }
}
