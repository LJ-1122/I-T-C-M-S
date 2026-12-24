<?php

namespace App\Actions;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Deletes a row that nothing else uses.
 *
 * The foreign keys decide, not a check before the delete: they also see a row
 * that somebody added a moment ago.
 */
class DeleteUnused
{
    /**
     * SQLSTATE class 23, "integrity constraint violation".
     */
    private const STILL_IN_USE = '23';

    /**
     * @throws ValidationException with the message, under the given key
     */
    public function handle(Model $row, string $key, string $message): void
    {
        try {
            DB::transaction(fn () => $row->delete());
        } catch (QueryException $exception) {
            if (! str_starts_with((string) $exception->getCode(), self::STILL_IN_USE)) {
                throw $exception;
            }

            throw ValidationException::withMessages([$key => $message]);
        }
    }
}
