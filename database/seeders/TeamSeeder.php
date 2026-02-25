<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Team;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        $teams = [
            ['name' => 'Alpha Engineering', 'description' => 'Core backend and infrastructure team responsible for system architecture.', 'department' => 'Engineering', 'lead_name' => 'Sarah Johnson', 'status' => 'active'],
            ['name' => 'Product Design', 'description' => 'UX/UI design team crafting beautiful and intuitive user experiences.', 'department' => 'Design', 'lead_name' => 'Michael Chen', 'status' => 'active'],
            ['name' => 'Growth Marketing', 'description' => 'Data-driven marketing team focused on user acquisition and retention.', 'department' => 'Marketing', 'lead_name' => 'Emma Williams', 'status' => 'active'],
            ['name' => 'Enterprise Sales', 'description' => 'Sales team targeting Fortune 500 companies and enterprise clients.', 'department' => 'Sales', 'lead_name' => 'James Rodriguez', 'status' => 'active'],
            ['name' => 'Platform Operations', 'description' => 'DevOps and cloud infrastructure management team.', 'department' => 'Operations', 'lead_name' => 'Lisa Park', 'status' => 'active'],
            ['name' => 'Mobile Development', 'description' => 'iOS and Android app development team.', 'department' => 'Engineering', 'lead_name' => 'David Kim', 'status' => 'active'],
            ['name' => 'Data Analytics', 'description' => 'Business intelligence and data science team.', 'department' => 'Engineering', 'lead_name' => 'Anna White', 'status' => 'active'],
            ['name' => 'Customer Success', 'description' => 'Ensuring client satisfaction and reducing churn.', 'department' => 'Operations', 'lead_name' => 'Tom Brown', 'status' => 'active'],
            ['name' => 'Finance & Billing', 'description' => 'Financial reporting and subscription billing management.', 'department' => 'Finance', 'lead_name' => 'Rachel Green', 'status' => 'inactive'],
            ['name' => 'HR & Talent', 'description' => 'Recruiting, onboarding, and people operations.', 'department' => 'HR', 'lead_name' => 'Mark Davis', 'status' => 'active'],
        ];

        foreach ($teams as $team) {
            Team::create($team);
        }
    }
}