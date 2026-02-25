<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Team;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $teamIds = Team::pluck('id')->toArray();

        $projects = [
            ['name' => 'Next-Gen API Platform', 'description' => 'Rebuild the core API infrastructure with GraphQL and microservices architecture for improved scalability.', 'status' => 'active', 'priority' => 'critical', 'start_date' => '2024-01-15', 'end_date' => '2024-08-30', 'budget' => 120000],
            ['name' => 'Mobile App Redesign', 'description' => 'Complete redesign of iOS and Android applications with new design system and improved performance.', 'status' => 'active', 'priority' => 'high', 'start_date' => '2024-02-01', 'end_date' => '2024-07-15', 'budget' => 85000],
            ['name' => 'Customer Portal v2', 'description' => 'New self-service customer portal with advanced analytics dashboards and account management features.', 'status' => 'planning', 'priority' => 'high', 'start_date' => '2024-03-01', 'end_date' => '2024-09-30', 'budget' => 65000],
            ['name' => 'AI-Powered Search', 'description' => 'Integrate machine learning models to improve product search relevance and recommendations.', 'status' => 'active', 'priority' => 'medium', 'start_date' => '2024-01-20', 'end_date' => '2024-06-30', 'budget' => 45000],
            ['name' => 'Global CDN Rollout', 'description' => 'Deploy content delivery network across 15 global regions to reduce latency for international users.', 'status' => 'completed', 'priority' => 'high', 'start_date' => '2023-10-01', 'end_date' => '2024-01-31', 'budget' => 30000],
            ['name' => 'Marketing Automation Suite', 'description' => 'Build an in-house marketing automation platform for email campaigns, segmentation, and analytics.', 'status' => 'on_hold', 'priority' => 'medium', 'start_date' => '2024-04-01', 'end_date' => '2024-11-30', 'budget' => 55000],
            ['name' => 'Security Compliance Audit', 'description' => 'SOC 2 Type II compliance implementation and third-party security audit preparation.', 'status' => 'active', 'priority' => 'critical', 'start_date' => '2024-01-01', 'end_date' => '2024-05-30', 'budget' => 40000],
            ['name' => 'Data Warehouse Migration', 'description' => 'Migrate legacy data warehouse to Snowflake for improved query performance and cost reduction.', 'status' => 'planning', 'priority' => 'medium', 'start_date' => '2024-05-01', 'end_date' => '2024-12-31', 'budget' => 75000],
            ['name' => 'Payment Gateway Integration', 'description' => 'Add support for additional payment methods including crypto, buy-now-pay-later, and regional gateways.', 'status' => 'active', 'priority' => 'high', 'start_date' => '2024-02-15', 'end_date' => '2024-06-15', 'budget' => 35000],
            ['name' => 'Internal HR Portal', 'description' => 'Build employee self-service portal for leave management, payroll, and performance reviews.', 'status' => 'planning', 'priority' => 'low', 'start_date' => '2024-06-01', 'end_date' => '2024-12-31', 'budget' => 20000],
            ['name' => 'Real-time Notifications', 'description' => 'Implement WebSocket-based real-time notification system across web and mobile platforms.', 'status' => 'active', 'priority' => 'medium', 'start_date' => '2024-02-01', 'end_date' => '2024-05-15', 'budget' => 25000],
            ['name' => 'Enterprise SSO Integration', 'description' => 'SAML 2.0 and OAuth 2.0 SSO integration for enterprise customers using Okta, Azure AD, and Google Workspace.', 'status' => 'completed', 'priority' => 'high', 'start_date' => '2023-11-01', 'end_date' => '2024-02-28', 'budget' => 30000],
        ];

        foreach ($projects as $index => $project) {
            Project::create(array_merge($project, [
                'team_id' => $teamIds[$index % count($teamIds)],
            ]));
        }
    }
}