<?php
namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class RecordFilters
{
    public static function date(Builder $query, Request $request, string $column, string $prefix = ''): void
    {
        // The column is controlled by the application, not the query string.
        $exact = $request->query($prefix.'date');
        $from = $request->query($prefix.'date_from');
        $to = $request->query($prefix.'date_to');
        if (self::validDate($exact)) $query->whereDate($column, '=', $exact);
        if (self::validDate($from)) $query->whereDate($column, '>=', $from);
        if (self::validDate($to)) $query->whereDate($column, '<=', $to);
    }

    public static function validDate($value): bool
    {
        if (!is_string($value) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $value, $matches)) return false;
        return checkdate((int) $matches[2], (int) $matches[3], (int) $matches[1]);
    }

    public static function text(Request $request, string $key): string
    {
        $value = $request->query($key, '');
        return is_string($value) ? trim(mb_substr($value, 0, 200)) : '';
    }

    public static function care(Builder $query, Request $request, string $prefix = ''): Builder
    {
        $term = self::text($request, $prefix.'q');
        if ($term !== '') {
            $query->where(function ($w) use ($term) {
                $w->where('title', 'like', "%$term%")->orWhere('record_type', 'like', "%$term%")
                    ->orWhere('notes', 'like', "%$term%")->orWhere('vet_staff', 'like', "%$term%")
                    ->orWhereHas('animal', fn ($a) => $a->where('name', 'like', "%$term%")->orWhere('animal_code', 'like', "%$term%")->orWhere('breed', 'like', "%$term%"));
            });
        }
        foreach (['animal_id', 'record_type', 'status'] as $column) {
            $value = self::text($request, $prefix.$column);
            if ($value !== '') $query->where($column, $value);
        }
        self::date($query, $request, 'care_date', $prefix);
        $sort = self::text($request, $prefix.'sort');
        if ($sort === 'animal') {
            $query->orderBy(\App\Models\Animal::select('name')->whereColumn('animals.id', 'care_records.animal_id'));
        } elseif (in_array($sort, ['record_type', 'status'], true)) {
            $query->orderBy($sort);
        }
        return $query->orderBy('care_date', $sort === 'oldest' ? 'asc' : 'desc')->orderBy('id');
    }
}
