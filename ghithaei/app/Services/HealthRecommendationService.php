<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Foods;
use App\Models\HealthInsight;
use App\Models\HealthReading;
use App\Models\Patient;
use App\Models\Recommendation;
use Illuminate\Support\Collection;

class HealthRecommendationService
{
    public function analyzeLatestReadings(Patient $patient): array
    {
        /** @var HealthReading|null $reading */
        $reading = $patient->healthReadings()
            ->orderByDesc('reading_time')
            ->first();

        if (! $reading) {
            return [
                'reading' => null,
                'status' => null,
                'sugar_status' => null,
                'pressure_status' => null,
            ];
        }

        $profile = $patient->profile;

        // Use system_settings for evaluation criteria (admin-configured thresholds)
        $sugarMin = (int) setting('blood_sugar_min', '70');
        $sugarMax = (int) setting('blood_sugar_max', '140');
        $sysMax = (int) setting('blood_pressure_systolic_max', '140');
        $diaMax = (int) setting('blood_pressure_diastolic_max', '90');
        // Min pressure: only max is in system_settings; use profile or defaults for "low" detection
        $sysMin = $profile ? (int) $profile->target_pressure_systolic_min : 90;
        $diaMin = $profile ? (int) $profile->target_pressure_diastolic_min : 60;

        $sugarStatus = null;
        if (! is_null($reading->blood_sugar)) {
            if ($reading->blood_sugar < $sugarMin) {
                $sugarStatus = 'low';
            } elseif ($reading->blood_sugar > $sugarMax) {
                $sugarStatus = 'high';
            } else {
                $sugarStatus = 'normal';
            }
        }

        $pressureStatus = null;
        if (! is_null($reading->systolic_pressure) && ! is_null($reading->diastolic_pressure)) {
            if ($reading->systolic_pressure < $sysMin || $reading->diastolic_pressure < $diaMin) {
                $pressureStatus = 'low';
            } elseif ($reading->systolic_pressure > $sysMax || $reading->diastolic_pressure > $diaMax) {
                $pressureStatus = 'high';
            } else {
                $pressureStatus = 'normal';
            }
        }

        $status = 'normal';
        if ($sugarStatus === 'high' || $pressureStatus === 'high') {
            $status = 'danger';
        } elseif ($sugarStatus === 'low' || $pressureStatus === 'low') {
            $status = 'warning';
        }

        $reading->status = $status;
        $reading->sugar_status = $sugarStatus;
        $reading->pressure_status = $pressureStatus;
        $reading->save();

        return [
            'reading' => $reading,
            'status' => $status,
            'sugar_status' => $sugarStatus,
            'pressure_status' => $pressureStatus,
        ];
    }

