<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContractsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
        'id' => $this->id,
        'adres' => $this->adres,
        'sq'=> $this->sq,
        'level'=> $this->level,
        'term'=> $this->term,
        'price'=> $this->price,
        'isarchive'=>$this->isarchive,
        'img'=> $this->img,
        'created_at'=> $this->created_at,
        'updated_at'=> $this->updated_at,
        'servic_id'=> $this->servic_id,
        'district_id'=> $this->district_id,
        'userprofile_id'=> $this->userprofile_id,
        'servic'=> $this->servic,
        'district'=> $this->district,
        'name'=> $this->name,
        'surname'=> $this->surname,
        ];
    }
}
