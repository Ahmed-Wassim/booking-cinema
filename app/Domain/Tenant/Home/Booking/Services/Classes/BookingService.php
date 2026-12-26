<?php

declare(strict_types=1);

namespace App\Domain\Tenant\Home\Booking\Services\Classes;

use App\Domain\Tenant\Home\Booking\Enums\BookingStatus;
use App\Domain\Tenant\Home\Booking\Pipes\ApplyDiscount;
use App\Domain\Tenant\Home\Booking\Pipes\ApplyShowtimeOffer;
use App\Domain\Tenant\Home\Booking\Pipes\CheckSeatAvailability;
use App\Domain\Tenant\Home\Booking\Pipes\CreateBookingRecord;
use App\Domain\Tenant\Home\Booking\Pipes\ReserveSeats;
use App\Domain\Tenant\Home\Booking\Pipes\ResolveCustomer;
use App\Domain\Tenant\Home\Booking\Repositories\Interfaces\IBookingRepository;
use App\Domain\Tenant\Home\Booking\Services\Interfaces\IBookingService;
use App\Events\BookingConfirmed;
use App\Models\Tenant\Booking;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\DB;

class BookingService implements IBookingService
{
    public function __construct(
        protected IBookingRepository $bookingRepository,
    ) {}

    public function createBooking(array $data): Booking
    {
        return DB::transaction(function () use ($data) {
            return app(Pipeline::class)
                ->send($data)
                ->through([
                    CheckSeatAvailability::class,
                    ReserveSeats::class,
                    ApplyShowtimeOffer::class,
                    ApplyDiscount::class,
                    ResolveCustomer::class,
                    CreateBookingRecord::class,
                ])
                ->then(fn (array $data) => $data['booking']);
        });
    }

    public function confirmBookingPayment(int $bookingId): Booking
    {
        return DB::transaction(function () use ($bookingId) {
            $booking = $this->bookingRepository->firstOrFail(['id' => $bookingId]);

            if ($booking->status !== BookingStatus::PENDING) {
                throw new \InvalidArgumentException('Invalid booking state.');
            }

            $booking->update(['status' => BookingStatus::PAID->value]);
            event(new BookingConfirmed($booking));

            return $booking;
        });
    }

    public function findBooking(int $id): Booking
    {
        return $this->bookingRepository->firstOrFail(
            conditions: ['id' => $id],
            relations: [
                'showtime.movie',
                'showtime.hall.branch',
                'seats.showtimeSeat.seat.priceTier',
                'payment',
                'tickets',
            ]
        );
    }
}