    public function generateRecommendations(Patient $patient): Collection
    {
        $analysis = $this->analyzeLatestReadings($patient);
        /** @var HealthReading|null $reading */
        $reading = $analysis['reading'];

        $recommendations = collect();

        if (! $reading) {
            return $recommendations;
        }

        // Foods recommendations based on sugar
        if ($analysis['sugar_status'] === 'high') {
            $lowImpactFoods = Foods::where('is_allowed_diabetes', true)
                ->where(function ($q) {
                    $q->where('sugar_impact', 'low')
                        ->orWhereNull('sugar_impact');
                })
                ->orderByDesc('health_score')
                ->limit(10)
                ->get();

            foreach ($lowImpactFoods as $food) {
                $recommendations->push(new Recommendation([
                    'patient_id' => $patient->id,
                    'type' => 'food',
                    'reference_id' => $food->id,
                    'reason' => 'high_blood_sugar',
                    'priority' => 3,
                ]));
            }

            $highImpactFoods = Foods::where('is_allowed_diabetes', true)
                ->where('sugar_impact', 'high')
                ->orderByDesc('health_score')
                ->limit(10)
                ->get();

            foreach ($highImpactFoods as $food) {
                $recommendations->push(new Recommendation([
                    'patient_id' => $patient->id,
                    'type' => 'food',
                    'reference_id' => $food->id,
                    'reason' => 'avoid_high_sugar_impact',
                    'priority' => 2,
                ]));
            }
        }

        // Foods recommendations based on pressure
        if ($analysis['pressure_status'] === 'high') {
            $lowPressureFoods = Foods::where('is_allowed_pressure', true)
                ->where(function ($q) {
                    $q->where('pressure_impact', 'low')
                        ->orWhereNull('pressure_impact');
                })
                ->orderByDesc('health_score')
                ->limit(10)
                ->get();

            foreach ($lowPressureFoods as $food) {
                $recommendations->push(new Recommendation([
                    'patient_id' => $patient->id,
                    'type' => 'food',
                    'reference_id' => $food->id,
                    'reason' => 'high_blood_pressure',
                    'priority' => 3,
                ]));
            }
        }

        // Articles based on disease type / tags
        $diseaseType = $patient->profile ? $patient->profile->disease_type : null;

        $articlesQuery = Article::query();

        if ($diseaseType) {
            $articlesQuery->where(function ($q) use ($diseaseType) {
                $q->where('target_disease', $diseaseType)
                    ->orWhere('target_disease', 'both');
            });
        }

        $articles = $articlesQuery->orderBy('difficulty_level')
            ->orderBy('reading_time')
            ->limit(10)
            ->get();

        foreach ($articles as $article) {
            $recommendations->push(new Recommendation([
                'patient_id' => $patient->id,
                'type' => 'article',
                'reference_id' => $article->id,
                'reason' => 'education_for_condition',
                'priority' => 2,
            ]));
        }

        // Simple generic tips
        if ($analysis['sugar_status'] === 'high') {
            $recommendations->push(new Recommendation([
                'patient_id' => $patient->id,
                'type' => 'tip',
                'reference_id' => null,
                'reason' => 'generic_high_sugar_tip',
                'priority' => 3,
            ]));
        }

        if ($analysis['pressure_status'] === 'high') {
            $recommendations->push(new Recommendation([
                'patient_id' => $patient->id,
                'type' => 'tip',
                'reference_id' => null,
                'reason' => 'generic_high_pressure_tip',
                'priority' => 3,
            ]));
        }

        return $recommendations;
    }

    public function persistRecommendationsAndInsights(Patient $patient): void
    {
        $analysis = $this->analyzeLatestReadings($patient);

        if (! $analysis['reading']) {
            return;
        }

        // Create high-level insight
        $status = $analysis['status'];
        $sugarStatus = $analysis['sugar_status'];
        $pressureStatus = $analysis['pressure_status'];

        $messageParts = [];
        if ($sugarStatus === 'high') {
            $messageParts[] = 'سكر الدم أعلى من المستهدف، يُنصح بتقليل السكريات وزيادة شرب الماء.';
        } elseif ($sugarStatus === 'low') {
            $messageParts[] = 'سكر الدم أقل من المستهدف، انتبه لأعراض الهبوط وتناول وجبة خفيفة مناسبة.';
        }

        if ($pressureStatus === 'high') {
            $messageParts[] = 'ضغط الدم أعلى من المستوى المطلوب، قلل الملح وتجنب المنبهات.';
        } elseif ($pressureStatus === 'low') {
            $messageParts[] = 'ضغط الدم أقل من المعتاد، راقب الأعراض واستشر الطبيب عند الحاجة.';
        }

        if (! empty($messageParts)) {
            HealthInsight::create([
                'patient_id' => $patient->id,
                'insight_type' => 'current_status',
                'message' => implode(' ', $messageParts),
                'value' => $status,
                'meta' => [
                    'sugar_status' => $sugarStatus,
                    'pressure_status' => $pressureStatus,
                    'reading_id' => $analysis['reading']->id,
                ],
            ]);
        }

        // Persist recommendations
        $recommendations = $this->generateRecommendations($patient);

        foreach ($recommendations as $recommendation) {
            Recommendation::create($recommendation->toArray());
        }
    }
}

