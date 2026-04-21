<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\Project;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $client = [
            ['name_client' => 'PT SoftwareOne',
            'contact' => '0878898783',
            'lokasi' => 'Jakarta',
            'email' => 'sawo@company.com'],
            ['name_client' => 'PT Ramsol',
            'contact' => '09888978311',
            'lokasi' => 'Surabaya',
            'email' => 'ramsol@company.com'],
            ['name_client' => 'PT Eikon',
            'contact' => '09888978311',
            'lokasi' => 'Bandung',
            'email' => 'eikon@company.com'],
            
        ];
        foreach ($client as $c) {
            $c = Client::create($c);
        }

        $project = [
            ['client_id' => '1',
            'title_project' => 'Jaringan Gas',
            'code_project' => 'NK-P-230XX',
            'project_manager' => 'Sheilla',
            'start_date' => '2023-09-23',
            'end_date' => '2023-12-30',
            'contract_value' => '234560000',
            'lokasi' => 'Jakarta Barat',
            'status' => 'On Going'],
            ['client_id' => '2',
            'title_project' => 'Asanti SOR II',
            'code_project' => 'NK-PS-230XX',
            'project_manager' => 'Sheilla',
            'start_date' => '2023-09-23',
            'end_date' => '2023-12-30',
            'contract_value' => '234560000',
            'lokasi' => 'Jakarta Barat',
            'status' => 'On Going'],
            ['client_id' => '2',
            'title_project' => 'Asanti SOR III',
            'code_project' => 'NK-S-220XX',
            'project_manager' => 'Sheilla',
            'start_date' => '2023-09-23',
            'end_date' => '2023-12-30',
            'contract_value' => '234560000',
            'lokasi' => 'Jakarta Barat',
            'status' => 'Proposal'],
        ];
        foreach ($project as $p) {
            $p = Project::create($p);
        }
    }
}
