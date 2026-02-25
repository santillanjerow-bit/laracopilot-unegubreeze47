<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;
use App\Models\Project;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $projectIds = Project::pluck('id')->toArray();
        $members = ['Alice Thompson', 'Bob Martinez', 'Carol White', 'Dan Lee', 'Eve Clark', 'Frank Hall', 'Grace Wilson', 'Henry Adams'];

        $tasks = [
            ['title' => 'Set up GraphQL schema definitions', 'description' => 'Define all GraphQL types, queries, mutations, and subscriptions for the new API.', 'status' => 'completed', 'priority' => 'critical', 'due_date' => '2024-02-15', 'estimated_hours' => 16, 'assigned_to' => 'Alice Thompson'],
            ['title' => 'Implement JWT authentication middleware', 'description' => 'Build secure JWT-based authentication with refresh token rotation strategy.', 'status' => 'completed', 'priority' => 'critical', 'due_date' => '2024-02-20', 'estimated_hours' => 12, 'assigned_to' => 'Bob Martinez'],
            ['title' => 'Design new mobile navigation patterns', 'description' => 'Create wireframes and high-fidelity mockups for the bottom navigation and tab structure.', 'status' => 'in_progress', 'priority' => 'high', 'due_date' => '2024-03-10', 'estimated_hours' => 20, 'assigned_to' => 'Carol White'],
            ['title' => 'Build onboarding flow screens', 'description' => 'Design and prototype the user onboarding experience with 5-step guided setup.', 'status' => 'in_progress', 'priority' => 'high', 'due_date' => '2024-03-15', 'estimated_hours' => 24, 'assigned_to' => 'Dan Lee'],
            ['title' => 'Customer portal UI wireframes', 'description' => 'Create comprehensive wireframes for all 12 pages of the new customer portal.', 'status' => 'pending', 'priority' => 'high', 'due_date' => '2024-04-01', 'estimated_hours' => 30, 'assigned_to' => 'Eve Clark'],
            ['title' => 'Train ML model for search ranking', 'description' => 'Train and evaluate the initial search relevance model using historical click-through data.', 'status' => 'in_progress', 'priority' => 'medium', 'due_date' => '2024-03-30', 'estimated_hours' => 40, 'assigned_to' => 'Frank Hall'],
            ['title' => 'Write API endpoint unit tests', 'description' => 'Achieve 90%+ test coverage for all new API endpoints using PHPUnit.', 'status' => 'in_progress', 'priority' => 'medium', 'due_date' => '2024-03-20', 'estimated_hours' => 18, 'assigned_to' => 'Grace Wilson'],
            ['title' => 'Security penetration testing', 'description' => 'Commission and review third-party penetration test findings and remediation plan.', 'status' => 'review', 'priority' => 'critical', 'due_date' => '2024-03-05', 'estimated_hours' => 8, 'assigned_to' => 'Henry Adams'],
            ['title' => 'Configure Stripe webhook handlers', 'description' => 'Implement robust Stripe webhook handlers for all payment lifecycle events.', 'status' => 'pending', 'priority' => 'high', 'due_date' => '2024-04-15', 'estimated_hours' => 14, 'assigned_to' => 'Alice Thompson'],
            ['title' => 'Set up CI/CD pipeline for mobile', 'description' => 'Configure automated build and deployment pipeline using GitHub Actions and Fastlane.', 'status' => 'in_progress', 'priority' => 'medium', 'due_date' => '2024-03-25', 'estimated_hours' => 10, 'assigned_to' => 'Bob Martinez'],
            ['title' => 'Database query optimization audit', 'description' => 'Identify and fix N+1 queries, add missing indexes, and optimize slow query log entries.', 'status' => 'review', 'priority' => 'high', 'due_date' => '2024-03-12', 'estimated_hours' => 16, 'assigned_to' => 'Carol White'],
            ['title' => 'Write technical documentation', 'description' => 'Create comprehensive API documentation using OpenAPI 3.0 spec with Postman collection.', 'status' => 'pending', 'priority' => 'low', 'due_date' => '2024-05-01', 'estimated_hours' => 20, 'assigned_to' => 'Dan Lee'],
            ['title' => 'Implement rate limiting rules', 'description' => 'Configure tier-based API rate limiting with Redis for all public and authenticated endpoints.', 'status' => 'completed', 'priority' => 'high', 'due_date' => '2024-02-28', 'estimated_hours' => 8, 'assigned_to' => 'Eve Clark'],
            ['title' => 'Set up error monitoring with Sentry', 'description' => 'Integrate Sentry error tracking across all environments with proper alerting rules.', 'status' => 'completed', 'priority' => 'medium', 'due_date' => '2024-02-10', 'estimated_hours' => 6, 'assigned_to' => 'Frank Hall'],
            ['title' => 'Design email notification templates', 'description' => 'Create responsive HTML email templates for all 8 transactional notification types.', 'status' => 'pending', 'priority' => 'medium', 'due_date' => '2024-04-20', 'estimated_hours' => 12, 'assigned_to' => 'Grace Wilson'],
            ['title' => 'GDPR data export functionality', 'description' => 'Build user data export feature in compliance with GDPR Article 20 data portability rights.', 'status' => 'pending', 'priority' => 'high', 'due_date' => '2024-04-30', 'estimated_hours' => 22, 'assigned_to' => 'Henry Adams'],
            ['title' => 'Optimize image compression pipeline', 'description' => 'Implement automatic WebP conversion and responsive image srcset generation on upload.', 'status' => 'in_progress', 'priority' => 'low', 'due_date' => '2024-03-28', 'estimated_hours' => 10, 'assigned_to' => 'Alice Thompson'],
            ['title' => 'Load test new API endpoints', 'description' => 'Run load tests simulating 10,000 concurrent users to validate performance benchmarks.', 'status' => 'pending', 'priority' => 'high', 'due_date' => '2024-04-10', 'estimated_hours' => 14, 'assigned_to' => 'Bob Martinez'],
        ];

        foreach ($tasks as $index => $task) {
            Task::create(array_merge($task, [
                'project_id' => $projectIds[$index % count($projectIds)],
            ]));
        }
    }
}