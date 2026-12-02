<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Area;
use App\Models\Tractor;
use App\Models\Scan;
use Carbon\Carbon;

class ScanApiController extends Controller
{
    public function storeMarshallingScan(Request $request)
    {
        $request->validate([
            'area' => 'required|string',
            'type' => 'required|string',
            'sequence_no' => 'required|string',
            'production_date' => 'required|string',
            'id_member' => 'nullable',
        ]);

        // Map area name from marshalling to efficiency area name
        $baseAreaMap = [
            'transmisi' => 'TRANSMISI',
            'sub_engine' => 'SUB ENGINE',
            'sub_assy' => 'SUB ASSY',
            'main_line' => 'MAIN LINE',
            'mowcol' => 'MOWER',
            'front_axle' => 'SUB ENGINE',
            'inspeksi' => 'INSPEKSI',
            'line_a' => 'LINE A',
            'line_b' => 'LINE B',
        ];

        $rawArea = strtolower($request->area);
        $baseAreaName = $baseAreaMap[$rawArea] ?? strtoupper($rawArea);
        
        $marshallingAreaName = "MARSHALLING " . $baseAreaName;

        $area = Area::where('Name_Area', $marshallingAreaName)->first();
        if (!$area) {
            return response()->json(['error' => "Area $marshallingAreaName tidak ditemukan."], 404);
        }

        $tractor = Tractor::where('Id_Area', $area->Id_Area)
            ->where('Name_Tractor', $request->type)
            ->first();

        if (!$tractor) {
            return response()->json(['error' => "Traktor tipe {$request->type} tidak ditemukan di area $marshallingAreaName."], 404);
        }

        // Hindari duplikat (opsional, tapi disarankan)
        $exists = Scan::where('Sequence_No_Plan', $request->sequence_no)
            ->where('Production_Date_Plan', $request->production_date)
            ->where('Id_Area', $area->Id_Area)
            ->where('Id_Tractor', $tractor->Id_Tractor)
            ->exists();
            
        if ($exists) {
            return response()->json(['message' => "Scan sudah ada."], 200);
        }

        Scan::create([
            'Id_Area' => $area->Id_Area,
            'Id_Tractor' => $tractor->Id_Tractor,
            'Time_Scan' => Carbon::now(),
            'Assigned_Hour_Scan' => $tractor->Hour_Tractor,
            'Sequence_No_Plan' => $request->sequence_no,
            'Production_Date_Plan' => $request->production_date,
            'Id_Member' => $request->id_member,
            // Nik_Replace or Id_Daily_Job could be set if needed
        ]);

        return response()->json(['success' => true, 'message' => 'Berhasil menyimpan scan marshalling.']);
    }
}
