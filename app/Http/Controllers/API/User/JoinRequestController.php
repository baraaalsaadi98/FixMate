<?php

namespace App\Http\Controllers\Api\User;

use App\Enums\Status\JoinRequestStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\JoinRequest\StoreJoinRequest;
use App\Http\Resources\JoinRequestResource;
use App\Services\JoinRequestService;

class JoinRequestController extends Controller
{
    public function __construct(private JoinRequestService $service) {}

    public function store(StoreJoinRequest $request)
    { $data=$request->validated();
        // [
    $user_id = auth()->id();
    $name= auth()->user()->name;
    $phone = auth()->user()->phone;

    // 'shop_name'  => $request->shop_name,
    // 'category_id'=> $request->category_id,
    // 'subcategory_id' => $request->subcategory_id,
    // 'state_id'       => $request->state_id,
    // 'city_id'        => $request->city_id,
    // 'whatsapp'       => $request->whatsapp,
    // 'facebook'       => $request->facebook,
    // 'instagram'      => $request->instagram,
    // 'description'    => $request->description,
    // 'image'          => $request->image,
    
    // ];
        // $jr = $this->service->store($data);
        // $jr->user_id=$user_id;
        // $jr->provider_name=$name;
        // $jr->phone=$phone;
        // $jr->status=JoinRequestStatus::PENDING->value;
        // $jr->save();
        $jr = $this->service->store([
    'user_id'       => $user_id,
    'provider_name' => $name,
    'phone'         => $phone,
    'status'        => JoinRequestStatus::PENDING->value] + $data); 

return response()->json([
    'message' => 'تم استلام طلب الانضمام، سنعاود التواصل قريباً.',
    'data'    => new JoinRequestResource($jr),
], 201);
        // return response()->json([
        //     'message' => 'تم استلام طلب الانضمام، سنعاود التواصل قريباً.',
        //     'data'    => new JoinRequestResource($jr),
        // ], 201);
    }
}
