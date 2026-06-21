<?php

namespace Database\Seeders;

use App\Models\PortalRecord;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = collect([
            ['name' => 'Aisha Khan', 'email' => 'aisha@example.com', 'role' => 'student', 'student_number' => 'ST1001', 'faculty' => 'Information and Communication Technology', 'year_of_study' => 2, 'phone' => '0710001001', 'bio' => 'Second-year student using CampusConnect for study groups, resources, and marketplace posts.'],
            ['name' => 'Lerato Mokoena', 'email' => 'seller@example.com', 'role' => 'student', 'student_number' => 'ST1002', 'faculty' => 'Commerce', 'year_of_study' => 3, 'phone' => '0710001002', 'bio' => 'Student seller for textbooks, electronics, and campus services.'],
            ['name' => 'Campus Security Desk', 'email' => 'security@example.com', 'role' => 'security', 'student_number' => null, 'faculty' => 'Campus Operations', 'year_of_study' => null, 'phone' => '0800000111', 'bio' => 'Security office account for SOS alerts, incident reports, and safety notifications.'],
            ['name' => 'Career Office', 'email' => 'careers@example.com', 'role' => 'staff', 'student_number' => null, 'faculty' => 'Student Support', 'year_of_study' => null, 'phone' => '0120002001', 'bio' => 'Staff account for events, internships, CV clinics, and career guidance.'],
            ['name' => 'Mr Naidoo', 'email' => 'landlord@example.com', 'role' => 'landlord', 'student_number' => null, 'faculty' => null, 'year_of_study' => null, 'phone' => '0720003001', 'bio' => 'Registered landlord for student accommodation listings and booking requests.'],
            ['name' => 'Alumni Office', 'email' => 'alumni@example.com', 'role' => 'alumni', 'student_number' => null, 'faculty' => 'Alumni Relations', 'year_of_study' => null, 'phone' => '0120004001', 'bio' => 'Alumni networking account for mentorship and graduate opportunities.'],
            ['name' => 'Campus Admin', 'email' => 'admin@example.com', 'role' => 'admin', 'student_number' => null, 'faculty' => 'Administration', 'year_of_study' => null, 'phone' => '0120005001', 'bio' => 'System administrator for moderation, analytics, security, and platform settings.'],
        ])->mapWithKeys(function (array $user): array {
            $model = User::updateOrCreate(
                ['email' => $user['email']],
                $user + [
                    'password' => 'password',
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );

            return [$model->email => $model];
        });

        $records = [
            ['aisha@example.com', 'lost-found', 'Lost item', 'Black HP laptop bag', 'Reported missing near the engineering labs. Contains lecture notes and a charger.', 'open', 'Engineering Block', null, null, null, null, null, null, ['claim_check' => 'Describe the sticker on the charger']],
            ['seller@example.com', 'marketplace', 'Textbook', 'Calculus textbook for sale', 'Clean second-year calculus textbook with highlighted examples.', 'open', 'Library entrance', 'Lerato Mokoena', 'seller@example.com', null, null, 280, null, ['condition' => 'Good']],
            ['admin@example.com', 'navigation', 'Lecture venue', 'Find Room B204', 'Venue finder entry for first-year programming lectures.', 'verified', 'Science Building B', null, null, null, null, null, 120, ['floor' => '2', 'faculty' => 'ICT']],
            ['security@example.com', 'safety', 'Emergency contact', 'Campus security control room', 'Primary emergency number for on-campus incidents and escorts.', 'verified', 'Main Gate', 'Security Desk', 'security@example.com', null, null, null, null, ['phone' => '0800 000 111']],
            ['careers@example.com', 'events', 'Workshop', 'CV clinic and interview practice', 'Career office session with QR attendance and reminder support.', 'open', 'Student Centre Hall', 'Career Office', 'careers@example.com', now()->addDays(5), now()->addDays(5)->addHours(2), null, 80, ['qr_attendance' => 'Enabled']],
            ['landlord@example.com', 'accommodation', 'Shared room', 'Two-bedroom student flat share', 'Walking distance from campus with prepaid electricity and Wi-Fi.', 'open', 'Hatfield', 'Mr Naidoo', 'landlord@example.com', null, null, 3600, 1, ['deposit' => 'R3600']],
            ['aisha@example.com', 'forum', 'Academic question', 'Database normalization help', 'Looking for examples of 3NF and BCNF using student registration data.', 'open', 'Online', 'Study Forum', 'forum@example.com', null, null, null, null, ['topic' => 'Databases']],
            ['admin@example.com', 'resources', 'Past paper', 'Networking past papers bundle', 'Uploaded study material for revision with ratings enabled.', 'approved', 'Digital repository', 'Library Assistant', 'resources@example.com', null, null, null, null, ['downloads' => '42']],
            ['aisha@example.com', 'study-groups', 'Group', 'Java exam preparation group', 'Weekly study group for object-oriented programming and past papers.', 'open', 'Lab C12', 'Aisha Khan', 'aisha@example.com', now()->addDays(2), null, null, 8, ['subject' => 'Programming']],
            ['admin@example.com', 'scholarships', 'Bursary', 'STEM bursary applications', 'Eligibility checker entry for students with strong academic results.', 'open', 'Financial Aid Office', 'Financial Aid', 'funding@example.com', now(), now()->addMonths(1), null, null, ['minimum_average' => '70%']],
            ['careers@example.com', 'jobs', 'Internship', 'Junior web support intern', 'Part-time campus opportunity for Laravel and front-end support.', 'open', 'ICT Office', 'HR Desk', 'jobs@example.com', null, null, 120, null, ['hours' => '12 per week']],
            ['admin@example.com', 'library', 'Book reservation', 'Introduction to Algorithms', 'Library catalog record with online reservation and due-date reminder support.', 'verified', 'Main Library', 'Circulation Desk', 'library@example.com', null, null, null, 3, ['call_number' => 'QA76.6']],
            ['alumni@example.com', 'networking', 'Alumni', 'Alumni mentor in data analytics', 'Professional networking profile for mentorship and graduate advice.', 'open', 'Online', 'Alumni Office', 'alumni@example.com', null, null, null, null, ['industry' => 'Data analytics']],
            ['admin@example.com', 'news', 'Faculty news', 'Engineering expo registration opens', 'Faculty news article for project demonstrations and student achievements.', 'approved', 'Engineering Faculty', 'News Desk', 'news@example.com', now(), null, null, null, ['newsletter' => 'Included']],
            ['aisha@example.com', 'productivity', 'Planner', 'Final exam study planner', 'Shared task manager template with goals and Pomodoro sessions.', 'open', 'Online', null, null, null, null, null, null, ['pomodoro' => '25/5']],
            ['admin@example.com', 'analytics', 'Report', 'Resource download statistics', 'Summary record for tracking popular academic resources by module.', 'verified', 'Admin dashboard', null, null, null, null, null, null, ['downloads_this_month' => '318']],
            ['aisha@example.com', 'social', 'Post', 'Welcome week photo thread', 'Student feed post for comments, likes, and resource sharing.', 'open', 'Student Centre', 'Campus Life', 'social@example.com', null, null, null, null, ['likes' => '19']],
            ['admin@example.com', 'ai', 'Assistant', 'AI study planner request', 'AI hub record for timetable generation, assignment help, and career advice.', 'open', 'Online', null, null, null, null, null, null, ['tool' => 'Study planner']],
            ['aisha@example.com', 'cloud', 'File share', 'Group assignment shared folder', 'Cloud file storage entry with sharing and version tracking.', 'open', 'Cloud drive', 'Project Team', 'team@example.com', null, null, null, null, ['version' => '1.0']],
            ['admin@example.com', 'security', 'Account security', 'Two-factor email OTP enabled', 'Security center record for OTP verification, login history, and activity logs.', 'verified', 'Account settings', null, null, null, null, null, null, ['lockout_policy' => '5 failed attempts']],
        ];

        foreach ($records as [$ownerEmail, $module, $category, $title, $description, $status, $location, $contactName, $contactEmail, $startsAt, $endsAt, $price, $capacity, $metadata]) {
            PortalRecord::updateOrCreate([
                'module' => $module,
                'title' => $title,
            ], [
                'user_id' => $users[$ownerEmail]?->id,
                'module' => $module,
                'category' => $category,
                'title' => $title,
                'description' => $description,
                'status' => $status,
                'location' => $location,
                'contact_name' => $contactName,
                'contact_email' => $contactEmail,
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'price' => $price,
                'capacity' => $capacity,
                'metadata' => $metadata,
            ]);
        }
    }
}
