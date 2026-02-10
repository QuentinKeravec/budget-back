<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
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
            'label' => $this->label,
            'amount' => $this->amount,
            'date' => $this->date,
            'fromAccountId' => $this->from_account_id,
            'toAccountId' => $this->to_account_id,
            'description' => $this->description,
            'transactionTypeId' => $this->transaction_type_id,
            'createdAt' => $this->created_at,
            'dateDisplay' => $this->date->translatedFormat('d F Y'),
            'typeLabel' => $this->transactionType ? $this->transactionType->label : 'Inconnu',
        ];
    }
}
