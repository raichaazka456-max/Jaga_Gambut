<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizQuestion extends Model
{
    protected $fillable = [
        'scope',
        'bab_label',
        'question',
        'options',
        'answer',
        'explanation',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'answer' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function toQuizArray(): array
    {
        $item = [
            'id' => $this->id,
            'q' => $this->question,
            'options' => array_values($this->options ?? []),
            'answer' => $this->answer,
            'exp' => $this->explanation,
        ];

        if ($this->bab_label !== null && $this->bab_label !== '') {
            $item['bab'] = $this->bab_label;
        }

        return $item;
    }
}
