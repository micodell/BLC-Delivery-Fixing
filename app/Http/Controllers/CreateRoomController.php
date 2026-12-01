<?php

namespace App\Http\Controllers;

use App\Models\AirHistory;
use App\Models\AirplaneDelivery;
use App\Models\DeckDemand;
use App\Models\Decks;
use App\Models\Demand;
use App\Models\FCLDelivery;
use App\Models\FCLHistory;
use App\Models\Items;
use App\Models\LCLDelivery;
use App\Models\LCLHistory;
use App\Models\Loan;
use App\Models\LoanHistory;
use App\Models\Machine;
use App\Models\Player;
use App\Models\ProductionHistory;
use App\Models\PurchaseRawItemHistory;
use App\Models\RawItem;
use App\Models\RevenueHistory;
use Illuminate\Support\Facades\Auth;
use App\Models\Room;
use App\Models\SimulationResult;
use Illuminate\Http\Request;

class CreateRoomController extends Controller
{
    public function createRoom(Request $request)
    {
        $validatedData = $request->validate([
            'roomCode' => 'required|max:3',
            'roomDescription' => 'required|string|max:255',
            'numDays' => 'required|integer|min:1',
            'specialDays' => 'array',
            'specialDays.*' => 'integer|min:1',
            'item1' => 'required|exists:items,id',
            'item2' => 'required|exists:items,id|different:item1',
            'item3' => 'required|exists:items,id|different:item1|different:item2',
            'warehouseSize' => 'required|integer|min:1',
            'warehousePrice' => 'required|numeric|min:0.01',
            'inventoryCost' => 'required|numeric|min:0.01',
            'lateDeliveryCost' => 'required|numeric|min:0.01',
            'earlyDeliveryCost' => 'required|numeric|min:0.01',
            'playerCapital' => 'required|numeric|min:1',
            'cardPerDays' => 'required|integer|min:1',
            'mnd.LCL_volume_capacity' => 'required|numeric|min:0.01',
            'mnd.LCL_weight_capacity' => 'required|numeric|min:0.01',
            'mnd.LCL_price' => 'required|numeric|min:0.01',
            'mnd.LCL_duration' => 'required|integer|min:1',
            'mnd.FCL_volume_capacity' => 'required|numeric|min:0.01',
            'mnd.FCL_weight_capacity' => 'required|numeric|min:0.01',
            'mnd.FCL_price' => 'required|numeric|min:0.01',
            'mnd.FCL_duration' => 'required|integer|min:1',
            'mnd.udara_volume_capacity' => 'required|numeric|min:0.01',
            'mnd.udara_weight_capacity' => 'required|numeric|min:0.01',
            'mnd.udara_price' => 'required|numeric|min:0.01',
            'mnd.udara_duration' => 'required|integer|min:1',
            'banjar.LCL_volume_capacity' => 'required|numeric|min:0.01',
            'banjar.LCL_weight_capacity' => 'required|numeric|min:0.01',
            'banjar.LCL_price' => 'required|numeric|min:0.01',
            'banjar.LCL_duration' => 'required|integer|min:1',
            'banjar.FCL_volume_capacity' => 'required|numeric|min:0.01',
            'banjar.FCL_weight_capacity' => 'required|numeric|min:0.01',
            'banjar.FCL_price' => 'required|numeric|min:0.01',
            'banjar.FCL_duration' => 'required|integer|min:1',
            'banjar.udara_volume_capacity' => 'required|numeric|min:0.01',
            'banjar.udara_weight_capacity' => 'required|numeric|min:0.01',
            'banjar.udara_price' => 'required|numeric|min:0.01',
            'banjar.udara_duration' => 'required|integer|min:1',
            'mks.LCL_volume_capacity' => 'required|numeric|min:0.01',
            'mks.LCL_weight_capacity' => 'required|numeric|min:0.01',
            'mks.LCL_price' => 'required|numeric|min:0.01',
            'mks.LCL_duration' => 'required|integer|min:1',
            'mks.FCL_volume_capacity' => 'required|numeric|min:0.01',
            'mks.FCL_weight_capacity' => 'required|numeric|min:0.01',
            'mks.FCL_price' => 'required|numeric|min:0.01',
            'mks.FCL_duration' => 'required|integer|min:1',
            'mks.udara_volume_capacity' => 'required|numeric|min:0.01',
            'mks.udara_weight_capacity' => 'required|numeric|min:0.01',
            'mks.udara_price' => 'required|numeric|min:0.01',
            'mks.udara_duration' => 'required|integer|min:1',
            'loanValue1' => 'required|numeric|min:1',
            'loanInterest1' => 'required|numeric|min:0.01',
            'loanDue1' => 'required|integer|min:1',
            'loanValue2' => 'required|numeric|min:1',
            'loanInterest2' => 'required|numeric|min:0.01',
            'loanDue2' => 'required|integer|min:1',
            'loanValue3' => 'required|numeric|min:1',
            'loanInterest3' => 'required|numeric|min:0.01',
            'loanDue3' => 'required|integer|min:1',
        ], [
            'item2.different' => 'Item 2 tidak boleh sama dengan Item 1.',
            'item3.different' => 'Item 3 tidak boleh sama dengan Item 1 atau Item 2.',
        ]);

        $items = array_values(array_filter([
            $validatedData['item1'] ?? null,
            $validatedData['item2'] ?? null,
            $validatedData['item3'] ?? null,
        ]));

        $room = new Room();
        $room->room_id = $validatedData['roomCode'];
        $room->room_name = $validatedData['roomDescription'];
        $room->max_day = $validatedData['numDays'];
        $room->special_day = json_encode($validatedData['specialDays'] ?? []);
        $room->item_chosen = json_encode($items);
        $room->warehouse_size = $validatedData['warehouseSize'];
        $room->warehouse_price = $validatedData['warehousePrice'];
        $room->late_delivery_charge = $validatedData['lateDeliveryCost'];
        $room->early_delivery_charge = $validatedData['earlyDeliveryCost'];
        $room->inventory_cost = $validatedData['inventoryCost'];
        $room->status = 0;

        $machineIndex = [];
        foreach ($items as $itemId) {
            $machine = Machine::where('machine_item_index', $itemId)->first();
            if ($machine) {
                $machineIndex[] = $machine->id;
            }
        }
        $room->machine_chosen = json_encode($machineIndex);
        $room->start = 0;
        $room->finished = 0;
        $room->first_capital = $request->input('playerCapital');
        $room->save();

        // Manado
        $lcl = new LCLDelivery();
        $lcl->room_id = $validatedData['roomCode'];
        $lcl->destination = 'Manado';
        $lcl->max_volume_capacity = $request->input('mnd.LCL_volume_capacity');
        $lcl->max_weight_capacity = $request->input('mnd.LCL_weight_capacity');
        $lcl->current_volume_capacity = 0;
        $lcl->current_weight_capacity = 0;
        $lcl->price = $request->input('mnd.LCL_price');
        $lcl->pengiriman_duration = $request->input('mnd.LCL_duration');
        $lcl->save();

        $fcld = new FCLDelivery();
        $fcld->room_id = $validatedData['roomCode'];
        $fcld->destination = 'Manado';
        $fcld->max_volume_capacity = $request->input('mnd.FCL_volume_capacity');
        $fcld->max_weight_capacity = $request->input('mnd.FCL_weight_capacity');
        $fcld->price = $request->input('mnd.FCL_price');
        $fcld->pengiriman_duration = $request->input('mnd.FCL_duration');
        $fcld->save();

        $udara = new AirplaneDelivery();
        $udara->room_id = $validatedData['roomCode'];
        $udara->destination = 'Manado';
        $udara->max_volume_capacity = $request->input('mnd.udara_volume_capacity');
        $udara->max_weight_capacity = $request->input('mnd.udara_weight_capacity');
        $udara->current_volume_capacity = 0;
        $udara->current_weight_capacity = 0;
        $udara->price = $request->input('mnd.udara_price');
        $udara->pengiriman_duration = $request->input('mnd.udara_duration');
        $udara->save();

        // Banjar
        $lcl = new LCLDelivery();
        $lcl->room_id = $validatedData['roomCode'];
        $lcl->destination = 'Banjarmasin';
        $lcl->max_volume_capacity = $request->input('banjar.LCL_volume_capacity');
        $lcl->max_weight_capacity = $request->input('banjar.LCL_weight_capacity');
        $lcl->current_volume_capacity = 0;
        $lcl->current_weight_capacity = 0;
        $lcl->price = $request->input('banjar.LCL_price');
        $lcl->pengiriman_duration = $request->input('banjar.LCL_duration');
        $lcl->save();

        $fcld = new FCLDelivery();
        $fcld->room_id = $validatedData['roomCode'];
        $fcld->destination = 'Banjarmasin';
        $fcld->max_volume_capacity = $request->input('banjar.FCL_volume_capacity');
        $fcld->max_weight_capacity = $request->input('banjar.FCL_weight_capacity');
        $fcld->price = $request->input('banjar.FCL_price');
        $fcld->pengiriman_duration = $request->input('banjar.FCL_duration');
        $fcld->save();

        $udara = new AirplaneDelivery();
        $udara->room_id = $validatedData['roomCode'];
        $udara->destination = 'Banjarmasin';
        $udara->max_volume_capacity = $request->input('banjar.udara_volume_capacity');
        $udara->max_weight_capacity = $request->input('banjar.udara_weight_capacity');
        $udara->current_volume_capacity = 0;
        $udara->current_weight_capacity = 0;
        $udara->price = $request->input('banjar.udara_price');
        $udara->pengiriman_duration = $request->input('banjar.udara_duration');
        $udara->save();

        // Makassar
        $lcl = new LCLDelivery();
        $lcl->room_id = $validatedData['roomCode'];
        $lcl->destination = 'Makassar';
        $lcl->max_volume_capacity = $request->input('mks.LCL_volume_capacity');
        $lcl->max_weight_capacity = $request->input('mks.LCL_weight_capacity');
        $lcl->current_volume_capacity = 0;
        $lcl->current_weight_capacity = 0;
        $lcl->price = $request->input('mks.LCL_price');
        $lcl->pengiriman_duration = $request->input('mks.LCL_duration');
        $lcl->save();

        $fcld = new FCLDelivery();
        $fcld->room_id = $validatedData['roomCode'];
        $fcld->destination = 'Makassar';
        $fcld->max_volume_capacity = $request->input('mks.FCL_volume_capacity');
        $fcld->max_weight_capacity = $request->input('mks.FCL_weight_capacity');
        $fcld->price = $request->input('mks.FCL_price');
        $fcld->pengiriman_duration = $request->input('mks.FCL_duration');
        $fcld->save();

        $udara = new AirplaneDelivery();
        $udara->room_id = $validatedData['roomCode'];
        $udara->destination = 'Makassar';
        $udara->max_volume_capacity = $request->input('mks.udara_volume_capacity');
        $udara->max_weight_capacity = $request->input('mks.udara_weight_capacity');
        $udara->current_volume_capacity = 0;
        $udara->current_weight_capacity = 0;
        $udara->price = $request->input('mks.udara_price');
        $udara->pengiriman_duration = $request->input('mks.udara_duration');
        $udara->save();

        $loan1 = new Loan();
        $loan1->room_id = $validatedData['roomCode'];
        $loan1->loan_value = $request->input('loanValue1');
        $loan1->loan_interest = $request->input('loanInterest1');
        $loan1->loan_due = $request->input('loanDue1');
        $loan1->save();

        $loan2 = new Loan();
        $loan2->room_id = $validatedData['roomCode'];
        $loan2->loan_value = $request->input('loanValue2');
        $loan2->loan_interest = $request->input('loanInterest2');
        $loan2->loan_due = $request->input('loanDue2');
        $loan2->save();

        $loan3 = new Loan();
        $loan3->room_id = $validatedData['roomCode'];
        $loan3->loan_value = $request->input('loanValue3');
        $loan3->loan_interest = $request->input('loanInterest3');
        $loan3->loan_due = $request->input('loanDue3');
        $loan3->save();

        // Generate Demand With Algorithms
        $specialDays = $validatedData['specialDays'] ?? [];
        $hpp = [];

        foreach ($items as $item) {
            $query = Items::where('id', $item)->first();
            $raw = json_decode($query->raw_item_needed ?? '[]', true) ?? [];
            $harga = 0;
            foreach ($raw as $r) {
                $rawItem = RawItem::where('id', $r)->first();
                if ($rawItem) {
                    $harga += $rawItem->raw_item_price;
                }
            }
            $hpp[] = $harga;
        }

        $ekspedisi = [
            [
                'tujuan' => 'Manado',
                'lead_time' => $request->input('mnd.LCL_duration'),
                'price' => $request->input('mnd.udara_price'),
            ],
            [
                'tujuan' => 'Banjarmasin',
                'lead_time' => $request->input('banjar.LCL_duration'),
                'price' => $request->input('banjar.udara_price'),
            ],
            [
                'tujuan' => 'Makassar',
                'lead_time' => $request->input('mks.LCL_duration'),
                'price' => $request->input('mks.udara_price'),
            ],
        ];

        $this->generateDemand($validatedData['roomCode'], 1, $validatedData['numDays'], $request->input('cardPerDays'), $ekspedisi, $items, $hpp, $specialDays);

        return redirect()->back()->with('success', 'Room created successfully');
    }

