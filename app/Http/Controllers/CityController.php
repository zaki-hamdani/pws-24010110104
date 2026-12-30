<?php

namespace App\Http\Controllers;

use Dedoc\Scramble\Attributes\QueryParameter;
use Dedoc\Scramble\Attributes\Response;
use App\Models\City;
use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;
use App\Models\Province;
use Illuminate\Http\Request;

class CityController extends Controller
{
    /**
     * Daftar kota/kabupaten
     *
     * Boleh dipakai semua user yang login (admin, operator, user).
     */
    #[QueryParameter('page', description: 'Nomor halaman.', type: 'int', default: 1)]
    public function index()
    {
        return CityResource::collection(City::orderBy('code')->paginate(10));
    }

    /**
     * Daftar kota/kabupaten dalam satu provinsi
     *
     * Boleh dipakai semua user yang login (admin, operator, user).
     */
    #[QueryParameter('page', description: 'Nomor halaman.', type: 'int', default: 1)]
    public function byProvince(Province $province)
    {
        return CityResource::collection(
            $province->cities()->orderBy('code')->paginate(10)
        );
    }

    /**
     * Detail kota/kabupaten
     *
     * Boleh dipakai semua user yang login (admin, operator, user).
     */
    public function show(City $city)
    {
        $city->load('province');

        return new CityResource($city);
    }

    /**
     * Tambah kota/kabupaten
     *
     * Hanya admin dan operator.
     */
    public function store(CityRequest $request)
    {
        $city = City::create($request->validated());

        return (new CityResource($city))->response()->setStatusCode(201);
    }

    /**
     * Ubah kota/kabupaten
     *
     * Hanya admin dan operator.
     */
    public function update(CityRequest $request, City $city)
    {
        $city->update($request->validated());

        return new CityResource($city);
    }

    /**
     * Hapus kota/kabupaten
     *
     * Hanya admin dan operator.
     */
    #[Response(status: 409, description: 'Kota masih memiliki kecamatan.', type: 'array{message: string}')]
    public function destroy(City $city)
    {
        abort_if($city->districts()->exists(), 409, 'City still has districts.');

        $city->delete();

        return response()->noContent();
    }

    /**
     * Pulihkan kota/kabupaten
     *
     * Hanya admin.
     */
    #[Response(status: 404, description: 'Data tidak ditemukan atau tidak sedang terhapus.', type: 'array{message: string}')]
    #[Response(status: 409, description: 'Data induk sudah dihapus.', type: 'array{message: string}')]
    public function restore(int $id)
    {
        // 404 (Data not found.) jika id tidak ada atau datanya tidak sedang terhapus
        $city = City::onlyTrashed()->findOrFail($id);

        // Relasi province() otomatis mengabaikan provinsi yang sudah dihapus
        abort_if($city->province()->doesntExist(), 409, 'Province is deleted.');

        $city->restore();

        return new CityResource($city);
    }
}