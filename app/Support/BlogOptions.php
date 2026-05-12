<?php

namespace App\Support;

class BlogOptions
{
    public static function barangays(): array
    {
        return [
            'Ambacon', 'Badiangon', 'Bangcas A', 'Bangcas B', 'Biasong', 'Bugho',
            'Calag-itan', 'Calayugan', 'Calinao', 'Canipaan', 'Catublian', 'Ilaya',
            'Ingan', 'Labrador', 'Libas', 'Lumbog', 'Manalog', 'Manlico', 'Matin-ao',
            'Nava', 'Nueva Esperanza', 'Otama', 'Palongpong', 'Panalaron', 'Patong',
            'Poblacion', 'Pondol', 'Salog', 'Salvacion', 'San Pablo Island',
            'San Pedro Island', 'Santo Nino I', 'Santo Nino II', 'Tahusan', 'Talisay',
            'Tawog', 'Toptop', 'Tuburan', 'Union', 'Upper Bantawon',
        ];
    }

    public static function categories(): array
    {
        return [
            'Food & Dining' => [
                'Fast Food', 'Casual Dining', 'Fine Dining', 'Cafes & Coffee Shops',
                'Street Food', 'Buffets', 'Dessert Shops / Bakeries', 'Milk Tea / Juice Bars',
            ],
            'Shopping & Retail' => [
                'Grocery Stores', 'Convenience Stores', 'Malls', 'Clothing & Fashion',
                'Electronics Stores', 'Bookstores', 'Local Markets',
            ],
            'Entertainment & Leisure' => [
                'Cinemas', 'Arcades', 'Karaoke / KTV', 'Parks & Outdoor Spots',
                'Tourist Attractions', 'Museums',
            ],
            'Travel & Stay' => ['Hotels', 'Resorts', 'Inns / Lodges', 'Airbnb-type stays'],
            'Health & Wellness' => ['Gyms / Fitness Centers', 'Spas & Massage', 'Clinics', 'Pharmacies'],
            'Education & Work' => ['Schools / Universities', 'Review Centers', 'Co-working Spaces', 'Libraries'],
            'Services' => ['Banks / ATMs', 'Repair Shops', 'Laundry Shops', 'Internet Cafes', 'Printing Shops'],
            'Community & Public Places' => ['Churches', 'Government Offices', 'Barangay Facilities', 'Event Venues'],
            'Nightlife' => ['Bars', 'Clubs', 'Late-night hangouts'],
        ];
    }
}

