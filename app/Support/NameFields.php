<?php
namespace App\Support;

use Illuminate\Validation\ValidationException;

class NameFields
{
    public static function rules(): array
    {
        return ['first_name'=>'required|string|max:100','last_name'=>'nullable|string|max:100'];
    }

    public static function complete(array $data, string $fullNameColumn): array
    {
        $first = trim((string)($data['first_name'] ?? $data[$fullNameColumn] ?? ''));
        $last = trim((string)($data['last_name'] ?? ''));
        $full = trim($first.' '.$last);
        if ($first === '' || mb_strlen($full) > 100) throw ValidationException::withMessages([
            'first_name'=>'Enter a full name of no more than 100 characters (given and last name combined).',
        ]);
        $data['first_name']=$first;
        $data['last_name']=$last === '' ? null : $last;
        $data[$fullNameColumn]=$full;
        return $data;
    }
}
