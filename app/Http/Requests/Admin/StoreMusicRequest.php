<?php

namespace App\Http\Requests\Admin;

use App\Rules\ValidMidiFile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMusicRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'artist' => ['nullable', 'string', 'max:150'],
            'artist_ids_present' => ['sometimes', 'boolean'],
            'artist_ids' => ['nullable', 'array'],
            'artist_ids.*' => ['integer', 'distinct', 'exists:artists,id'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['integer', 'distinct', 'exists:categories,id'],
            'lyric_ids' => ['nullable', 'array'],
            'lyric_ids.*' => ['integer', 'distinct', 'exists:lyrics,id'],
            'language' => ['required', Rule::in(['si', 'en', 'hi'])],
            'description' => ['nullable', 'string', 'max:5000'],
            'musical_key' => ['nullable', 'string', 'max:32'],
            'musical_mode' => ['nullable', 'string', 'max:32'],
            'bpm' => ['nullable', 'numeric', 'between:1,1000'],
            'duration_seconds' => ['nullable', 'numeric', 'min:0', 'max:86400'],
            'time_signature' => ['nullable', 'string', 'max:32'],
            'status' => ['required', Rule::in(['draft', 'active', 'published'])],
            'midi_file' => ['nullable', 'file', 'max:'.config('slmidi.midi_max_kilobytes'), new ValidMidiFile()],
            'rights_confirmed' => $this->hasFile('midi_file') ? ['required', 'accepted'] : ['sometimes', 'prohibited'],
            'remove_midi' => ['sometimes', 'boolean', Rule::prohibitedIf(fn () => $this->hasFile('midi_file'))],
        ];
    }
}
