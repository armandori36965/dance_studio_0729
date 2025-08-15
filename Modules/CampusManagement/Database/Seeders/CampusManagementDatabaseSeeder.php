<?php

namespace Modules\CampusManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\CampusManagement\Domain\Entities\Campus;
use Modules\CampusManagement\Domain\ValueObjects\CampusName;
use Modules\CampusManagement\Domain\ValueObjects\Address;
use Modules\CampusManagement\Domain\ValueObjects\PhoneNumber;
use Modules\CampusManagement\Domain\ValueObjects\Email;

class CampusManagementDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $campuses = [
            [
                'name' => '永安國小',
                'address' => '台北市文山區永安街22號',
                'phone' => '02-2931-2345',
                'email' => 'yongan@dancestudio.com',
                'description' => '文山區永安國小舞蹈教室，環境優美，適合兒童學習',
                'status' => 'active',
            ],
            [
                'name' => '國安國小',
                'address' => '台北市內湖區國安街15號',
                'phone' => '02-2792-3456',
                'email' => 'guoan@dancestudio.com',
                'description' => '內湖區國安國小舞蹈教室，設備完善，師資優良',
                'status' => 'active',
            ],
            [
                'name' => '協和國小',
                'address' => '台北市信義區松仁路158號',
                'phone' => '02-2720-4567',
                'email' => 'xiehe@dancestudio.com',
                'description' => '信義區協和國小舞蹈教室，交通便利，課程豐富',
                'status' => 'active',
            ],
            [
                'name' => '東海國小',
                'address' => '台北市大安區復興南路一段390號',
                'phone' => '02-2701-5678',
                'email' => 'donghai@dancestudio.com',
                'description' => '大安區東海國小舞蹈教室，專業舞蹈教學，環境舒適',
                'status' => 'active',
            ],
            [
                'name' => '永寧國小',
                'address' => '台北市中山區永寧街45號',
                'phone' => '02-2501-6789',
                'email' => 'yongning@dancestudio.com',
                'description' => '中山區永寧國小舞蹈教室，適合各年齡層學習舞蹈',
                'status' => 'active',
            ],
            [
                'name' => '小豆芽',
                'address' => '台北市松山區民生東路五段69號',
                'phone' => '02-2767-7890',
                'email' => 'xiaodouya@dancestudio.com',
                'description' => '松山區小豆芽舞蹈教室，專注兒童舞蹈啟蒙教育',
                'status' => 'active',
            ],
        ];

        foreach ($campuses as $campusData) {
            Campus::create(
                new CampusName($campusData['name']),
                new Address($campusData['address']),
                new PhoneNumber($campusData['phone']),
                new Email($campusData['email']),
                $campusData['description']
            );
        }

        echo "✅ 校區測試資料創建完成！\n";
    }
}
