<?php

namespace App\Http\Requests\Admin;

use App\Rules\ValidMidiFile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMusicRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'artist' => ['nullable', 'string', 'max:150'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'language' => ['required', Rule::in(['si', 'en', 'hi'])],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'midi_file' => ['nullable', 'file', 'max:'.config('slmidi.midi_max_kilobytes'), new ValidMidiFile()],
            'rights_confirmed' => $this->hasFile('midi_file') ? ['required', 'accepted'] : ['sometimes', 'prohibited'],
            'remove_midi' => ['sometimes', 'boolean', Rule::prohibitedIf(fn () => $this->hasFile('midi_file'))],
        ];
    }
}
