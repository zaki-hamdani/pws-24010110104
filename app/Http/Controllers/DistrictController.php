<?php

namespace App\Http\Controllers;

use Dedoc\Scramble\Attributes\QueryParameter;
use Dedoc\Scramble\Attributes\Response;
use App\Http\Requests\DistrictRequest;
use App\Http\Resources\DistrictResource;
use App\Models\City;
use App\Models\District;

class DistrictController extends Controller
{
    /**
     * Daftar kecamatan
     *
     * Boleh dipakai semua user yang login (admin, operator, user).
     */
    #[QueryParameter('page', description: 'Nomor halaman.', type: 'int', default: 1)]
    public function index()
    {
        return DistrictResource::collection(District::orderBy('code')->paginate(10));
    }

    /**
     * Daftar kecamatan dalam satu kota
     *
     * Boleh dipakai semua user yang login (admin, operator, user).
     */
    #[QueryParameter('page', description: 'Nomor halaman.', type: 'int', default: 1)]
    public function byCity(City $city)
    {
        return DistrictResource::collection(
            $city->districts()->orderBy('code')->paginate(10)
        );
    }

    /**
     * Detail kecamatan
     *
     * Boleh dipakai semua user yang login (admin, operator, user).
     */
    public function show(District $district)
    {
        $district->load('city');

        return new DistrictResource($district);
    }

    /**
     * Tambah kecamatan
     *
     * Hanya admin dan operator.
     */
    public function store(DistrictRequest $request)
    {
        $district = District::create($request->validated());

        return (new DistrictResource($district))->response()->setStatusCode(201);
    }

    /**
     * Ubah kecamatan
     *
     * Hanya admin dan operator.
     */
    public function update(DistrictRequest $request, District $district)
    {
        $district->update($request->validated());

        return new DistrictResource($district);
    }

    /**
     * Hapus kecamatan
     *
     * Hanya admin dan operator.
     */
    public function destroy(District $district)
    {
        $district->delete();

        return response()->noContent();
    }

    /**
     * Pulihkan kecamatan
     *
     * Hanya admin.
     */
    #[Response(status: 404, description: 'Data tidak ditemukan atau tidak sedang terhapus.', type: 'array{message: string}')]
    #[Response(status: 409, description: 'Data induk sudah dihapus.', type: 'array{message: string}')]
    public function restore(int $id)
    {
        $district = District::onlyTrashed()->findOrFail($id);

        abort_if($district->city()->doesntExist(), 409, 'City is deleted.');

        $district->restore();

        return new DistrictResource($district);
    }
}