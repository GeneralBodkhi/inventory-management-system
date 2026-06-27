<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Branch;
use App\Models\User;
use App\Models\PartType;
use App\Models\Kit;
use App\Models\Project;
use App\Models\WarehousePart;
use App\Models\KitItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            
            $branchSpb = Branch::create(['city' => 'Санкт-Петербург', 'address' => 'ул. Ленина, д. 10']);
            $branchMsk = Branch::create(['city' => 'Москва', 'address' => 'ул. Тверская, д. 5']);
            $branchNsk = Branch::create(['city' => 'Новосибирск', 'address' => 'ул. Кирова, д. 12']);

            User::create([
                'name' => 'Главный Суперадмин',
                'username' => 'superadmin',
                'password' => Hash::make('secret123'),
                'role' => UserRole::SUPERADMIN,
                'branch_id' => null,
            ]);

            User::create([
                'name' => 'Алексей (Админ СПБ)',
                'username' => 'admin_spb',
                'password' => Hash::make('secret123'),
                'role' => UserRole::ADMIN,
                'branch_id' => $branchSpb->id,
            ]);

            User::create([
                'name' => 'Иван (Админ МСК)',
                'username' => 'admin_msk',
                'password' => Hash::make('secret123'),
                'role' => UserRole::ADMIN,
                'branch_id' => $branchMsk->id,
            ]);

            $esp32 = PartType::create(['name' => 'Микроконтроллер ESP32', 'comment' => 'Основной управляющий чип']);
            $sg90  = PartType::create(['name' => 'Сервопривод SG90', 'comment' => 'Для поворотных механизмов']);
            $oled  = PartType::create(['name' => 'Дисплей OLED 0.96', 'comment' => 'Экран вывода информации']);
            $res   = PartType::create(['name' => 'Резистор 10кОм', 'comment' => 'Глобальный расходник']);

            $itemEsp32 = KitItem::create(['name' => 'Микроконтроллер ESP32 (Компонент набора)']);
            $itemSg90  = KitItem::create(['name' => 'Сервопривод SG90 (Компонент набора)']);
            $itemOled  = KitItem::create(['name' => 'Дисплей OLED 0.96 (Компонент набора)']);
            $itemRes   = KitItem::create(['name' => 'Резистор 10кОм (Компонент набора)']);

            WarehousePart::create(['branch_id' => $branchSpb->id, 'part_type_id' => $esp32->id, 'count' => 150]);
            WarehousePart::create(['branch_id' => $branchSpb->id, 'part_type_id' => $oled->id, 'count' => 80]);
            WarehousePart::create(['branch_id' => $branchSpb->id, 'part_type_id' => $res->id, 'count' => 1000]);

            WarehousePart::create(['branch_id' => $branchMsk->id, 'part_type_id' => $sg90->id, 'count' => 200]);
            WarehousePart::create(['branch_id' => $branchMsk->id, 'part_type_id' => $res->id, 'count' => 2500]);

            $kitSpb = Kit::create([
                'number' => 'KIT-SPB-001',
                'branch_id' => $branchSpb->id
            ]);
            $kitSpb->items()->attach([
                $itemEsp32->id => ['count' => 2],
                $itemOled->id  => ['count' => 1],
            ]);

            $kitMsk = Kit::create([
                'number' => 'KIT-MSK-102',
                'branch_id' => $branchMsk->id
            ]);
            $kitMsk->items()->attach([
                $itemSg90->id => ['count' => 4],
                $itemRes->id  => ['count' => 10],
            ]);

            $projectSmartHome = Project::create([
                'name' => 'Метеостанция СПБ',
                'difficulty_level' => 1,
                'branch_id' => $branchSpb->id
            ]);
            $projectSmartHome->partTypes()->attach([
                $esp32->id,
                $oled->id,
                $res->id,
            ]);

            $projectRobo = Project::create([
                'name' => 'Манипулятор МСК',
                'difficulty_level' => 1,
                'branch_id' => $branchMsk->id
            ]);
            $projectRobo->partTypes()->attach([
                $sg90->id,
                $esp32->id,
            ]);

        });
    }
}