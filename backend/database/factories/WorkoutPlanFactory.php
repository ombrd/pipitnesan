<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\WorkoutPlan;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\WorkoutPlan>
 */
class WorkoutPlanFactory extends Factory
{
    protected $model = WorkoutPlan::class;

    public function definition(): array
    {
        return [
            'goal' => fake()->randomElement(['weight_loss', 'muscle_gain', 'endurance', 'maintenance']),
            'min_age' => fake()->numberBetween(15, 30),
            'max_age' => fake()->numberBetween(31, 60),
            'min_bmi' => fake()->randomFloat(2, 18, 24),
            'max_bmi' => fake()->randomFloat(2, 25, 30),
            'schedule' => [
                'Senin' => 'Jalan pagi 30 menit',
                'Selasa' => 'Latihan beban 45 menit',
                'Rabu' => 'Istirahat',
                'Kamis' => 'Lari 30 menit',
                'Jumat' => 'Yoga 30 menit',
                'Sabtu' => 'Latihan beban 45 menit',
                'Minggu' => 'Istirahat',
            ],
            'is_active' => true,
        ];
    }
}
