<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SetupMarshallingAreas extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:setup-marshalling-areas';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $baseAreas = ["MOWER","TRANSMISI","LINE A","LINE B","MAIN LINE","SUB ENGINE","SUB ASSY","INSPEKSI"];

        foreach ($baseAreas as $baseAreaName) {
            $marshallingAreaName = "MARSHALLING " . $baseAreaName;

            // 1. Create or get Area
            $area = \App\Models\Area::firstOrCreate(
                ['Name_Area' => $marshallingAreaName],
                ['Password_Area' => '']
            );
            $this->info("Area ensured: $marshallingAreaName (ID: {$area->Id_Area})");

            // 2. Get tractors from base area
            $baseArea = \App\Models\Area::where('Name_Area', $baseAreaName)->first();
            if ($baseArea) {
                $baseTractors = \App\Models\Tractor::where('Id_Area', $baseArea->Id_Area)->get();
                foreach ($baseTractors as $baseTractor) {
                    \App\Models\Tractor::firstOrCreate(
                        [
                            'Name_Tractor' => $baseTractor->Name_Tractor,
                            'Id_Area' => $area->Id_Area,
                        ],
                        [
                            'Group_Tractor' => $baseTractor->Group_Tractor,
                            'Hour_Tractor' => $baseTractor->Hour_Tractor,
                        ]
                    );
                    $this->info("  - Tractor ensured: {$baseTractor->Name_Tractor}");
                }
            }
        }
        $this->info('Marshalling areas setup completed.');
    }
}