    public function generateDemand($roomCode, $startDay, $numDays, $numDemandsPerDay, $ekspedisi, $items, $hpp, $specialDays)
    {
        for ($day = $startDay; $day < $startDay + $numDays; $day++) {
            $this->calculateDemand($roomCode, $day, $items, $ekspedisi, $hpp, $numDemandsPerDay, $specialDays);
        }
    }

    public function calculateDemand($roomCode, $day, $items, $ekspedisi, $hpp, $num_demands, $specialDays)
    {
        $demand_list = [];
        $cities = ['Manado', 'Banjarmasin', 'Makassar'];
        $city_count = count($cities);

        foreach ($cities as $city) {
            $city_demand_count[$city] = 0;
        }

        $city_due_dates = [];
        $city_quantities = [];

        foreach ($cities as $city) {
            $city_due_dates[$city] = [];
            $city_quantities[$city] = [];
        }

        for ($i = 0; $i < $num_demands; $i++) {
            $city  = $cities[$i % $city_count];
            $city_demand_count[$city] += 1;
            $rand = mt_rand(0, count($items) - 1);
            $chosenItem = Items::where('id', $items[$rand])->first();

            if (in_array($day, $specialDays)) {
                $quantity = mt_rand(12, 15);
            } else {
                $quantity = mt_rand(3, 5);
            }

            $city_quantities[$city][] = $quantity;

            $filtered_routes = array_filter($ekspedisi, function ($r) use ($city) {
                return $r['tujuan'] === $city;
            });

            $filtered_routes = array_values($filtered_routes);

            $route = $filtered_routes ? $filtered_routes[array_rand($filtered_routes)] : null;

            if ($route && is_array($route)) {
                $lead_time = $route['lead_time'];
                $shipping_price = $route['price'];
                $randomDueDate = [-1, 0, 1, 2];
                $due_date = $day + $lead_time + $randomDueDate[mt_rand(0, count($randomDueDate) - 1)];
                $city_due_dates[$city][] = $due_date;

                $randomPercentage = [1, 0.995, 0.99, 0.985, 0.98, 0.975, 0.97, 0.965, 0.96, 0.955, 0.95];

                $used = 0;
                $volume = $chosenItem->item_width * $chosenItem->item_height * $chosenItem->item_length * $quantity;
                $weight = $chosenItem->item_weight * $quantity;
                if ($volume > $weight) {
                    $used = $volume;
                } else {
                    $used = $weight;
                }

                $value = ($chosenItem->item_price * $quantity * $randomPercentage[mt_rand(0, count($randomPercentage) - 1)]) + ($used * $shipping_price);
                $total_shippin_cost = $used * $quantity;

                $total_hpp = $hpp[$rand] * $quantity + $total_shippin_cost;

                $profit = $value - $total_hpp;

                $demand_list[] = [
                    'demand_id' => $i,
                    'destination' => $city,
                    'item' => $chosenItem->id,
                    'quantity' => $quantity,
                    'due_date' => $due_date,
                    'value' => $value,
                    'total_hpp' => $total_hpp,
                    'profit' => $profit
                ];
            }
        }

        foreach ($demand_list as $demand) {
            $newDemand = new Demand();
            $newDemand->room_id = $roomCode;
            $newDemand->demand_id = $day . '_' . $demand['demand_id'];
            $newDemand->player_username = null;
            $newDemand->tujuan_pengiriman = $demand['destination'];
            $newDemand->day = $day;
            $newDemand->need_day = $demand['due_date'];
            $newDemand->item_index = $demand['item'];
            $newDemand->quantity = $demand['quantity'];
            $newDemand->revenue = $demand['value'];
            $newDemand->cost = $demand['total_hpp'];
            $newDemand->profit = $demand['profit'];
            $newDemand->save();
        }
    }

