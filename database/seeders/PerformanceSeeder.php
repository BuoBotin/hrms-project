<?php

namespace Database\Seeders;

use App\Models\Appraisal;
use App\Models\AppraisalItem;
use App\Models\Employee;
use App\Models\Goal;
use App\Models\User;
use Illuminate\Database\Seeder;

class PerformanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = Employee::all();
        $managers = User::whereIn('role', ['admin', 'hr_manager', 'manager'])->get();

        foreach ($employees as $employee) {
            // Create 2-4 goals per employee
            $goalTemplates = [
                ['name' => 'Complete Professional Certification', 'desc' => 'Obtain relevant industry certification', 'days' => 90],
                ['name' => 'Improve Code Quality', 'desc' => 'Reduce bug rate by 20%', 'days' => 60],
                ['name' => 'Lead Team Project', 'desc' => 'Successfully deliver Q1 project', 'days' => 120],
                ['name' => 'Enhance Communication Skills', 'desc' => 'Complete communication workshop', 'days' => 45],
                ['name' => 'Mentor Junior Developer', 'desc' => 'Guide and support new team members', 'days' => 90],
            ];

            $numGoals = rand(2, 4);
            $shuffledGoals = collect($goalTemplates)->shuffle()->take($numGoals);

            foreach ($shuffledGoals as $index => $template) {
                $status = ['pending', 'in_progress', 'achieved', 'not_achieved'][array_rand(['pending', 'in_progress', 'achieved', 'not_achieved'])];
                
                Goal::create([
                    'employee_id' => $employee->id,
                    'goal_name' => $template['name'],
                    'description' => $template['desc'],
                    'due_date' => now()->addDays($template['days'] + ($index * 30)),
                    'status' => $status,
                    'created_by' => $managers->random()->id,
                    'reviewer_id' => $employee->manager_id ?? $managers->first()->id,
                    'completed_at' => in_array($status, ['achieved', 'not_achieved']) ? now()->subDays(rand(1, 30)) : null,
                ]);
            }

            // Create 1-2 appraisals per employee
            $numAppraisals = rand(1, 2);
            
            for ($i = 0; $i < $numAppraisals; $i++) {
                $reviewer = $managers->random();
                $type = ['probation', 'annual', 'mid_year', 'project'][array_rand(['probation', 'annual', 'mid_year', 'project'])];
                $status = ['draft', 'submitted', 'acknowledged', 'completed'][array_rand(['draft', 'submitted', 'acknowledged', 'completed'])];
                
                $appraisal = Appraisal::create([
                    'employee_id' => $employee->id,
                    'reviewer_id' => $reviewer->id,
                    'appraisal_date' => now()->subMonths(rand(1, 12)),
                    'review_period_start' => now()->subMonths(6)->format('Y-m-d'),
                    'review_period_end' => now()->format('Y-m-d'),
                    'type' => $type,
                    'strengths' => 'Demonstrates strong technical skills and problem-solving abilities. Excellent team player.',
                    'areas_for_improvement' => 'Could improve time management and delegation skills.',
                    'comments' => 'Overall excellent performance. Recommended for promotion consideration.',
                    'status' => $status,
                    'submitted_at' => $status !== 'draft' ? now()->subDays(rand(1, 30)) : null,
                    'acknowledged_at' => in_array($status, ['acknowledged', 'completed']) ? now()->subDays(rand(1, 15)) : null,
                ]);

                // Create 5-8 appraisal items
                $categories = ['Technical Skills', 'Communication', 'Teamwork', 'Leadership', 'Problem Solving', 'Time Management', 'Quality of Work'];
                $numItems = rand(5, 8);
                $shuffledCategories = collect($categories)->shuffle()->take($numItems);

                foreach ($shuffledCategories as $category) {
                    AppraisalItem::create([
                        'appraisal_id' => $appraisal->id,
                        'category' => $category,
                        'description' => $this->getCategoryDescription($category),
                        'rating' => rand(30, 50) / 10, // 3.0 to 5.0
                        'weight' => rand(1, 3),
                    ]);
                }

                // Update overall rating
                $overallRating = $appraisal->calculateOverallRating();
                $appraisal->update(['overall_rating' => $overallRating]);
            }
        }
    }

    private function getCategoryDescription(string $category): string
    {
        $descriptions = [
            'Technical Skills' => 'Demonstrates proficiency in required technical competencies',
            'Communication' => 'Effectively communicates ideas and information',
            'Teamwork' => 'Collaborates well with team members',
            'Leadership' => 'Shows initiative and guides others when needed',
            'Problem Solving' => 'Identifies and resolves issues efficiently',
            'Time Management' => 'Manages time effectively and meets deadlines',
            'Quality of Work' => 'Produces high-quality work consistently',
        ];

        return $descriptions[$category] ?? 'Performance in this area';
    }
}
