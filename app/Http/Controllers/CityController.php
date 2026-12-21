<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;
use App\Models\Province;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index()
    {
        return CityResource::collection(City::orderBy('code')->paginate(10));
    }

    public function byProvince(Province $province)
    {
        return CityResource::collection(
            $province->cities()->orderBy('code')->paginate(10)
        );
    }

    public function show(City $city)
    {
        $city->load('province');

        return new CityResource($city);
    }

    public function store(CityRequest $request)
    {
        $city = City::create($request->validated());

        return (new CityResource($city))->response()->setStatusCode(201);
    }

    public function update(CityRequest $request, City $city)
    {
        $city->update($request->validated());

        return new CityResource($city);
    }

    public function destroy(City $city)
    {
        abort_if($city->districts()->exists(), 409, 'City still has districts.');

        $city->delete();

        return response()->noContent();
    }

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