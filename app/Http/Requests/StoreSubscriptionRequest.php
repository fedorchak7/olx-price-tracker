<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\ValidOlxAdUrl;
use Illuminate\Foundation\Http\FormRequest;

class StoreSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'url' => ['required', 'string', 'max:2048', new ValidOlxAdUrl],
            'email' => ['required', 'email:rfc', 'max:254'],
        ];
    }
}
