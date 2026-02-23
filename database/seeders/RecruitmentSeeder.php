<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Database\Seeder;

class RecruitmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = Department::all();
        $hrUser = User::where('role', 'hr_manager')->first() ?? User::where('role', 'admin')->first();

        $jobTemplates = [
            [
                'title' => 'Senior Software Engineer',
                'type' => 'full_time',
                'location' => 'Remote',
                'description' => 'We are looking for an experienced Software Engineer to join our growing team. You will be responsible for designing, developing, and maintaining scalable software solutions.',
                'requirements' => '- 5+ years of software development experience\n- Proficiency in PHP, Laravel, and modern JavaScript\n- Experience with database design and optimization\n- Strong problem-solving skills',
                'responsibilities' => '- Design and implement new features\n- Write clean, maintainable code\n- Participate in code reviews\n- Mentor junior developers',
                'salary' => '$120,000 - $160,000',
            ],
            [
                'title' => 'HR Manager',
                'type' => 'full_time',
                'location' => 'New York, NY',
                'description' => 'Join our HR team as an HR Manager. You will oversee all aspects of human resources operations and employee relations.',
                'requirements' => '- Bachelor\'s degree in HR or related field\n- 7+ years of HR experience\n- SHRM certification preferred\n- Excellent communication skills',
                'responsibilities' => '- Manage recruitment and onboarding\n- Develop HR policies\n- Handle employee relations\n- Oversee performance management',
                'salary' => '$90,000 - $120,000',
            ],
            [
                'title' => 'Marketing Specialist',
                'type' => 'full_time',
                'location' => 'Remote',
                'description' => 'We need a creative Marketing Specialist to develop and execute marketing campaigns that drive brand awareness and customer engagement.',
                'requirements' => '- 3+ years of marketing experience\n- Experience with digital marketing platforms\n- Strong analytical skills\n- Excellent written communication',
                'responsibilities' => '- Develop marketing campaigns\n- Manage social media presence\n- Analyze campaign performance\n- Create marketing content',
                'salary' => '$60,000 - $85,000',
            ],
            [
                'title' => 'UX/UI Designer',
                'type' => 'contract',
                'location' => 'Remote',
                'description' => 'Looking for a talented UX/UI Designer to create intuitive and beautiful user experiences for our products.',
                'requirements' => '- 4+ years of UX/UI design experience\n- Proficiency in Figma and Adobe Creative Suite\n- Strong portfolio demonstrating user-centered design\n- Understanding of accessibility standards',
                'responsibilities' => '- Design user interfaces\n- Conduct user research\n- Create wireframes and prototypes\n- Collaborate with development team',
                'salary' => '$70 - $100/hour',
            ],
            [
                'title' => 'Data Analyst Intern',
                'type' => 'internship',
                'location' => 'San Francisco, CA',
                'description' => 'Exciting internship opportunity for a Data Analyst to work with our analytics team and gain hands-on experience.',
                'requirements' => '- Currently pursuing degree in Statistics, Mathematics, or related field\n- Knowledge of SQL and Python\n- Strong analytical thinking\n- Eagerness to learn',
                'responsibilities' => '- Assist with data analysis\n- Create reports and visualizations\n- Support data-driven decision making\n- Learn from experienced analysts',
                'salary' => '$25/hour',
            ],
        ];

        foreach ($jobTemplates as $index => $template) {
            JobPosting::create([
                'department_id' => $departments->random()->id,
                'title' => $template['title'],
                'location' => $template['location'],
                'type' => $template['type'],
                'description' => $template['description'],
                'requirements' => $template['requirements'],
                'responsibilities' => $template['responsibilities'],
                'salary_range' => $template['salary'],
                'positions' => rand(1, 3),
                'posted_date' => now()->subDays(rand(1, 30)),
                'closing_date' => now()->addDays(rand(15, 60)),
                'status' => ['draft', 'published', 'published', 'published', 'closed'][$index],
                'created_by' => $hrUser->id,
            ]);
        }
    }
}
