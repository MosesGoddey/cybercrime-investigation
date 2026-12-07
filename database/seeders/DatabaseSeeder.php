<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\CyberCase;
use App\Models\Evidence;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'DSP Adamu Ibrahim',
            'email' => 'adamu.ibrahim@kogi.gov.ng',
            'badge_number' => 'KG-ADM-001',
            'password' => Hash::make('password'),
            'role' => 'Administrator',
            'status' => 'Active',
        ]);

        $users = [
            ['name' => 'Insp. Fatima Bello', 'email' => 'fatima.bello@kogi.gov.ng', 'badge_number' => 'KG-INV-002', 'role' => 'Investigator'],
            ['name' => 'Sgt. James Okoye', 'email' => 'james.okoye@kogi.gov.ng', 'badge_number' => 'KG-INV-003', 'role' => 'Investigator'],
            ['name' => 'Cpl. Aisha Musa', 'email' => 'aisha.musa@kogi.gov.ng', 'badge_number' => 'KG-ANL-004', 'role' => 'Analyst'],
            ['name' => 'ACP Dele Adeyemi', 'email' => 'dele.adeyemi@kogi.gov.ng', 'badge_number' => 'KG-SUP-005', 'role' => 'Supervisor'],
        ];

        $createdUsers = [];
        foreach ($users as $userData) {
            $createdUsers[] = User::create(array_merge($userData, [
                'password' => Hash::make('password'),
                'status' => 'Active',
            ]));
        }

        $cases = [
            ['case_number' => 'KG-2025-001', 'title' => 'Online Banking Fraud - GTB Customer', 'type' => 'Fraud', 'status' => 'Closed', 'assigned_to' => $createdUsers[0]->id, 'date_reported' => '2025-01-10', 'description' => 'A GTB customer reported unauthorized transfers totaling ₦2.5 million from their account via phishing link.'],
            ['case_number' => 'KG-2025-002', 'title' => 'Social Media Impersonation', 'type' => 'Identity Theft', 'status' => 'Ongoing', 'assigned_to' => $createdUsers[1]->id, 'date_reported' => '2025-02-14', 'description' => 'Victim reports someone created a fake Facebook profile using their identity to defraud friends.'],
            ['case_number' => 'KG-2025-003', 'title' => 'Corporate Email Hacking', 'type' => 'Hacking', 'status' => 'Open', 'assigned_to' => $createdUsers[0]->id, 'date_reported' => '2025-03-05', 'description' => 'A Lokoja-based company reports unauthorized access to their corporate email system.'],
            ['case_number' => 'KG-2025-004', 'title' => 'Phishing Attack on State Workers', 'type' => 'Phishing', 'status' => 'Ongoing', 'assigned_to' => $createdUsers[2]->id, 'date_reported' => '2025-03-20', 'description' => 'Multiple state civil servants received phishing emails purporting to be from the State Treasury.'],
            ['case_number' => 'KG-2025-005', 'title' => 'Ransomware at Kogi Poly', 'type' => 'Ransomware', 'status' => 'Open', 'assigned_to' => $createdUsers[1]->id, 'date_reported' => '2025-04-01', 'description' => 'Kogi State Polytechnic server systems encrypted with ransomware demanding $5,000 in Bitcoin.'],
            ['case_number' => 'KG-2025-006', 'title' => 'Cyberbullying – Secondary School Student', 'type' => 'Cyberbullying', 'status' => 'Closed', 'assigned_to' => $createdUsers[2]->id, 'date_reported' => '2025-04-15', 'description' => 'A secondary school student in Anyigba reports sustained online harassment via WhatsApp.'],
            ['case_number' => 'KG-2025-007', 'title' => 'NIMC Data Breach Complaint', 'type' => 'Data Breach', 'status' => 'Open', 'assigned_to' => $createdUsers[0]->id, 'date_reported' => '2025-05-02', 'description' => 'Complaint that personal NIN data was accessed and sold without authorization.'],
        ];

        $createdCases = [];
        foreach ($cases as $caseData) {
            $createdCases[] = CyberCase::create($caseData);
        }

        $evidenceData = [
            ['evidence_id' => 'EV-2025-001', 'case_id' => $createdCases[0]->id, 'type' => 'Document', 'description' => 'Bank transaction statement showing unauthorized transfers', 'file_name' => 'bank_statement.pdf', 'sha256_hash' => 'a3f8d1c2b4e5f6a7b8c9d0e1f2a3b4c5d6e7f8a9b0c1d2e3f4a5b6c7d8e9f0a1', 'uploaded_by' => $createdUsers[0]->id],
            ['evidence_id' => 'EV-2025-002', 'case_id' => $createdCases[0]->id, 'type' => 'Image', 'description' => 'Screenshot of phishing link received by victim', 'file_name' => 'phishing_screenshot.png', 'sha256_hash' => 'b4e5f6a7b8c9d0e1f2a3b4c5d6e7f8a9b0c1d2e3f4a5b6c7d8e9f0a1b2c3d4e5', 'uploaded_by' => $createdUsers[0]->id],
            ['evidence_id' => 'EV-2025-003', 'case_id' => $createdCases[1]->id, 'type' => 'Image', 'description' => 'Screenshot of fake Facebook profile', 'file_name' => 'fake_profile.png', 'sha256_hash' => 'c5d6e7f8a9b0c1d2e3f4a5b6c7d8e9f0a1b2c3d4e5f6a7b8c9d0e1f2a3b4c5d6', 'uploaded_by' => $createdUsers[1]->id],
            ['evidence_id' => 'EV-2025-004', 'case_id' => $createdCases[2]->id, 'type' => 'Log', 'description' => 'Server access logs showing unauthorized login attempts', 'file_name' => 'access.log', 'sha256_hash' => 'd6e7f8a9b0c1d2e3f4a5b6c7d8e9f0a1b2c3d4e5f6a7b8c9d0e1f2a3b4c5d6e7', 'uploaded_by' => $createdUsers[0]->id],
            ['evidence_id' => 'EV-2025-005', 'case_id' => $createdCases[3]->id, 'type' => 'Document', 'description' => 'Copy of phishing email with headers', 'file_name' => 'phishing_email.pdf', 'sha256_hash' => 'e7f8a9b0c1d2e3f4a5b6c7d8e9f0a1b2c3d4e5f6a7b8c9d0e1f2a3b4c5d6e7f8', 'uploaded_by' => $createdUsers[2]->id],
        ];

        $createdEvidence = [];
        foreach ($evidenceData as $ev) {
            $createdEvidence[] = Evidence::create($ev);
        }

        $reportData = [
            ['report_id' => 'RPT-2025-001', 'case_id' => $createdCases[0]->id, 'generated_by' => $admin->id],
            ['report_id' => 'RPT-2025-002', 'case_id' => $createdCases[5]->id, 'generated_by' => $createdUsers[2]->id],
        ];

        $createdReports = [];
        foreach ($reportData as $rpt) {
            $createdReports[] = Report::create($rpt);
        }

        $logs = [
            ['log_id' => 'LOG-001', 'user_id' => $admin->id, 'action' => 'Login', 'details' => 'Administrator logged in'],
            ['log_id' => 'LOG-002', 'user_id' => $createdUsers[0]->id, 'action' => 'Case Registered', 'details' => 'Registered case KG-2025-001'],
            ['log_id' => 'LOG-003', 'user_id' => $createdUsers[0]->id, 'action' => 'Evidence Uploaded', 'details' => 'Uploaded EV-2025-001 for case KG-2025-001'],
            ['log_id' => 'LOG-004', 'user_id' => $createdUsers[1]->id, 'action' => 'Case Registered', 'details' => 'Registered case KG-2025-002'],
            ['log_id' => 'LOG-005', 'user_id' => $admin->id, 'action' => 'Case Closed', 'details' => 'Closed case KG-2025-001'],
            ['log_id' => 'LOG-006', 'user_id' => $admin->id, 'action' => 'Report Generated', 'details' => 'Generated report RPT-2025-001'],
            ['log_id' => 'LOG-007', 'user_id' => $admin->id, 'action' => 'User Created', 'details' => 'Created user Insp. Fatima Bello'],
        ];

        foreach ($logs as $log) {
            ActivityLog::create($log);
        }
    }
}
