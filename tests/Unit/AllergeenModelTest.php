<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\AllergeenModel;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AllergeenModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test the sp_getAllAllergenen method.
     */
    public function test_sp_getAllAllergenen_returns_array()
    {
        $model = new AllergeenModel();
        $result = $model->sp_getAllAllergenen();

        $this->assertIsArray($result);
    }

    /**
     * Test the sp_GetAllergeenById method.
     */
    public function test_sp_GetAllergeenById_returns_object_or_null()
    {
        $model = new AllergeenModel();
        $result = $model->sp_GetAllergeenById(1);

        $this->assertTrue(is_object($result) || is_null($result));
    }
}