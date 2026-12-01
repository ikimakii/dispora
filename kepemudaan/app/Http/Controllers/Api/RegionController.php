<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Village;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RegionController extends Controller
{
    /**
     * GET /api/v1/districts
     * Mengembalikan daftar seluruh kecamatan aktif di Kabupaten Muara Enim (kode resmi Kemendagri).
     */
    public function districts(): JsonResponse
    {
        $districts = District::where('is_active', true)
            ->withCount(['villages' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('name')
            ->get(['id', 'code', 'name'])
            ->map(fn (District $d) => [
                'id'             => $d->id,
                'code'           => $d->code,
                'name'           => $d->name,
                'villages_count' => $d->villages_count,
            ])
            ->values()
            ->all();

        return response()->json($districts);
    }

    /**
     * GET /api/villages?district_id={id}
     * Mengembalikan daftar desa/kelurahan aktif berdasarkan kecamatan untuk dropdown bertingkat.
     */
    public function villages(Request $request): JsonResponse
    {
        $districtId = $request->integer('district_id');

        if ($districtId <= 0) {
            return response()->json([]);
        }

        return response()->json($this->formatVillages($districtId));
    }

    /**
     * GET /api/v1/districts/{district}/villages
     * Alias RESTful untuk mengambil desa/kelurahan berdasarkan ID kecamatan.
     */
    public function villagesByDistrict(District $district): JsonResponse
    {
        return response()->json($this->formatVillages($district->id));
    }

    /**
     * Format daftar desa/kelurahan aktif dalam satu kecamatan.
     */
    private function formatVillages(int $districtId): array
    {
        return Village::where('district_id', $districtId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'district_id', 'code', 'name', 'type'])
            ->map(fn (Village $v) => [
                'id'          => $v->id,
                'district_id' => $v->district_id,
                'code'        => $v->code,
                'type'        => $v->type,
                'name'        => ($v->type === 'kelurahan' ? 'Kel. ' : 'Desa ') . $v->name,
                'raw_name'    => $v->name,
            ])
            ->values()
            ->all();
    }
}

