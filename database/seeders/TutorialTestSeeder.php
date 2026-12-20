<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tutorial;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class TutorialTestSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->first();

        if (!$user) {
            throw new RuntimeException(
                'Brak użytkownika. Najpierw zarejestruj konto.'
            );
        }

        $categories = Category::all()->keyBy('name');

        $tutorials = [
            [
                'category' => 'Embedded Systems',
                'title' => 'Pierwsze kroki z ESP32',
                'description' => 'Wprowadzenie do platformy ESP32 i konfiguracji środowiska programistycznego.',
                'markdown_content' => "# Pierwsze kroki z ESP32\n\n## Wprowadzenie\nESP32 to mikrokontroler wyposażony w Wi-Fi i Bluetooth.\n\n## Przygotowanie\n- Płytka ESP32\n- Kabel USB\n- PlatformIO lub Arduino IDE\n\n## Podsumowanie\nESP32 pozwala na szybkie prototypowanie urządzeń IoT."
            ],
            [
                'category' => 'Embedded Systems',
                'title' => 'Komunikacja UART w mikrokontrolerach',
                'description' => 'Podstawy komunikacji szeregowej UART i jej zastosowanie w systemach wbudowanych.',
                'markdown_content' => "# Komunikacja UART\n\n## Wprowadzenie\nUART jest asynchronicznym interfejsem komunikacji szeregowej.\n\n## Podstawowe linie\n- TX – transmisja danych\n- RX – odbiór danych\n- GND – wspólna masa\n\n## Parametry\nTypowa konfiguracja to 115200 baud, 8 bitów danych, brak parzystości, 1 bit stopu (8N1)."
            ],
            [
                'category' => 'Elektronika',
                'title' => 'Podstawowe elementy układów elektronicznych',
                'description' => 'Omówienie rezystorów, kondensatorów i diod oraz ich zastosowania.',
                'markdown_content' => "# Podstawowe elementy elektroniczne\n\n## Rezystor\nOgranicza przepływ prądu i powoduje spadek napięcia.\n\n## Kondensator\nGromadzi ładunek elektryczny i może służyć do filtracji napięcia.\n\n## Dioda\nPrzewodzi prąd głównie w jednym kierunku.\n\n## Podsumowanie\nElementy te stanowią podstawę większości układów elektronicznych."
            ],
            [
                'category' => 'Python',
                'title' => 'Przetwarzanie danych z plików CSV',
                'description' => 'Wczytywanie i podstawowa analiza danych pomiarowych za pomocą Pythona.',
                'markdown_content' => "# Przetwarzanie CSV w Pythonie\n\n## Biblioteka pandas\n```python\nimport pandas as pd\n\ndata = pd.read_csv('measurements.csv')\nprint(data.head())\nprint(data.describe())\n```\n\n## Zastosowanie\nPliki CSV są często wykorzystywane do przechowywania wyników pomiarów i danych eksperymentalnych."
            ],
        ];

        foreach ($tutorials as $data) {
            $category = $categories->get($data['category']);

            if (!$category) {
                throw new RuntimeException(
                    "Nie znaleziono kategorii: {$data['category']}"
                );
            }

            Tutorial::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'category_id' => $category->id,
                    'title' => $data['title'],
                ],
                [
                    'description' => $data['description'],
                    'markdown_content' => $data['markdown_content'],
                ]
            );
        }

        $this->command->info('Dodano lub zweryfikowano 4 poradniki testowe.');
    }
}
