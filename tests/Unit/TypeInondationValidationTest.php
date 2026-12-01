<?php

namespace Tests\Unit;

use App\Enums\TypeInondation;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class TypeInondationValidationTest extends TestCase
{
    public function test_type_inondation_accepts_enum_values_and_requires_precision_for_autre(): void
    {
        $validator = Validator::make([
            'type_inondation' => 'pluie_intense',
            'type_autre' => null,
        ], [
            'type_inondation' => ['required', 'in:' . implode(',', array_map(fn ($case) => $case->value, TypeInondation::cases()))],
            'type_autre' => ['required_if:type_inondation,autre', 'nullable', 'string', 'max:100'],
        ]);

        $this->assertFalse($validator->fails());

        $validatorAutre = Validator::make([
            'type_inondation' => 'autre',
            'type_autre' => null,
        ], [
            'type_inondation' => ['required', 'in:' . implode(',', array_map(fn ($case) => $case->value, TypeInondation::cases()))],
            'type_autre' => ['required_if:type_inondation,autre', 'nullable', 'string', 'max:100'],
        ]);

        $this->assertTrue($validatorAutre->fails());
        $this->assertArrayHasKey('type_autre', $validatorAutre->errors()->toArray());
    }
}