    public function coba(Request $request)
    {
        $items = [
            1,
            2,
            3,
        ];
        $specialDays = [3, 4, 5];
        $numDays = 13;
        $price = [];
        $hpp = [];

        foreach ($items as $item) {
            $price[] = Items::where('id', $item)->first()->item_price;
        }

        foreach ($items as $item) {
            $query = Items::where('id', $item)->first();
            $raw = json_decode($query->raw_item_needed, true);
            $harga = 0;
            foreach ($raw as $r) {
                $harga = $harga + RawItem::where('id', $r)->first()->raw_item_price;
            }
            $hpp[] = $harga;
        }

        $ekspedisi = [
            [
                'tujuan' => "Manado",
                'price' => 10,
                'lead_time' => 3,
            ],
            [
                'tujuan' => "Banjarmasin",
                'price' => 30,
                'lead_time' => 5,
            ],
            [
                'tujuan' => "Makassar",
                'price' => 20,
                'lead_time' => 4,
            ],
        ];

        $this->generateDemand(111, 1, $numDays, 100, $ekspedisi, $items, $hpp, $specialDays);
    }

    public function destroy($roomCode)
    {
        $room = Room::find($roomCode);

        if (!$room) {
            return response()->json(['status' => 'error', 'message' => 'Room not found.'], 404);
        }

        Loan::where('room_id', $roomCode)->delete();
        LoanHistory::where('room_id', $roomCode)->delete();
        Demand::where('room_id', $roomCode)->delete();
        LCLDelivery::where('room_id', $roomCode)->delete();
        LCLHistory::where('room_id', $roomCode)->delete();
        FCLDelivery::where('room_id', $roomCode)->delete();
        FCLHistory::where('room_id', $roomCode)->delete();
        AirplaneDelivery::where('room_id', $roomCode)->delete();
        AirHistory::where('room_id', $roomCode)->delete();
        PurchaseRawItemHistory::where('room_id', $roomCode)->delete();
        SimulationResult::where('room_id', $roomCode)->delete();
        RevenueHistory::where('room_id', $roomCode)->delete();
        ProductionHistory::where('room_id', $roomCode)->delete();

        $player = Player::where('room_id', $roomCode)->get();
        foreach ($player as $p) {
            $p->room_id = null;
            $p->inventory = null;
            $p->raw_items = null;
            $p->items = null;
            $p->machine_capacity = null;
            $p->revenue = null;
            $p->jatuh_tempo = null;
            $p->debt = null;
            $p->produce = null;
            $p->purchased = 1;
            $p->save();
        }

        $room->delete();

        return response()->json(['status' => 'success', 'message' => 'Room deleted successfully.']);
    }
}