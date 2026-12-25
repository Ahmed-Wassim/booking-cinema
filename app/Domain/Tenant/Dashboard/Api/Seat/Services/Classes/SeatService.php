<?php

declare(strict_types=1);

namespace App\Domain\Tenant\Dashboard\Api\Seat\Services\Classes;

use App\Domain\Tenant\Dashboard\Api\Seat\Repositories\Interfaces\ISeatRepository;
use App\Domain\Tenant\Dashboard\Api\Seat\Services\Interfaces\ISeatService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SeatService implements ISeatService
{
    public function __construct(
        protected ISeatRepository $seatRepository
    ) {}

    public function listAllSeats()
    {
        $conditions = [];
        if (request()->filled('hall_id')) {
            $conditions['hall_id'] = (int) request('hall_id');
        }

        return $this->seatRepository->listAllBy(
            conditions: $conditions,
            relations: ['priceTier'],
            orderBy: 'sort_order',
            orderType: 'ASC',
        );
    }

    public function storeSeat(array $data): Model
    {
        return $this->seatRepository->create($data);
    }

    public function bulkStoreSeats(array $data, int $hallId): bool
    {
        return DB::transaction(function () use ($data, $hallId) {
            $now = now();
            $updates = [];
            $creates = [];
            $incomingIds = [];

            foreach ($data as $seat) {
                $seat['hall_id'] = $hallId;
                $seat['updated_at'] = $now;

                if (! empty($seat['id'])) {
                    $incomingIds[] = (int) $seat['id'];
                    $updates[] = $seat;
                } else {
                    unset($seat['id']);
                    $seat['created_at'] = $now;
                    $creates[] = $seat;
                }
            }

            $removedIds = DB::table('seats')
                ->where('hall_id', $hallId)
                ->when(! empty($incomingIds), fn ($q) => $q->whereNotIn('id', $incomingIds))
                ->pluck('id');

            if ($removedIds->isNotEmpty()) {
                $hasTickets = DB::table('tickets')->whereIn('seat_id', $removedIds)->exists();
                if ($hasTickets) {
                    throw ValidationException::withMessages([
                        'seats' => 'One or more removed seats already have issued tickets. Mark them inactive instead of deleting them.',
                    ]);
                }

                DB::table('seats')->whereIn('id', $removedIds)->delete();
            }

            if (! empty($updates)) {
                DB::table('seats')->upsert(
                    $updates,
                    ['id'],
                    [
                        'hall_id',
                        'price_tier_id',
                        'row',
                        'number',
                        'pos_x',
                        'pos_y',
                        'rotation',
                        'width',
                        'height',
                        'shape',
                        'sort_order',
                        'is_active',
                        'updated_at',
                    ]
                );
            }

            if (! empty($creates)) {
                DB::table('seats')->insert($creates);
            }

            return true;
        });
    }

    public function editSeat(string|int $id): Model
    {
        return $this->seatRepository->findOrFail((int) $id);
    }

    public function updateSeat(array $data, string|int $id): Model
    {
        return $this->seatRepository->update($data, ['id' => $id]);
    }

    public function deleteSeat(string|int $id): bool
    {
        $this->seatRepository->delete(['id' => $id]);

        return true;
    }
}
