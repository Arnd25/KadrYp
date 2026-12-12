<?php

namespace Database\Seeders;

use App\BookingStatus;
use App\ContactStatus;
use App\Models\Album;
use App\Models\Booking;
use App\Models\Contact;
use App\Models\Equipment;
use App\Models\Faq;
use App\Models\Hall;
use App\Models\Photographer;
use App\Models\User;
use App\UserRoles;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Пользователи ---
        User::query()->create([
            'name' => 'Администратор',
            'email' => 'admin@kadr.test',
            'phone' => '+7 (900) 000-00-01',
            'password' => Hash::make('password'),
            'role' => UserRoles::Admin,
            'email_verified_at' => now(),
        ]);

        $client = User::query()->create([
            'name' => 'Иван Петрович Смирнов',
            'email' => 'user@kadr.test',
            'phone' => '+7 (900) 111-22-33',
            'password' => Hash::make('password'),
            'role' => UserRoles::User,
            'email_verified_at' => now(),
        ]);

        $client2 = User::query()->create([
            'name' => 'Анна Ковалёва',
            'email' => 'anna@kadr.test',
            'phone' => '+7 (900) 222-33-44',
            'password' => Hash::make('password'),
            'role' => UserRoles::User,
            'email_verified_at' => now(),
        ]);

        $photoUser1 = User::query()->create([
            'name' => 'Михаил Орлов',
            'email' => 'photographer@kadr.test',
            'phone' => '+7 (900) 333-44-55',
            'password' => Hash::make('password'),
            'role' => UserRoles::Photographer,
            'email_verified_at' => now(),
        ]);

        $photoUser2 = User::query()->create([
            'name' => 'Елена Васильева',
            'email' => 'elena@kadr.test',
            'phone' => '+7 (900) 444-55-66',
            'password' => Hash::make('password'),
            'role' => UserRoles::Photographer,
            'email_verified_at' => now(),
        ]);

        $photoUser3 = User::query()->create([
            'name' => 'Артём Соколов',
            'email' => 'artem@kadr.test',
            'phone' => '+7 (900) 555-66-77',
            'password' => Hash::make('password'),
            'role' => UserRoles::Photographer,
            'email_verified_at' => now(),
        ]);

        // Профили фотографов
        $photographer1 = Photographer::query()->updateOrCreate(
            ['user_id' => $photoUser1->id],
            [
                'about' => 'Снимаю портреты, love-story и коммерческие проекты. Работаю с естественным светом и студийным оборудованием.',
                'experience' => 7,
                'price' => 2500,
            ]
        );

        $photographer2 = Photographer::query()->updateOrCreate(
            ['user_id' => $photoUser2->id],
            [
                'about' => 'Специализируюсь на fashion и предметной съёмке. Люблю сложный свет и цвет.',
                'experience' => 5,
                'price' => 3000,
            ]
        );

        $photographer3 = Photographer::query()->updateOrCreate(
            ['user_id' => $photoUser3->id],
            [
                'about' => 'Репортаж, мероприятия и семейные съёмки. Всегда в кадре — живые эмоции.',
                'experience' => 4,
                'price' => 2000,
            ]
        );

        // --- Залы ---
        $hallAqua = Hall::query()->create([
            'name' => 'Аква',
            'slug' => 'aqua',
            'description' => 'Светлый зал с циклорамой и мягким дневным светом.',
            'content' => 'Идеален для портретов, lookbook и семейных съёмок. Высота потолков 4,5 м, площадь 60 м².',
            'area' => 60,
            'height' => 4.5,
            'price' => 2000,
            'is_active' => true,
        ]);

        $hallLight = Hall::query()->create([
            'name' => 'Свет',
            'slug' => 'svet',
            'description' => 'Зал с панорамными окнами и чёрным грид-полом.',
            'content' => 'Подходит для fashion и рекламных проектов. Площадь 45 м².',
            'area' => 45,
            'height' => 3.8,
            'price' => 2500,
            'is_active' => true,
        ]);

        $hallLoft = Hall::query()->create([
            'name' => 'Лофт',
            'slug' => 'loft',
            'description' => 'Индустриальный интерьер с кирпичными стенами.',
            'content' => 'Атмосферный зал для love-story и контент-съёмок. Площадь 55 м².',
            'area' => 55,
            'height' => 4.0,
            'price' => 1800,
            'is_active' => true,
        ]);

        // --- Оборудование ---
        $eqSoftbox = Equipment::query()->create([
            'name' => 'Софтбокс 90×90',
            'description' => 'Мягкий рассеянный свет для портретов.',
        ]);
        $eqFlash = Equipment::query()->create([
            'name' => 'Импульсный свет Godox',
            'description' => 'Комплект вспышек с радиосинхронизатором.',
        ]);
        $eqReflector = Equipment::query()->create([
            'name' => 'Отражатель 5в1',
            'description' => 'Золото / серебро / белый / чёрный / полупрозрачный.',
        ]);
        $eqBackdrop = Equipment::query()->create([
            'name' => 'Бумажный фон',
            'description' => 'Рулоны белый, серый, чёрный.',
        ]);
        $eqFan = Equipment::query()->create([
            'name' => 'Вентилятор для волос',
            'description' => 'Для динамичных fashion-кадров.',
        ]);

        $hallAqua->equipment()->attach([
            $eqSoftbox->id => ['quantity' => 2],
            $eqFlash->id => ['quantity' => 3],
            $eqReflector->id => ['quantity' => 2],
            $eqBackdrop->id => ['quantity' => 3],
        ]);

        $hallLight->equipment()->attach([
            $eqSoftbox->id => ['quantity' => 3],
            $eqFlash->id => ['quantity' => 4],
            $eqFan->id => ['quantity' => 1],
            $eqBackdrop->id => ['quantity' => 2],
        ]);

        $hallLoft->equipment()->attach([
            $eqSoftbox->id => ['quantity' => 1],
            $eqFlash->id => ['quantity' => 2],
            $eqReflector->id => ['quantity' => 1],
        ]);

        // --- Альбомы ---
        Album::query()->create([
            'photographer_id' => $photographer1->id,
            'title' => 'Портреты 2025',
            'slug' => 'portrety-2025-'.Str::random(4),
            'is_public' => true,
            'images' => [],
        ]);

        Album::query()->create([
            'photographer_id' => $photographer1->id,
            'title' => 'Love Story',
            'slug' => 'love-story-'.Str::random(4),
            'is_public' => true,
            'images' => [],
        ]);

        Album::query()->create([
            'photographer_id' => $photographer2->id,
            'title' => 'Fashion Lookbook',
            'slug' => 'fashion-lookbook-'.Str::random(4),
            'is_public' => true,
            'images' => [],
        ]);

        Album::query()->create([
            'photographer_id' => $photographer3->id,
            'title' => 'Семейные съёмки',
            'slug' => 'semeynaya-'.Str::random(4),
            'is_public' => true,
            'images' => [],
        ]);

        // --- Бронирования ---
        Booking::query()->create([
            'user_id' => $client->id,
            'hall_id' => $hallAqua->id,
            'photographer_id' => $photographer1->id,
            'date' => now()->addDays(3)->toDateString(),
            'start_time' => '11:00:00',
            'end_time' => '14:00:00',
            'status' => BookingStatus::New->value,
            'total_price' => (2000 + 2500) * 3,
            'contact_name' => $client->name,
            'contact_phone' => $client->phone,
            'contact_email' => $client->email,
            'photos' => null,
        ]);

        Booking::query()->create([
            'user_id' => $client2->id,
            'hall_id' => $hallLight->id,
            'photographer_id' => $photographer2->id,
            'date' => now()->addDays(5)->toDateString(),
            'start_time' => '15:00:00',
            'end_time' => '17:00:00',
            'status' => BookingStatus::inProgress->value,
            'total_price' => (2500 + 3000) * 2,
            'contact_name' => $client2->name,
            'contact_phone' => $client2->phone,
            'contact_email' => $client2->email,
            'photos' => null,
        ]);

        Booking::query()->create([
            'user_id' => $client->id,
            'hall_id' => $hallLoft->id,
            'photographer_id' => $photographer1->id,
            'date' => now()->subDays(10)->toDateString(),
            'start_time' => '12:00:00',
            'end_time' => '15:00:00',
            'status' => BookingStatus::Complete->value,
            'total_price' => (1800 + 2500) * 3,
            'contact_name' => $client->name,
            'contact_phone' => $client->phone,
            'contact_email' => $client->email,
            'photos' => null,
        ]);

        Booking::query()->create([
            'user_id' => $client2->id,
            'hall_id' => $hallAqua->id,
            'photographer_id' => null,
            'date' => now()->addDays(7)->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'status' => BookingStatus::New->value,
            'total_price' => 2000 * 2,
            'contact_name' => $client2->name,
            'contact_phone' => $client2->phone,
            'contact_email' => $client2->email,
            'photos' => null,
        ]);

        // --- FAQ ---
        Faq::query()->create([
            'question' => 'Как забронировать зал?',
            'answer' => 'Выберите зал, дату и свободные слоты на странице бронирования, при необходимости укажите фотографа и отправьте заявку.',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Faq::query()->create([
            'question' => 'Можно ли прийти со своим фотографом?',
            'answer' => 'Да. Вы можете выбрать «Без фотографа» и пригласить своего специалиста.',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Faq::query()->create([
            'question' => 'Что входит в стоимость часа?',
            'answer' => 'Аренда зала и базовое студийное оборудование, закреплённое за залом. Услуги фотографа оплачиваются отдельно.',
            'is_active' => true,
            'sort_order' => 3,
        ]);

        Faq::query()->create([
            'question' => 'Как отменить бронирование?',
            'answer' => 'Свяжитесь с администратором не позднее чем за 24 часа до начала съёмки.',
            'is_active' => true,
            'sort_order' => 4,
        ]);

        // --- Обращения ---
        Contact::query()->create([
            'name' => 'Сергей',
            'phone' => '+7 (900) 777-88-99',
            'email' => 'sergey@example.com',
            'message' => 'Интересует аренда зала на весь день в выходные.',
            'status' => ContactStatus::New->value,
        ]);
    }
}
