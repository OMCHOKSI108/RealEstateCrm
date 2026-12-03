<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Storage;

class IndianDemoFixtures
{
    public const FIRST_NAMES = ['Aarav', 'Aditi', 'Arjun', 'Ananya', 'Dev', 'Diya', 'Ishaan', 'Isha', 'Kabir', 'Kavya', 'Rohan', 'Meera', 'Kunal', 'Nisha', 'Rahul', 'Pooja', 'Vivek', 'Priya', 'Sahil', 'Sneha'];
    public const LAST_NAMES = ['Patel', 'Shah', 'Mehta', 'Sharma', 'Gupta', 'Iyer', 'Reddy', 'Singh', 'Desai', 'Joshi'];
    public const CITIES = [
        ['Surat', 'GJ', '395007', 'Vesu', 21.1417, 72.7709],
        ['Ahmedabad', 'GJ', '380015', 'Satellite', 23.0276, 72.5078],
        ['Mumbai', 'MH', '400076', 'Powai', 19.1176, 72.9060],
        ['Pune', 'MH', '411045', 'Baner', 18.5590, 73.7868],
        ['Bengaluru', 'KA', '560066', 'Whitefield', 12.9698, 77.7500],
        ['Hyderabad', 'TS', '500032', 'Gachibowli', 17.4401, 78.3489],
        ['Chennai', 'TN', '600042', 'Velachery', 12.9815, 80.2180],
        ['New Delhi', 'DL', '110075', 'Dwarka', 28.5921, 77.0460],
        ['Jaipur', 'RJ', '302021', 'Vaishali Nagar', 26.9111, 75.7438],
        ['Kochi', 'KL', '682030', 'Kakkanad', 10.0159, 76.3419],
    ];

    public static function name(int $index): array
    {
        return [self::FIRST_NAMES[$index % 20], self::LAST_NAMES[intdiv($index % 200, 20)]];
    }

    /** Locally generated fictional avatars, with no third-party image requests. */
    public static function avatar(int $index): string
    {
        $skin = ['#B8774E', '#935E3E', '#CC9368', '#794D36', '#D6A37E'][$index % 5];
        $shirt = ['#586D58', '#B06A48', '#6E608A', '#3D7184', '#BA9460'][intdiv($index, 5) % 5];
        $background = ['#EAE4D7', '#DBE4D7', '#E5DCE4', '#D9E4E6'][intdiv($index, 25) % 4];
        $hair = $index % 2
            ? '<path d="M32 80V50a32 32 0 0 1 64 0v30L82 94H46Z" fill="#26231F"/>'
            : '<path d="M34 54V42c0-29 62-35 62 9l-11-8-18-7-21 14Z" fill="#26231F"/>';
        $glasses = $index % 4 === 0 ? '<g fill="none" stroke="#39342E" stroke-width="2"><rect x="44" y="56" width="17" height="12" rx="4"/><rect x="67" y="56" width="17" height="12" rx="4"/><path d="M61 61h6"/></g>' : '';
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 128 128">'
            .'<rect width="128" height="128" fill="'.$background.'"/>'.$hair
            .'<path d="M18 128c0-42 92-42 92 0" fill="'.$shirt.'"/>'
            .'<path d="M54 83h20v21l-10 9-10-9Z" fill="'.$skin.'"/>'
            .'<ellipse cx="64" cy="61" rx="25" ry="31" fill="'.$skin.'"/>'
            .'<path d="M39 51c2-26 46-32 51 0L72 35Z" fill="#26231F"/>'
            .'<g fill="#26231F"><circle cx="54" cy="61" r="2"/><circle cx="75" cy="61" r="2"/></g>'
            .'<path d="M57 77q7 6 14 0" fill="none" stroke="#653F31" stroke-width="2" stroke-linecap="round"/>'
            .$glasses.'</svg>';
        $path = sprintf('demo/india/avatars/person-%03d.svg', $index);
        if (! Storage::disk('public')->put($path, $svg)) {
            throw new \RuntimeException('Could not save the Indian demo avatars.');
        }

        return $path;
    }
}
