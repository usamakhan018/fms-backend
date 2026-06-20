<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoomTypeRequest;
use App\Http\Requests\UpdateRoomTypeRequest;
use App\Http\Resources\RoomTypeResource;
use App\Models\RoomType;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RoomTypeController extends Controller
{
    public function index()
    {
        $room_types = RoomType::query();
        if (request()->has('query')) {
            $query = request()->input('query');
            $room_types = $room_types
                ->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($query) . '%'])
                ->orderBy('id', 'desc')
                ->get();
        } else {
            $room_types = $room_types->orderBy('id', 'desc')->paginate(8);
        }
        return sendResponse("Room Types reterived successfully.", new RoomTypeResource($room_types), []);
    }

    public function store(StoreRoomTypeRequest $request)
    {
        $request->validated();
        try {
            $room_type = RoomType::create($request->all());
        } catch (QueryException $e) {
            return sendResponse("Error Occured.", [], [$e->getMessage()], 422);
        }
        return sendResponse("Room Type created successfully.", new RoomTypeResource($room_type));
    }

    public function update(UpdateRoomTypeRequest $request)
    {
        $request->validated();
        Log::info($request->id);
        try {
            $room_type = RoomType::find($request->id);
            $room_type->update($request->all());
        } catch (QueryException $e) {
            return sendResponse("Error Occured.", [], [$e->getMessage()], 422);
        }
        return sendResponse("Room Type updated successfully.", new RoomTypeResource($room_type));
    }

    public function delete(Request $request)
    {
        try {
            RoomType::where('id', $request->id)->delete();
        } catch (QueryException $e) {
            return sendResponse("Error Occured.", [], [$e->getMessage()], 422);
        }
        return sendResponse("Room Type deleted successfully.", []);
    }

    public function all()
    {
        return sendResponse("Room Types", new RoomTypeResource(RoomType::all()));
    }
}
