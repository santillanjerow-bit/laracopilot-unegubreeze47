<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Team;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Pre-made Admin Account
        User::create([
            'name' => 'System Administrator',
            'email' => 'admin@system.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);

        // Pre-made Manager Accounts
        User::create([
            'name' => 'John Manager',
            'email' => 'manager@system.com',
            'password' => Hash::make('manager123'),
            'role' => 'manager'
        ]);

        User::create([
            'name' => 'Sarah Williams',
            'email' => 'sarah@system.com',
            'password' => Hash::make('manager123'),
            'role' => 'manager'
        ]);

        // Sample Users
        $users = [
            ['name' => 'Alice Johnson', 'email' => 'alice@system.com', 'password' => Hash::make('user123'), 'role' => 'user'],
            ['name' => 'Bob Smith', 'email' => 'bob@system.com', 'password' => Hash::make('user123'), 'role' => 'user'],
            ['name' => 'Carol Davis', 'email' => 'carol@system.com', 'password' => Hash::make('user123'), 'role' => 'user'],
            ['name' => 'David Lee', 'email' => 'david@system.com', 'password' => Hash::make('user123'), 'role' => 'user'],
            ['name' => 'Emma Brown', 'email' => 'emma@system.com', 'password' => Hash::make('user123'), 'role' => 'user'],
        ];
        foreach ($users as $userData) {
            User::create($userData);
        }

        // Sample Teams
        $teams = [
            ['name' => 'Development Team', 'description' => 'Core software development team responsible for building features'],
            ['name' => 'Design Team', 'description' => 'UI/UX design team responsible for user interface and experience'],
            ['name' => 'QA Team', 'description' => 'Quality assurance team responsible for testing and bug reporting'],
            ['name' => 'DevOps Team', 'description' => 'Infrastructure and deployment management team'],
        ];
        foreach ($teams as $teamData) {
            Team::create($teamData);
        }

        // Sample Projects
        $projects = [
            ['name' => 'Website Redesign', 'description' => 'Complete overhaul of the company website with modern design', 'status' => 'active', 'deadline' => '2025-06-30'],
            ['name' => 'Mobile App Development', 'description' => 'Building iOS and Android mobile applications for clients', 'status' => 'active', 'deadline' => '2025-08-15'],
            ['name' => 'Database Migration', 'description' => 'Migrating legacy database to modern cloud infrastructure', 'status' => 'in_progress', 'deadline' => '2025-04-30'],
            ['name' => 'API Integration', 'description' => 'Integrating third-party APIs for payment and notifications', 'status' => 'active', 'deadline' => '2025-05-20'],
            ['name' => 'Security Audit', 'description' => 'Comprehensive security audit and vulnerability assessment', 'status' => 'completed', 'deadline' => '2025-02-28'],
        ];
        foreach ($projects as $projectData) {
            Project::create($projectData);
        }

        // Sample Tasks
        $allUsers = User::where('role', 'user')->get();
        $allProjects = Project::all();
        $taskData = [
            ['title' => 'Design homepage mockup', 'description' => 'Create wireframes and mockups for the new homepage design', 'project_id' => 1, 'status' => 'completed', 'priority' => 'high', 'due_date' => '2025-03-10'],
            ['title' => 'Develop navigation component', 'description' => 'Build responsive navigation bar with mobile menu', 'project_id' => 1, 'status' => 'in_progress', 'priority' => 'high', 'due_date' => '2025-03-20'],
            ['title' => 'Setup React Native project', 'description' => 'Initialize React Native project with required dependencies', 'project_id' => 2, 'status' => 'completed', 'priority' => 'high', 'due_date' => '2025-03-05'],
            ['title' => 'Build user authentication screens', 'description' => 'Login, register, and forgot password screens for mobile', 'project_id' => 2, 'status' => 'in_progress', 'priority' => 'high', 'due_date' => '2025-04-01'],
            ['title' => 'Analyze existing database schema', 'description' => 'Document current database structure and relationships', 'project_id' => 3, 'status' => 'completed', 'priority' => 'medium', 'due_date' => '2025-02-20'],
            ['title' => 'Write migration scripts', 'description' => 'Create SQL scripts for data migration to new schema', 'project_id' => 3, 'status' => 'pending', 'priority' => 'high', 'due_date' => '2025-04-10'],
            ['title' => 'Integrate Stripe payment API', 'description' => 'Add Stripe payment gateway for subscription billing', 'project_id' => 4, 'status' => 'in_progress', 'priority' => 'high', 'due_date' => '2025-04-15'],
            ['title' => 'Setup email notification system', 'description' => 'Configure SendGrid for transactional email notifications', 'project_id' => 4, 'status' => 'pending', 'priority' => 'medium', 'due_date' => '2025-05-01'],
            ['title' => 'Penetration testing', 'description' => 'Conduct penetration testing on all API endpoints', 'project_id' => 5, 'status' => 'completed', 'priority' => 'high', 'due_date' => '2025-02-15'],
            ['title' => 'Fix SQL injection vulnerabilities', 'description' => 'Patch discovered SQL injection points in the codebase', 'project_id' => 5, 'status' => 'completed', 'priority' => 'high', 'due_date' => '2025-02-25'],
        ];

        $userIds = $allUsers->pluck('id')->toArray();
        foreach ($taskData as $index => $task) {
            $task['assigned_to'] = !empty($userIds) ? $userIds[$index % count($userIds)] : null;
            Task::create($task);
        }
    }
}