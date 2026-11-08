<?php
/** Pure presentation helpers: no database, session, or request access. */
function gde_property_value_filled($value): bool
{
    if ($value === null) return false;
    if (is_string($value)) {
        $value = trim($value);
        if ($value === '') return false;
        if ($value[0] === '[' || $value[0] === '{') {
            $decoded = json_decode($value, true);
            if (json_last_error() !== JSON_ERROR_NONE) return false;
            return gde_property_value_filled($decoded);
        }
        return true;
    }
    if (is_object($value)) $value = get_object_vars($value);
    if (is_array($value)) {
        foreach ($value as $item) {
            if (gde_property_value_filled($item)) return true;
        }
        return false;
    }
    return is_bool($value) || is_int($value) || is_float($value);
}

function gde_property_block_completion(array $property, int $block): array
{
    $fields = [
        1 => [['name', 'type', 'official_stars', 'rooms_total', 'has_reception'], ['name_en', 'registry_number', 'opening_year', 'floors_count', 'staff_languages', 'reception_hours', 'self_checkin_enabled', 'self_checkin_instructions']],
        2 => [['phones', 'emails'], ['website', 'messengers', 'socials']],
        3 => [['address_region', 'address_city', 'address_street', 'address_house'], ['address_postal_code', 'distance_to_center', 'poi_list', 'nearby_list']],
        4 => [['parking_data'], []],
        5 => [[], ['price_from_rub', 'payment_methods', 'payment_conditions']],
        6 => [[], ['room_categories']],
        7 => [[], ['outlets', 'breakfast', 'room_service']],
        8 => [[], ['amenities', 'services_infrastructure']],
        9 => [['short_description', 'full_description'], ['gallery']],
        10 => [[], ['checkin_checkout', 'early_late_policy', 'children_extra_beds', 'pets_policy', 'guest_documents', 'cancellation_prepayment', 'deposits_fees']],
    ];
    [$required, $optional] = $fields[$block] ?? [[], []];
    $data = $property;
    if ($block === 10 && array_key_exists('block_10_data', $property)) {
        $nested = $property['block_10_data'];
        if (is_string($nested)) $nested = json_decode($nested, true);
        $data = is_array($nested) ? $nested : [];
    }
    $source = $property['source_notes'] ?? [];
    if (is_string($source)) $source = json_decode($source, true);
    $registry = is_array($source) && gde_property_value_filled($source['registry_id'] ?? null);
    $filled = static function (string $field) use ($data, $registry): bool {
        if (!array_key_exists($field, $data)) return false;
        // Imported registry records use 0 as an unknown reception flag.
        if ($registry && $field === 'has_reception' && in_array($data[$field], [0, '0', false], true)) return false;
        return gde_property_value_filled($data[$field]);
    };
    $missing = [];
    foreach ($required as $field) if (!$filled($field)) $missing[] = $field;
    $filledOptional = 0;
    foreach ($optional as $field) if ($filled($field)) $filledOptional++;
    $filledRequired = count($required) - count($missing);
    $total = count($required) + count($optional);
    $percentage = $total ? (int) round(100 * ($filledRequired + $filledOptional) / $total) : 0;
    return [
        'percentage' => $percentage,
        'missing_required' => $missing,
        'filled_optional' => $filledOptional,
        'total_optional' => count($optional),
        'has_required_missing' => count($missing) > 0,
        'filled_required' => $filledRequired,
        'total_required' => count($required),
        'is_complete' => $total > 0 && $filledRequired + $filledOptional === $total,
    ];
}
