<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'phone' => ['required', 'string', 'max:20'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'in:male,female,other'],
            'region' => ['nullable', 'string', Rule::in(array_keys(config('tanzania.administrative_areas', [])))],
            'district' => ['nullable', 'string', 'max:255'],
            'next_of_kin_name' => ['nullable', 'string', 'max:255'],
            'next_of_kin_phone' => ['nullable', 'string', 'max:20'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $region = $this->input('region');
            $district = $this->input('district');

            if (! $region || ! $district) {
                return;
            }

            $validDistrict = $this->canonicalCouncilName(
                $district,
                config("tanzania.administrative_areas.$region", [])
            );

            if (! $validDistrict) {
                $validator->errors()->add(
                    'district',
                    'Please select a valid council or district that belongs to the selected Tanzania region.'
                );
            }
        });
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('region') && $this->filled('district')) {
            $canonicalDistrict = $this->canonicalCouncilName(
                $this->input('district'),
                config('tanzania.administrative_areas.' . $this->input('region'), [])
            );

            if ($canonicalDistrict) {
                $this->merge(['district' => $canonicalDistrict]);
            }
        }
    }

    private function canonicalCouncilName(string $submittedCouncil, array $validCouncils): ?string
    {
        $submitted = $this->normalizeAreaName($submittedCouncil);

        foreach ($validCouncils as $council) {
            $canonical = $this->normalizeAreaName($council);
            $alias = $council;

            foreach ([' District', ' Municipal', ' City', ' Town'] as $suffix) {
                $alias = Str::replaceLast($suffix, '', $alias);
            }

            $alias = $this->normalizeAreaName($alias);

            if (in_array($submitted, array_unique([$canonical, $alias]), true)) {
                return $council;
            }
        }

        return null;
    }

    private function normalizeAreaName(string $value): string
    {
        return Str::of($value)
            ->trim()
            ->lower()
            ->replaceMatches('/\s+/', ' ')
            ->toString();
    }
}
