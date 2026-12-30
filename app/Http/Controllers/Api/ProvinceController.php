<?php

namespace App\Http\Controllers\Api;

use Dedoc\Scramble\Attributes\Response;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProvinceResource;
use App\Models\Province;
use App\Http\Requests\ProvinceRequest;

class ProvinceController extends Controller
{
    /**
     * Daftar provinsi
     *
     * Boleh dipakai semua user yang login (admin, operator, user).
     */
    public function index()
    {
        return ProvinceResource::collection(Province::orderBy('code')->paginate(10));
    }

    /**
     * Tambah provinsi
     *
     * Hanya admin.
     */
    public function store(ProvinceRequest $request)
    {
        $province = Province::create($request->validated());
        return (new ProvinceResource($province))->response()->setStatusCode(201);
    }

    /**
     * Detail provinsi
     *
     * Boleh dipakai semua user yang login (admin, operator, user).
     */
    public function show(Province $province)
    {
        return new ProvinceResource($province);
    }

    /**
     * Ubah provinsi
     *
     * Hanya admin.
     */
    public function update(ProvinceRequest $request, Province $province)
    {
        $province->update($request->validated());
        return new ProvinceResource($province);   
    }

    /**
     * Hapus provinsi
     *
     * Hanya admin.
     */
    #[Response(status: 409, description: 'Provinsi masih memiliki kota.', type: 'array{message: string}')]
    public function destroy(Province $province)
    {
        abort_if($province->cities()->exists(), 409, 'Province still has cities.');

        $province->delete();

        return response()->noContent();
    }
}