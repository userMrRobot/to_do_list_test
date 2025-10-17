<?php

namespace App\Http\Resources\Tasks;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IndexResource extends JsonResource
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
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->statusMap($this->status) ,
            'time' => isset($this->created_at) ? $this->created_at->diffForHumans() : null,
        ];
    }

    public function statusMap(int $status) :string
    {
       if ($status === 0) return 'Задача создана';
       return 'Задача выполнена';
    }
}
