<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $contact = $this->route('contact');
        $contactId = $contact ? $contact->id : null;

        return [
            'name' => ['required', 'string'],
            'email' => [
                'required',
                'email',
                'unique:contacts,email,' . $contactId,
            ],
            'phone' => ['nullable', 'string', 'max:25'],
        ];
    }
}
